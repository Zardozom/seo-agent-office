#!/usr/bin/env python3
"""Overlay Пример site logo on blog preview images (corner badge)."""

from __future__ import annotations

import argparse
from pathlib import Path

from PIL import Image, ImageDraw

ROOT = Path(__file__).resolve().parents[1]
DEFAULT_LOGO = ROOT / "shared" / "brand" / "logo.png"


def _corner_position(
    canvas_w: int,
    canvas_h: int,
    badge_w: int,
    badge_h: int,
    corner: str,
    margin: int,
) -> tuple[int, int]:
    if corner == "bottom-right":
        return canvas_w - badge_w - margin, canvas_h - badge_h - margin
    if corner == "bottom-left":
        return margin, canvas_h - badge_h - margin
    if corner == "top-right":
        return canvas_w - badge_w - margin, margin
    if corner == "top-left":
        return margin, margin
    raise ValueError(f"Unknown corner: {corner}")


def _clear_corner_patch(
    canvas: Image.Image,
    x: int,
    y: int,
    w: int,
    h: int,
    *,
    fill: tuple[int, int, int, int] = (255, 255, 255, 235),
    radius: int = 12,
) -> None:
    """Cover previous text badge (e.g. «МК») before placing the real logo."""
    layer = Image.new("RGBA", canvas.size, (0, 0, 0, 0))
    draw = ImageDraw.Draw(layer)
    draw.rounded_rectangle((x, y, x + w, y + h), radius=radius, fill=fill)
    canvas.alpha_composite(layer)


def apply_site_logo(
    base_path: Path,
    output_path: Path,
    logo_path: Path = DEFAULT_LOGO,
    *,
    corner: str = "bottom-right",
    logo_width_ratio: float = 0.09,
    margin_ratio: float = 0.03,
    pad: int = 8,
    clear_corner: bool = False,
    white_pad: bool = False,
) -> Path:
    if not logo_path.is_file():
        raise FileNotFoundError(f"Logo not found: {logo_path}")
    if not base_path.is_file():
        raise FileNotFoundError(f"Base image not found: {base_path}")

    base = Image.open(base_path).convert("RGBA")
    logo = Image.open(logo_path).convert("RGBA")

    target_logo_w = max(48, int(base.width * logo_width_ratio))
    scale = target_logo_w / logo.width
    target_logo_h = max(1, int(logo.height * scale))
    logo = logo.resize((target_logo_w, target_logo_h), Image.Resampling.LANCZOS)

    margin = max(8, int(min(base.width, base.height) * margin_ratio))
    badge_w = target_logo_w + pad * 2
    badge_h = target_logo_h + pad * 2
    x, y = _corner_position(base.width, base.height, badge_w, badge_h, corner, margin)

    if clear_corner:
        _clear_corner_patch(base, x, y, badge_w, badge_h)

    if white_pad:
        pad_layer = Image.new("RGBA", base.size, (0, 0, 0, 0))
        pad_draw = ImageDraw.Draw(pad_layer)
        pad_draw.rounded_rectangle(
            (x, y, x + badge_w, y + badge_h),
            radius=12,
            fill=(255, 255, 255, 230),
        )
        base.alpha_composite(pad_layer)
        paste_x, paste_y = x + pad, y + pad
    else:
        paste_x = x + (badge_w - target_logo_w) // 2
        paste_y = y + (badge_h - target_logo_h) // 2

    base.paste(logo, (paste_x, paste_y), logo)

    output_path.parent.mkdir(parents=True, exist_ok=True)
    if output_path.suffix.lower() in {".jpg", ".jpeg"}:
        base.convert("RGB").save(output_path, quality=92, optimize=True)
    else:
        base.save(output_path, optimize=True)
    return output_path


def main() -> int:
    parser = argparse.ArgumentParser(
        description="Apply example.com logo (logo.png) to a blog preview image."
    )
    parser.add_argument("--input", required=True, help="Source image (hero art, AI preview, etc.)")
    parser.add_argument(
        "--output",
        default="",
        help="Output path (default: overwrite --input)",
    )
    parser.add_argument("--logo", default=str(DEFAULT_LOGO), help="Path to logo PNG")
    parser.add_argument(
        "--corner",
        default="bottom-right",
        choices=("bottom-right", "bottom-left", "top-right", "top-left"),
    )
    parser.add_argument(
        "--clear-corner",
        action="store_true",
        help="Paint over corner before logo (only for images with old text badge)",
    )
    parser.add_argument(
        "--white-pad",
        action="store_true",
        help="White rounded rectangle behind logo (default: logo only on empty corner)",
    )
    args = parser.parse_args()

    base_path = Path(args.input)
    output_path = Path(args.output) if args.output else base_path

    apply_site_logo(
        base_path,
        output_path,
        Path(args.logo),
        corner=args.corner,
        clear_corner=args.clear_corner,
        white_pad=args.white_pad,
    )
    print(f"Branded preview saved: {output_path}")
    return 0


if __name__ == "__main__":
    raise SystemExit(main())
