# Мультипроектный мониторинг индексации, трафика и GEO

## Как подключить новый сайт
Добавьте один объект в массив `projects` файла `projects/monitoring-config.json`:

```json
{
  "slug": "newsite",
  "domain": "newsite.ru",
  "base_url": "https://newsite.ru",
  "url_template": "{base_url}/{slug}/",
  "content_plan_path": "projects/newsite/content-plan.json",
  "report_path": "projects/newsite/indexing-report.md",
  "metrika_counter_id": "123456789",
  "yandex_host_id": "https:newsite.ru:443",
  "gsc_site_url": "https://newsite.ru/",
  "bing_site_url": "https://newsite.ru",
  "indexnow_enabled": true,
  "indexnow_key": "newsite-indexnow-2026",
  "geo_check_enabled": true
}
```

Workflow `.github/workflows/check-indexing-all.yml` подхватит проект автоматически без создания новых YAML-файлов.

## Уведомления в Telegram (общий бот для всех сайтов)
- Бот: `@sites_indexing_monitor_bot`
- Секреты GitHub Actions: `TELEGRAM_BOT_TOKEN` и `TELEGRAM_CHAT_ID`.
- После каждого запуска скрипт `scripts/check_indexing.py` автоматически отправляет краткую сводку (индексация Яндекс/Google/Bing, трафик за 30 дней, GEO и ссылка на полный отчёт) по **каждому** сайту из `projects/monitoring-config.json`.
- При добавлении нового сайта в `monitoring-config.json` уведомления для него включаются автоматически.

## Проверка цитирования в ИИ (GEO)
- Запускается автоматически по понедельникам в 13:30 МСК (`--geo`) или вручную через `workflow_dispatch` (`run_geo: true`).
- Perplexity работает через **Perplexity Agent API** (`POST https://api.perplexity.ai/v1/agent`, `effort: "fast"`, инструмент `web_search`), ключ берётся из секрета `PERPLEXITY_API_KEY`.
- Дополнительно поддерживаются `OPENAI_API_KEY` и `OPENROUTER_API_KEY`.

## Переопределение через переменные окружения
- `METRIKA_COUNTER_ID_<SLUG>` (например, `METRIKA_COUNTER_ID_SEOROST`) переопределяет `metrika_counter_id`.
- `INDEXNOW_KEY_<SLUG>` или `INDEXNOW_KEY` переопределяет `indexnow_key`.
