# Мастер-промпт превью блога (Вика)

**Эталон результата:** `shared/blog-preview-assets/reklama-zastrojshchika-yandeks-direkt-base.png`  
**Эталон промпта (первая удачная генерация):** landscape 1536×1024 → `normalize-blog-preview-square.py --anchor top-left` → `brand-blog-preview.py`.

Заголовок рисует **только AI** внутри картинки. Скрипты PIL/overlay для текста **не использовать**.

---

## Базовый промпт (копировать в GenerateImage / image model)

Подставь переменные в `{фигурные скобки}`.

```
Blog preview banner, 1536×1024 pixels, landscape orientation, professional Russian digital-marketing thumbnail for блога.

BACKGROUND AND LAYOUT
- Clean white (#ffffff) canvas with very subtle light gray grid lines (graph-paper style, low contrast).
- Composition split: LEFT 48% = typography only; RIGHT 52% = topic illustration. Content fills the frame edge-to-edge — NO empty white band at the bottom, NO letterboxing.
- Bottom-right corner: keep ~20% of the image clean empty white space (no objects, no text) for a small logo overlay later.

TYPOGRAPHY — CRITICAL (must match reference article "Реклама застройщика")
- Headline is the DOMINANT visual on the left: extra-bold heavy sans-serif, marketing poster scale.
- Each text line is VERY LARGE — roughly 12–14% of image height per line (on 1024px tall image ≈ 120–140px cap height). Total headline block occupies ~35–42% of image height.
- Left margin ~5% from edge; 2–3 lines maximum, left-aligned, perfect Russian Cyrillic spelling.
- Line 1–2 color: dark navy #0f172a (or #1e293b): "{HEADLINE_DARK}"
- Final line color: bright brand red #fa1825: "{HEADLINE_RED}"
- Text must be sharp, high contrast, readable when scaled down to 300×300 blog card — NOT small caption text, NOT thin weight, NOT paragraph body size.
- NO subtitle, NO fine print, NO extra words beyond the headline lines above.

RIGHT SIDE ILLUSTRATION — topic visual
- Style: clean line-art + flat accents, same family as corporate infographic (not photorealistic, not 3D cartoon).
- Topic for this article: {TOPIC_VISUAL}
- Accent color in graphics: #fa1825 red and slate gray #64748b; optional small red circle with white Cyrillic "Я" if Yandex/Direct is in the headline.

BRAND AND NEGATIVE PROMPT
- Professional B2B marketing aesthetic, light and airy.
- CRITICAL — absolutely NO logos, NO "Пример", NO "MK", NO watermark, NO company name, NO URL, NO social icons drawn as fake logos.
- NO text anywhere except the headline lines on the left.
- NO dark full-bleed background; NO stock photo faces.
```

---

## Как заполнять переменные из H1 статьи

| Переменная | Правило |
|------------|---------|
| `{HEADLINE_DARK}` | Первая часть H1 до платформы: обычно 1–2 строки. Пример: `Реклама застройщика` или две строки `Реклама` + `застройщика`. |
| `{HEADLINE_RED}` | Платформа/канал: `в Яндекс.Директ`, `в Яндекс.Директ и VK`, `в VK Рекламе` и т.д. — **одна** красная строка. |
| `{TOPIC_VISUAL}` | 2–4 предложения про правую часть под нишу (см. примеры ниже). |

Не переносить в картинку хвост H1 после двоеточия (`: как …`, `: настройка …`) — он есть в заголовке карточки на хабе.

**Пример разбора (застройщик):**
- H1: «Реклама застройщика в Яндекс.Директ: настройка…»
- HEADLINE_DARK: `Реклама застройщика` (можно визуально на 2 строки)
- HEADLINE_RED: `в Яндекс.Директ`
- TOPIC_VISUAL: чёрный line-art ЖК/башни, серый bar chart, красная стрелка вверх, красный круг с белой «Я».

**Пример разбора (аптека):**
- H1: «Реклама аптеки в Яндекс.Директ и VK: как привлекать покупателей»
- HEADLINE_DARK: `Реклама` + `аптеки` (2 строки navy)
- HEADLINE_RED: `в Яндекс.Директ и VK`
- TOPIC_VISUAL: line-art аптека с красным крестом, смартфон с корзиной, таблетки, bar chart с красной стрелкой **до нижнего края**, красный круг с «Я», иконка VK; графика заполняет правую половину **сверху донизу** (без пустого белого низа).

### Готовый промпт (аптека — рабочий образец)

```
Blog preview banner, 1536×1024 pixels, landscape, professional Russian digital-marketing thumbnail.

BACKGROUND: Clean white with subtle light gray grid. LEFT 48% typography; RIGHT 52% line-art infographic to bottom edge.

TYPOGRAPHY — CRITICAL: Extra-bold sans-serif, ~12–14% image height per line, left-aligned Russian:
Line 1 dark navy #0f172a: "Реклама"
Line 2 dark navy #0f172a: "аптеки"
Line 3 bright red #fa1825: "в Яндекс.Директ и VK"
Dominant poster-scale headline, readable at 300×300. NO English, NO subtitle.

RIGHT: black/gray line-art — pharmacy with red cross awning, smartphone with cart, pills, bar chart with red upward arrow reaching bottom-right, red circle white Cyrillic Я, small VK mark. Fill right side top-to-bottom.

NO logos, NO Пример, NO watermark, NO photorealistic people. Clean empty bottom-right ~15% white for logo overlay.
```

### Готовый промпт (застройщик — эталон, первая удачная генерация)

```
Blog preview banner 1536×1024 landscape for Russian SEO article. Clean white background with very subtle light gray grid. Left side: large bold headline — line 1-2 dark navy #0f172a "Реклама" and "застройщика", line 3 bright red #fa1825 "в Яндекс.Директ". Each line extra-bold, ~12–14% image height, dominant poster typography readable at 300×300. Right side: black line-art modern apartment towers, gray bar chart with upward red arrow to bottom edge, small red circle with white Cyrillic letter Я. Professional marketing thumbnail. CRITICAL: NO logos, NO Пример, NO MK, NO watermark, NO text in bottom-right corner — keep bottom-right ~20% empty white for logo overlay. No fine print, NO English.
```

---

## Готовые TOPIC_VISUAL по нишам (фрагменты для подстановки)

**Застройщик / недвижимость:** black line-art modern apartment towers, gray bar chart with upward red arrow, small red circle with white Cyrillic letter Я near the buildings.

**Аптека / фарма:** pharmacy cross icon in red, pill shapes, smartphone with online order, subtle map pin for pickup; clean medical infographic, no drug brand names.

**Стоматология:** tooth icon line-art, calendar/appointment UI, smiling patient silhouette abstract (no real face), chair icon minimal.

**Клиника / медцентр:** stethoscope line-art, calendar slots, cross/plus medical sign, dashboard with leads counter.

**E-commerce / интернет-магазин:** shopping cart, product cards grid, conversion funnel mini-chart, package icon.

**B2B услуги (общий):** funnel diagram, CRM dashboard wireframe, handshake icon abstract, growth chart.

---

## После генерации (только эти скрипты)

```bash
python3 scripts/normalize-blog-preview-square.py \
  --input shared/blog-preview-assets/{slug}-base.png \
  --output shared/blog-preview-assets/{slug}-base.png \
  --anchor top-left

python3 scripts/brand-blog-preview.py \
  --input shared/blog-preview-assets/{slug}-base.png \
  --output shared/blog-preview-assets/{slug}.png

python3 scripts/check-blog-preview-visual.py shared/blog-preview-assets/{slug}.png
```

При exit **2** или мелком заголовке — **перегенерировать AI** с усилением блока TYPOGRAPHY (не PIL overlay).

---

## Чеклист перед сдачей Юре

- [ ] Заголовок на превью крупный, как на `reklama-zastrojshchika-yandeks-direkt-base.png`
- [ ] Квадрат 1200×1200 после normalize, `--anchor top-left`
- [ ] Нет логотипа MC на базе (только `brand-blog-preview.py`)
- [ ] `check-blog-preview-visual.py` → OK
- [ ] В handoff блок `=== ВИКА` содержит **полный текст промпта** для аудита
