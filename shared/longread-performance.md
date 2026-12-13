# Производительность SEO-лонгридов (Aura)

Каноническое описание для **Директора**, **Наташи**, **Юры**, **Макса** и **Лёни**. Главная (`front-page.php`) уже использует собранный Tailwind (`aura-landing.css`); **статьи** — тот же подход через `aura-longread.css`.

## Запрещено на лонгридах

- `<script src="https://cdn.tailwindcss.com">` — блокирует мобильный рендер (~124 KiB JS).
- `get_header()` / `get_footer()` — тянут Bloglo и лишние ассеты.
- Публикация только `page-{slug}.php` **без** актуальных файлов оболочки темы, если в handoff менялись utility-классы в шапке/подвале.

## Обязательная оболочка

```php
$aura_longread_meta_description = '{Description}';
require get_template_directory() . '/includes/aura-longread-shell-top.php';
?>
{HTML Наташи: style, main#primary, canvas, script}
<?php require get_template_directory() . '/includes/aura-longread-shell-bottom.php'; ?>
```

`aura-longread-shell-top.php` подключает:

- inline **`assets/css/aura-longread.css`** (собранный Tailwind 3.4);
- inline **WOFF2** Montserrat (`fonts-montserrat-woff2.css`);
- inline **`includes/aura-design-tokens.css`**;
- затем `wp_head()` (Метрика с `defer` — не отключать без ТЗ).

`functions.php` темы на лонгридах **снимает** jQuery, Bloglo, CF7, masonry и лишние стили плагинов (`aura_marketing_should_optimize_aura_assets()`).

## Сборка CSS (перед деплоем или после правок utility-классов)

Репозиторий темы (исходник сборки): **`aura-designer-main/`** (рядом с офисом или клон владельца).

```bash
cd aura-designer-main
npm run build:aura-longread
```

Выход: `assets/aura-marketing/assets/css/aura-longread.css` (~35 KiB minified).

**Content paths** в `tailwind.config.js` должны включать:

- `assets/aura-marketing/includes/aura-longread-shell-top.php`
- `assets/aura-marketing/includes/aura-site-footer.php`
- `assets/aura-marketing/page.php`
- `assets/aura-marketing/page-*.php` (все лонгриды в теме)

После сборки скопировать в офисный банк (если ведёте копию в git):

- `wordpress-theme/assets/css/aura-longread.css`
- при изменении shell — `wordpress-theme/includes/aura-longread-shell-top.php`

## Что заливает Юра (кроме `page-{slug}.php`)

При **первой** публикации лонгрида или после изменения оболочки/шрифтов — в активную тему `${WP_THEME_SLUG}`:

| Файл | Назначение |
|------|------------|
| `assets/css/aura-longread.css` | Собранный Tailwind |
| `assets/css/fonts-montserrat-woff2.css` | @font-face subset |
| `assets/fonts/montserrat-woff2/*.woff2` | Файлы шрифтов |
| `includes/aura-longread-shell-top.php` | Head без CDN |
| `includes/aura-longread-shell-bottom.php` | Закрытие + footer |
| `includes/aura-site-footer.php` | Подвал |
| `includes/aura-brand-mark.php` | Логотип |
| `includes/aura-design-tokens.css` | Токены |
| `functions.php` | dequeue ассетов (осторожно: полный файл темы) |

На **каждой** новой статье минимум: `page-{slug}.php` + при необходимости обновлённый `aura-longread.css`.

Контент статьи (блоки `ym-*`, hero Алины, Борис) — в **своих `<style>`** внутри шаблона; Tailwind нужен в основном для **шапки/подвала** и редких utility в HTML.

## Проверка после публикации (Юра / Макс)

```bash
curl -sL 'https://{PUBLIC_SITE_HOST}/{slug}/' | grep -E 'cdn\.tailwindcss|jquery\.min\.js|contact-form-7'
```

Ожидание: **пусто** (0 совпадений).

Должно быть в HTML:

- `<style id="aura-longread-inline-css">` с комментарием `tailwindcss v3.4`
- **нет** `cdn.tailwindcss.com`

Дополнительно: PageSpeed mobile — пункт «Запросы, блокирующие отрисовку» не должен содержать Tailwind CDN и jQuery для лонгрида.

Скрипт офиса: `python3 scripts/check-longread-performance.py --url https://{PUBLIC_SITE_HOST}/{slug}/`

## Наташа: вёрстка тела статьи

- Основной визуал — классы **`ym-*` / `{slug}-*`** и CSS из `longread-page-design-reference.css`, не «голые» Tailwind-классы без правил в `<style>`.
- Новые utility в шапке (если правите shell) → пересборка `aura-longread.css` → Юра заливает CSS на сервер.

## Ошибки пайплайна

| Симптом | Кто правит |
|---------|------------|
| PageSpeed: `cdn.tailwindcss.com` | Юра: залить shell + `aura-longread.css`; при необходимости пересобрать CSS |
| jQuery / CF7 в head лонгрида | Юра: актуальный `functions.php` + кэш |
| Сломалась вёрстка шапки после сборки | Наташа/директор: добавить классы в `tailwind.config.js` content → `npm run build:aura-longread` |
| Визуал статьи ок, шапка «поехала» | Не трогать контент; только CSS оболочки |

См. также **`shared/agent-pipeline-pitfalls.md`** §7в, §8, §9.
