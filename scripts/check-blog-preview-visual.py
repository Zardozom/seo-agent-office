#!/usr/bin/env python3
"""Heuristic QA for blog preview PNG: aspect ratio and bottom whitespace."""

from __future__ import annotations

import argparse
import sys
from pathlib import Path

from PIL import Image

ROOT = Path(__file__).resolve().parents[1]

MIN_HEADLINE_BAND_PX = 260


def _light_ratio(region) -> float:
    pixels = list(region.convert("RGB").getdata())
    if not pixels:
        return 0.0
    light = sum(1 for r, g, b in pixels if r > 235 and g > 235 and b > 235)
    return light / len(pixels)


def _headline_band_height(im: Image.Image) -> int:
    """Height of dark/red headline pixels in top-left (hub card readability)."""
    w, h = im.size
    region = im.crop((0, 0, int(w * 0.58), int(h * 0.48)))
    pixels = list(region.convert("RGB").getdata())
    rw, rh = region.size

    def row_has_headline(y: int) -> bool:
        row = pixels[y * rw : (y + 1) * rw]
        for r, g, b in row:
            navy = r < 95 and g < 95 and b < 115
            brand_red = r > 200 and g < 90 and b < 90
            if navy or brand_red:
                return True
        return False

    ys = [y for y in range(rh) if row_has_headline(y)]
    if not ys:
        return 0
    return ys[-1] - ys[0] + 1


def analyze_preview(
    path: Path,
    *,
    bottom_fraction: float = 0.22,
    min_headline_band_px: int = MIN_HEADLINE_BAND_PX,
) -> dict:
    im = Image.open(path).convert("RGB")
    w, h = im.size
    aspect = w / h if h else 0
    bottom_h = max(1, int(h * bottom_fraction))
    bottom = im.crop((0, h - bottom_h, w, h))
    bottom_light = _light_ratio(bottom)
    headline_band = _headline_band_height(im)

    issues: list[str] = []
    if abs(aspect - 1.0) > 0.08:
        issues.append(
            f"Aspect ratio {aspect:.2f} (expected ~1:1 for hub card 300×300; use square canvas)"
        )
    if bottom_light > 0.72:
        issues.append(
            f"Large empty/light bottom margin ({bottom_light:.0%} of bottom {bottom_fraction:.0%} band is near-white)"
        )
    if headline_band < min_headline_band_px:
        issues.append(
            f"Headline too small for hub card ({headline_band}px band; need ≥{min_headline_band_px}px — "
            "regenerate with shared/blog-preview-master-prompt.md, TYPOGRAPHY block)"
        )

    return {
        "path": str(path),
        "size": (w, h),
        "aspect": round(aspect, 3),
        "bottom_light_ratio": round(bottom_light, 3),
        "headline_band_px": headline_band,
        "ok": not issues,
        "issues": issues,
    }


def main() -> int:
    parser = argparse.ArgumentParser(description="Check blog preview image for hub display issues.")
    parser.add_argument("image", help="Path to preview PNG")
    parser.add_argument(
        "--max-bottom-light",
        type=float,
        default=0.72,
        help="Fail if bottom band is more than this fraction near-white",
    )
    args = parser.parse_args()

    path = Path(args.image)
    if not path.is_file():
        print(f"Not found: {path}")
        return 1

    result = analyze_preview(path)
    if result["bottom_light_ratio"] > args.max_bottom_light and result["issues"]:
        pass  # already in issues

    print(f"Preview: {result['size'][0]}×{result['size'][1]}, aspect={result['aspect']}")
    print(f"Bottom light ratio: {result['bottom_light_ratio']:.0%}")
    print(f"Headline band height: {result['headline_band_px']}px (min {MIN_HEADLINE_BAND_PX}px)")

    if result["ok"]:
        print("Status: OK")
        return 0

    print("Status: NEEDS REGENERATION")
    for issue in result["issues"]:
        print(f"  - {issue}")
    return 2


if __name__ == "__main__":
    raise SystemExit(main())
