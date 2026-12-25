# Автономная синхронизация пайплайна SEOROST (Perplexity ↔ Grok Build)

## Архитектура конвейера (T+0 / T+1ч / T+2ч)
Все агенты синхронизируются через ветку `main` репозитория `Zardozom/seo-agent-office`:

1. **T+0 · 10:00 МСК (Perplexity Task — выпуск статьи):**
   - Читает `projects/seorost/content-plan.json` и `projects/seorost/site-profile.md`.
   - Берёт статью со статусом `planned`, у которой `scheduled_at <= текущая дата`.
   - Создаёт `projects/seorost/pages/page-{slug}.php` (текст, таблицы, FAQ, JSON-LD, изолированный CSS после `wp_head()`).
   - Обновляет `projects/seorost/pages/page-blog.php`, `projects/seorost/root/llms.txt`, записывает ТЗ в `projects/seorost/grok-tasks.md`.
   - Меняет статус статьи на `ready_for_grok` и коммитит в `main`.

2. **T+1ч · 11:00 МСК (Grok Build Automation — анимация + QA):**
   - Читает `projects/seorost/content-plan.json` и `projects/seorost/grok-tasks.md`.
   - Если есть `ready_for_grok`: добавляет анимацию Алины + интерактив Бориса + QA Макса, меняет статус на `grok_done`, коммитит в `main`.
   - GitHub Actions (`deploy-seorost.yml`) автоматически выгружает обновлённый шаблон на Beget и отправляет URL в IndexNow (Яндекс + Bing/ChatGPT).

3. **T+2ч · 12:00 МСК (Perplexity Task — контроль и финализация):**
   - Проверяет `content-plan.json` и последний коммит.
   - Если статус `grok_done` — проверяет валидность, переводит в `published_verified`, обновляет `CHANGELOG.md` и `session-handoff.md`.
   - Если статус всё ещё `ready_for_grok` — уведомляет владельца о задержке Grok Build.

## Промпт для расписания Grok Build (Пн/Ср/Пт 11:00 МСК, режим Composer 2.5)
> Открой репозиторий `Zardozom/seo-agent-office` (ветка `main`) и прочитай `projects/seorost/grok-tasks.md` и `projects/seorost/content-plan.json`. Если есть статья со статусом `ready_for_grok`, выполни активную задачу по правилам из `grok-tasks.md` (Алина + Борис + Макс), обнови статус на `grok_done` и закоммить в `main`. Если таких статей нет — ничего не меняй.

## План выхода на ежедневный выпуск
- **Этап 1 (25.12.2026 — 08.01.2027):** разогрев, 3 статьи в неделю (Пн/Ср/Пт, статьи #1–#6).
- **Контрольная точка (09–10.01.2027):** проверка индексации первых 5–6 статей в Яндекс Вебмастере, GSC и Bing/ChatGPT.
- **Этап 2 (с 11.01.2027 — при успешной индексации):** ускорение до **5 статей/неделю (Пн–Пт)**, а с **25.01.2027** — выход на **1 статью ежедневно** (расширение `content-plan.json` на следующие 30 тем).
