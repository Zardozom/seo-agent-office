# Справка по системе SEO Agent Office для ИИ-агентов

Источник: форк [skorohodovromaclaude920-jpg/seo-agent-office](https://github.com/skorohodovromaclaude920-jpg/seo-agent-office) в рабочем репозитории проекта [Zardozom/seo-agent-office](https://github.com/Zardozom/seo-agent-office).

## 1. Назначение системы и архитектура офиса

SEO Agent Office — плагин Cursor и набор Python/Node-утилит, реализующий автономный офис из 13 ИИ-агентов (плюс дополнительная роль Вики для превью-карточек) для создания, вёрстки, публикации и индексации SEO-лонгридов на WordPress.

- **Оркестратор:** Директор (`director`) управляет цепочкой, запускает роли отдельными задачами (Task / `generalPurpose`), склеивает фрагменты и проверяет маркеры handoff.
- **Главное правило:** один агент не имеет права выполнять весь пайплайн в одиночку; каждая роль запускается отдельной задачей.
- **Механизм передачи данных:** runtime-файл `.cursor/nero-network-handoff.md` и директория `.cursor/nero-network-fragments/` (`kolya.md`, `artyom.md`, `alina.md`, `boris.md`, `qa.md`, `lenya.md`).

## 2. Быстрый старт и конфигурация

1. Выполнить `python3 scripts/setup.py` — скрипт создаст `.env`, `shared/hosting-credentials.local` и `shared/site-profile.md`.
2. Проверить локальную конфигурацию: `python3 scripts/check-config.py --local`.
3. Проверить сетевые доступы (сайт, FTP, SSH): `python3 scripts/check-config.py --local --network`.
4. Проверить параметры индексации: `python3 scripts/check-config.py --local --indexing`.

Без файла `shared/site-profile.md` Директор обязан остановить запуск. Если в `.env` нет доступов WordPress, пайплайн работает в локальном режиме и останавливается на готовом файле `page-{slug}.php`.

## 3. Режимы работы и управление темами

- **Режим контент-плана (по умолчанию):** очередь на 60 статей (`shared/content-plan-60.source.csv` -> `shared/content-plan-60.json`), управление через `python3 scripts/content-plan.py sync` и `python3 scripts/content-plan.py next --claim`. Кирилл в этом режиме не запускается.
- **Режим «новость дня»:** запускается Кирилл (`kirill`), ищет актуальный инфоповод, проверяет спрос и дубли по `shared/kirill-news-ledger.md`.

## 4. Матрица ролей, навыков и файлов

- **Агенты (`agents/`):** `director.md`, `kirill.md`, `seo-kolya.md`, `artyom.md`, `zhenya.md`, `artur.md`, `alina.md`, `boris.md`, `natasha.md`, `vika.md`, `yura.md`, `qa.md`, `lenya.md`, `webmaster.md`.
- **Команды (`commands/`):** `nero-e2e-page.md`, `nero-news-kirill.md`, `nero-seo-task.md`, `nero-hero-alina.md`, `nero-block-boris.md`, `nero-page-natasha.md`, `nero-publish-yura.md`, `nero-index-webmaster.md`.
- **Правила (`rules/`):** `nero-network-office.mdc`, `nero-network-shared-bank.mdc`, `russian-only.mdc`, `site-context.mdc`.
- **Навыки (`skills/`):** 14 ролевых skill-пакетов + `indexlift-seo-auditor` (Node.js 18+).

## 5. Пошаговый пайплайн и параллельные блоки

1. **Этап 0 — Директор (`director`):** проверяет `shared/site-profile.md`, сбрасывает handoff, берёт тему из `content-plan.py` или запускает Кирилла.
2. **Этап 1 — Кирилл (`kirill`):** находит инфоповод, проверяет спрос и дубли (только в режиме «новость дня»).
3. **Этап 2A (Параллель 1) — Коля (`seo-kolya`):** собирает SEO-ядро, метаданные и структуру статьи в `kolya.md`.
4. **Этап 2B (Параллель 1) — Артём (`artyom`):** проводит research (факты, источники, конкуренты) в `artyom.md`.
5. **Этап 3 — Женя (`zhenya`):** пишет полный SEO-лонгрид объёмом 8 000–20 000+ знаков.
6. **Этап 4 — Артур (`artur`):** интегрирует CTA и рекламные блоки из `.env`.
7. **Этап 5A (Параллель 2) — Алина (`alina`):** создаёт интерактивную hero-секцию в `alina.md`.
8. **Этап 5B (Параллель 2) — Борис (`boris`):** создаёт визуальный блок внутри тела статьи в `boris.md`.
9. **Этап 6 — Наташа (`natasha`):** собирает финальный шаблон `page-{slug}.php`.
10. **Этап 6B (опционально) — Вика (`vika`):** готовит превью-карточку для хаба `/blog/`.
11. **Gate — Директор:** запускает `python3 scripts/validate-longread-page.py --slug {slug} --file page-{slug}.php` (требуется exit 0) и сверяет с `shared/longread-visual-spec.md`.
12. **Этап 7 — Юра (`yura`):** выгружает `page-{slug}.php` через SSH/SCP/SFTP (FTP — только фолбэк), обновляет хаб `/blog/` и журналы `shared/published-pages.md`, `shared/blog-published-slugs.json`.
13. **Этап 8A (Параллель 3) — Макс (`qa`):** проверяет живую страницу в браузере, пишет в `qa.md`.
14. **Этап 8B (Параллель 3) — Лёня (`lenya`):** проводит SEO/GEO-аудит через IndexLift, пишет в `lenya.md`.
15. **Этап 9 — Соня (`webmaster`):** после зелёного статуса QA и SEO отправляет URL в IndexNow, Яндекс Вебмастер и GSC, фиксирует в `shared/indexing-ledger.md`.

## 6. Ограничения, когда запускать и когда не запускать

- **Когда запускать:** серийное производство глубоких SEO-лонгридов (8 000–20 000+ знаков) под WordPress, автоматический выпуск по расписанию (2–3 раза в день).
- **Когда не запускать:** короткие новости и заметки, правки главной страницы и коммерческих лендингов вне блога, публикации для Яндекс Дзен (`/dzen/` строго вне пайплайна), отсутствие `shared/site-profile.md`.
- **Технические запреты:** WordPress REST API запрещён для страниц со `<script>` и `<canvas>`; запрещён Tailwind CDN на проде; запрещено коммитить `.env`, `hosting-credentials.local` и runtime handoff.

## 7. Публикация, CTA-секреты и экономика

- **Секреты:** хранятся только в `.env` в корне репозитория и `shared/hosting-credentials.local`; Cursor Cloud Secrets не используются.
- **CTA на проде:** перед публикацией или после смены CTA запускается `python3 scripts/sync-cta-secrets-to-hosting.py`.
- **Ориентиры по экономике:** 13 агентских вызовов на 1 лонгрид (параллельные пары ускоряют время прогона, но сохраняют расход токенов), опциональный self-hosted worker для Wordstat/SSH/Node, бесплатный локальный режим без выгрузки на хостинг.

## 8. Автоматизация в Cursor Cloud и Git-гигиена

- Перед каждым запуском Automation обязательно выполнять `git fetch`, `checkout main`, `pull --ff-only`.
- Рекомендуемый cron: `0 9,14,19 * * *` (3x/день) или `0 9,15 * * *` (2x/день).
- В Git коммитятся только устойчивые артефакты: правила, скрипты, журналы (`shared/published-pages.md`, `shared/indexing-ledger.md`, `shared/content-plan-60.json`) и `page-{slug}.php`.

## 9. Протокол межсеансовой синхронизации проекта

1. В начале каждого чата до любых действий читать `CHANGELOG.md` в репозитории `Zardozom/seo-agent-office`.
2. После любого изменения обновлять `CHANGELOG.md` в том же ответе (с соблюдением протокола подтверждения записи в GitHub).
3. В конце ответа после коммита писать: «Журнал в GitHub обновлён» и ссылку на коммит.
4. Все упоминания репозиториев, файлов, веток, коммитов, GitHub Actions, страниц сайта и внешних сервисов всегда отдавать кликабельными Markdown-ссылками.
