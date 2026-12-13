#!/usr/bin/env python3
"""
Реестр контент-плана 60 статей блога.

Канонические файлы (коммитятся в Git):
  shared/content-plan-60.source.csv  — исходный план (slug, даты, ключи)
  shared/content-plan-60.json          — статусы + метаданные для автоматизации
  shared/published-pages.md          — журнал публикаций (Юра)
  shared/blog-published-slugs.json   — slug для related-ссылок

Использование (Cloud Agent / Директор в начале сессии):
  python3 scripts/content-plan.py sync
  python3 scripts/content-plan.py next --claim --json

После публикации (или в deploy.py):
  python3 scripts/content-plan.py mark-published --slug SLUG
"""

from __future__ import annotations

import argparse
import csv
import json
import re
import sys
from datetime import datetime, timezone
from pathlib import Path
from typing import Any

ROOT = Path(__file__).resolve().parents[1]
CSV_PATH = ROOT / "shared" / "content-plan-60.source.csv"
JSON_PATH = ROOT / "shared" / "content-plan-60.json"
PUBLISHED_PAGES = ROOT / "shared" / "published-pages.md"
SLUGS_JSON = ROOT / "shared" / "blog-published-slugs.json"

STATUSES = ("planned", "in_progress", "published", "skipped", "failed")
ORDER = {s: i for i, s in enumerate(STATUSES)}


def utc_now() -> str:
    return datetime.now(timezone.utc).strftime("%Y-%m-%dT%H:%M:%SZ")


def load_json() -> dict[str, Any]:
    if not JSON_PATH.is_file():
        return {}
    return json.loads(JSON_PATH.read_text(encoding="utf-8"))


def save_json(data: dict[str, Any]) -> None:
    data["updated"] = utc_now()
    JSON_PATH.write_text(json.dumps(data, ensure_ascii=False, indent=2) + "\n", encoding="utf-8")


def read_csv_rows(path: Path) -> list[dict[str, str]]:
    with path.open(encoding="utf-8", newline="") as f:
        return list(csv.DictReader(f))


def parse_published_pages() -> dict[str, dict[str, str]]:
    """slug -> {date, title, wp_id, url, status_line}"""
    out: dict[str, dict[str, str]] = {}
    if not PUBLISHED_PAGES.is_file():
        return out
    for line in PUBLISHED_PAGES.read_text(encoding="utf-8").splitlines():
        if not line.startswith("|") or line.startswith("| :") or "---" in line:
            continue
        parts = [p.strip() for p in line.split("|")]
        if len(parts) < 8:
            continue
        date, slug_raw, title, wp_id, url_cell, status = parts[1:7]
        slug = slug_raw.strip("`").strip()
        if not slug or slug == "SLUG":
            continue
        url = url_cell
        m = re.search(r"\]\((https?://[^)]+)\)", url_cell)
        if m:
            url = m.group(1)
        out[slug] = {
            "date": date,
            "title": title,
            "wp_page_id": wp_id if wp_id.isdigit() else "",
            "url": url,
            "status_line": status,
        }
    return out


def load_published_slugs() -> set[str]:
    if not SLUGS_JSON.is_file():
        return set()
    data = json.loads(SLUGS_JSON.read_text(encoding="utf-8"))
    return {s.strip() for s in data.get("slugs", []) if s.strip()}


def merge_status(existing: dict[str, Any] | None, slug: str, published: dict[str, str], slugs_set: set[str]) -> str:
    if existing and existing.get("status") == "skipped":
        return "skipped"
    if existing and existing.get("status") == "failed":
        return "failed"
    if slug in slugs_set or slug in published:
        return "published"
    if existing and existing.get("status") == "in_progress":
        return "in_progress"
    return "planned"


def import_from_csv(csv_path: Path | None = None) -> dict[str, Any]:
    path = csv_path or CSV_PATH
    if not path.is_file():
        print(f"CSV not found: {path}", file=sys.stderr)
        sys.exit(1)

    old = load_json()
    old_by_slug = {a["slug"]: a for a in old.get("articles", []) if a.get("slug")}
    published = parse_published_pages()
    slugs_set = load_published_slugs()

    articles: list[dict[str, Any]] = []
    for i, row in enumerate(read_csv_rows(path), start=1):
        slug = row["slug"].strip()
        prev = old_by_slug.get(slug)
        status = merge_status(prev, slug, published, slugs_set)
        pub = published.get(slug, {})
        articles.append(
            {
                "order": i,
                "day": int(row.get("day") or 0),
                "date": row.get("date", "").strip(),
                "slot": int(row.get("slot") or 0),
                "slug": slug,
                "title": row.get("title", "").strip(),
                "h1": row.get("h1", "").strip(),
                "keyword": row.get("keyword", "").strip(),
                "category": row.get("category", "").strip(),
                "format": row.get("format", "").strip(),
                "priority": row.get("priority", "").strip(),
                "wordstat_freq": row.get("wordstat_freq", "").strip(),
                "wordstat_verdict": row.get("wordstat_verdict", "").strip(),
                "url": row.get("url", "").strip(),
                "hub_link": row.get("hub_link", "").strip(),
                "cta": row.get("cta", "").strip(),
                "blocks": row.get("blocks", "").strip(),
                "status": status,
                "published_at": (prev or {}).get("published_at") or (pub.get("date") if status == "published" else None),
                "wp_page_id": pub.get("wp_page_id") or (prev or {}).get("wp_page_id"),
                "in_progress_at": (prev or {}).get("in_progress_at"),
                "notes": (prev or {}).get("notes", ""),
            }
        )

    data = {
        "version": 1,
        "source_csv": str(path.relative_to(ROOT)) if str(path).startswith(str(ROOT)) else str(path),
        "hub_path": "/blog/",
        "hub_page_id": None,
        "schedule": "2 articles per day, 2026-07-01 .. 2026-07-30",
        "total": len(articles),
        "articles": articles,
    }
    recompute_stats(data)
    save_json(data)
    return data


def recompute_stats(data: dict[str, Any]) -> None:
    counts: dict[str, int] = {s: 0 for s in STATUSES}
    for a in data.get("articles", []):
        st = a.get("status", "planned")
        counts[st] = counts.get(st, 0) + 1
    data["stats"] = counts
    data["total"] = len(data.get("articles", []))


def cmd_sync() -> int:
    data = load_json()
    if not data.get("articles"):
        data = import_from_csv()
        print("Initialized registry from CSV.")
    else:
        published = parse_published_pages()
        slugs_set = load_published_slugs()
        for a in data["articles"]:
            slug = a["slug"]
            if a.get("status") in ("skipped", "failed"):
                continue
            if slug in slugs_set or slug in published:
                a["status"] = "published"
                pub = published.get(slug, {})
                if pub.get("date"):
                    a["published_at"] = pub["date"]
                if pub.get("wp_page_id"):
                    a["wp_page_id"] = pub["wp_page_id"]
            elif a.get("status") == "published" and slug not in slugs_set and slug not in published:
                # slug removed from registry — back to planned unless in_progress
                a["status"] = "in_progress" if a.get("in_progress_at") else "planned"
        recompute_stats(data)
        save_json(data)
    print_stats(data)
    return 0


def print_stats(data: dict[str, Any]) -> None:
    st = data.get("stats", {})
    total = data.get("total", 0)
    print(f"Content plan: {total} articles")
    for s in STATUSES:
        print(f"  {s}: {st.get(s, 0)}")
    nxt = pick_next(data, claim=False)
    if nxt:
        print(f"Next planned: #{nxt['order']} {nxt['slug']} ({nxt['date']}) — {nxt['h1'][:60]}")
    else:
        print("Next planned: (none — all done or in progress)")


def pick_next(data: dict[str, Any], claim: bool = False) -> dict[str, Any] | None:
    in_progress = [a for a in data.get("articles", []) if a.get("status") == "in_progress"]
    if in_progress:
        # resume single in-flight article
        candidate = sorted(in_progress, key=lambda x: x.get("in_progress_at") or "")[0]
        if claim and not candidate.get("in_progress_at"):
            candidate["in_progress_at"] = utc_now()
            save_json(data)
        return candidate

    planned = [a for a in data.get("articles", []) if a.get("status") == "planned"]
    if not planned:
        return None
    candidate = sorted(planned, key=lambda x: (x.get("date", ""), x.get("slot", 0), x.get("order", 0)))[0]
    if claim:
        candidate["status"] = "in_progress"
        candidate["in_progress_at"] = utc_now()
        save_json(data)
    return candidate


def cmd_list(args: argparse.Namespace) -> int:
    data = load_json()
    if not data.get("articles"):
        print("Registry empty. Run: python3 scripts/content-plan.py init", file=sys.stderr)
        return 1
    filt = args.status
    rows = data["articles"]
    if filt:
        rows = [a for a in rows if a.get("status") == filt]
    for a in rows:
        print(
            f"{a['order']:>3}  {a['status']:<12}  {a['date']}  {a['slug']:<45}  {a['h1'][:50]}"
        )
    print(f"\n{len(rows)} row(s)")
    return 0


def cmd_next(args: argparse.Namespace) -> int:
    data = load_json()
    if not data.get("articles"):
        print("Registry empty. Run: python3 scripts/content-plan.py init", file=sys.stderr)
        return 1
    nxt = pick_next(data, claim=args.claim)
    if not nxt:
        print("No article to write (all published/skipped or stuck in failed).", file=sys.stderr)
        return 2
    if args.json:
        print(json.dumps(nxt, ensure_ascii=False, indent=2))
    else:
        print_brief(nxt, data)
    return 0


def print_brief(article: dict[str, Any], data: dict[str, Any]) -> None:
    print("=== СЛЕДУЮЩАЯ СТАТЬЯ (КОНТЕНТ-ПЛАН) ===")
    print(f"order: {article['order']} / {data.get('total')}")
    print(f"status: {article['status']}")
    print(f"slug: {article['slug']}")
    print(f"url: {article['url']}")
    print(f"title (WP): {article['title']}")
    print(f"H1: {article['h1']}")
    print(f"keyword: {article['keyword']}")
    print(f"category: {article['category']}  format: {article['format']}  priority: {article['priority']}")
    print(f"planned_date: {article['date']} (day {article['day']}, slot {article['slot']})")
    print(f"blocks: {article['blocks']}")
    print(f"hub: {article['hub_link']}")
    print(f"cta: {article['cta']}")
    print()
    print("ПАЙПЛАЙН: прочитай shared/content-plan-registry.md → тема из плана (не Кирилл/news-of-day, если не запрошено).")
    print(f"Шаблон после публикации: wordpress-theme/page-{article['slug']}.php")


def find_article(data: dict[str, Any], slug: str | None, order: int | None) -> dict[str, Any] | None:
    for a in data.get("articles", []):
        if slug and a.get("slug") == slug:
            return a
        if order is not None and a.get("order") == order:
            return a
    return None


def cmd_mark(args: argparse.Namespace) -> int:
    data = load_json()
    a = find_article(data, args.slug, args.order)
    if not a:
        print("Article not found.", file=sys.stderr)
        return 1
    if args.status not in STATUSES:
        print(f"Invalid status. Use: {', '.join(STATUSES)}", file=sys.stderr)
        return 1
    a["status"] = args.status
    if args.status == "in_progress":
        a["in_progress_at"] = utc_now()
    if args.status == "published":
        a["published_at"] = args.published_at or datetime.now(timezone.utc).strftime("%Y-%m-%d")
    if args.notes:
        a["notes"] = args.notes
    recompute_stats(data)
    save_json(data)
    print(f"Marked {a['slug']} as {args.status}")
    return 0


def cmd_mark_published(args: argparse.Namespace) -> int:
    data = load_json()
    if not data.get("articles"):
        import_from_csv()
        data = load_json()
    a = find_article(data, args.slug, None)
    if not a:
        print(f"Slug {args.slug!r} not in content plan.", file=sys.stderr)
        return 1
    published = parse_published_pages()
    pub = published.get(args.slug, {})
    a["status"] = "published"
    a["published_at"] = pub.get("date") or datetime.now(timezone.utc).strftime("%Y-%m-%d")
    if pub.get("wp_page_id"):
        a["wp_page_id"] = pub["wp_page_id"]
    if args.wp_page_id:
        a["wp_page_id"] = str(args.wp_page_id)
    recompute_stats(data)
    save_json(data)
    print(f"Synced published: {args.slug}")
    return 0


def cmd_get(args: argparse.Namespace) -> int:
    data = load_json()
    a = find_article(data, args.slug, args.order)
    if not a:
        return 1
    if args.json:
        print(json.dumps(a, ensure_ascii=False, indent=2))
    else:
        print_brief(a, data)
    return 0


def main() -> int:
    parser = argparse.ArgumentParser(description="Пример 60-article content plan registry")
    sub = parser.add_subparsers(dest="command", required=True)

    p_init = sub.add_parser("init", help="Build shared/content-plan-60.json from CSV")
    p_init.add_argument("--csv", type=Path, default=None, help="Override CSV path")

    sub.add_parser("sync", help="Sync published status from slugs registry + published-pages.md")

    p_list = sub.add_parser("list", help="List articles")
    p_list.add_argument("--status", choices=STATUSES, default=None)

    p_next = sub.add_parser("next", help="Next article to write (by schedule)")
    p_next.add_argument("--claim", action="store_true", help="Mark as in_progress")
    p_next.add_argument("--json", action="store_true")

    p_get = sub.add_parser("get", help="Show one article")
    p_get.add_argument("--slug", default=None)
    p_get.add_argument("--order", type=int, default=None)
    p_get.add_argument("--json", action="store_true")

    p_mark = sub.add_parser("mark", help="Set status manually")
    p_mark.add_argument("--slug", required=True)
    p_mark.add_argument("--order", type=int, default=None)
    p_mark.add_argument("--status", required=True, choices=STATUSES)
    p_mark.add_argument("--notes", default="")
    p_mark.add_argument("--published-at", dest="published_at", default=None)

    p_pub = sub.add_parser("mark-published", help="Mark slug published (after Yura)")
    p_pub.add_argument("--slug", required=True)
    p_pub.add_argument("--wp-page-id", default=None)

    args = parser.parse_args()

    if args.command == "init":
        import_from_csv(args.csv)
        data = load_json()
        print_stats(data)
        return 0
    if args.command == "sync":
        return cmd_sync()
    if args.command == "list":
        return cmd_list(args)
    if args.command == "next":
        return cmd_next(args)
    if args.command == "get":
        return cmd_get(args)
    if args.command == "mark":
        return cmd_mark(args)
    if args.command == "mark-published":
        return cmd_mark_published(args)
    return 0


if __name__ == "__main__":
    sys.exit(main())
