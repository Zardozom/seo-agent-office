#!/usr/bin/env python3
"""Submit a published URL for search indexing (IndexNow, sitemap ping, Yandex recrawl API)."""

from __future__ import annotations

import argparse
import json
import os
import re
import sys
import urllib.error
import urllib.request
from dataclasses import asdict, dataclass
from datetime import datetime, timezone
from pathlib import Path
from typing import Any
from urllib.parse import urlparse


ROOT = Path(__file__).resolve().parents[1]
LOCAL_CREDENTIALS = ROOT / "shared" / "hosting-credentials.local"
ENV_FILE = ROOT / ".env"
LEDGER = ROOT / "shared" / "indexing-ledger.md"


@dataclass
class StepResult:
    channel: str
    status: str  # ok | skipped | error
    detail: str


def parse_env_file(path: Path) -> dict[str, str]:
    if not path.exists():
        return {}
    values: dict[str, str] = {}
    for raw_line in path.read_text(encoding="utf-8").splitlines():
        line = raw_line.strip()
        if not line or line.startswith("#") or "=" not in line:
            continue
        key, value = line.split("=", 1)
        values[key.strip()] = value.strip().strip('"').strip("'")
    return values


def load_config() -> dict[str, str]:
    """Project .env + hosting-credentials.local only (no Cloud Secrets / os.environ)."""
    values = parse_env_file(ENV_FILE)
    values.update({k: v for k, v in parse_env_file(LOCAL_CREDENTIALS).items() if v})
    return values


def http_request(
    url: str,
    *,
    method: str = "GET",
    data: bytes | None = None,
    headers: dict[str, str] | None = None,
    timeout: int = 30,
) -> tuple[int, str]:
    req = urllib.request.Request(url, data=data, method=method, headers=headers or {})
    try:
        with urllib.request.urlopen(req, timeout=timeout) as resp:
            body = resp.read().decode("utf-8", errors="replace")
            return resp.status, body[:500]
    except urllib.error.HTTPError as exc:
        body = exc.read().decode("utf-8", errors="replace")
        return exc.code, body[:500]
    except Exception as exc:  # noqa: BLE001
        return 0, str(exc)[:500]


def submit_indexnow(url: str, config: dict[str, str]) -> StepResult:
    key = config.get("INDEXNOW_KEY", "").strip()
    key_location = config.get("INDEXNOW_KEY_LOCATION", "").strip()
    if not key or not key_location:
        return StepResult("indexnow", "skipped", "INDEXNOW_KEY or INDEXNOW_KEY_LOCATION not set")

    parsed = urlparse(url)
    host = parsed.netloc
    if not host:
        return StepResult("indexnow", "error", "invalid URL host")

    payload = json.dumps(
        {
            "host": host,
            "key": key,
            "keyLocation": key_location,
            "urlList": [url],
        }
    ).encode("utf-8")

    status, body = http_request(
        "https://api.indexnow.org/indexnow",
        method="POST",
        data=payload,
        headers={"Content-Type": "application/json; charset=utf-8"},
    )
    if status in (200, 202):
        return StepResult("indexnow", "ok", f"HTTP {status}")
    return StepResult("indexnow", "error", f"HTTP {status}: {body}")


def ping_sitemap(config: dict[str, str]) -> StepResult:
    sitemap = config.get("SITEMAP_URL", "").strip()
    if not sitemap:
        public = config.get("PUBLIC_SITE_URL", "").strip().rstrip("/")
        if public:
            sitemap = f"{public}/sitemap.xml"
    if not sitemap:
        return StepResult("sitemap_ping", "skipped", "SITEMAP_URL / PUBLIC_SITE_URL not set")

    status, body = http_request(sitemap, method="GET")
    if status == 200:
        return StepResult("sitemap_ping", "ok", sitemap)
    return StepResult("sitemap_ping", "error", f"{sitemap} HTTP {status}: {body}")


def yandex_recrawl(url: str, config: dict[str, str]) -> StepResult:
    token = config.get("YANDEX_WEBMASTER_OAUTH_TOKEN", "").strip()
    host_id = config.get("YANDEX_WEBMASTER_HOST_ID", "").strip()
    user_id = config.get("YANDEX_WEBMASTER_USER_ID", "").strip()

    if not token or not host_id:
        return StepResult(
            "yandex_recrawl",
            "skipped",
            "YANDEX_WEBMASTER_OAUTH_TOKEN or YANDEX_WEBMASTER_HOST_ID not set",
        )

    if not user_id:
        status, body = http_request(
            "https://api.webmaster.yandex.net/v4/user",
            headers={"Authorization": f"OAuth {token}"},
        )
        if status != 200:
            return StepResult("yandex_recrawl", "error", f"user lookup HTTP {status}: {body}")
        try:
            user_id = json.loads(body)["user_id"]
        except (json.JSONDecodeError, KeyError):
            return StepResult("yandex_recrawl", "error", "could not parse user_id")

    api_url = (
        f"https://api.webmaster.yandex.net/v4/user/{user_id}/hosts/{host_id}/recrawl/queue"
    )
    payload = json.dumps({"url": url}).encode("utf-8")
    status, body = http_request(
        api_url,
        method="POST",
        data=payload,
        headers={
            "Authorization": f"OAuth {token}",
            "Content-Type": "application/json",
        },
    )
    if status in (200, 201, 202):
        return StepResult("yandex_recrawl", "ok", f"queued HTTP {status}")
    return StepResult("yandex_recrawl", "error", f"HTTP {status}: {body}")


def manual_steps(url: str, config: dict[str, str], results: list[StepResult]) -> list[str]:
    steps: list[str] = []
    public = config.get("PUBLIC_SITE_URL", "").strip().rstrip("/")
    host = urlparse(url).netloc or urlparse(public).netloc if public else ""

    if any(r.channel == "yandex_recrawl" and r.status != "ok" for r in results):
        steps.append(
            f"Яндекс.Вебмастер → Переобход страниц → добавить URL: {url}"
        )
    steps.append(
        f"Google Search Console → Проверка URL → {url} → Запросить индексирование"
    )
    if any(r.channel == "sitemap_ping" and r.status != "ok" for r in results):
        sitemap = config.get("SITEMAP_URL", "").strip() or (f"{public}/sitemap.xml" if public else "")
        if sitemap:
            steps.append(f"Проверить/переотправить sitemap в Вебмастере и GSC: {sitemap}")
    if host:
        steps.append(f"Убедиться, что страница открывается без редирект-петель: {url}")
    return steps


def append_ledger(url: str, summary: str, results: list[StepResult]) -> None:
    LEDGER.parent.mkdir(parents=True, exist_ok=True)
    if not LEDGER.exists():
        LEDGER.write_text(
            "# Журнал запросов индексации (Nero Network Office Page)\n\n"
            "Формат: `дата | url | итог | indexnow | yandex_api | sitemap`\n\n",
            encoding="utf-8",
        )
    day = datetime.now(timezone.utc).strftime("%Y-%m-%d")
    flags = {r.channel: r.status for r in results}
    line = (
        f"{day} | {url} | {summary} | "
        f"indexnow:{flags.get('indexnow', 'n/a')} | "
        f"yandex:{flags.get('yandex_recrawl', 'n/a')} | "
        f"sitemap:{flags.get('sitemap_ping', 'n/a')}\n"
    )
    text = LEDGER.read_text(encoding="utf-8")
    pattern = re.compile(rf"^{re.escape(day)} \| {re.escape(url)} \|.*$", re.M)
    if pattern.search(text):
        text = pattern.sub(line.rstrip(), text)
    else:
        text = text.rstrip() + "\n" + line
    LEDGER.write_text(text if text.endswith("\n") else text + "\n", encoding="utf-8")


def main() -> int:
    parser = argparse.ArgumentParser(description="Submit URL for search indexing")
    parser.add_argument("--url", required=True, help="Published page URL")
    parser.add_argument("--no-ledger", action="store_true", help="Skip indexing-ledger update")
    args = parser.parse_args()

    url = args.url.strip()
    if not url.startswith("http"):
        print(json.dumps({"error": "url must start with http(s)"}, ensure_ascii=False))
        return 1

    config = load_config()
    results = [
        submit_indexnow(url, config),
        ping_sitemap(config),
        yandex_recrawl(url, config),
    ]
    manual = manual_steps(url, config, results)

    ok_count = sum(1 for r in results if r.status == "ok")
    if ok_count == len([r for r in results if r.status != "skipped"]):
        summary = "ok" if ok_count > 0 else "manual_only"
    elif ok_count > 0:
        summary = "partial"
    else:
        summary = "manual_only"

    out: dict[str, Any] = {
        "url": url,
        "summary": summary,
        "steps": [asdict(r) for r in results],
        "manual_steps": manual,
        "timestamp": datetime.now(timezone.utc).isoformat(),
    }

    if not args.no_ledger:
        append_ledger(url, summary, results)

    print(json.dumps(out, ensure_ascii=False, indent=2))
    return 0 if summary in ("ok", "partial", "manual_only") else 1


if __name__ == "__main__":
    sys.exit(main())
