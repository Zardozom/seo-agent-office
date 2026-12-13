# Где хранить доступы к хостингу

**Политика (обязательно):** `shared/env-credentials-policy.md`

## Источники (только эти)

| Файл | Назначение |
|------|------------|
| **`<PROJECT_ROOT>/.env`** | Основной источник для Cloud Agent **этого** репозитория и локальных скриптов |
| **`shared/hosting-credentials.local`** | Локальный fallback (в `.gitignore`, не коммитить) |

Шаблоны имён: **`.env.example`**, **`shared/hosting-credentials.env.example`**.

## Запрещено

- **Cursor Cloud Secrets** — не использовать: на VM могут подмешаться переменные **других проектов**.
- Не полагаться на `os.environ` процесса Cloud Agent для паролей и API-ключей.

## Кто читает

`shared/credentials.py`, `scripts/check-config.py`, `scripts/submit-indexing.py`, `shared/deploy.py` — только `.env` + при необходимости `hosting-credentials.local`.

Агент **Юра** и **Соня** перед работой проверяют наличие полей через `check-config.py`. Если пусто — блокер: «заполните `.env` в корне репо», **не** «добавьте Cloud Secrets».

## Список полей

См. **`shared/hosting-credentials.env.example`** или блок в старой версии README — те же имена (`FTP_*`, `SSH_*`, `WP_SITE_URL`, `INDEXNOW_*`, `YANDEX_WEBMASTER_*`, CTA и т.д.).

## CTA на проде

`python3 scripts/sync-cta-secrets-to-hosting.py` читает **`.env` репозитория** и заливает PHP на хостинг.
