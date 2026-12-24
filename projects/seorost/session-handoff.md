# Session Handoff — SEOROST (seorost.ru)

- **Дата обновления:** 2026-12-25
- **Статус:** Подтверждён стек WordPress (Astra + Elementor + Yoast SEO + WP Rocket), добавлен workflow проверки и деплоя `.github/workflows/deploy-seorost.yml`.

## Что сделано
- Прочитаны `GLOBAL_RULES.md`, `CHANGELOG.md` и `docs/SEO-PIPELINE-SPRAVKA.md`.
- Собрана первичная семантика через Yandex Wordstat (регион 225, РФ) и создан `projects/seorost/content-plan.json` (12 стартовых статей).
- По скриншоту админки зафиксирован стек: WordPress, Astra, Elementor, Yoast SEO, WP Rocket.
- Пользователь добавил 4 секрета `SEOROST_*` в GitHub Secrets; SSH открыт.
- Создан `.github/workflows/deploy-seorost.yml` с режимами `check` (безопасная проверка подключения SFTP/FTP) и `deploy` (выгрузка `page-*.php`).

## Открытые вопросы
- Проверить прогон `.github/workflows/deploy-seorost.yml` в режиме `check`.
- Актуализировать обновлённые цифры и офферы сайта в `projects/seorost/site-profile.md`.

## Следующий шаг
1. Запустить `Deploy SEOROST (WordPress)` в GitHub Actions в режиме `check` и убедиться, что подключение к `SEOROST_WP_THEME_PATH` работает.
2. Зафиксировать актуальные цифры сайта и приступить к первой статье `geo-prodvizhenie-v-neirosetyah`.
