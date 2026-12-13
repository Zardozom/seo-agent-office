# Проверка полноты пайплайна (Директор)

Директор выполняет **после сборки страницы** (обязательно после Юры, если была публикация; после Наташи — только handoff-часть, если режим «без публикации»).

Цель: пройти **все выходы агентов** в handoff и на **live HTML** (или локальном `page-{slug}.php`) и убедиться, что нет пустых блоков, пропущенных ролей и «дыр» в CTA/FAQ.

## Когда запускать

| Момент | Что проверять |
|--------|----------------|
| **После Task(Наташа), до Юры** | Только handoff (блоки, статусы, длина лонгрида, HTML Наташи без markdown) |
| **После Task(Юра), до Task(qa)+Task(lenya)** | Handoff + live URL (**обязательно**) |
| **После цикла исправления Юры** | Повторить live + handoff |
| **Перед ответом пользователю (шаг 16)** | Handoff + live; при `--strict-qa` — блоки Макса и Лёни без ❌ |

## Автоматическая проверка

```bash
python3 scripts/director-post-pipeline-check.py \
  --handoff .cursor/nero-network-handoff.md \
  --url "${PUBLIC_SITE_URL}/page-slug/" \
  --slug page-slug
```

Только handoff (черновик без публикации):

```bash
python3 scripts/director-post-pipeline-check.py \
  --handoff .cursor/nero-network-handoff.md \
  --local-template wordpress-theme/page-{slug}.php \
  --slug {slug} \
  --no-publish
```

**Exit 0** — можно запускать QA/Лёню (или отдавать пользователю). **Exit ≠ 0** — блокер: дозапуск ролей, **не** переходить к индексации.

Дополнительно (как и раньше):

```bash
python3 scripts/sync-cta-secrets-to-hosting.py   # перед публикацией, если менялись CTA
python3 scripts/lint-longread-markdown.py wordpress-theme/page-{slug}.php
python3 scripts/lint-longread-copy.py --handoff .cursor/nero-network-handoff.md --url "${PUBLIC_SITE_URL}/{slug}/"
python3 scripts/lint-longread-related.py --url "${PUBLIC_SITE_URL}/{slug}/" --slug {slug}
python3 scripts/published-internal-links.py   # в начале лонгрида — вставить в handoff для Жени
python3 scripts/check-longread-performance.py --url "..."
python3 scripts/sync-blog-index.py --check
# live /blog/: карточки статей + пункт «Блог» в шапке (главная + лонгрид)
```

## Ручной чеклист Директора (по блокам handoff)

Запиши в handoff один блок (после проверки):

```md
=== ДИРЕКТОР (ПРОВЕРКА ПОЛНОТЫ) ===
Статус: ✅ ГОТОВО | ❌ БЛОКЕР

SLUG:
URL:

## Маркеры (ровно 1×)
- [ ] Коля ✅
- [ ] Артём ✅
- [ ] Женя ✅ (8k+ знаков)
- [ ] Артур ✅ (CTA HTML без пустых href; баннер только если AD_BANNER_* полные)
- [ ] Алина ✅ (hero + canvas)
- [ ] Борис ✅ (блок в теле, не дубль hero)
- [ ] Наташа ✅ (main#primary, FAQ layout если есть FAQ в ТЗ)
- [ ] Юра ✅ (URL, mark-published, sync-blog-index + /blog/ на хостинге)

## Сверка выходов с live
- [ ] Нет `href=""` / `src=""` / пустых `<a></a>`
- [ ] Нет «Мягкий CTA:», `${PRIMARY_CTA`, сырого `**` / `###`
- [ ] Нет DIY/TCO/fee в title/H1–H3; нет «статья #NN» / «Углубиться … #NN» (`lint-longread-copy.py`)
- [ ] Блок «Читайте также»: после финального CTA, перед баннером, ≥2 `ym-related-card` (`lint-longread-related.py`)
- [ ] CTA ведут на quiz/env (после sync-cta-secrets)
- [ ] FAQ: `ym-faq-layout` + `ym-faq-item`, не только `<p><strong>Вопрос`
- [ ] Hero + блок Бориса на странице, консоль без критичных ошибок (по отчёту Макса позже)

## Кому вернуть при ❌
| Проблема | Роль |
|----------|------|
| Пустой CTA/баннер | Артур → Наташа; `sync-cta-secrets-to-hosting.py` → Юра |
| DIY/TCO в title/H1–H3, «статья #NN» | Женя → Наташа; `lint-longread-copy.py` |
| Нет / кривой «Читайте также» | Женя (список карточек) → Наташа (`aura-longread-related-block.php`) |
| FAQ «простыня» | Наташа |
| Короткий текст | Женя |
| Нет блока в handoff | соответствующая роль |
| Дефолтный page.php / breadcrumbs | Юра |
| Нет статьи на /blog/ или нет пункта «Блог» в шапке | Юра (`sync-blog-index.py`, `page-blog.php`, nav includes) |
```

## Правила

- Директор **не** переписывает лонгрид, hero и вёрстку сам — только чеклист, скрипт и Task нужной роли.
- При ❌ не запускать **Соню** (индексацию) и не считать страницу «готовой» в ответе пользователю.
- Один маркер `=== ДИРЕКТОР (ПРОВЕРКА ПОЛНОТЫ) ===` в handoff — **без дублей**.
