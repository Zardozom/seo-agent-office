# Реестр контент-плана (60 статей)

Единая «память» проекта для Cursor Cloud Agents: **какие темы запланированы**, **что уже опубликовано**, **что писать следующим**.

## Файлы (коммитятся в Git)

| Файл | Назначение |
|------|------------|
| `shared/content-plan-60.source.csv` | Исходный план: 60 тем, даты, slug, H1, ключ, блоки |
| `shared/content-plan-60.json` | Машиночитаемый реестр + **статус** каждой статьи |
| `shared/published-pages.md` | Журнал публикаций (Юра) |
| `shared/blog-published-slugs.json` | Slug для related-ссылок и валидации |
| `scripts/content-plan.py` | CLI: sync, next, list, mark |

## Статусы статей

| Статус | Значение |
|--------|----------|
| `planned` | В плане, ещё не начинали |
| `in_progress` | Директор/пайплайн взял тему в работу |
| `published` | Опубликовано на сайте (есть в `blog-published-slugs.json`) |
| `skipped` | Вручную пропущено (не писать) |
| `failed` | QA/публикация провалилась — нужен повтор |

## Команды

```bash
# В начале каждой Cloud-сессии (Директор)
python3 scripts/content-plan.py sync
python3 scripts/content-plan.py next --claim

# Сводка
python3 scripts/content-plan.py sync
python3 scripts/content-plan.py list
python3 scripts/content-plan.py list --status planned

# JSON для автоматизации
python3 scripts/content-plan.py next --claim --json

# После успешной публикации Юры (или автоматически из deploy.py)
python3 scripts/content-plan.py mark-published --slug reklama-apteki-yandeks-direkt

# Пропустить тему
python3 scripts/content-plan.py mark --slug SOME-SLUG --status skipped
```

## Сценарий для Директора (контент-план, не «новость дня»)

1. `sync` — подтянуть опубликованные slug из журналов.
2. `next --claim` — взять **следующую** статью по дате плана (или продолжить `in_progress`).
3. В **handoff** в блоке «Передача пайплайну» указать из вывода:
   - `SLUG`, `H1`, `keyword`, `title` (WP), `url`, `blocks`, `planned_date`
   - `ИСТОЧНИК_ТЕМЫ: content-plan-60` (не Кирилл)
4. Запустить пайплайн: `kolya || artyom → … → yura`.
5. После Юры: `mark-published --slug …` (если deploy не сделал сам).

## Сценарий «новость дня» (Кирилл)

Если пользователь просит **актуальную новость**, а не тему из плана — по-прежнему **Кирилл** + `kirill-news-ledger.md`. Контент-план **не** перезаписывается автоматически; при желании вручную `mark --status skipped` для пропущенной даты.

## Пересборка JSON из CSV

Если обновили `content-plan-60.source.csv`:

```bash
python3 scripts/content-plan.py init
python3 scripts/content-plan.py sync
```

`init` сохраняет статусы `in_progress`, `skipped`, `failed` для существующих slug.

## URL и хаб

- Базовый путь: `https://example.com/blog/{slug}/`
- Хаб: страница блога, `/blog/`
- Шаблон: `wordpress-theme/page-{slug}.php` в теме `WP_THEME_SLUG`

## Первая опубликованная статья (эталон)

- **order 1** — `reklama-zastrojshchika-yandeks-direkt` — статус `published`
