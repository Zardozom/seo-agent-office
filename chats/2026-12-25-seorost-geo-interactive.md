# Сеанс: GEO-страница Seorost — hero, чек-лист, устойчивость Cloud

Условия: облачный агент bc-c31b2852, репозиторий Zardozom/seo-agent-office, файл page-geo-prodvizhenie-v-neirosetyah.php, без тяжёлых библиотек.

Что искали: почему оборвался первый ход; доработка страницы (Алина hero SVG, Борис чек-лист, Макс QA).

Решение: обрыв — таймаут ~67 с на пачку параллельных MCP + возможное закрытие десктопа; правила в shared/cloud-agent-resilience.md и preferences. Hero — 2 колонки + SVG-схема RAG/Schema → 4 ИИ; перед планом GEO — 6 переключателей и %; overflow-x hidden, prefers-reduced-motion.

Изменения: projects/seorost/pages/page-geo-prodvizhenie-v-neirosetyah.php, shared/cloud-agent-resilience.md.