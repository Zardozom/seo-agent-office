#!/usr/bin/env python3
"""Pre-publish gate: blog page matches shared/longread-visual-spec.md."""

from __future__ import annotations

import argparse
import re
import subprocess
import sys
from pathlib import Path

ROOT = Path(__file__).resolve().parents[1]
SPEC = ROOT / "shared" / "longread-visual-spec.md"
REFERENCE = ROOT / "examples/reference-longread/page.php"


def site_primary() -> str:
    env = ROOT / ".env"
    if env.is_file():
        for line in env.read_text(encoding="utf-8").splitlines():
            if line.startswith("SITE_PRIMARY_COLOR="):
                value = line.split("=", 1)[1].strip().strip('"').strip("'")
                if value:
                    return value
    return "#fa1825"


def structure_checks(html: str, slug: str) -> list[str]:
    errors: list[str] = []
    # Without opening <?php WP prints get_header() as plain text — no <title>/header.
    if not html.lstrip("\ufeff").lstrip().startswith("<?php"):
        errors.append("Missing opening <?php — template will render as raw text (no get_header)")
    if "Template Name:" not in html[:400]:
        errors.append("Missing Template Name header in first ~400 chars")
    if re.search(r"(?m)^get_header\(\);\s*\?>", html) and not re.search(
        r"(?m)^<\?php[\s\S]{0,200}?get_header\(\);\s*\?>", html
    ):
        errors.append("get_header() appears outside PHP open tag")
    if "main id=\"primary\"" not in html and "main id='primary'" not in html:
        errors.append("Missing <main id=\"primary\"> (spec § accessibility)")
    if f"{slug}-page" not in html:
        errors.append(f"Missing body class {slug}-page on <main>")
    primary = site_primary()
    if "--ym-primary" not in html or primary.lower() not in html.lower():
        errors.append(f"Missing --ym-primary or {primary} in page styles (spec §2)")
    if ".ym-container" not in html:
        errors.append("Missing .ym-container (spec §1.1)")
    if "get_header()" not in html or "get_footer()" not in html:
        errors.append("Missing WordPress get_header()/get_footer() shell")
    if re.search(r"id=\"factory\"|#factory", html) is None and "ym-hero-section" not in html:
        errors.append("Missing hero section marker (#factory or .ym-hero-section)")
    return errors


def main() -> int:
    parser = argparse.ArgumentParser(
        description="Validate page template against the longread visual spec."
    )
    parser.add_argument("--slug", required=True)
    parser.add_argument("--file", required=True, help="Path to page-{slug}.php")
    args = parser.parse_args()

    path = Path(args.file)
    if not path.is_file():
        print(f"Not found: {path}")
        return 1

    if not SPEC.is_file():
        print(f"Spec not found: {SPEC}")
        return 1

    html = path.read_text(encoding="utf-8", errors="replace")
    errors = structure_checks(html, args.slug)

    print(f"Spec: {SPEC.relative_to(ROOT)}")
    if REFERENCE.is_file():
        print(f"Reference: {REFERENCE.name}")

    color = subprocess.run(
        [sys.executable, str(ROOT / "scripts" / "validate-longread-colors.py"), str(path)],
        cwd=str(ROOT),
    )
    related = subprocess.run(
        [
            sys.executable,
            str(ROOT / "scripts" / "validate-blog-related-links.py"),
            "--slug",
            args.slug,
            "--file",
            str(path),
        ],
        cwd=str(ROOT),
    )

    if errors:
        print("Blog structure validation FAILED:")
        for e in errors:
            print(f"  - {e}")

    if color.returncode != 0 or related.returncode != 0 or errors:
        print("\nFix colors/layout per shared/longread-visual-spec.md before Yura.")
        return 1

    print("OK: blog page passes visual spec gate (structure + colors + related links)")
    return 0


if __name__ == "__main__":
    raise SystemExit(main())
