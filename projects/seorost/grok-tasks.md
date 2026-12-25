# Grok Build Tasks — SEOROST (seorost.ru)

Единый файл-очередь синхронизации между **Perplexity** и **Grok Build (Composer 2.5)**. Секреты не писать.

## Правила для Grok Build (каждый запуск в 11:00 МСК)

1. `git fetch origin main && git checkout main && git pull --ff-only`
2. Проверь `projects/seorost/content-plan.json`: первая статья со статусом `"ready_for_grok"`.
3. Если такой статьи нет — **ничего не меняй, не коммить, завершись**.
4. Если есть — для `projects/seorost/pages/page-{slug}.php`:
   - **Алина:** лёгкая тематическая SVG/CSS-анимация в `.sr-hero` (2 колонки desktop; на мобиле схема под текстом). Без тяжёлых библиотек и платных API.
   - **Борис:** интерактив в теле статьи (чек-лист / калькулятор / переключатель) + CTA `https://seorost.ru/#contacts`.
   - **Макс (QA):** WCAG AA, перенос в `.sr-toc`, 375px, нет горизонтального скролла страницы; `<style>` **после** `<?php wp_head(); ?>`, изоляция `.sr-page`.
5. Статус: `ready_for_grok` → `grok_done`.
6. Одна строка отчёта ниже в журнале.
7. Commit + push **`main`** (автодеплой + IndexNow).

---

## Активная задача

- **Статус:** нет `ready_for_grok` (следующая публикация Perplexity: **28.12.2026 10:00 МСК** — `stoimost-seo-prodvizheniya-saita`).

## Журнал выполненных задач Grok Build

- `2026-12-25` · `geo-prodvizhenie-v-neirosetyah` · hero: SVG RAG/Schema→4 ИИ; body: чек-лист 6×%; QA: прод PASS