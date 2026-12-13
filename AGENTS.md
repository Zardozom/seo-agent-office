# Nero Network Office Page Cloud Instructions

Язык работы: русский.

## Профиль сайта

Перед пайплайном проверь `shared/site-profile.md`. Если файла нет, остановись и попроси выполнить `python3 scripts/setup.py`.

Бренд, ниша, адрес сайта, путь блога, цвет и CTA берутся из `shared/site-profile.md` и `.env`. Каталог `examples/reference-longread/` — эталон готовой страницы. Нишу и факты оттуда в новую статью не переносить.

Если в `.env` нет доступов WordPress, страница остаётся локальным файлом `page-{slug}.php`. Юра в этом случае не публикует.

## Главное правило

Для полной страницы-лонгрида **нельзя** выполнять ролевую работу одним Cloud Agent.

Текущий Cloud Agent работает как **Директор-оркестратор**. `director` — это не отдельный субагент пайплайна, поэтому **не вызывай отдельный Task или команду с именем director**.

Директор запускает роли:

`kirill → seo-kolya || artyom → zhenya → artur → alina || boris → natasha → yura → qa || lenya → webmaster`

Если Cloud API не принимает имена `kirill`, `seo-kolya`, `artyom` и т.д. как `Task` types, используй **fallback через отдельные `generalPurpose` Task**:

- каждый `generalPurpose` Task получает **короткий контракт роли**: имя роли, входной файл/фрагмент, точный маркер результата, запреты и путь к `agents/<role>.md`;
- если у роли есть skill, передай **путь** `skills/<skill>/SKILL.md` и только критичные выдержки для текущего шага; полный текст skill не копируй без необходимости;
- один `generalPurpose` Task = одна роль, один блок handoff/fragment;
- параллельные пары всё равно запускаются отдельными Task, а не выполняются parent-agent.

Если недоступен даже `generalPurpose` Task или среда вообще не даёт запускать отдельные Task, нужно **остановиться с блокером**:

`❌ БЛОКЕР: Cloud Agent не может запускать отдельные Task/subagents даже через generalPurpose. Не выполняю single-agent pipeline.`

## Яндекс Дзен (на каждый запуск)

Страница `${DZEN_PAGE_PATH:-/dzen/}` — **вне пайплайна**: только автопубликация владельца в Дзен.

Директор передаёт во **все** Task ролей и проверяет в финале:

- не публиковать контент офиса на Дзен;
- не ставить ссылки на `/dzen/` и не упоминать канал Дзен;
- SEO-статьи — только **посты** блога WordPress; CTA — на главную и env.

Полный текст: `rules/site-context.mdc` (раздел «Запрет: канал Дзен»).

## Что считать ошибкой

- Ссылки на `/dzen/`, упоминания Яндекс Дзен или публикация «для Дзена» через пайплайн.
- Parent Cloud Agent сам пишет лонгрид вместо отдельного Task `zhenya` / `generalPurpose` с ролью Жени.
- Parent Cloud Agent сам делает hero вместо отдельного Task `alina` / `generalPurpose` с ролью Алины.
- Parent Cloud Agent сам делает блок статьи вместо отдельного Task `boris` / `generalPurpose` с ролью Бориса.
- Parent Cloud Agent сам верстает страницу вместо отдельного Task `natasha` / `generalPurpose` с ролью Наташи.
- Parent Cloud Agent сам вставляет рекламу вместо отдельного Task `artur` / `generalPurpose` с ролью Артура.
- Cloud Agent публикует без блока `=== ЮРА (ПУБЛИКАЦИЯ) ===`.
- Cloud Agent создаёт короткую статью вместо лонгрида 8k–20k+ знаков.

## Семантическое ядро и очередь тем

Перед запуском **нового лонгрида** (если пользователь не дал другую тему и не просит «новость дня») директор обязан:

1. **`python3 scripts/topic-journal.py next`** — sync очереди с `published-pages.md`, следующая `pending`, сверка с `60-article-topics-maslow.html`. Exit ≠ 0 → блокер.
2. **`python3 scripts/topic-journal.py check --slug {slug}`** перед лонгридом — защита от дублей.
3. Зафиксировать в handoff: очередь, `#NN`, кластер `YD-XXX`, H1, семена, slug из вывода `next`.
4. После Юры: **`python3 scripts/topic-journal.py mark-published --slug {slug} --url {url} [--queue N]`** (или вручную оба журнала, если скрипт недоступен).

Справочники ядра (Wordstat 2026-05-29): **`shared/semantic-core/reklamnoe-agentstvo-yandex-direct-2026-05-29/`** — `index.html` (ядро), `60-article-topics-maslow.html` (60 тем), CSV/XLSX; очередь пайплайна — `shared/semantic-core/content-plan-queue.md`; см. `shared/semantic-core/README.md`.

Коля уточняет семантику через Wordstat, но **не меняет** выбранную тему очереди без решения директора/владельца.

## Handoff

Данные между ролями идут через:

- `.cursor/nero-network-handoff.md`
- `.cursor/nero-network-fragments/`

Параллельные роли пишут только во фрагменты:

- `kolya.md`
- `artyom.md`
- `alina.md`
- `boris.md`
- `qa.md`
- `lenya.md`

Директор переносит фрагменты в handoff и проверяет маркеры:

- `=== КИРИЛЛ (НОВОСТЬ ДНЯ) ===`
- `=== КОЛЯ (SEO-ЯДРО) ===`
- `=== АРТЁМ (RESEARCH) ===`
- `=== ЖЕНЯ (ЛОНГРИД) ===`
- `=== АРТУР (CTA И РЕКЛАМА) ===`
- `=== АЛИНА (HERO) ===`
- `=== БОРИС (БЛОК СТАТЬИ, НЕ HERO) ===`
- `=== НАТАША (HTML СТРАНИЦЫ) ===`
- `=== ЮРА (ПУБЛИКАЦИЯ) ===`
- `=== МАКС (QA) ===`
- `=== ЛЁНЯ (SEO-АУДИТ) ===`
- `=== СОНЯ (ИНДЕКСАЦИЯ) ===`

## Публикация

Юра публикует только через SSH/SCP/SFTP/FTP как `page-{slug}.php` в активную тему `${WP_THEME_SLUG}`.
В Cursor Cloud сначала использовать SSH/SCP/SFTP; FTP использовать только если SSH/SCP/SFTP недоступны.
WordPress API / REST API / MCP blob flow для страниц с `<script>` и `<canvas>` запрещён.

Секреты — **только** из **`.env` в корне этого репозитория** (и локально `shared/hosting-credentials.local`). **Не** использовать Cursor Cloud Secrets (на VM могут быть ключи других проектов). Политика: **`shared/env-credentials-policy.md`**. Не печатать секреты в ответах, PR, handoff или логах.

## Контент-план (60 статей)

Перед автоматизацией из GitHub репозитория Директор **обязан** прочитать:

- `shared/content-plan-registry.md` — как устроена память плана
- `python3 scripts/content-plan.py sync` — актуальные статусы
- `python3 scripts/content-plan.py next --claim` — какую тему писать **следующей** (если не режим «новость дня»)

Источник тем: `shared/content-plan-60.source.csv` → `shared/content-plan-60.json`. После публикации Юра обновляет `published-pages.md`, `blog-published-slugs.json`; `deploy.py` вызывает `content-plan.py mark-published`.

**Gate блога (Директор до Юры):** `shared/longread-visual-spec.md` + `python3 scripts/validate-longread-page.py --slug {slug} --file page-{slug}.php` → exit 0.

## Git hygiene

`.cursor/nero-network-handoff.md` и `.cursor/nero-network-fragments/` — runtime-файлы пайплайна. Их можно создавать и читать во время автоматизации, но **нельзя коммитить** в Git/PR.

В коммит должны попадать только устойчивые артефакты:

- обновления правил/skills/agents;
- журналы `shared/published-pages.md`, `shared/session-handoff.md`, `shared/kirill-news-ledger.md`, `shared/indexing-ledger.md`;
- реестр контент-плана: `shared/content-plan-60.source.csv`, `shared/content-plan-60.json`, `shared/content-plan-registry.md`;
- если страница опубликована, воспроизводимый шаблон `page-{slug}.php` в корне репозитория или путь, принятый в проекте.

## Cursor Cloud specific instructions

**Перед каждым запуском Automation:** подтянуть `origin/main` (`git fetch`, `checkout main`, `pull --ff-only`) — абзац в `shared/cloud-automation-prompt.md`. Журналы и контент-план — только после успешного pull.

Это **не** монорепо с локальным `npm run dev` или Docker: репозиторий — Cursor-плагин + Python-утилиты + подпроект IndexLift. Отдельные «сервисы на localhost» не поднимаются; E2E опирается на **удалённый WordPress**, FTP/SSH и Cursor Task/subagents.

### Среда

- **Python 3** (в VM обычно 3.12+): `scripts/first-run.py`, `scripts/check-config.py`, линтеры лонгрида, индексация.
- **Node.js 18+**: только каталог `skills/indexlift-seo-auditor/` (`npm install`, `npm run audit`).
- **`paramiko`** (не в репозитории): для `python scripts/check-config.py --local --network` и SSH в `shared/deploy.py`. Если SSH-проверка падает с «paramiko is not installed», один раз: `pip install --user paramiko` (PATH: `~/.local/bin` при необходимости).

### Проверки после старта VM (см. также `README.md`, `SETUP.md`)

| Действие | Команда |
| --- | --- |
| Локальные шаблоны конфига | `python3 scripts/first-run.py` (идемпотентно, не перезаписывает существующие `.env`) |
| Следующая тема / sync журнала | `python3 scripts/topic-journal.py next` (или `sync`, `check --slug`, `mark-published`) |
| Валидация env без сети | `python3 scripts/check-config.py --local` |
| Env индексации (Соня) | `python3 scripts/check-config.py --local --indexing` |
| Сайт + FTP + SSH | `python3 scripts/check-config.py --local --network` |
| Линт markdown в PHP-шаблоне | `python3 scripts/lint-longread-markdown.py <path-to-page-php>` |
| Аббревиатуры в заголовках / ссылки «#NN» | `python3 scripts/lint-longread-copy.py` + `shared/copywriting-language-rules.md`; allowlist URL: `python3 scripts/published-internal-links.py` |
| Блок «Читайте также» | `shared/longread-related-materials-block.md`, `includes/aura-longread-related-block.php`, `python3 scripts/lint-longread-related.py` |
| Хаб «Блог» `/blog/` | `shared/blog-index.md`, `page-blog.php`, `python3 scripts/sync-blog-index.py` (после каждой публикации — Юра) |
| Лонгрид на проде (без Tailwind CDN) | `python3 scripts/check-longread-performance.py --url <live-longread-url>` — для главной часто FAIL (не лонгрид); берите URL из `shared/published-pages.md` |
| Проверка полноты пайплайна (Директор) | `python3 scripts/director-post-pipeline-check.py --handoff .cursor/nero-network-handoff.md --url … --slug …` — см. `shared/director-post-pipeline-audit.md` |
| SEO-аудит (Лёня) | `cd skills/indexlift-seo-auditor && npm run audit` или `node scripts/run-audit.js --url … --tier quick --engines google,yandex --output ./deliverables/` |

Секреты — **только** `.env` этого репо (+ локально `hosting-credentials.local`). **Не** Cloud Secrets. Скрипты: `shared/credentials.py`, `check-config.py` — только файлы проекта.

**CTA на проде:** PHP не читает `.env` с git. Перед публикацией или после смены CTA: `python3 scripts/sync-cta-secrets-to-hosting.py` (берёт значения из **`.env` репо**), затем заливка `page-{slug}.php` и при необходимости `aura-longread-cta-env.php`.

### Публикация и «приложение»

Живое приложение — **сайт на хостинге**, не процесс в workspace. Пайплайн страниц запускается промптом в Cursor/Cloud Agent (см. `commands/nero-e2e-page.md`), с оркестрацией через handoff; полный лонгрид **нельзя** собирать одним агентом без отдельных Task (см. «Главное правило» выше).

### Сборка CSS лонгрида

Репозиторий `aura-designer-main` **не** vendored. При правках utility-классов оболочки — внешняя сборка `npm run build:aura-longread` и коммит `wordpress-theme/assets/css/aura-longread.css` (`shared/longread-performance.md`).
