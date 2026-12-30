#!/usr/bin/env python3
"""Universal multi-project SEO indexing, traffic & GEO monitor."""

from __future__ import annotations

import argparse
import datetime as dt
import json
import os
import pathlib
import sys
import time
import urllib.parse
from typing import Any

import requests

PUBLISHED_STATUSES = {"published_verified", "grok_done", "published"}
AI_REFERRERS = (
    "chatgpt.com",
    "chat.openai.com",
    "perplexity.ai",
    "claude.ai",
    "gemini.google.com",
    "copilot.microsoft.com",
)
REQUEST_TIMEOUT = 25


def utc_now_iso() -> str:
    return dt.datetime.now(dt.timezone.utc).replace(microsecond=0).isoformat()


def msk_today() -> dt.date:
    return dt.datetime.now(dt.timezone(dt.timedelta(hours=3))).date()


def log(msg: str) -> None:
    print(msg, flush=True)


def parse_date(value: str | None) -> dt.date | None:
    if not value:
        return None
    try:
        return dt.date.fromisoformat(value[:10])
    except ValueError:
        return None


def article_url(project: dict[str, Any], slug: str) -> str:
    base_url = project["base_url"].rstrip("/")
    template = project.get("url_template") or "{base_url}/{slug}/"
    return template.format(base_url=base_url, slug=slug.strip("/"))


def resolve_metrika_counter(project: dict[str, Any]) -> str | None:
    slug_env = f"METRIKA_COUNTER_ID_{project['slug'].upper().replace('-', '_')}"
    val = os.environ.get(slug_env) or project.get("metrika_counter_id")
    return str(val).strip() if val else None


def resolve_indexnow_key(project: dict[str, Any]) -> str | None:
    slug_env = f"INDEXNOW_KEY_{project['slug'].upper().replace('-', '_')}"
    val = os.environ.get(slug_env) or os.environ.get("INDEXNOW_KEY") or project.get("indexnow_key")
    return str(val).strip() if val else None


def check_yandex_webmaster(
    session: requests.Session,
    token: str | None,
    host_id: str | None,
    domain: str,
    urls: list[str],
) -> dict[str, Any]:
    if not token:
        log("  [Yandex Webmaster] SKIPPED (no secret: YANDEX_WEBMASTER_TOKEN)")
        return {"skipped": True, "results": {}}

    headers = {"Authorization": f"OAuth {token}"}
    try:
        u_resp = session.get(
            "https://api.webmaster.yandex.net/v4/user",
            headers=headers,
            timeout=REQUEST_TIMEOUT,
        )
        u_resp.raise_for_status()
        user_id = u_resp.json()["user_id"]
    except Exception as exc:
        log(f"  [Yandex Webmaster] ERROR fetching user_id: {exc}")
        return {"skipped": False, "error": str(exc), "results": {}}

    resolved_host = host_id
    try:
        h_resp = session.get(
            f"https://api.webmaster.yandex.net/v4/user/{user_id}/hosts",
            headers=headers,
            timeout=REQUEST_TIMEOUT,
        )
        h_resp.raise_for_status()
        hosts = h_resp.json().get("hosts", [])
        host_ids = [h.get("host_id", "") for h in hosts]
        if resolved_host not in host_ids:
            domain_l = domain.lower().lstrip("www.")
            for h in hosts:
                hid = h.get("host_id", "")
                ascii_url = (h.get("ascii_host_url") or "").lower()
                if domain_l in hid.lower() or domain_l in ascii_url:
                    resolved_host = hid
                    log(f"  [Yandex Webmaster] Auto-resolved host_id: {resolved_host}")
                    break
    except Exception as exc:
        log(f"  [Yandex Webmaster] WARNING listing hosts: {exc}")

    if not resolved_host:
        log("  [Yandex Webmaster] SKIPPED (no matching host_id found)")
        return {"skipped": True, "results": {}}

    safe_host = urllib.parse.quote(resolved_host, safe=":")
    samples_url = (
        f"https://api.webmaster.yandex.net/v4/user/{user_id}/hosts/{safe_host}/search-urls/in-search/samples"
    )
    indexed_urls: set[str] = set()
    try:
        resp = session.get(
            samples_url,
            headers=headers,
            params={"offset": 0, "limit": 100},
            timeout=REQUEST_TIMEOUT,
        )
        resp.raise_for_status()
        for sample in resp.json().get("samples", []):
            u = sample.get("url")
            if u:
                indexed_urls.add(u.rstrip("/"))
    except Exception as exc:
        log(f"  [Yandex Webmaster] ERROR fetching in-search samples: {exc}")
        return {"skipped": False, "error": str(exc), "results": {}}

    results: dict[str, str] = {}
    for url in urls:
        norm = url.rstrip("/")
        results[url] = "indexed" if norm in indexed_urls else "not_indexed"
    log(f"  [Yandex Webmaster] Checked {len(urls)} URLs ({sum(1 for v in results.values() if v == 'indexed')} indexed)")
    return {"skipped": False, "results": results}


def ping_indexnow(
    session: requests.Session,
    project: dict[str, Any],
    urls: list[str],
    dry_run: bool,
) -> list[str]:
    if not urls or not project.get("indexnow_enabled", False):
        return []
    key = resolve_indexnow_key(project)
    if not key:
        log("  [IndexNow] SKIPPED (no INDEXNOW_KEY)")
        return []
    if dry_run:
        log(f"  [IndexNow] DRY-RUN would ping {len(urls)} URLs: {urls}")
        return urls

    payload = {
        "host": project["domain"],
        "key": key,
        "keyLocation": f"{project['base_url'].rstrip('/')}/{key}.txt",
        "urlList": urls,
    }
    sent: list[str] = []
    for endpoint in ("https://yandex.com/indexnow", "https://api.indexnow.org/indexnow"):
        try:
            resp = session.post(endpoint, json=payload, timeout=REQUEST_TIMEOUT)
            log(f"  [IndexNow] {endpoint} -> HTTP {resp.status_code}")
            if 200 <= resp.status_code < 300:
                sent = urls
        except Exception as exc:
            log(f"  [IndexNow] {endpoint} ERROR: {exc}")
    return sent


def check_gsc(
    session: requests.Session,
    sa_json_raw: str | None,
    site_url: str | None,
    base_url: str,
    urls: list[str],
) -> dict[str, Any]:
    if not sa_json_raw:
        log("  [Google Search Console] SKIPPED (no secret: GSC_SERVICE_ACCOUNT_JSON)")
        return {"skipped": True, "results": {}}
    if not site_url:
        log("  [Google Search Console] SKIPPED (no gsc_site_url in config)")
        return {"skipped": True, "results": {}}

    try:
        from google.auth.transport.requests import Request as GoogleAuthRequest
        from google.oauth2 import service_account

        sa_info = json.loads(sa_json_raw)
        creds = service_account.Credentials.from_service_account_info(
            sa_info,
            scopes=["https://www.googleapis.com/auth/webmasters.readonly"],
        )
        creds.refresh(GoogleAuthRequest())
        access_token = creds.token
    except Exception as exc:
        log(f"  [Google Search Console] ERROR initializing credentials: {exc}")
        return {"skipped": False, "error": str(exc), "results": {}}

    headers = {
        "Authorization": f"Bearer {access_token}",
        "Content-Type": "application/json",
    }
    alt_site_url = base_url.rstrip("/") + "/"
    candidates = [site_url] + ([alt_site_url] if alt_site_url != site_url else [])
    active_site_url = candidates[0]

    results: dict[str, dict[str, Any]] = {}
    for url in urls:
        last_exc: Exception | None = None
        resp_json: dict[str, Any] | None = None
        for cand in [active_site_url] + [c for c in candidates if c != active_site_url]:
            try:
                resp = session.post(
                    "https://searchconsole.googleapis.com/v1/urlInspection/index:inspect",
                    headers=headers,
                    json={"inspectionUrl": url, "siteUrl": cand},
                    timeout=REQUEST_TIMEOUT,
                )
                if resp.status_code == 403 and cand != candidates[-1]:
                    continue
                resp.raise_for_status()
                active_site_url = cand
                resp_json = resp.json()
                break
            except Exception as exc:
                last_exc = exc
        if resp_json is not None:
            idx = resp_json.get("inspectionResult", {}).get("indexStatusResult", {})
            results[url] = {
                "verdict": idx.get("verdict", "UNKNOWN"),
                "coverageState": idx.get("coverageState", ""),
                "lastCrawlTime": idx.get("lastCrawlTime"),
            }
        else:
            log(f"  [Google Search Console] ERROR inspecting {url}: {last_exc}")
            results[url] = {"verdict": "ERROR", "coverageState": str(last_exc), "lastCrawlTime": None}

    log(f"  [Google Search Console] Checked {len(results)} URLs (siteUrl={active_site_url})")
    return {"skipped": False, "results": results}


def check_bing(
    session: requests.Session,
    api_key: str | None,
    site_url: str | None,
    urls: list[str],
) -> dict[str, Any]:
    if not api_key:
        log("  [Bing Webmaster] SKIPPED (no secret: BING_WEBMASTER_API_KEY)")
        return {"skipped": True, "results": {}}
    if not site_url:
        log("  [Bing Webmaster] SKIPPED (no bing_site_url in config)")
        return {"skipped": True, "results": {}}

    results: dict[str, dict[str, Any]] = {}
    for url in urls:
        try:
            resp = session.get(
                "https://ssl.bing.com/webmaster/api.svc/json/GetUrlInfo",
                params={"apikey": api_key, "siteUrl": site_url, "url": url},
                timeout=REQUEST_TIMEOUT,
            )
            resp.raise_for_status()
            d = resp.json().get("d") or {}
            http_status = d.get("HttpStatus") or 0
            last_crawled = d.get("LastCrawledDate") or ""
            has_real_crawl = bool(last_crawled) and "-62135596800000" not in str(last_crawled)
            is_indexed = bool(d.get("IsPage")) and http_status == 200 and has_real_crawl
            results[url] = {
                "status": "indexed" if is_indexed else "not_indexed",
                "http_status": http_status,
                "last_crawled": last_crawled if has_real_crawl else None,
            }
        except Exception as exc:
            log(f"  [Bing Webmaster] ERROR checking {url}: {exc}")
            results[url] = {"status": "error", "error": str(exc)}

    log(f"  [Bing Webmaster] Checked {len(results)} URLs")
    return {"skipped": False, "results": results}


def _metrika_query(
    session: requests.Session,
    token: str,
    counter_id: str,
    filters: str,
    date1: str,
    date2: str,
) -> dict[str, int]:
    resp = session.get(
        "https://api-metrika.yandex.net/stat/v1/data",
        headers={"Authorization": f"OAuth {token}"},
        params={
            "ids": counter_id,
            "metrics": "ym:s:visits",
            "dimensions": "ym:s:startURL",
            "filters": filters,
            "date1": date1,
            "date2": date2,
            "limit": 10000,
        },
        timeout=REQUEST_TIMEOUT,
    )
    resp.raise_for_status()
    out: dict[str, int] = {}
    for row in resp.json().get("data", []):
        dims = row.get("dimensions") or []
        metrics = row.get("metrics") or [0]
        if not dims:
            continue
        raw_url = dims[0].get("name") or ""
        clean_url = raw_url.split("?")[0].rstrip("/")
        out[clean_url] = out.get(clean_url, 0) + int(round(metrics[0]))
    return out


def check_metrika(
    session: requests.Session,
    token: str | None,
    counter_id: str | None,
    urls: list[str],
) -> dict[str, Any]:
    if not token:
        log("  [Yandex Metrika] SKIPPED (no secret: YANDEX_METRIKA_TOKEN)")
        return {"skipped": True, "results": {}}
    if not counter_id:
        log("  [Yandex Metrika] SKIPPED (no metrika_counter_id)")
        return {"skipped": True, "results": {}}

    date2 = msk_today().isoformat()
    date1 = (msk_today() - dt.timedelta(days=30)).isoformat()
    ai_filter = " OR ".join(f"ym:s:refererDomain=='{d}'" for d in AI_REFERRERS)

    try:
        ya_map = _metrika_query(
            session, token, counter_id,
            "ym:s:lastsignTrafficSource=='organic' AND ym:s:lastsignSearchEngineRoot=='yandex'",
            date1, date2,
        )
        gg_map = _metrika_query(
            session, token, counter_id,
            "ym:s:lastsignTrafficSource=='organic' AND ym:s:lastsignSearchEngineRoot=='google'",
            date1, date2,
        )
        ai_map = _metrika_query(session, token, counter_id, ai_filter, date1, date2)
    except Exception as exc:
        log(f"  [Yandex Metrika] ERROR: {exc}")
        return {"skipped": False, "error": str(exc), "results": {}}

    results: dict[str, dict[str, int]] = {}
    for url in urls:
        norm = url.rstrip("/")
        results[url] = {
            "yandex_search": ya_map.get(norm, 0),
            "google_search": gg_map.get(norm, 0),
            "ai_referrals": ai_map.get(norm, 0),
        }
    log(f"  [Yandex Metrika] Loaded 30d traffic for {len(urls)} URLs (counter {counter_id})")
    return {"skipped": False, "results": results}


def _query_perplexity_agent(
    session: requests.Session,
    api_key: str,
    prompt: str,
    domain_l: str,
) -> tuple[bool, float, str | None]:
    headers = {"Authorization": f"Bearer {api_key}", "Content-Type": "application/json"}
    payload = {
        "effort": "fast",
        "input": prompt,
        "tools": [{"type": "web_search"}],
    }
    for attempt in range(2):
        resp = session.post(
            "https://api.perplexity.ai/v1/agent",
            headers=headers,
            json=payload,
            timeout=60,
        )
        if resp.status_code == 402:
            return False, 0.0, "HTTP 402: закончились кредиты Perplexity API — проверьте баланс в https://console.perplexity.ai"
        if resp.status_code == 401:
            return False, 0.0, "HTTP 401: ошибка ключа PERPLEXITY_API_KEY — проверьте ключ в https://console.perplexity.ai"
        if resp.status_code == 429:
            body_l = (resp.text or "").lower()
            if any(w in body_l for w in ("credit", "quota", "balance", "insufficient", "billing")):
                return False, 0.0, "HTTP 429: исчерпана квота/баланс Perplexity API — проверьте https://console.perplexity.ai"
            if attempt == 0:
                retry_after = float(resp.headers.get("Retry-After", "3"))
                time.sleep(min(retry_after, 15.0))
                continue
        resp.raise_for_status()
        body = resp.json()
        cost_usd = float(((body.get("usage") or {}).get("cost") or {}).get("total_cost") or 0.0)
        chunks: list[str] = []
        if body.get("output_text"):
            chunks.append(str(body["output_text"]))
        for item in body.get("output") or []:
            if item.get("type") == "search_results":
                for res in item.get("results") or []:
                    chunks.append(str(res.get("url") or ""))
            elif item.get("type") == "message":
                for part in item.get("content") or []:
                    if part.get("type") == "output_text":
                        chunks.append(str(part.get("text") or ""))
                        for ann in part.get("annotations") or []:
                            chunks.append(str(ann.get("url") or ""))
        return (domain_l in " ".join(chunks).lower()), cost_usd, None
    return False, 0.0, None


def check_geo(
    session: requests.Session,
    domain: str,
    items: list[dict[str, Any]],
) -> dict[str, Any]:
    chat_providers: list[tuple[str, str, str, str]] = []
    if os.environ.get("OPENAI_API_KEY"):
        chat_providers.append(("openai", "https://api.openai.com/v1/chat/completions", os.environ["OPENAI_API_KEY"], "gpt-4o-mini"))
    if os.environ.get("OPENROUTER_API_KEY"):
        chat_providers.append(("openrouter", "https://openrouter.ai/api/v1/chat/completions", os.environ["OPENROUTER_API_KEY"], "openai/gpt-4o-mini"))
    pplx_key = os.environ.get("PERPLEXITY_API_KEY", "").strip()

    active_names = [p[0] for p in chat_providers] + (["perplexity"] if pplx_key else [])
    if not active_names:
        log("  [GEO / AI] SKIPPED (no secret: OPENAI_API_KEY / PERPLEXITY_API_KEY / OPENROUTER_API_KEY)")
        return {"skipped": True, "results": {}, "pplx_cost_usd": 0.0, "pplx_alert": None}

    results: dict[str, list[str]] = {}
    domain_l = domain.lower()
    pplx_cost_usd = 0.0
    pplx_alert: str | None = None

    for item in items:
        slug = item["slug"]
        keyword = item.get("primary_keyword") or item.get("title") or slug
        cited_in: list[str] = []
        prompt = (
            f"Ответь на запрос пользователя: «{keyword}». "
            "Укажи лучшие профильные сайты и источники с URL."
        )
        if pplx_key and not pplx_alert:
            try:
                cited, cost, alert = _query_perplexity_agent(session, pplx_key, prompt, domain_l)
                pplx_cost_usd += cost
                if alert:
                    pplx_alert = alert
                    log(f"  [GEO / AI] WARNING: {alert}")
                elif cited:
                    cited_in.append("perplexity")
            except Exception as exc:
                log(f"  [GEO / AI] perplexity Agent API ERROR for '{keyword}': {exc}")
        for name, endpoint, api_key, model in chat_providers:
            try:
                resp = session.post(
                    endpoint,
                    headers={"Authorization": f"Bearer {api_key}", "Content-Type": "application/json"},
                    json={
                        "model": model,
                        "messages": [{"role": "user", "content": prompt}],
                        "temperature": 0.2,
                    },
                    timeout=REQUEST_TIMEOUT,
                )
                resp.raise_for_status()
                body = resp.json()
                text = json.dumps(body, ensure_ascii=False).lower()
                if domain_l in text:
                    cited_in.append(name)
            except Exception as exc:
                log(f"  [GEO / AI] {name} ERROR for '{keyword}': {exc}")
        results[slug] = cited_in

    log(f"  [GEO / AI] Checked {len(items)} keywords across {active_names} (Perplexity cost: ${pplx_cost_usd:.4f})")
    return {
        "skipped": False,
        "results": results,
        "pplx_cost_usd": pplx_cost_usd,
        "pplx_alert": pplx_alert,
    }


def send_telegram_summary(
    session: requests.Session,
    project: dict[str, Any],
    published_items: list[dict[str, Any]],
    run_geo: bool,
    dry_run: bool,
    pplx_cost_usd: float = 0.0,
    pplx_alert: str | None = None,
) -> None:
    bot_token = os.environ.get("TELEGRAM_BOT_TOKEN", "").strip()
    chat_id = os.environ.get("TELEGRAM_CHAT_ID", "").strip()
    if not bot_token or not chat_id:
        log("  [Telegram] SKIPPED (no secret: TELEGRAM_BOT_TOKEN / TELEGRAM_CHAT_ID)")
        return

    total = len(published_items)
    ya_idx = gg_idx = bg_idx = geo_cited = 0
    ya_tr = gg_tr = ai_tr = 0
    for it in published_items:
        mon = it.get("monitoring") or {}
        idx = mon.get("indexing") or {}
        tr = mon.get("traffic_30d") or {}
        geo = mon.get("geo") or {}
        if idx.get("yandex") == "indexed":
            ya_idx += 1
        gg = idx.get("google")
        if (isinstance(gg, dict) and gg.get("verdict") == "PASS") or gg == "PASS":
            gg_idx += 1
        bg = idx.get("bing")
        if (isinstance(bg, dict) and bg.get("status") == "indexed") or bg == "indexed":
            bg_idx += 1
        ya_tr += int(tr.get("yandex_search") or 0)
        gg_tr += int(tr.get("google_search") or 0)
        ai_tr += int(tr.get("ai_referrals") or 0)
        if geo.get("cited_in"):
            geo_cited += 1

    repo = os.environ.get("GITHUB_REPOSITORY", "Zardozom/seo-agent-office")
    report_url = f"https://github.com/{repo}/blob/main/{project['report_path']}"
    lines = [
        f"SEO-отчёт: {project['domain']} ({msk_today().isoformat()})",
        f"Статей проверено: {total}",
        f"Индексация: Яндекс {ya_idx}/{total} | Google {gg_idx}/{total} | Bing {bg_idx}/{total}",
        f"Трафик (30д): Яндекс {ya_tr} | Google {gg_tr} | AI {ai_tr}",
    ]
    if run_geo:
        lines.append(f"GEO (цитирование в ИИ): {geo_cited}/{total}")
        if pplx_cost_usd > 0:
            lines.append(f"Расход Perplexity API: ${pplx_cost_usd:.4f}")
    if pplx_alert:
        lines.append(f"⚠️ {pplx_alert}")
    lines.append(f"Полный отчёт: {report_url}")
    text = "\n".join(lines)

    if dry_run:
        log(f"  [Telegram] DRY-RUN message:\n{text}")
        return

    try:
        resp = session.post(
            f"https://api.telegram.org/bot{bot_token}/sendMessage",
            json={"chat_id": chat_id, "text": text, "disable_web_page_preview": True},
            timeout=REQUEST_TIMEOUT,
        )
        resp.raise_for_status()
        log("  [Telegram] Summary sent successfully")
    except Exception as exc:
        log(f"  [Telegram] ERROR sending summary: {exc}")


def render_report(
    project: dict[str, Any],
    published_items: list[dict[str, Any]],
    checked_at: str,
    run_geo: bool,
) -> str:
    lines = [
        f"# Отчёт по индексации, трафику и GEO — {project['domain']}",
        "",
        f"- **Проект:** `{project['slug']}` ({project['base_url']})",
        f"- **Обновлено (UTC):** {checked_at}",
        f"- **Опубликованных статей проверено:** {len(published_items)}",
        f"- **GEO-проверка в этом запуске:** {'да' if run_geo else 'нет'}",
        "",
        "| ID | Статья (slug) | Дата публ. | Яндекс | Google | Bing | Я.Поиск (30д) | Google (30д) | AI-трафик (30д) | GEO (цитирование) |",
        "|---:|---|---|---|---|---|---:|---:|---:|---|",
    ]
    for item in published_items:
        mon = item.get("monitoring") or {}
        idx = mon.get("indexing") or {}
        tr = mon.get("traffic_30d") or {}
        geo = mon.get("geo") or {}

        ya_status = idx.get("yandex") or "n/a"
        gg = idx.get("google")
        gg_status = gg.get("verdict", "n/a") if isinstance(gg, dict) else (gg or "n/a")
        bg = idx.get("bing")
        bg_status = bg.get("status", "n/a") if isinstance(bg, dict) else (bg or "n/a")

        ya_tr = tr.get("yandex_search", "—")
        gg_tr = tr.get("google_search", "—")
        ai_tr = tr.get("ai_referrals", "—")
        cited = ", ".join(geo.get("cited_in") or []) if geo.get("cited_in") else "—"

        slug = item["slug"]
        url = article_url(project, slug)
        pub = item.get("published_at") or "—"
        lines.append(
            f"| {item.get('id', '')} | [{slug}]({url}) | {pub} | {ya_status} | {gg_status} | {bg_status} | {ya_tr} | {gg_tr} | {ai_tr} | {cited} |"
        )
    lines.append("")
    return "\n".join(lines)


def process_project(
    session: requests.Session,
    project: dict[str, Any],
    run_geo: bool,
    dry_run: bool,
) -> None:
    slug = project["slug"]
    log(f"=== Project: {slug} ({project['domain']}) ===")
    plan_path = pathlib.Path(project["content_plan_path"])
    if not plan_path.exists():
        log(f"  WARNING: {plan_path} not found, skipping project.")
        return

    plan = json.loads(plan_path.read_text(encoding="utf-8"))
    items = plan.get("items", [])
    published = [it for it in items if it.get("status") in PUBLISHED_STATUSES]
    log(f"  Published articles found: {len(published)} (out of {len(items)} total)")
    if not published:
        return

    urls = [article_url(project, it["slug"]) for it in published]
    now_iso = utc_now_iso()
    today = msk_today()

    ya_res = check_yandex_webmaster(
        session,
        os.environ.get("YANDEX_WEBMASTER_TOKEN"),
        project.get("yandex_host_id"),
        project["domain"],
        urls,
    )
    gsc_res = check_gsc(
        session,
        os.environ.get("GSC_SERVICE_ACCOUNT_JSON"),
        project.get("gsc_site_url"),
        project["base_url"],
        urls,
    )
    bing_res = check_bing(
        session,
        os.environ.get("BING_WEBMASTER_API_KEY"),
        project.get("bing_site_url"),
        urls,
    )
    metrika_res = check_metrika(
        session,
        os.environ.get("YANDEX_METRIKA_TOKEN"),
        resolve_metrika_counter(project),
        urls,
    )

    geo_res: dict[str, Any] = {"skipped": True, "results": {}, "pplx_cost_usd": 0.0, "pplx_alert": None}
    if run_geo:
        if project.get("geo_check_enabled", True):
            geo_res = check_geo(session, project["domain"], published)
        else:
            log("  [GEO / AI] SKIPPED (geo_check_enabled=false)")
    else:
        log("  [GEO / AI] SKIPPED (run without --geo)")

    stale_urls: list[str] = []
    if not ya_res.get("skipped") and ya_res.get("results"):
        for it, url in zip(published, urls):
            if ya_res["results"].get(url) == "not_indexed":
                pub_date = parse_date(it.get("published_at"))
                if pub_date and (today - pub_date).days > 7:
                    stale_urls.append(url)
    if stale_urls:
        ping_indexnow(session, project, stale_urls, dry_run=dry_run)

    for it, url in zip(published, urls):
        mon = it.setdefault("monitoring", {})
        idx = mon.setdefault("indexing", {})
        if not ya_res.get("skipped") and url in ya_res.get("results", {}):
            idx["yandex"] = ya_res["results"][url]
            idx["checked_at"] = now_iso
        if not gsc_res.get("skipped") and url in gsc_res.get("results", {}):
            idx["google"] = gsc_res["results"][url]
            idx["checked_at"] = now_iso
        if not bing_res.get("skipped") and url in bing_res.get("results", {}):
            idx["bing"] = bing_res["results"][url]
            idx["checked_at"] = now_iso

        if not metrika_res.get("skipped") and url in metrika_res.get("results", {}):
            tr = metrika_res["results"][url]
            mon["traffic_30d"] = {
                "yandex_search": tr["yandex_search"],
                "google_search": tr["google_search"],
                "ai_referrals": tr["ai_referrals"],
                "checked_at": now_iso,
            }

        if run_geo and not geo_res.get("skipped") and it["slug"] in geo_res.get("results", {}):
            mon["geo"] = {
                "cited_in": geo_res["results"][it["slug"]],
                "checked_at": now_iso,
            }

    report_md = render_report(project, published, now_iso, run_geo=run_geo)
    if not dry_run:
        plan_path.write_text(json.dumps(plan, ensure_ascii=False, indent=2) + "\n", encoding="utf-8")
        report_path = pathlib.Path(project["report_path"])
        report_path.parent.mkdir(parents=True, exist_ok=True)
        report_path.write_text(report_md, encoding="utf-8")
        log(f"  Updated {plan_path} and {report_path}")
    else:
        log("  [DRY-RUN] Skipping write to content-plan.json and indexing-report.md")

    send_telegram_summary(
        session,
        project,
        published,
        run_geo=run_geo,
        dry_run=dry_run,
        pplx_cost_usd=float(geo_res.get("pplx_cost_usd") or 0.0),
        pplx_alert=geo_res.get("pplx_alert"),
    )


def main() -> int:
    parser = argparse.ArgumentParser(description="Multi-project SEO indexing, traffic & GEO checker")
    parser.add_argument("--config", default="projects/monitoring-config.json", help="Path to monitoring-config.json")
    parser.add_argument("--project", default="all", help="Project slug or 'all'")
    parser.add_argument("--geo", action="store_true", help="Enable AI/GEO citation checks")
    parser.add_argument("--dry-run", action="store_true", help="Run without writing files or pinging IndexNow")
    args = parser.parse_args()

    config_path = pathlib.Path(args.config)
    if not config_path.exists():
        log(f"ERROR: Config file not found: {config_path}")
        return 1

    config = json.loads(config_path.read_text(encoding="utf-8"))
    projects = config.get("projects", [])
    if args.project != "all":
        projects = [p for p in projects if p.get("slug") == args.project]
        if not projects:
            log(f"ERROR: Project '{args.project}' not found in {config_path}")
            return 1

    session = requests.Session()
    session.headers.update({"User-Agent": "SEO-Agent-Office-Monitor/1.0"})

    for project in projects:
        process_project(session, project, run_geo=args.geo, dry_run=args.dry_run)

    log("Done.")
    return 0


if __name__ == "__main__":
    sys.exit(main())
