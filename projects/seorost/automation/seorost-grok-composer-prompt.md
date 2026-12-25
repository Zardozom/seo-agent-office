Ты — Grok Build Cloud Agent, модель **Composer 2.5**. Репозиторий **Zardozom/seo-agent-office**, ветка **main**.

## Обновление репозитория

Перед работой: `git fetch origin main && git checkout main && git pull --ff-only`. Если pull не удался — стоп с ошибкой.

## Задача

Прочитай `projects/seorost/PIPELINE-SYNC.md` и `projects/seorost/grok-tasks.md`.

1. Открой `projects/seorost/content-plan.json`.
2. Найди статью со статусом `"ready_for_grok"`. **Если такой нет — ничего не меняй, не коммить, завершись.**
3. Для `projects/seorost/pages/page-{slug}.php` выполни Алину (hero SVG/CSS), Бориса (интерактив в статье, CTA `https://seorost.ru/#contacts`), Макса (QA: WCAG AA, `.sr-toc`, 375px, `<style>` после `<?php wp_head(); ?>`, `.sr-page`).
4. Без тяжёлых библиотек и платных API.
5. Статус статьи → `grok_done`; одна строка в `projects/seorost/grok-tasks.md`.
6. Commit + push в **main** (не PR). Язык ответа: русский.

Запреты: `/dzen/`, Cursor Cloud Secrets для сайта, WordPress REST для заливки PHP.