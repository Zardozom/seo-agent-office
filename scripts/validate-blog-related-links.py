#!/usr/bin/env python3
"""Validate ym-related and blog links against published slug registry."""

from __future__ import annotations

import argparse
import json
import re
import sys
from pathlib import Path

ROOT = Path(__file__).resolve().parents[1]
REGISTRY = ROOT / "shared" / "blog-published-slugs.json"


def blog_child_pattern(hub: str) -> re.Pattern[str]:
    path = hub if hub.startswith("/") else f"/{hub}"
    path = path.rstrip("/")
    return re.compile(r"(?:https?://[^/\s]+)?%s/([a-z0-9-]+)/?" % re.escape(path), re.I)


def load_registry() -> tuple[str, set[str]]:
    data = json.loads(REGISTRY.read_text(encoding="utf-8"))
    hub = data.get("hub_path", "/blog/").rstrip("/") + "/"
    slugs = {s.strip() for s in data.get("slugs", []) if s.strip()}
    return hub, slugs


def find_blog_child_links(html: str, hub: str) -> list[str]:
    return blog_child_pattern(hub).findall(html)


def strip_json_ld(html: str) -> str:
    return re.sub(
        r'<script\s+type=["\']application/ld\+json["\'][^>]*>.*?</script>',
        "",
        html,
        flags=re.I | re.S,
    )


def main() -> int:
    parser = argparse.ArgumentParser(description="Validate blog related links in page HTML.")
    parser.add_argument("--slug", required=True, help="Current page slug (exclude self-links)")
    parser.add_argument("--file", required=True, help="Path to page-{slug}.php or HTML")
    args = parser.parse_args()

    if not REGISTRY.is_file():
        print(f"Registry not found: {REGISTRY}")
        return 1

    path = Path(args.file)
    if not path.is_file():
        print(f"File not found: {path}")
        return 1

    html = strip_json_ld(path.read_text(encoding="utf-8", errors="replace"))
    hub, published = load_registry()
    found = find_blog_child_links(html, hub)
    errors: list[str] = []

    for slug in found:
        if slug == args.slug:
            errors.append(f"Self-link to current slug: {hub}{slug}/")
        elif published and slug not in published:
            errors.append(f"Unpublished slug in related block: {hub}{slug}/")

    if errors:
        print("Blog related link validation FAILED:")
        for e in errors:
            print(f"  - {e}")
        print(f"Published slugs: {sorted(published)}")
        print(f"See: shared/blog-related-articles-spec.md")
        return 1

    print(f"OK: {len(found)} blog child link(s), all valid (hub: {hub})")
    return 0


if __name__ == "__main__":
    raise SystemExit(main())
