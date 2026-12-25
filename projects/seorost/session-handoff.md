# Session Handoff — SEOROST (seorost.ru)

- **Дата обновления:** 2026-12-25
- **Статус:** Подключение к Beget по SFTP/FTP подтверждено (прогон #3 зелёный). Добавлены секреты WP REST API (`SEOROST_WP_APP_USER`, `SEOROST_WP_APP_PASSWORD`) и режим `sync-site` в `.github/workflows/deploy-seorost.yml`.

## Что сделано
- Настроен и проверен доступ GitHub Actions → Beget (формат Beget зафиксирован в `Zardozom/perplexity-rules/GLOBAL_RULES.md`).
- Добавлен режим `sync-site` в `.github/workflows/deploy-seorost.yml` для автоматического снятия свежего снимка `https://seorost.ru/` и списка страниц WP в `projects/seorost/live-snapshot.md`.
- Добавлено автосоздание страниц WordPress через REST API при деплое `projects/seorost/pages/page-*.php`.

## Следующий шаг
1. Запустить `Deploy SEOROST (WordPress)` в режиме `sync-site` для получения `projects/seorost/live-snapshot.md` и проверки WP REST API.
2. Обновить `projects/seorost/site-profile.md` по свежим данным из `live-snapshot.md` и запустить первую статью `geo-prodvizhenie-v-neirosetyah`.
