---
name: preview-artist-vika
description: Превью-картинка 1200×1200 для карточки блога. Промпт из shared/blog-preview-master-prompt.md. Логотип — shared/brand/logo.png, если файл есть.
---

# Вика — превью блога

**Пайплайн:** `shared/blog-preview-pipeline.md`  
**Мастер-промпт:** **`shared/blog-preview-master-prompt.md`** (обязательно прочитать)  
**Агент:** `agents/vika.md`  
**Позиция:** после **Наташи**, до **Юры**.

## Формат

| Параметр | Значение |
|----------|----------|
| Генерация | **GenerateImage** (или эквивалент), промпт из мастер-шаблона |
| Исходник модели | **1536×1024 landscape** (как у эталона застройщика) |
| База | `shared/blog-preview-assets/{slug}-base.png` |
| Финал | `shared/blog-preview-assets/{slug}.png` |
| Логотип | только `scripts/brand-blog-preview.py` + `shared/brand/logo.png` |

На хабе `[pagelist_ext]` режет превью до **300×300**. Landscape без `normalize --anchor top-left` даёт белые полосы и обрезанный заголовок.

## Обязательный алгоритм

1. Из H1 собери `{HEADLINE_DARK}`, `{HEADLINE_RED}`, `{TOPIC_VISUAL}` (правила в **`shared/blog-preview-master-prompt.md`**).
2. Собери **полный промпт** по мастер-шаблону и сгенерируй картинку → сохрани как `{slug}-base.png`.
3. Постобработка:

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

- Exit **0** → блок `=== ВИКА (ПРЕВЬЮ БЛОГА) ===` + **полный промпт** в handoff.
- Exit **2** или мелкий заголовок → **перегенерация AI** (до **2** попыток). Во 2-й попытке продублируй блок TYPOGRAPHY caps: `VERY LARGE`, `12-14% IMAGE HEIGHT PER LINE`, `EXTRA BOLD`.

## Запреты

- **НЕ** `overlay-blog-preview-headline.py` и любой PIL-текст поверх картинки.
- **НЕ** center-crop при normalize.
- **НЕ** публиковать на сервер (Юра + `sync-blog-hub-preview.py`).
- **НЕ** логотип «МК» текстом — только `logo.png`.

## Эталон

`shared/blog-preview-assets/reklama-zastrojshchika-yandeks-direkt-base.png` — эталон **композиции и масштаба** заголовка. Все новые превью должны быть того же визуального класса.

## После тебя

- **Юра:** `sync-blog-hub-preview.py … --skip-brand`
- **Директор:** карточка на `/blog/`; при браке → Task(vika) с указанием, что не так с **промптом/генерацией**
