# Автономная синхронизация пайплайна SEOROST (Perplexity ↔ Grok Build)

Секреты и токены сюда не писать.

## Архитектура конвейера (T+0 / T+1ч / T+2ч)

Все агенты синхронизируются через ветку `main` репозитория `Zardozom/seo-agent-office`:

1. **T+0 · 10:00 МСК (Perplexity Task — выпуск статьи):**
   - Читает `projects/seorost/content-plan.json` и `projects/seorost/site-profile.md`.
   - Берёт статью со статусом `planned`, у которой `scheduled_at <= текущая дата`.
   - Создаёт `projects/seorost/pages/page-{slug}.php` (текст, таблицы, FAQ, JSON-LD, изолированный CSS после `wp_head()`).
   - Обновляет `projects/seorost/pages/page-blog.php`, `projects/seorost/root/llms.txt`, записывает ТЗ в `projects/seorost/grok-tasks.md`.
   - Меняет статус статьи на `ready_for_grok` и коммитит в `main`.

2. **T+1ч · 11:00 МСК (Grok Build Automation — Composer 2.5):**
   - Читает `projects/seorost/content-plan.json` и `projects/seorost/grok-tasks.md`.
   - Если есть `ready_for_grok`: Алина + Борис + Макс, статус `grok_done`, commit в `main`.
   - Если нет `ready_for_grok` — **no-op, без коммита**.
   - GitHub Actions (`deploy-seorost.yml`) выгружает шаблон на Beget и IndexNow (Яндекс + Bing/ChatGPT).

3. **T+2ч · 12:00 МСК (Perplexity Task — контроль):**
   - Если `grok_done` — проверка PHP и канонического URL. Если на URL старый кэш WP Rocket, Perplexity сам запускает `purge-cache` и перепроверяет страницу.
   - Затем сразу `published_verified`, `CHANGELOG.md`, `session-handoff.md`. Подтверждение у пользователя не спрашивать: ему только отчёт и ссылка на коммит.
   - Если всё ещё `ready_for_grok` — уведомление о задержке Grok.

## Статусы `content-plan.json`

`planned` → `ready_for_grok` (Perplexity) → `grok_done` (Grok) → `published_verified` (Perplexity).

## Расписание Automation Grok (11:00 МСК = 08:00 UTC)

| Период | Cron |
|--------|------|
| Разогрев 28.12.2026–10.01.2027 | `0 8 * * 1,3,5` |
| С 11.01.2027 | `0 8 * * 1-5` |
| С 25.01.2027 (допустимо **сразу daily**) | `0 8 * * *` |

Промпт: `projects/seorost/automation/seorost-grok-composer-prompt.md`  
Terraform: `infrastructure/cursor-automation-seorost-grok/`  
Инструкция UI: `projects/seorost/automation/README.md`

## План выхода на ежедневный выпуск

- **Этап 1 (25.12.2026 — 08.01.2027):** разогрев, 3 статьи в неделю (Пн/Ср/Пт, статьи #1–#6).
- **Контрольная точка (09–10.01.2027):** индексация первых 5–6 статей (Вебмастер, GSC, Bing).
- **Этап 2 (с 11.01.2027):** до 5 статей/неделю; с **25.01.2027** — 1 статья в день.