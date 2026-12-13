# Политика секретов (все роли и Cloud Agents)

## Правило

Ключи, пароли, токены, URL хостинга, CTA и прочие чувствительные данные для **этого** репозитория берутся **только** из файлов проекта:

| Источник | Когда |
|----------|--------|
| **`<PROJECT_ROOT>/.env`** | Основной источник (локально и в Cloud Agent для этого репо) |
| **`shared/hosting-credentials.local`** | Только локальный fallback (не коммитить) |

## Запрещено

- **Cursor Cloud Secrets** / Secrets в дашборде Cursor — **не использовать**. На VM Cloud Agent переменные из Secrets общие для аккаунта и могут подмешать ключи **других проектов**.
- Не читать `os.environ` как источник секретов в скриптах и не полагаться на «секреты уже в окружении VM».
- Не копировать значения секретов в handoff, PR, чат, логи.

## Для агентов

Перед публикацией, индексацией, FTP/SSH:

1. Убедиться, что в **`.env` репозитория** заполнены нужные переменные (шаблон: `.env.example`, `shared/hosting-credentials.env.example`).
2. Скрипты: `shared/credentials.py`, `scripts/check-config.py`, `scripts/submit-indexing.py` — только файлы выше.
3. Если переменной нет — **блокер** с просьбой добавить в `.env` этого репо, **не** «добавьте в Cloud Secrets».

## CTA на хостинге

PHP на сервере не видит `.env` из git. Для кнопок на проде: `python3 scripts/sync-cta-secrets-to-hosting.py` (читает **`.env` репо**, заливает `includes/aura-cta-secrets.php`).

## Проверка

```bash
python3 scripts/check-config.py --local
python3 scripts/check-config.py --local --indexing
```

Не печатают значения паролей и токенов.
