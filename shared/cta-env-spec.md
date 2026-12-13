# CTA и реклама из `.env`

Единый источник подписей и URL для hero (Алина) и тела статьи (Артур → Наташа).

## Переменные

| Переменная | Кто использует | Назначение |
|------------|----------------|------------|
| `PRIMARY_CTA_LABEL` | Алина (hero), Артур (`mc-cta-btn-primary`) | Текст главной кнопки |
| `PRIMARY_CTA_URL` | Алина, Артур | Ссылка главного оффера (часто `https://example.com/#order`) |
| `SECONDARY_CTA_LABEL` | Артур (`mc-cta-btn-secondary`) | Текст вторичной кнопки (Telegram и т.п.) |
| `SECONDARY_CTA_URL` | Артур | Внешняя ссылка; для `target="_blank"` обязателен `rel="noopener noreferrer"` |
| `AD_BANNER_URL` | Артур | Куда ведёт нижний баннер |
| `AD_BANNER_IMAGE_URL` | Артур | URL картинки на проде после загрузки в `wp-content/uploads/` |
| `AD_BANNER_ALT` | Артур | `alt` у `<img>` баннера |

## Hero (только Алина)

```html
<a href="${PRIMARY_CTA_URL}" class="hero-primary-cta">${PRIMARY_CTA_LABEL}</a>
```

- Класс **`.hero-primary-cta`**, не `.telegram-button`.
- Без иконки Telegram по умолчанию.
- Рекламу в hero не вставляет Артур.

## Тело статьи (Артур)

- Все **`mc-cta-btn-primary`**: текст = `PRIMARY_CTA_LABEL`, `href` = `PRIMARY_CTA_URL`.
- Вторичные кнопки: `SECONDARY_CTA_LABEL` + `SECONDARY_CTA_URL`.
- Нижний баннер перед `</main>` — только если заполнены `AD_BANNER_URL` и `AD_BANNER_IMAGE_URL` (шаблон в **skills/advertiser-artur**).

## Ассет баннера в репозитории

- Локальный файл: **`shared/ad-assets/blog-banner.png`** (1024×357).
- На сервер: `wp-content/uploads/YYYY/MM/blog-banner.png` → значение в `AD_BANNER_IMAGE_URL`.

## Пустые значения

Если `PRIMARY_CTA_*` пусты — Алина/Артур помечают блокер, не подставляют ссылки сами.  
Если `AD_BANNER_*` пусты — нижний баннер не вставляют; в handoff Артура: «баннер не настроен».
