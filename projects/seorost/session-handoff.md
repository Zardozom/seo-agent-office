# Session Handoff — SEOROST (seorost.ru)

- **Дата обновления:** 2026-12-25
- **Статус:** Исправлена системная ошибка контраста CSS (перенос `<style>` после `wp_head()` + изоляция от Astra/Elementor), подключены `llms.txt` и авто-IndexNow (Яндекс + Bing/ChatGPT), зафиксировано разделение ролей между Perplexity и Grok Build/Grok Bot (Composer 2.5).

## Что сделано
- Исправлены `page-geo-prodvizhenie-v-neirosetyah.php` и `page-blog.php` — теперь светлая контрастная тема не перебивается Astra/Elementor.
- Добавлены `projects/seorost/root/llms.txt` и `projects/seorost/root/seorost-indexnow-2026.txt`.
- В `.github/workflows/deploy-seorost.yml` добавлена выгрузка `root/*` в корень сайта и авто-POST в `yandex.com/indexnow` и `api.indexnow.org/indexnow`.
- В `projects/seorost/site-profile.md` зафиксировано распределение ролей: Perplexity (SEO, текст, сборка, деплой, индексация) + Grok Build/Grok Bot Composer 2.5 (анимации Алины/Бориса и браузерный QA Макса).

## Следующий шаг
1. Проверить живые страницы https://seorost.ru/geo-prodvizhenie-v-neirosetyah/, https://seorost.ru/blog/, https://seorost.ru/llms.txt.
2. Отдать в Grok Build / Grok Bot (Composer 2.5) ТЗ на добавление интерактивной анимации (Алина + Борис) в `page-geo-prodvizhenie-v-neirosetyah.php` и браузерный QA (Макс).
3. Через 2–3 дня выпустить статью #2: `stoimost-seo-prodvizheniya-saita`.
