# Превью статей на хабе блога Пример

**Полный пайплайн (Вика → Юра → проверка Директора):** **`shared/blog-preview-pipeline.md`**

Хаб: `https://example.com/blog/` (ID страницы блога из `WP_BLOG_PARENT_ID`).

Старые разделы блога используют шорткод **`[pagelist_ext]`** (плагин `page-list`): карточка = **картинка 300px + заголовок + excerpt**.

Новые лонгриды (контент-план 60 статей) публикуются как **прямые дочерние страницы** страницы блога с URL `/blog/{slug}/`.

---

## Обязательные поля страницы для превью

| Поле WP | Источник в пайплайне | Назначение |
|---------|----------------------|------------|
| `post_title` | SEO Title / H1 Коли | Заголовок карточки |
| `post_excerpt` | Description (meta) от Коли / Юры | Текст под заголовком (до ~250 символов в списке) |
| `_thumbnail_id` | Featured Image | Картинка 300×300 в карточке |

Без **featured image** карточка на хабе будет без превью (только текст).

---

## Блок на странице блога

В `post_content` хаба **первым** идёт секция лонгридов:

```html
<div class="statya ledblue mc-blog-longreads">
<h2>Лонгриды и гайды Пример</h2>
[pagelist_ext parent="{WP_BLOG_PARENT_ID}" class="page-list-cols-2" image_width="300" image_height="300" sort_column="post_date" sort_order="DESC" hierarchical="0"]
</div>
```

Параметр **`parent="{WP_BLOG_PARENT_ID}"`** — только прямые дочерние лонгриды (не вложенные категории 615/205/226).

Старые секции (Google Adwords, Яндекс Директ видео, Landing Page) **не трогаем**.

---

## Ассет превью в репозитории

Путь: **`shared/blog-preview-assets/{slug}.png`** (или `.jpg`).

- Минимум **1200×1200 px** (квадрат 1:1), контент на всю площадь — иначе на хабе белые поля при кропе 300×300.
- Бренд: красный `#fa1825`, светлый фон. Заголовок — **крупный extra-bold внутри AI** (мастер-промпт `shared/blog-preview-master-prompt.md`, эталон `reklama-zastrojshchika-yandeks-direkt-base.png`).
- **Логотип в углу:** не текст «МК» и не выдуманный знак — накладывается **реальный логотип сайта** `shared/brand/logo.png` (тот же файл, что в теме `WP_THEME_SLUG`: `assets/img/logo.png`).
- **Базовая картинка** (`{slug}-base.png`): без логотипов, без подписи Пример, **правый нижний угол пустой** (под логотип). Иначе логотип ляжет на текст.
- Брендинг **без белой плашки** по умолчанию — только PNG-логотип в угол (`--white-pad` / `--clear-corner` — только если на базе остался старый бейдж).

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

После Вики Юра заливает финал с **`--skip-brand`**. Без Вики `sync-blog-hub-preview.py` может брендировать сам (`--skip-brand` не нужен).

- Юра загружает **финальный** файл на сервер и ставит **featured image** странице.

---

## Автоматизация

После каждой публикации Юра (или директор) запускает:

```bash
python3 scripts/sync-blog-hub-preview.py \
  --slug reklama-zastrojshchika-yandeks-direkt \
  --title "..." \
  --description "..." \
  --preview-image shared/blog-preview-assets/reklama-zastrojshchika-yandeks-direkt.png
```

Скрипт:
1. Обновляет секцию лонгридов на странице блога (если ещё нет).
2. Загружает превью и назначает `_thumbnail_id` странице.
3. Сбрасывает кэш.

`shared/deploy.py` после деплоя может вызывать sync, если передан `--preview-image`.

---

## Роли

| Роль | Задача |
|------|--------|
| **Коля** | Title + Description (excerpt) в SEO-блоке |
| **Алина / Наташа** | По желанию — рекомендация кадра hero для превью |
| **Вика** | Генерация `{slug}-base.png` 1200×1200 + `brand-blog-preview.py` + `check-blog-preview-visual.py` |
| **Юра** | Featured image + запуск `sync-blog-hub-preview.py`; обновление `blog-published-slugs.json` |
| **Директор** | После публикации — визуал карточки на хабе; при дефекте → Task(vika) |
| **QA** | На хабе видна карточка без белых полей; related-ссылки не 404 |
