# Визуальная спецификация лонгрида

Это правила вёрстки офиса. Готовая страница-эталон лежит в `examples/reference-longread/page.php`. Акцентный цвет ученика задаётся как `SITE_PRIMARY_COLOR`. В эталоне он равен `#fa1825`, это цвет примера.

Шаблоны — дочерние страницы блога `/blog/{slug}/` в файлах `page-{slug}.php`.

---

## 1. Контейнерная сетка и обход ограничений темы `WP_THEME_SLUG`

Тема `WP_THEME_SLUG` в файле `header.php` автоматически открывает контейнер Bootstrap `.container`, а в `footer.php` закрывает его. Это зажимает контент страницы в фиксированную ширину (~1170px) и ломает полноэкранные Hero-секции.

### Техника «Разрыва контейнера» (Обязательно для Юры)
Чтобы получить полную свободу вёрстки (100vw для Hero и секций), шаблон `page-{slug}.php` должен закрывать контейнеры темы сразу после `get_header()` и открывать их обратно перед `get_footer()`:

```php
<?php
/**
 * Template Name: Блог - Лонгрид Пример
 */
get_header(); ?>

</div><!-- .container -->
</div><!-- #content -->

<!-- НАШ ПОЛНОШИРИННЫЙ КОНТЕНТ -->
<main id="primary" class="site-main {slug}-page" role="main" tabindex="-1">
    <!-- HTML-код от Наташи -->
</main>

<!-- ОТКРЫВАЕМ ОБРАТНО ДЛЯ КОРРЕКТНОГО ЗАКРЫТИЯ В footer.php -->
<div id="content" class="site-content">
<div class="container">

<?php get_footer(); ?>
```

---

## 1.1. Ширина контентной колонки (= главная страница)

На **example.com** тема `WP_THEME_SLUG` использует Bootstrap **`.container`**:

| Параметр | Значение |
|----------|----------|
| `max-width` | **1170px** |
| горизонтальный padding | **15px** |

Все секции лонгрида (введение, тело, FAQ, CTA, блок Бориса) оборачиваются в **`.ym-container`** с **той же** шириной. **Запрещено** задавать для `.ym-container` / `.boris-funnel-container` значения шире (например `1300px`) — иначе блог визуально «разъезжается» относительно главной.

### CSS-токены (обязательно в `:root` каждой страницы)

```css
:root {
  --mc-container-max: 1170px;
  --mc-container-padding: 15px;
}

.ym-container,
.boris-funnel-container {
  max-width: var(--mc-container-max);
  margin-left: auto;
  margin-right: auto;
  padding-left: var(--mc-container-padding);
  padding-right: var(--mc-container-padding);
  box-sizing: border-box;
}
```

### Hero (Алина)

**Весь hero** — внутри **`.ym-container`** (~1170px, как `.container` на главной). Секция `#factory.ym-hero-section` **не** растягивается на viewport (`100vh` / full-bleed запрещены).

Структура: `.ym-container` → `.hero-panel` (карточка с сеткой) → `.ym-hero-inner` (flex):

- **Слева** — `.hero-content-left`: H1, подзаголовок, CTA, `.vl-ui-tasks`.
- **Справа** — `.hero-animation-right`: canvas + `.vl-ui-pill`. Анимация **не** фон hero, а отдельная колонка (~480px высоты).

---

## 2. Цветовая палитра

Нейтрали общие. `--ym-primary` равен `SITE_PRIMARY_COLOR` из профиля. В эталоне это `#fa1825`. Если в профиле другой цвет, в новой странице используй его, а не красный из примера.

| Переменная | Значение | Назначение |
|------------|----------|------------|
| `--ym-bg` | `#f8fafc` | Основной фон страницы (светлый slate) |
| `--ym-surface` | `#ffffff` | Карточки, подложки, bento-блоки |
| `--ym-text` | `#334155` | Основной текст (Slate 700) |
| `--ym-heading` | `#0f172a` | Заголовки (Slate 900) |
| `--ym-border` | `#e2e8f0` | Границы и разделители |
| `--ym-primary` | `SITE_PRIMARY_COLOR` | Кнопки, акценты, маркеры. В эталоне: `#fa1825` |
| `--ym-accent` | `#0f172a` | Глубокий темный (Slate 900) для контрастных элементов |
| `--ym-muted` | `#64748b` | Вторичный текст, подписи (Slate 500) |

### Запрещённые цвета в лонгриде (карточки, кейсы, иконки, фоны)

**Не использовать** произвольные синий / зелёный / розовый / фиолетовый (Tailwind default, `#3b82f6`, `#10b981`, `#ec4899`, `rgba(59, 130, 246, …)` и т.п.).

Допустимо только:

- токены `--ym-*` из таблицы выше;
- оттенки красного Пример: `rgba(250, 24, 37, 0.05)` … `0.2` для фонов акцентов;
- нейтрали slate: `#f8fafc`, `#e2e8f0`, `#cbd5e1`, `#64748b`, `#0f172a`, `#ffffff`;
- для **акцентов «результат»** в тексте — **`var(--ym-primary)`**, не зелёный.

Исключение — **SVG-анимация Бориса** (только `<svg class="yd-boris-viz-svg">` или `boris-svg-palette-free`): **любые цвета** внутри SVG (fill, stroke, градиенты). CSS/HTML обёртки блока — по-прежнему `--ym-*`.

Для **canvas hero (Алина)** и **canvas Бориса** (сложный режим): только палитра §2 — **`#fa1825`**, slate `#0f172a` / `#334155` / `#475569` / `#64748b`, нейтрали `#f8fafc` / `#e2e8f0`. **Запрещены** зелёный, бирюза, electric blue, `#0077ff`, `#fc3f1d`, градиентный текст H1.

Проверка перед публикацией (Директор, до Юры):

```bash
python3 scripts/validate-longread-page.py --slug {slug} --file page-{slug}.php
```

Внутри gate также: `validate-longread-colors.py`, `validate-blog-related-links.py`. Эталон: `examples/reference-longread/page.php`.

### CSS-переменные для вставки в `<style>`:
```css
:root {
  --ym-bg: #f8fafc;
  --ym-surface: #ffffff;
  --ym-text: #334155;
  --ym-heading: #0f172a;
  --ym-border: #e2e8f0;
  --ym-primary: #fa1825; /* Красный Пример */
  --ym-accent: #0f172a;
  --ym-muted: #64748b;
  --ym-shadow-sm: 0 1px 2px 0 rgba(0, 0, 0, 0.05);
  --ym-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
  --ym-shadow-lg: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
}
```

---

## 3. Типографика

- **Заголовки (H1, H2, H3):** Используют шрифт темы **`Cuprum`** (подключается в `header.php`). Задайте `font-family: 'Cuprum', sans-serif;` для всех заголовков, чтобы сохранить преемственность с основным сайтом.
- **Основной текст:** Использует системный шрифт или шрифт темы (например, `Inter`, `Manrope` или `sans-serif`).

---

## 4. Скрытие лишних элементов темы

Чтобы кастомный лонгрид выглядел премиально и независимо, мы полностью скрываем сайдбары, хлебные крошки и стандартные заголовки темы:

```css
/* Скрытие элементов темы */
.breadcrumbs, 
.breadcrumb, 
.woocommerce-breadcrumb, 
.rank-math-breadcrumb, 
.yoast-breadcrumb, 
.entry-header, 
.page-title-section,
.sidebar-wrap, 
.sidebar,
#site-navigation + .container .col-md-12 { 
  display: none !important; 
}

/* Сброс отступов темы для бесшовного примыкания Hero к шапке */
#primary, .site-main, .site-content, #content, .content-area {
  padding-top: 0 !important;
  margin-top: 0 !important;
}
```

---

## 5. Структура лонгрида под блог

Каждая из 60 статей должна строиться по следующей схеме:

1. **Hero-блок (Алина):** Светлый фон (`#ffffff` или `#f8fafc`), крупный заголовок H1 (шрифт `Cuprum`), контрастный подзаголовок, интерактивный Canvas-движок (сюжет адаптирован под тему статьи).
2. **Введение (Наташа):** Сплит-сетка (2 колонки). Слева — текст вступления по левому краю с красной акцентной полосой (`border-left: 4px solid var(--ym-primary)`). Справа — визуальный интерактивный элемент (схема, KPI или мини-терминал).
3. **Оглавление (Наташа):** Pill-кнопки по центру для быстрой навигации по разделам статьи.
4. **Тело статьи (Наташа + Борис):** Чередование секций `.ym-section` и `.ym-section-alt`. Вставка визуального блока Бориса по якорю.
5. **FAQ и Рекламный блок (Артур):** Блок часто задаваемых вопросов, главный CTA (`/#order`) и ссылка на блог (`/blog/`).
6. **Превью карточки (Вика → Юра):** `shared/blog-preview-pipeline.md`.

---

## 7. Превью на хабе блога

После публикации на хабе должна быть карточка (картинка + заголовок + excerpt). Обязательный пайплайн: **`shared/blog-preview-pipeline.md`** (агент **Вика** → **Юра** `sync-blog-hub-preview.py --skip-brand` → проверка Директора). Спека хаба: **`shared/blog-hub-preview-spec.md`**.

---

## 8. PageSpeed (лонгриды блога)

**Не отключать** глобальные CSS/JS темы на странице лонгрида — ломается шапка (wp-megamenu) и подвал.

Безопасно только **внутри `page-{slug}.php`**:

- reveal без CLS (контент виден до JS, см. `html.office-reveal-enhanced`);
- `<label for>` у слайдеров Бориса, `alt`/`aria-label`;
- `system-ui` для текста статьи (не для header/footer).

Файл `shared/snippets/longread-page-performance.php` **не подключать** (dequeue/async/defer глобальных ассетов запрещён).

---

## 6. Запреты для агентов

- **НЕ использовать старый оранжево-фиолетовый градиент Nero Network.** Все акценты переводятся на красный `#fa1825` и глубокий slate `#0f172a`.
- **НЕ оставлять сайдбар темы.** Страница должна быть на 100% полноширинной.
- **НЕ ломать skip-link.** Обязательно сохранять `<main id="primary" ...>`.
