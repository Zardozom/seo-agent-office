#!/usr/bin/env python3
"""Fail if a page uses accent colors outside the site profile.

See shared/longread-visual-spec.md §2 — red #fa1825 + slate neutrals for
page markup, hero canvas, Boris canvas.

Exception: Boris SVG viz (<svg class="yd-boris-viz-svg">) may use any colors;
that markup is stripped before scan.
"""

from __future__ import annotations

import argparse
import re
import sys
from pathlib import Path

ROOT = Path(__file__).resolve().parents[1]

# Forbidden hex (Tailwind / random UI greens, blues, pinks)
FORBIDDEN_HEX = [
    ("#3b82f6", "blue #3b82f6"),
    ("#1e44f2", "electric blue #1e44f2"),
    ("#0077ff", "VK/platform blue #0077ff"),
    ("#10b981", "green #10b981"),
    ("#22c55e", "green #22c55e"),
    ("#16a34a", "green #16a34a"),
    ("#14b8a6", "teal #14b8a6"),
    ("#0f766e", "teal #0f766e"),
    ("#ecfdf5", "mint bg #ecfdf5"),
    ("#ecfeff", "cyan bg #ecfeff"),
    ("#ccfbf1", "mint border #ccfbf1"),
    ("#eff6ff", "blue bg #eff6ff"),
    ("#ec4899", "pink #ec4899"),
    ("#8b5cf6", "violet #8b5cf6"),
    ("#fc3f1d", "Yandex orange #fc3f1d — use #fa1825 for brand"),
]

FORBIDDEN_RGBA = [
    (r"59,\s*130,\s*246", "blue rgba(59, 130, 246)"),
    (r"16,\s*185,\s*129", "green rgba(16, 185, 129)"),
    (r"34,\s*197,\s*94", "green rgba(34, 197, 94)"),
    (r"236,\s*72,\s*153", "pink rgba(236, 72, 153)"),
    (r"30,\s*68,\s*242", "electric blue rgba"),
]

ALLOWED = {
    "#fa1825",
    "#0f172a",
    "#334155",
    "#475569",
    "#64748b",
    "#f8fafc",
    "#ffffff",
    "#e2e8f0",
    "#cbd5e1",
    "#f1f5f9",
    "#fef08a",
    "#fecaca",
    "#eab308",
}

# Boris SVG animation — free palette (animator-boris SKILL)
_BORIS_SVG_PATTERNS = (
    r'<svg[^>]*class="[^"]*\byd-boris-viz-svg\b[^"]*"[^>]*>[\s\S]*?</svg>',
    r'<svg[^>]*class="[^"]*\bboris-svg-palette-free\b[^"]*"[^>]*>[\s\S]*?</svg>',
)


def strip_boris_svg_free_palette(text: str) -> str:
    text = re.sub(r"<script\b[^>]*>[\s\S]*?</script>", "", text, flags=re.I)
    for pattern in _BORIS_SVG_PATTERNS:
        text = re.sub(
            pattern,
            "<!-- boris-svg-palette-free -->",
            text,
            flags=re.I,
        )
    return text


def site_primary() -> str:
    env = ROOT / ".env"
    if env.is_file():
        for line in env.read_text(encoding="utf-8").splitlines():
            if line.startswith("SITE_PRIMARY_COLOR="):
                value = line.split("=", 1)[1].strip().strip('"').strip("'")
                if value:
                    return value.lower()
    return "#fa1825"


def main() -> int:
    parser = argparse.ArgumentParser(description="Validate the longread accent color in a page template.")
    primary = site_primary()
    forbidden_hex = [item for item in FORBIDDEN_HEX if item[0].lower() != primary]
    allowed = set(ALLOWED)
    allowed.add(primary)
    parser.add_argument("file", help="Path to page-{slug}.php")
    args = parser.parse_args()

    path = Path(args.file)
    if not path.is_file():
        print(f"Not found: {path}")
        return 1

    text = strip_boris_svg_free_palette(path.read_text(encoding="utf-8", errors="replace"))
    errors: list[str] = []

    if primary not in text.lower():
        errors.append(f"Missing accent {primary} (SITE_PRIMARY_COLOR)")

    for hex_code, label in forbidden_hex:
        for m in re.finditer(re.escape(hex_code), text, re.I):
            line_no = text[: m.start()].count("\n") + 1
            errors.append(f"Line {line_no}: {label}")

    for pattern, label in FORBIDDEN_RGBA:
        for m in re.finditer(pattern, text, re.I):
            line_no = text[: m.start()].count("\n") + 1
            errors.append(f"Line {line_no}: {label}")

    if errors:
        print("Off-brand colors found (use shared/longread-visual-spec.md §2):")
        for e in sorted(set(errors))[:40]:
            print(f"  - {e}")
        if len(errors) > 40:
            print(f"  ... and {len(set(errors)) - 40} more")
        print(f"Allowed accents: {', '.join(sorted(allowed))}")
        print("Note: colors inside <svg class=\"yd-boris-viz-svg\"> are exempt (Boris SVG only).")
        return 1

    print("OK: no forbidden colors in page (hero/Boris canvas + static markup; Boris SVG exempt)")
    return 0


if __name__ == "__main__":
    raise SystemExit(main())
