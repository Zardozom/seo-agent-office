# Пример Blog — Cloud Automation Setup

Инструкция для запуска пайплайна лонгридов в **Cursor Automations** (по расписанию).

**Готовые промпты (копировать в Automation):** [`shared/cloud-automation-prompt.md`](shared/cloud-automation-prompt.md)

## Что запускаем

**Режим по умолчанию:** следующая статья из **контент-плана 60** (без Кирилла).

`Коля||Артём → Женя → Артур → Алина||Борис → Наташа → Вика → [gate] → Юра → Макс||Лёня → Соня`

**Альтернатива:** «новость дня» — см. промпт B в `shared/cloud-automation-prompt.md`.

## Канонические файлы

| Путь | Назначение |
|------|------------|
| `.cursor/nero-network-handoff.md` | Handoff (runtime, не в git) |
| `.cursor/nero-network-fragments/` | Фрагменты параллельных ролей |
| `shared/content-plan-60.json` | Очередь 60 статей |
| `shared/content-plan-registry.md` | Документация плана |
| `shared/published-pages.md` | Журнал URL |
| `shared/blog-published-slugs.json` | Related-ссылки |
| `shared/indexing-ledger.md` | Соня |
| `shared/kirill-news-ledger.md` | Только режим новости дня |
| `.env` | Секреты (**не** Cloud Secrets) |
| `shared/hosting-credentials.env.example` | Шаблон имён переменных |

Скрипты темы: `python3 scripts/content-plan.py sync` → `next --claim`.

Устаревший журнал `content-plan-queue.md` / `topic-journal.py` — только если явно указано в задаче; для Automations использовать **content-plan.py**.

## Cursor docs

- [Cloud Agents setup](https://cursor.com/docs/cloud-agent/setup.md)
- [Automations](https://cursor.com/docs/cloud-agent/automations.md)
- [Self-hosted pool](https://cursor.com/docs/cloud-agent/self-hosted-pool.md)
- [MCP in Cloud Agents](https://cursor.com/docs/cloud-agent/capabilities.md#mcp-tools)

## Self-hosted worker

Нужен, если на облачной VM Cursor нет: Wordstat MCP, FTP/SSH, `.env` с ключами, Node для IndexLift.

```bash
cd "<PROJECT_ROOT>"
export CURSOR_API_KEY="YOUR_KEY"
agent worker start --pool --pool-name seo-agent-office --idle-release-timeout 600
```

## Секреты

Политика: **`shared/env-credentials-policy.md`**

- Заполните **`.env`** в корне репозитория (имена из `shared/hosting-credentials.env.example`).
- **Не** дублируйте те же ключи в Cursor Cloud Secrets (на общей VM — чужие проекты).
- Репозиторий может содержать `.env` в private clone — как решил владелец.

Проверка на worker:

```bash
python3 scripts/check-config.py --local
python3 scripts/check-config.py --local --network
python3 scripts/check-config.py --local --indexing
```

## Automation schedule

| Поле | Рекомендация |
|------|----------------|
| Repository | `seo-agent-office` |
| Branch | **`main`** |
| Cron | `0 9,14,19 * * *` (3×/день) или `0 9,15 * * *` (2×/день) |
| Worker pool | `seo-agent-office` / `nero-network` |
| Instructions | **Промпт A** из [`shared/cloud-automation-prompt.md`](shared/cloud-automation-prompt.md) |

### Обновление репо при каждом старте

В Instructions **первым абзацом** вставьте блок «Обновление репозитория» из [`shared/cloud-automation-prompt.md`](shared/cloud-automation-prompt.md) (отдельный абзац, без скрипта): `git fetch` / `checkout main` / `pull --ff-only`, очистка runtime handoff, `GIT_HEAD` в handoff.

После каждого успешного прогона — **commit + push в `main`**, иначе следующий `pull` не увидит опубликованную тему.

## Живой сайт

Публикация — **не** процесс в workspace, а `page-{slug}.php` на хостинге example.com (тема `WP_THEME_SLUG`, хаб `/blog/`).

Полный промпт, gate-валидация и git hygiene — в **`shared/cloud-automation-prompt.md`** и **`AGENTS.md`**.
