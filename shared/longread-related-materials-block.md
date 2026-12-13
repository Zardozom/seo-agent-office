# Блок «Читайте также» (перелинковка лонгридов)

Эталон на проде: страница `kontekstnaya-reklama-prostymi-slovami` — секция **после финального CTA**, **перед** баннером `AD_BANNER_*`. // pragma: allowlist secret

Шаблон в теме: `wordpress-theme/includes/aura-longread-related-block.php`

---

## Порядок в HTML (обязательно)

В секции «Итог» (`ym-section` + `ym-container`):

1. H2 «Итог» + текст
2. **Финальный CTA** (`ym-cta-card ym-cta-final`)
3. **`<!-- Связанные материалы -->`** → `require …/aura-longread-related-block.php`
4. **Баннер** (`ym-banner-wrap`, если заданы `AD_BANNER_*`)

Запрещено: абзац «Углубиться: статья #NN», ссылки на темы из `60-article-topics-maslow.html` без URL в `shared/published-pages.md`.

---

## Кто что делает

| Роль | Задача |
|------|--------|
| **Директор** | В начале handoff: `python3 scripts/published-internal-links.py`. После Наташи/Юры: `python3 scripts/lint-longread-related.py` (или в составе `director-post-pipeline-check.py`). |
| **Коля** | Не пишет блок; может подсказать 2–3 slug соседних кластеров в SEO-блоке (опционально). |
| **Женя** | В handoff блок **«Перелинковка (Читайте также)»**: 3 карточки (1× «Услуга» + 2× «Статья» или 3× «Статья»), slug + короткий заголовок карточки, без #NN. |
| **Артур** | **Не** вставляет перелинковку в CTA; только кнопки и баннер. |
| **Наташа** | Собирает `$ym_related_cards` из блока Жени + `published-pages.md`, вставляет `require` **после** финального CTA, **до** баннера. |
| **Юра** | Заливает шаблон; не меняет состав карточек без handoff. |
| **Макс** | В QA: есть `ym-related-block`, порядок CTA → related → banner. |

---

## Формат для Жени (в handoff)

```md
### Перелинковка (Читайте также)
1. Услуга | 🎯 | Настройка и ведение Яндекс.Директа | главная /#quiz (Наташа подставит URL)
2. Статья | 📋 | Запуск Директа за 3 дня: чек-лист | slug: zapusk-yandex-direct-za-3-dnya
3. Статья | ⚠️ | 15 ошибок в Директе, из-за которых сливается бюджет | slug: audit-yandex-direct-15-oshibok
```

Правила:

- Только slug из `published-internal-links.py` (статус published).
- **Не** ссылаться на **текущую** статью (тот же slug).
- 2–4 карточки; первая — **Услуга** (главная или quiz CTA), остальные — **Статья**.

---

## Формат для Наташи (в `page-{slug}.php`)

```php
$ym_related_cards = array(
	array(
		'kind'  => 'Услуга',
		'icon'  => '🎯',
		'title' => 'Настройка и ведение Яндекс.Директа',
		'url'   => esc_url( $ym_primary_cta_url ), // или home_url( '/#quiz' )
	),
	array(
		'kind'  => 'Статья',
		'icon'  => '📋',
		'title' => 'Запуск Директа за 3 дня: чек-лист',
		'url'   => home_url( '/zapusk-yandex-direct-za-3-dnya/' ),
	),
	// …
);
require get_template_directory() . '/includes/aura-longread-related-block.php';
```

Размещение — см. эталон `page-kontekstnaya-reklama-prostymi-slovami.php` (после `ym-cta-final`, перед `ym-banner-wrap`).

---

## Проверки

```bash
python3 scripts/published-internal-links.py
python3 scripts/lint-longread-related.py wordpress-theme/page-{slug}.php --slug {slug}
python3 scripts/lint-longread-related.py --url "https://…/{slug}/" --slug {slug}
```

Входит в чеклист: `shared/director-post-pipeline-audit.md`.
