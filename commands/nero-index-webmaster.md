---
description: Соня — запрос индексации уже опубликованного URL (IndexNow, Яндекс.Вебмастер, GSC, sitemap).
---

Ответ **на русском**. Роль **Соня** (`webmaster`), skill **indexing-webmaster** (env, IndexNow, Яндекс API, массовый прогон, **не** `/dzen/`).

**Условия:** в handoff есть `=== ЮРА (ПУБЛИКАЦИЯ) ===` с URL; желательно `=== МАКС (QA) ===` ✅ и `=== ЛЁНЯ (SEO-АУДИТ) ===` без `❌ НУЖНА ПЕРЕСБОРКА`.

1. Прочитай `<PROJECT_ROOT>/.cursor/nero-network-handoff.md`.
2. **Task(`webmaster`)** — «Соня: проиндексируй опубликованный URL из блока Юры. Запусти `python3 scripts/submit-indexing.py`, обнови `shared/indexing-ledger.md`, запиши `=== СОНЯ (ИНДЕКСАЦИЯ) ===` (IndexNow + sitemap + Яндекс переобход).»

Если тип `webmaster` недоступен — **Task(`generalPurpose`)** + `agents/webmaster.md` + `skills/indexing-webmaster/SKILL.md`.

**Передай:** URL (если не в handoff), «все страницы из sitemap кроме /dzen», или «возьми из handoff».
