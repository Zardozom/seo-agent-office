# CHANGELOG — SEO Agent Office (Zardozom)

Журнал синхронизации всех сеансов проекта «SEO и статьи для сайтов».

## Правила ведения журнала
1. В начале каждого чата до любых действий прочитать `CHANGELOG.md` через коннектор GitHub.
2. После любого изменения обновить `CHANGELOG.md` в GitHub.
3. В конце ответа после коммита указать: «Журнал в GitHub обновлён» и ссылку на коммит.
4. Перед стартом чата сначала читать GitHub.
5. После каждого чата записывать историю сеанса, поиск и компьютер в `sessions/`. Задача: [TASKS.md](TASKS.md).

---

## 2027-01-02
- Илья написал «отправь все в гитхаб». Интерактивная презентация КП сохранена в [projects/seorost/offers/seo-articles/index.html](projects/seorost/offers/seo-articles/index.html) и [projects/seorost/offers/seo-articles/README.md](projects/seorost/offers/seo-articles/README.md). Сайт не публиковался.
- Записан сеанс отправки: [sessions/2027-01-02-offer-to-github.md](sessions/2027-01-02-offer-to-github.md).
- Общий журнал сеансов остаётся в `Zardozom/seo-agent-office`. Отдельный репозиторий не создавался: журнал проекта уже существует.
- Добавлена постоянная задача синхронизации чатов: [TASKS.md](TASKS.md).
- Записаны сеансы чата про интерактивное КП: [sessions/2027-01-02-kp-seo-presentation.md](sessions/2027-01-02-kp-seo-presentation.md) и [sessions/2027-01-02-session-sync.md](sessions/2027-01-02-session-sync.md).
- Веб-презентация КП собрана локально и ждёт согласования. В этот коммит файлы оффера не входили. Сайт не публиковался.
- Секреты в репозиторий не записывались.

## 2026-12-30
- Automation Grok (cron 07:04 UTC / 10:04 МСК): статья #3 [chastnyi-seo-specialist-ili-agentstvo](projects/seorost/pages/page-chastnyi-seo-specialist-ili-agentstvo.php) написана из `planned`, статус → `grok_done`. Hero: SVG-весы «частник vs команда»; body: подбор формата по 5 критериям, CTA `https://seorost.ru/#contacts`; JSON-LD, FAQ, `.sr-page`. Карточка в [page-blog.php](projects/seorost/pages/page-blog.php), отчёт в [grok-tasks.md](projects/seorost/grok-tasks.md). В очереди осталось 9 `planned` — пополнение тем не требовалось (порог ≤2).

## 2026-12-28
- Контроль T+2 больше не спрашивает подтверждение: Perplexity сам пишет статус и журнал и отдаёт только отчёт. Правило внесено в [PIPELINE-SYNC.md](projects/seorost/PIPELINE-SYNC.md).
- Контроль T+2 (12:00 МСК, запись 13:04): статья #2 [stoimost-seo-prodvizheniya-saita](https://seorost.ru/stoimost-seo-prodvizheniya-saita/) переведена из `grok_done` в `published_verified`. В [page-stoimost-seo-prodvizheniya-saita.php](projects/seorost/pages/page-stoimost-seo-prodvizheniya-saita.php) `<style id="seorost-isolated-css">` сразу после `wp_head()`; схема «6 слоёв сметы» в `.sr-hero` и вилка «тип × конкуренция» с CTA `https://seorost.ru/#contacts` на месте. Канонический URL после сброса кэша WP Rocket отдаёт те же блоки (`Last-Modified` 13:03 МСК). IndexNow повторно ответил 200. Индексацию в Search Console не проверял: окно 09–10.01.2027 ещё не наступило.
- Кэш WP Rocket для страниц `page-*.php` теперь сбрасывается в [.github/workflows/deploy-seorost.yml](.github/workflows/deploy-seorost.yml) после выгрузки шаблона и отдельным режимом `purge-cache`. Канонический URL статьи #2 отдавал HTML от 10:34 МСК, без анимации.
- T+0: статья #2 [stoimost-seo-prodvizheniya-saita](projects/seorost/pages/page-stoimost-seo-prodvizheniya-saita.php) написана и переведена в `ready_for_grok`. Карточка добавлена в [page-blog.php](projects/seorost/pages/page-blog.php), ТЗ для Grok — в [grok-tasks.md](projects/seorost/grok-tasks.md). Wordstat РФ по «seo продвижение сайта цена» обновлён с 613 до 502 (съём 28.12.2026). Анимацию не добавлял: её делает Grok.

## 2026-12-26
- Контроль T+2 (12:00 МСК): статья #1 [geo-prodvizhenie-v-neirosetyah](https://seorost.ru/geo-prodvizhenie-v-neirosetyah/) переведена из `grok_done` в `published_verified`. В [page-geo-prodvizhenie-v-neirosetyah.php](projects/seorost/pages/page-geo-prodvizhenie-v-neirosetyah.php) `<style id="seorost-isolated-css">` сразу после `wp_head()`; SVG-анимация в `.sr-hero` и чек-лист из 6 переключателей с CTA на месте. Индексацию не проверял: окно 09–10.01.2027 ещё не наступило.

## 2026-12-25
- Инициализирован проект сайта [seorost.ru](https://seorost.ru/) в папке [projects/seorost/](projects/seorost/): созданы `site-profile.md`, `content-plan.json` (12 статей на основе первичной семантики Yandex Wordstat) и `session-handoff.md`.
- Подтверждён стек [seorost.ru](https://seorost.ru/) (WordPress, Astra, Elementor, Yoast SEO, WP Rocket, открыт SSH), обновлён `projects/seorost/site-profile.md` и добавлен workflow деплоя [.github/workflows/deploy-seorost.yml](.github/workflows/deploy-seorost.yml).
- Подключение GitHub Actions → Beget успешно проверено; в [.github/workflows/deploy-seorost.yml](.github/workflows/deploy-seorost.yml) добавлены режим `sync-site` (автоснимок живого сайта в `projects/seorost/live-snapshot.md`) и автосоздание страниц WordPress через REST API.
- Актуализирован `projects/seorost/site-profile.md` по `live-snapshot.md` (`от 59,9 тыс. ₽`, `18 лет опыта`, `ТОП-100 Яндекса`, `Max`), опубликованы хаб [page-blog.php](projects/seorost/pages/page-blog.php) и 1-я статья [page-geo-prodvizhenie-v-neirosetyah.php](projects/seorost/pages/page-geo-prodvizhenie-v-neirosetyah.php).
- Устранена системная ошибка контраста CSS (перенос `<style>` после `wp_head()` + изоляция `.sr-page` от Astra/Elementor), подключены `llms.txt` и авто-IndexNow (Яндекс + Bing/ChatGPT), зафиксировано разделение ролей Perplexity + Grok Build/Grok Bot (Composer 2.5) для анимаций и браузерного QA.
- Исправлены контраст кнопок в CTA-блоке (`body.sr-page a.sr-btn` / `a.sr-btn-sec` -> белый текст) и перенос длинных строк в правом блоке «Содержание» (`page-geo-prodvizhenie-v-neirosetyah.php`).
- Внедрён регламент автономной синхронизации Perplexity ↔ Grok Build (`T+0 / T+1ч / T+2ч`): `content-plan.json`, `grok-tasks.md`, `PIPELINE-SYNC.md`.
- Страница GEO: hero SVG + чек-лист (`5b176fe`); прод [#51702370158](https://github.com/Zardozom/seo-agent-office/actions/runs/51702370158); браузерный QA PASS.
- Automation Grok (Composer 2.5): промпт `projects/seorost/automation/`, Terraform `infrastructure/cursor-automation-seorost-grok/`, cron **ежедневно 11:00 МСК** (`0 8 * * *`); включение в Cursor — UI или `CURSOR_TOKEN` + `terraform apply`.

## 2026-12-24
- Создан форк исходного репозитория [skorohodovromaclaude920-jpg/seo-agent-office](https://github.com/skorohodovromaclaude920-jpg/seo-agent-office) в [Zardozom/seo-agent-office](https://github.com/Zardozom/seo-agent-office).
- Изучена полная структура репозитория (13 агентов + Вика, команды, правила, скрипты, навыки, схема handoff и автоматизация Cursor Cloud).
- Добавлена структурированная справка для ИИ-агентов: [docs/SEO-PIPELINE-SPRAVKA.md](docs/SEO-PIPELINE-SPRAVKA.md).
- Инициализирован единый журнал синхронизации сеансов `CHANGELOG.md`.
- Настроена еженедельная автосинхронизация с исходным репозиторием через GitHub Actions: [.github/workflows/sync-upstream.yml](.github/workflows/sync-upstream.yml) (каждый понедельник в 06:00 UTC + ручной запуск).
