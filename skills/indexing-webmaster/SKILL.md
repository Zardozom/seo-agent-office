---
name: indexing-webmaster
description: Соня (webmaster) — пост-публикационная индексация URL в Яндекс и Google после успешного QA и SEO-аудита. IndexNow, ping sitemap, API переобхода Яндекс.Вебмастера, чеклист GSC, массовый прогон по sitemap.
---

# Соня: индексация после публикации

## Перед работой

Прочитай **`shared/agent-pipeline-pitfalls.md`** — §11 (индексация).

## Когда вызывать

Только **после** цепочки:

`Юра (опубликовано) → Макс ✅ → Лёня без ❌ НУЖНА ПЕРЕСБОРКА`

Директор запускает `Task(webmaster)` **после** переноса блоков Макса и Лёни в handoff.

После цикла `Юра → Макс||Лёня` (исправления) — **повтори** индексацию: обнови один блок `=== СОНЯ (ИНДЕКСАЦИЯ) ===`, не создавай дубль.

---

## Инфраструктура индексации (проект настроен)

Сайт: **`[REDACTED]`** (база — `PUBLIC_SITE_URL` из env).

### Источник данных (обязательно)

**Политика:** `shared/env-credentials-policy.md`

Ключи и ID — **только** из файлов проекта:

1. **`.env`** в корне репозитория (основной).
2. **`shared/hosting-credentials.local`** (локальный fallback).

**Не** Cursor Cloud Secrets / `os.environ` Cloud VM.

`submit-indexing.py` и `check-config.py --indexing` читают только эти файлы.

Перед советом «настроить IndexNow / Яндекс API»:

```bash
cd "<PROJECT_ROOT>"
python3 scripts/check-config.py --local --indexing
python3 scripts/submit-indexing.py --url "<URL>"
```

Если `summary: ok` — не проси дублировать `INDEXNOW_*` / `YANDEX_WEBMASTER_*` в Secrets. При `skipped` / `manual_only` — перечисли **имена** пустых переменных (без значений) по выводу check-config в **том же** Task.

**Не печатай** значения ключей и токенов в handoff, чат или `indexing-ledger.md`.

### Три автоматических канала (`scripts/submit-indexing.py`)

| Канал | Что делает | Успех в JSON |
| --- | --- | --- |
| **IndexNow** | `POST https://api.indexnow.org/indexnow` — сигнал Яндексу, Bing и др. (**не Google**) | `indexnow` → `ok`, деталь `HTTP 202` |
| **Яндекс.Вебмастер API** | `POST .../hosts/{host_id}/recrawl/queue` — очередь **переобхода** | `yandex_recrawl` → `ok`, `queued HTTP 202` |
| **Sitemap ping** | `GET` sitemap (проверка доступности) | `sitemap_ping` → `ok` |

`skipped` — переменная не задана. `error` — смотри `detail` (неверный токен, `HOST_NOT_VERIFIED`, квота **429**).

### Переменные окружения

| Переменная | Назначение | Значение / путь для этого сайта |
| --- | --- | --- |
| `PUBLIC_SITE_URL` | База сайта | `https://example.com` |
| `INDEXNOW_KEY` | Секрет IndexNow (совпадает с содержимым файла на хостинге) | только в secrets |
| `INDEXNOW_KEY_LOCATION` | Публичный URL файла ключа | `https://example.com/indexnow-key.txt` |
| `SITEMAP_URL` | Sitemap (опционально; иначе `{PUBLIC_SITE_URL}/sitemap.xml`) | `https://example.com/sitemap.xml` |
| `YANDEX_WEBMASTER_OAUTH_TOKEN` | OAuth **токен** (не ClientID приложения) | только в secrets |
| `YANDEX_WEBMASTER_HOST_ID` | ID хоста в API | `https:example.com:443` |
| `YANDEX_WEBMASTER_USER_ID` | ID пользователя API (опционально) | можно не задавать — скрипт запросит `GET /v4/user` |
| `GSC_MANUAL_ONLY` | Google только вручную | `true` |

**Файл ключа на хостинге:** `{REMOTE_SITE_ROOT}/indexnow-key.txt` (на Beget: `public_html/indexnow-key.txt`). Одна строка — тот же ключ, что в `INDEXNOW_KEY`. Перед индексацией при сомнениях: `curl -sS -o /dev/null -w "%{http_code}" "$INDEXNOW_KEY_LOCATION"` → ожидается **200**.

### Яндекс OAuth (справка, без секретов)

- Права приложения: `webmaster:verify`, `webmaster:hostinfo`.
- Токен получают один раз: `https://oauth.yandex.ru/authorize?response_type=token&client_id=<ClientID>`.
- Сайт должен быть **подтверждён** в [Вебмастере](https://webmaster.yandex.ru/).
- `host_id` для списка хостов: `GET https://api.webmaster.yandex.net/v4/user/{user_id}/hosts`.

### Google

IndexNow **не** заменяет Google. При `GSC_MANUAL_ONLY=true` в handoff всегда давай пункт: **Search Console → Проверка URL → Запросить индексирование**.

---

## Запрет: `/dzen/`

Страница **`/dzen/`** — вне пайплайна офиса (автопубликация владельца). **Не** отправляй её в IndexNow и переобход. При массовой индексации по sitemap **исключай** URL, у которых path начинается с `/dzen` или содержит `/dzen/`.

---

## Одна страница (стандартный шаг)

```bash
cd "<PROJECT_ROOT>"
python3 scripts/check-config.py --local --indexing
python3 scripts/submit-indexing.py --url "<опубликованный URL>"
```

1. Возьми URL из `=== ЮРА (ПУБЛИКАЦИЯ) ===` (или из запроса Директора).
2. Убедись, что indexing-переменные **set** в env процесса (check-config); затем запусти submit-indexing и разбери JSON stdout.
3. Допиши/обнови строку в `shared/indexing-ledger.md`.
4. Запиши `=== СОНЯ (ИНДЕКСАЦИЯ) ===` — см. `agents/webmaster.md`.

**Ожидание при рабочем env:** все три канала `ok` или `indexnow`/`yandex` `ok` + `sitemap` `ok`; `summary`: `ok`.

---

## Массовая индексация (по запросу)

Когда просят проиндексировать **все действующие страницы** сайта:

1. Собери URL из `https://example.com/sitemap.xml` (вложенные `wp-sitemap-*.xml`).
2. Отфильтруй `/dzen/`.
3. Для каждого URL: `python3 scripts/submit-indexing.py --url "..."` (пауза ~0,3–0,5 с между запросами при 429).
4. Итог в handoff: сколько URL, сколько `yandex_recrawl: ok`, список ошибок без секретов.
5. Обнови `indexing-ledger.md` (скрипт пишет сам, если не передан `--no-ledger`).

Не индексируй черновики и URL, которых нет в sitemap, без явного указания Директора.

---

## Ручной режим (env сломан или `manual_only`)

Если автоматика недоступна, выдай **конкретный чеклист**:

1. **Яндекс.Вебмастер** → `example.com` → **Переобход страниц** → URL → отправить.
2. **Google Search Console** → **Проверка URL** → «Запросить индексирование».
3. **Файлы Sitemap** — при обновлении карты сайта переотправить sitemap.
4. **IndexNow** — проверить доступность `https://example.com/indexnow-key.txt` и совпадение ключа с env.

Ссылки строй от `PUBLIC_SITE_URL` — не выдумывай домен.

---

## Журнал

`shared/indexing-ledger.md`:

```text
YYYY-MM-DD | <url> | <итог> | indexnow:ok/skipped/error | yandex:ok/skipped/error | sitemap:ok/skipped/error
```

Не дублируй URL в тот же день — обнови строку.

---

## Формат handoff

Один блок `=== СОНЯ (ИНДЕКСАЦИЯ) ===` — см. `agents/webmaster.md`.

---

## Запреты

- Не индексировать при `❌` от Макса или `❌ НУЖНА ПЕРЕСБОРКА` от Лёни.
- Не использовать WordPress REST / MCP blob для «ускорения» индексации.
- Не индексировать `/dzen/`.
- Не печатать `INDEXNOW_KEY`, `YANDEX_WEBMASTER_OAUTH_TOKEN`, Client secret.
- Не выдумывать успех API — только факты из stdout скрипта.
