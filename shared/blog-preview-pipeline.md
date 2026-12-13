# Пайплайн превью для карточки блога

Карточка на `https://example.com/blog/` = **featured image 300×300** + заголовок + excerpt.  
Спека хаба: **`shared/blog-hub-preview-spec.md`**.  
Мастер-промпт: **`shared/blog-preview-master-prompt.md`**.  
Агент: **Вика** (`agents/vika.md`, skill **`preview-artist-vika`**).  
Секреты (Юра/sync): только **`.env` репо** — см. **`shared/env-credentials-policy.md`** (не Cloud Secrets).

## Место в цепочке

```
… → natasha → vika → yura → [директор: проверка превью на хабе] → qa || lenya → …
```

Директор **не** делает превью сам — только Task(`vika`) или `generalPurpose` по `agents/vika.md`.

---

## Шаг 1 — Вика (после Наташи)

**Вход:** `SLUG`, H1/Title, тема из handoff.

**Артефакты:**

| Файл | Назначение |
|------|------------|
| `shared/blog-preview-assets/{slug}-base.png` | AI-генерация без логотипа |
| `shared/blog-preview-assets/{slug}.png` | Финал с logo |

**Порядок:**

1. Промпт по **`shared/blog-preview-master-prompt.md`** → image model (1536×1024).
2. Сохранить как `{slug}-base.png`.
3. Команды:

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

**Правила:**

- Заголовок **внутри AI-картинки**, крупный extra-bold — эталон `reklama-zastrojshchika-yandeks-direkt-base.png`.
- **`--anchor top-left`** — никогда center-crop.
- Логотип только `brand-blog-preview.py`.
- Мелкий текст → перегенерация промпта, **не** PIL overlay.

**Handoff:** `=== ВИКА (ПРЕВЬЮ БЛОГА) ===` + полный текст промпта.

---

## Шаг 2 — Юра

```bash
python3 scripts/sync-blog-hub-preview.py \
  --slug {slug} \
  --title "{title}" \
  --description "{description}" \
  --preview-image shared/blog-preview-assets/{slug}.png \
  --skip-brand
```

Обновить **`shared/blog-published-slugs.json`**.

---

## Шаг 3 — Директор

1. `check-blog-preview-visual.py` → exit 0.
2. Карточка на хабе без обрезанного заголовка и белой полосы.
3. Брак → Task(vika) с правкой **промпта** → Task(yura) sync.

---

## Скрипты

| Скрипт | Назначение |
|--------|------------|
| `scripts/normalize-blog-preview-square.py` | Landscape → 1200×1200, `--anchor top-left` |
| `scripts/brand-blog-preview.py` | Логотип `logo.png` |
| `scripts/check-blog-preview-visual.py` | Квадрат, низ, высота заголовка |
| `scripts/sync-blog-hub-preview.py` | Featured image + страница блога |

---

## Типичные сбои

| Симптом | Действие |
|---------|----------|
| Белая полоса на хабе | Квадрат + check |
| Обрезан заголовок | `--anchor top-left` |
| Мелкий текст | Усилить TYPOGRAPHY в промпте, перегенерировать AI |
| Старый PNG на сайте | `sync-blog-hub-preview.py --skip-brand` |
