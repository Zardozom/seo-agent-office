#!/usr/bin/env python3
"""Center-crop any preview to 1200×1200 square for hub card display."""

from __future__ import annotations

import argparse
from pathlib import Path

from PIL import Image

TARGET = 1200


def to_square_1200(path: Path, output: Path, *, anchor: str = "top-left") -> Path:
    im = Image.open(path).convert("RGB")
    w, h = im.size
    side = min(w, h)
    if anchor == "top-left":
        left, top = 0, 0
    elif anchor == "center":
        left, top = (w - side) // 2, (h - side) // 2
    else:
        raise ValueError(f"Unknown anchor: {anchor}")
    im = im.crop((left, top, left + side, top + side))
    im = im.resize((TARGET, TARGET), Image.Resampling.LANCZOS)
    output.parent.mkdir(parents=True, exist_ok=True)
    im.save(output, optimize=True)
    return output


def main() -> int:
    parser = argparse.ArgumentParser(description="Normalize blog preview to 1200×1200 square.")
    parser.add_argument("--input", required=True)
    parser.add_argument("--output", default="")
    parser.add_argument(
        "--anchor",
        default="top-left",
        choices=("top-left", "center"),
        help="Crop anchor (top-left keeps headline when AI returns landscape)",
    )
    args = parser.parse_args()

    src = Path(args.input)
    dst = Path(args.output) if args.output else src
    to_square_1200(src, dst, anchor=args.anchor)
    print(f"Square preview: {dst} ({TARGET}×{TARGET})")
    return 0


if __name__ == "__main__":
    raise SystemExit(main())
