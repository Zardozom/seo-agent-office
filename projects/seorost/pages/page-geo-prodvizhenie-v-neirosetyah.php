<?php
/* SEOROST_TITLE: GEO-продвижение сайта в нейросетях: как попасть в ответы ChatGPT, Алисы и Gemini */
/**
 * Template Name: SEOROST — GEO-продвижение в нейросетях
 */
if (!defined('ABSPATH')) { exit; }

$page_title = 'GEO-продвижение сайта в нейросетях: как попасть в ответы ChatGPT, Алисы и Gemini';
$page_desc  = 'Практическое руководство по GEO-продвижению сайта в 2026–2027 году: как оптимизировать контент, структуру и бренд под ответы ChatGPT, Яндекс Алисы, Gemini и Perplexity. Опыт Ильи Ливенцева.';
$page_url   = 'https://seorost.ru/geo-prodvizhenie-v-neirosetyah/';
?>
<!DOCTYPE html>
<html lang="ru">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?php echo esc_html($page_title); ?> — Илья Ливенцев | SEOROST</title>
<meta name="description" content="<?php echo esc_attr($page_desc); ?>">
<link rel="canonical" href="<?php echo esc_url($page_url); ?>">
<meta property="og:type" content="article">
<meta property="og:title" content="<?php echo esc_attr($page_title); ?>">
<meta property="og:description" content="<?php echo esc_attr($page_desc); ?>">
<meta property="og:url" content="<?php echo esc_url($page_url); ?>">
<meta property="og:site_name" content="SEOROST — Илья Ливенцев">
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@graph": [
    {
      "@type": "Article",
      "headline": "GEO-продвижение сайта в нейросетях: как попасть в ответы ChatGPT, Алисы и Gemini",
      "description": "Практическое руководство по GEO-продвижению сайта в 2026–2027 году: как оптимизировать контент, структуру и бренд под ответы ChatGPT, Яндекс Алисы, Gemini и Perplexity.",
      "datePublished": "2026-12-25",
      "dateModified": "2026-12-25",
      "author": {
        "@type": "Person",
        "name": "Илья Ливенцев",
        "url": "https://seorost.ru/",
        "jobTitle": "Частный SEO- и GEO-специалист"
      },
      "publisher": {
        "@type": "Organization",
        "name": "SEOROST — Илья Ливенцев",
        "url": "https://seorost.ru/"
      },
      "mainEntityOfPage": "https://seorost.ru/geo-prodvizhenie-v-neirosetyah/"
    },
    {
      "@type": "BreadcrumbList",
      "itemListElement": [
        {"@type": "ListItem", "position": 1, "name": "Главная", "item": "https://seorost.ru/"},
        {"@type": "ListItem", "position": 2, "name": "Блог", "item": "https://seorost.ru/blog/"},
        {"@type": "ListItem", "position": 3, "name": "GEO-продвижение в нейросетях", "item": "https://seorost.ru/geo-prodvizhenie-v-neirosetyah/"}
      ]
    },
    {
      "@type": "FAQPage",
      "mainEntity": [
        {
          "@type": "Question",
          "name": "Чем GEO-продвижение отличается от классического SEO?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "Классическое SEO выводит ссылки сайта в ТОП-10 Яндекса и Google, а GEO (Generative Engine Optimization) делает сайт и бренд первоисточником, который нейросети (ChatGPT, Яндекс Алиса, Gemini, Perplexity) цитируют и рекомендуют прямо внутри готового ответа."
          }
        },
        {
          "@type": "Question",
          "name": "Через сколько времени сайт начинает попадать в ответы нейросетей?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "В поисковых нейросетях с живым индексом (Яндекс Алиса, Perplexity, ChatGPT Search) первые упоминания появляются через 1–4 недели после публикации структурированных страниц и прохождения индексации в Яндексе и Bing."
          }
        },
        {
          "@type": "Question",
          "name": "Нужно ли отказываться от SEO ради GEO?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "Нет. Генеративные модели опираются на поисковые индексы Яндекса, Google и Bing. Без сильной технической и контентной SEO-базы сайт не попадает в выборку источников для RAG-ответа нейросети."
          }
        },
        {
          "@type": "Question",
          "name": "Сколько стоит комплексное SEO + GEO-продвижение?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "В SEOROST комплексное SEO-продвижение с включённым GEO-продвижением в нейросетях (ChatGPT, Алиса, Gemini) стоит от 59,9 тыс. ₽ в месяц."
          }
        }
      ]
    }
  ]
}
</script>
<?php wp_head(); ?>
<style id="seorost-isolated-css">
body.sr-page{margin:0!important;padding:0!important;background:#f8fafc!important;color:#111827!important;font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',Roboto,Inter,sans-serif!important;line-height:1.72!important;font-size:17px!important;overflow-x:hidden!important}
.sr-page *{box-sizing:border-box}
.sr-page a{text-decoration:none}
.sr-article a:not(.sr-btn):not(.sr-btn-sec),.sr-bread a,.sr-footer a{color:#1d4ed8!important}
.sr-article a:not(.sr-btn):not(.sr-btn-sec):hover,.sr-bread a:hover,.sr-footer a:hover{text-decoration:underline}
.sr-header{position:sticky;top:0;z-index:30;background:#0f172a!important;border-bottom:1px solid rgba(255,255,255,.12)}
body.admin-bar .sr-header{top:32px}
.sr-header-inner{max-width:1080px;margin:0 auto;padding:14px 20px;display:flex;align-items:center;justify-content:space-between;gap:16px;flex-wrap:wrap}
body.sr-page a.sr-logo{font-weight:800;font-size:20px;color:#ffffff!important;letter-spacing:.4px}
body.sr-page a.sr-logo span{color:#38bdf8!important}
.sr-nav{display:flex;gap:18px;flex-wrap:wrap;font-size:15px}
body.sr-page .sr-nav a{color:#cbd5e1!important;font-weight:500}
body.sr-page .sr-nav a:hover{color:#ffffff!important}
body.sr-page a.sr-btn{display:inline-block;background:linear-gradient(135deg,#2563eb,#06b6d4)!important;color:#ffffff!important;font-weight:700!important;padding:11px 20px;border-radius:10px;text-decoration:none!important;border:none}
body.sr-page a.sr-btn-sec{display:inline-block;border:1px solid rgba(255,255,255,.45);background:rgba(255,255,255,.12)!important;color:#ffffff!important;padding:11px 20px;border-radius:10px;font-weight:600!important;text-decoration:none!important}
body.sr-page a.sr-btn-sec:hover{background:rgba(255,255,255,.2)!important}
.sr-wrap{max-width:1080px;margin:0 auto;padding:32px 20px 80px}
.sr-bread{font-size:14px;color:#64748b!important;margin-bottom:18px}
.sr-hero{background:linear-gradient(135deg,#0f172a 0%,#1e293b 100%)!important;border-radius:20px;padding:36px 32px;margin-bottom:32px;box-shadow:0 12px 32px rgba(15,23,42,.12);overflow:hidden}
.sr-hero-grid{display:grid;grid-template-columns:minmax(0,1fr) minmax(260px,380px);gap:28px;align-items:center}
@media(max-width:820px){.sr-hero-grid{grid-template-columns:1fr}}
.sr-hero-diagram{width:100%;max-width:380px;margin:0 auto}
.sr-hero-diagram svg{display:block;width:100%;height:auto;max-height:320px}
@media(max-width:820px){.sr-hero-diagram{margin-top:8px}}
.sr-geo-flow-node{fill:#1e293b;stroke:#38bdf8;stroke-width:1.5}
.sr-geo-flow-text{fill:#f8fafc;font-size:11px;font-family:inherit;font-weight:600}
.sr-geo-flow-sub{fill:#cbd5e1;font-size:9px;font-family:inherit}
.sr-geo-pulse{animation:srGeoPulse 2.4s ease-in-out infinite}
.sr-geo-dash{stroke-dasharray:6 5;animation:srGeoDash 1.2s linear infinite}
@keyframes srGeoPulse{0%,100%{opacity:.55}50%{opacity:1}}
@keyframes srGeoDash{to{stroke-dashoffset:-22}}
@media(prefers-reduced-motion:reduce){.sr-geo-pulse,.sr-geo-dash{animation:none!important}}
.sr-geo-ready{background:#f8fafc!important;border:1px solid #cbd5e1;border-radius:16px;padding:22px 20px;margin:28px 0}
.sr-geo-ready h3{margin:0 0 6px!important;font-size:20px!important;color:#0f172a!important}
.sr-geo-ready-lead{margin:0 0 16px!important;font-size:15px!important;color:#334155!important}
.sr-geo-ready-bar{height:10px;border-radius:999px;background:#e2e8f0;overflow:hidden;margin-bottom:8px}
.sr-geo-ready-bar span{display:block;height:100%;width:0;background:linear-gradient(90deg,#2563eb,#06b6d4);border-radius:999px;transition:width .35s ease}
.sr-geo-ready-score{font-size:15px;font-weight:700;color:#0f172a!important;margin-bottom:16px}
.sr-geo-ready-list{list-style:none!important;padding:0!important;margin:0 0 18px!important;display:flex;flex-direction:column;gap:12px}
.sr-geo-ready-item{display:flex;align-items:flex-start;gap:12px}
.sr-geo-toggle{flex-shrink:0;width:44px;height:26px;border-radius:999px;border:2px solid #64748b;background:#fff;cursor:pointer;padding:0;position:relative;transition:border-color .2s,background .2s}
.sr-geo-toggle[aria-checked="true"]{border-color:#2563eb;background:#2563eb}
.sr-geo-toggle::after{content:"";position:absolute;top:2px;left:2px;width:18px;height:18px;border-radius:50%;background:#64748b;transition:transform .2s,background .2s}
.sr-geo-toggle[aria-checked="true"]::after{transform:translateX(18px);background:#fff}
.sr-geo-toggle:focus-visible{outline:3px solid #93c5fd;outline-offset:2px}
.sr-geo-ready-label{font-size:15px;color:#1f2937!important;line-height:1.45;cursor:pointer;flex:1;min-width:0}
.sr-geo-ready-cta{margin-top:4px}
.sr-badge{display:inline-block;background:rgba(56,189,248,.18)!important;color:#7dd3fc!important;font-size:13px;font-weight:700;padding:5px 12px;border-radius:999px;margin-bottom:14px}
.sr-hero h1{font-size:clamp(26px,3.8vw,40px)!important;line-height:1.22!important;margin:0 0 16px!important;color:#ffffff!important;font-weight:800!important;text-transform:none!important}
.sr-lead{font-size:18px!important;color:#e2e8f0!important;margin:0 0 22px!important}
.sr-meta{display:flex;gap:20px;flex-wrap:wrap;font-size:14px;color:#cbd5e1!important}
.sr-meta strong{color:#ffffff!important}
.sr-grid{display:grid;grid-template-columns:minmax(0,1fr) 280px;gap:28px;align-items:start}
@media(max-width:900px){.sr-grid{grid-template-columns:1fr}}
.sr-article{background:#ffffff!important;border:1px solid #e2e8f0;border-radius:18px;padding:32px;box-shadow:0 4px 18px rgba(15,23,42,.04);min-width:0}
.sr-article h2{font-size:26px!important;line-height:1.3!important;margin:34px 0 14px!important;color:#0f172a!important;font-weight:800!important;scroll-margin-top:96px;text-transform:none!important}
.sr-article h2:first-child{margin-top:0!important}
.sr-article h3{font-size:20px!important;margin:22px 0 10px!important;color:#1e293b!important;font-weight:700!important}
.sr-article p{margin:0 0 16px!important;color:#1f2937!important}
.sr-article ul,.sr-article ol{margin:0 0 18px!important;padding-left:22px!important;color:#1f2937!important}
.sr-article li{margin-bottom:8px;color:#1f2937!important}
.sr-article strong{color:#0f172a!important}
.sr-article code{background:#f1f5f9;color:#0f172a;padding:2px 6px;border-radius:6px;font-size:14px}
.sr-callout{background:#eff6ff!important;border-left:4px solid #2563eb;border-radius:12px;padding:18px 20px;margin:22px 0;color:#1e3a8a!important}
.sr-callout strong{color:#1e3a8a!important}
.sr-table-wrap{overflow-x:auto;margin:22px 0;border:1px solid #cbd5e1;border-radius:12px}
.sr-article table{width:100%;border-collapse:collapse;background:#ffffff!important;font-size:15px}
.sr-article th,.sr-article td{padding:13px 15px;text-align:left;border-bottom:1px solid #e2e8f0;color:#1f2937!important}
.sr-article th{background:#f1f5f9!important;color:#0f172a!important;font-weight:700!important}
.sr-cta{background:linear-gradient(135deg,#0f172a,#1e3a8a)!important;border-radius:16px;padding:28px;margin:34px 0;color:#ffffff!important}
.sr-cta h3{margin:0 0 10px!important;font-size:22px!important;color:#ffffff!important;text-transform:none!important}
.sr-cta p{color:#e2e8f0!important;margin:0 0 18px!important}
.sr-cta strong{color:#ffffff!important}
.sr-cta-actions{display:flex;gap:12px;flex-wrap:wrap}
.sr-faq details{background:#f8fafc!important;border:1px solid #e2e8f0;border-radius:12px;padding:16px 18px;margin-bottom:12px}
.sr-faq summary{cursor:pointer;font-weight:700;color:#0f172a!important;font-size:17px}
.sr-faq p{margin:12px 0 0!important;color:#334155!important}
.sr-toc{position:sticky;top:92px;background:#ffffff!important;border:1px solid #e2e8f0;border-radius:16px;padding:20px;box-shadow:0 4px 18px rgba(15,23,42,.04);overflow:hidden}
.sr-toc h3{margin:0 0 12px!important;font-size:14px!important;text-transform:uppercase;letter-spacing:.6px;color:#2563eb!important;font-weight:800!important}
.sr-toc ul{list-style:none!important;padding:0!important;margin:0!important;display:flex;flex-direction:column;gap:10px;font-size:14px;line-height:1.4}
body.sr-page .sr-toc a{display:block;color:#334155!important;font-weight:500;white-space:normal!important;overflow-wrap:break-word!important;word-break:break-word}
body.sr-page .sr-toc a:hover{color:#1d4ed8!important}
.sr-footer{border-top:1px solid #e2e8f0;background:#ffffff;padding:28px 20px;text-align:center;font-size:14px;color:#64748b!important}
</style>
</head>
<body class="sr-page">
<header class="sr-header">
  <div class="sr-header-inner">
    <a class="sr-logo" href="https://seorost.ru/">SEO<span>ROST</span></a>
    <nav class="sr-nav">
      <a href="https://seorost.ru/">Главная</a>
      <a href="https://seorost.ru/blog/">Блог</a>
      <a href="https://seorost.ru/#services">Услуги</a>
      <a href="https://seorost.ru/#cases">Кейсы</a>
      <a href="https://t.me/livencev" target="_blank" rel="noopener">Telegram @livencev</a>
    </nav>
    <a class="sr-btn" href="https://seorost.ru/#contacts">Заказать консультацию</a>
  </div>
</header>

<main class="sr-wrap">
  <div class="sr-bread">
    <a href="https://seorost.ru/">Главная</a> → <a href="https://seorost.ru/blog/">Блог</a> → GEO-продвижение в нейросетях
  </div>

  <section class="sr-hero" aria-labelledby="sr-geo-hero-title">
    <div class="sr-hero-grid">
      <div class="sr-hero-copy">
        <span class="sr-badge">GEO / AI-поиск · Руководство 2026–2027</span>
        <h1 id="sr-geo-hero-title"><?php echo esc_html($page_title); ?></h1>
        <p class="sr-lead">Пошаговая система оптимизации сайта, контента и бренда под генеративную выдачу. Разбираем, как алгоритмы ChatGPT, Яндекс Алисы, Google Gemini и Perplexity выбирают источники для цитирования и как превратить упоминания в нейросетях в целевые заявки.</p>
        <div class="sr-meta">
          <span>Автор: <strong>Илья Ливенцев</strong> (18 лет в SEO, ТОП-100 специалистов Яндекса)</span>
          <span>Обновлено: 25.12.2026</span>
          <span>Время чтения: ~8 мин</span>
        </div>
      </div>
      <div class="sr-hero-diagram" role="img" aria-label="Схема: сайт seorost.ru через RAG и Schema.org попадает в ответы ChatGPT, Алисы, Gemini и Perplexity">
        <svg viewBox="0 0 360 300" xmlns="http://www.w3.org/2000/svg" focusable="false">
          <defs>
            <linearGradient id="srGeoLink" x1="0%" y1="0%" x2="100%" y2="0%">
              <stop offset="0%" stop-color="#38bdf8"/>
              <stop offset="100%" stop-color="#22d3ee"/>
            </linearGradient>
          </defs>
          <rect class="sr-geo-flow-node" x="118" y="8" width="124" height="44" rx="10"/>
          <text class="sr-geo-flow-text" x="180" y="28" text-anchor="middle">seorost.ru</text>
          <text class="sr-geo-flow-sub" x="180" y="42" text-anchor="middle">контент + E-E-A-T</text>
          <path d="M180 52 L180 78" stroke="url(#srGeoLink)" stroke-width="2" class="sr-geo-dash"/>
          <rect class="sr-geo-flow-node sr-geo-pulse" x="102" y="82" width="72" height="40" rx="8"/>
          <text class="sr-geo-flow-text" x="138" y="106" text-anchor="middle">RAG</text>
          <rect class="sr-geo-flow-node sr-geo-pulse" x="186" y="82" width="72" height="40" rx="8"/>
          <text class="sr-geo-flow-text" x="222" y="100" text-anchor="middle">Schema</text>
          <text class="sr-geo-flow-sub" x="222" y="114" text-anchor="middle">.org</text>
          <path d="M138 122 L94 168 M222 122 L266 168 M180 122 L180 168" stroke="url(#srGeoLink)" stroke-width="1.8" fill="none" class="sr-geo-dash"/>
          <g class="sr-geo-pulse">
            <rect class="sr-geo-flow-node" x="12" y="172" width="76" height="36" rx="8"/>
            <text class="sr-geo-flow-text" x="50" y="194" text-anchor="middle">ChatGPT</text>
            <rect class="sr-geo-flow-node" x="98" y="172" width="76" height="36" rx="8"/>
            <text class="sr-geo-flow-text" x="136" y="194" text-anchor="middle">Алиса</text>
            <rect class="sr-geo-flow-node" x="184" y="172" width="76" height="36" rx="8"/>
            <text class="sr-geo-flow-text" x="222" y="194" text-anchor="middle">Gemini</text>
            <rect class="sr-geo-flow-node" x="270" y="172" width="76" height="36" rx="8"/>
            <text class="sr-geo-flow-text" x="308" y="194" text-anchor="middle">Perplexity</text>
          </g>
          <path d="M50 208 L50 248 M136 208 L136 248 M222 208 L222 248 M308 208 L308 248" stroke="#64748b" stroke-width="1.2" stroke-dasharray="4 4"/>
          <rect x="40" y="252" width="280" height="36" rx="10" fill="#0ea5e9" fill-opacity=".15" stroke="#38bdf8"/>
          <text class="sr-geo-flow-text" x="180" y="274" text-anchor="middle" fill="#e0f2fe">Цитата бренда в ответе ИИ</text>
        </svg>
      </div>
    </div>
  </section>

  <div class="sr-grid">
    <article class="sr-article">
      <h2 id="what-is-geo">Что такое GEO-продвижение и почему оно критично сейчас</h2>
      <p><strong>GEO (Generative Engine Optimization)</strong> — это оптимизация сайта, структуры данных и внешнего цифрового следа компании так, чтобы генеративные нейросети (ChatGPT Search, Яндекс Нейро / Алиса, Google AI Overviews / Gemini, Perplexity) брали именно ваш сайт в качестве доверенного источника и рекомендовали вашу компанию прямо в тексте ответа.</p>
      <p>В 2026 году значительная часть коммерческих и информационных запросов закрывается ещё до клика по классической выдаче. Пользователь спрашивает у нейросети: «какую CRM выбрать для клиники», «сколько стоит SEO-продвижение в Москве» или «к кому обратиться за аудитом сайта на Битрикс» — и получает готовый короткий список из 2–4 решений со ссылками. Если вашего бренда нет в этом списке, вы теряете самых тёплых клиентов на этапе выбора.</p>

      <div class="sr-callout">
        <strong>Главный принцип GEO:</strong> нейросети не «ранжируют 10 синих ссылок» — они собирают ответ из проверяемых фактов, цифр, сущностей и авторитетных упоминаний. Побеждает не тот, у кого больше ключевых слов, а тот, чьи страницы проще всего извлечь, проверить и процитировать.
      </div>

      <h2 id="seo-vs-geo">Чем GEO отличается от классического SEO</h2>
      <p>GEO не отменяет SEO, а надстраивается над ним. Генеративные поисковики используют технологию <strong>RAG (Retrieval-Augmented Generation)</strong>: сначала они обращаются к поисковому индексу (Яндекс, Google, Bing), отбирают релевантные страницы и только затем синтезируют ответ.</p>

      <div class="sr-table-wrap">
        <table>
          <thead>
            <tr>
              <th>Критерий</th>
              <th>Классическое SEO</th>
              <th>GEO-продвижение в нейросетях</th>
            </tr>
          </thead>
          <tbody>
            <tr>
              <td>Цель</td>
              <td>Позиции в ТОП-10 Яндекса и Google</td>
              <td>Цитирование, ссылка и рекомендация бренда внутри ответа ИИ</td>
            </tr>
            <tr>
              <td>Единица контента</td>
              <td>Страница под кластер запросов</td>
              <td>Атомарные блоки: определения, таблицы, цифры, чек-листы, FAQ</td>
            </tr>
            <tr>
              <td>Ключевые сигналы</td>
              <td>Техника, релевантность, коммерческие и поведенческие факторы</td>
              <td>Семантическая ясность, Schema.org, E-E-A-T, внешние упоминания бренда</td>
            </tr>
            <tr>
              <td>Метрика успеха</td>
              <td>Позиции, органический трафик, заявки</td>
              <td>Доля упоминаний бренда (Share of Voice в ИИ), реферальный AI-трафик, брендовые запросы</td>
            </tr>
          </tbody>
        </table>
      </div>

      <h2 id="how-ai-picks">Как ChatGPT, Алиса и Gemini выбирают, кого процитировать</h2>
      <p>У каждой экосистемы есть своя поисковая база, и именно от неё зависит, как сайт попадёт в генеративный ответ:</p>
      <ul>
        <li><strong>Яндекс Алиса / Яндекс Нейро:</strong> опирается напрямую на индекс Яндекса, Яндекс Бизнес (Карты), отзывы, коммерческие факторы и чистоту вёрстки. Быструю переиндексацию даёт протокол IndexNow и Яндекс Вебмастер.</li>
        <li><strong>ChatGPT Search (OpenAI):</strong> использует собственный краулер <code>OAI-SearchBot</code> и индекс Bing. Если сайт закрыт от ботов OpenAI в <code>robots.txt</code> или отсутствует в Bing Webmaster Tools — шансы попасть в ответы минимальны.</li>
        <li><strong>Google Gemini / AI Overviews:</strong> работает на базе индекса Google, Knowledge Graph, структурированных данных Schema.org и сигналов доверия E-E-A-T.</li>
        <li><strong>Perplexity:</strong> сочетает собственный индекс (<code>PerplexityBot</code>) с живым веб-поиском и особенно ценит свежие даты обновления, таблицы сравнения и конкретные цифры с указанием автора.</li>
      </ul>

      <section class="sr-geo-ready" id="sr-geo-readiness" aria-labelledby="sr-geo-ready-title">
        <h3 id="sr-geo-ready-title">Мини-чек-лист готовности сайта к GEO</h3>
        <p class="sr-geo-ready-lead">Отметьте, что уже сделано: процент считается сразу. Шесть базовых пунктов совпадают с планом внедрения ниже.</p>
        <div class="sr-geo-ready-bar" aria-hidden="true"><span id="sr-geo-ready-fill"></span></div>
        <p class="sr-geo-ready-score" id="sr-geo-ready-score" aria-live="polite">Готовность: 0%</p>
        <ul class="sr-geo-ready-list">
          <li class="sr-geo-ready-item">
            <button type="button" class="sr-geo-toggle" id="sr-geo-t1" role="switch" aria-checked="false" aria-labelledby="sr-geo-l1"></button>
            <label class="sr-geo-ready-label" id="sr-geo-l1" for="sr-geo-t1">AI-краулеры разрешены в <code>robots.txt</code> (OAI-SearchBot, PerplexityBot, Google-Extended, YandexBot, Bingbot)</label>
          </li>
          <li class="sr-geo-ready-item">
            <button type="button" class="sr-geo-toggle" id="sr-geo-t2" role="switch" aria-checked="false" aria-labelledby="sr-geo-l2"></button>
            <label class="sr-geo-ready-label" id="sr-geo-l2" for="sr-geo-t2">JSON-LD Schema.org: Organization, Person, Article, FAQPage, BreadcrumbList</label>
          </li>
          <li class="sr-geo-ready-item">
            <button type="button" class="sr-geo-toggle" id="sr-geo-t3" role="switch" aria-checked="false" aria-labelledby="sr-geo-l3"></button>
            <label class="sr-geo-ready-label" id="sr-geo-l3" for="sr-geo-t3">После каждого H2 — прямой ответ с цифрами в первых 2–3 предложениях</label>
          </li>
          <li class="sr-geo-ready-item">
            <button type="button" class="sr-geo-toggle" id="sr-geo-t4" role="switch" aria-checked="false" aria-labelledby="sr-geo-l4"></button>
            <label class="sr-geo-ready-label" id="sr-geo-l4" for="sr-geo-t4">Есть уникальные таблицы, кейсы и методология с метриками</label>
          </li>
          <li class="sr-geo-ready-item">
            <button type="button" class="sr-geo-toggle" id="sr-geo-t5" role="switch" aria-checked="false" aria-labelledby="sr-geo-l5"></button>
            <label class="sr-geo-ready-label" id="sr-geo-l5" for="sr-geo-t5">Единый цифровой след бренда (карты, отзывы, NAP, отраслевые профили)</label>
          </li>
          <li class="sr-geo-ready-item">
            <button type="button" class="sr-geo-toggle" id="sr-geo-t6" role="switch" aria-checked="false" aria-labelledby="sr-geo-l6"></button>
            <label class="sr-geo-ready-label" id="sr-geo-l6" for="sr-geo-t6">Индексация: Яндекс Вебмастер + IndexNow, GSC и Bing Webmaster Tools</label>
          </li>
        </ul>
        <a class="sr-btn sr-geo-ready-cta" href="https://seorost.ru/#contacts">Заказать консультацию по GEO</a>
      </section>

      <h2 id="checklist">Пошаговый план внедрения GEO на сайте</h2>
      <ol>
        <li><strong>Откройте доступ AI-краулерам в <code>robots.txt</code>.</strong> Проверьте, что не заблокированы <code>OAI-SearchBot</code>, <code>ChatGPT-User</code>, <code>PerplexityBot</code>, <code>Google-Extended</code>, <code>YandexBot</code> и <code>Bingbot</code>.</li>
        <li><strong>Внедрите разметку Schema.org (JSON-LD).</strong> Минимум для коммерческих и экспертных сайтов: <code>Organization</code>, <code>Person</code> (автор с опытом и регалиями), <code>Service</code>, <code>Article</code>, <code>FAQPage</code> и <code>BreadcrumbList</code>.</li>
        <li><strong>Перестройте структуру страниц под «ответ с первого абзаца».</strong> После каждого заголовка H2 давайте прямой, ёмкий ответ на 2–3 предложения с цифрами, и только потом раскрывайте детали.</li>
        <li><strong>Добавляйте уникальные таблицы, кейсы и методологию.</strong> Нейросети активно цитируют сравнительные таблицы, расчёты стоимости, сроки и реальные кейсы с метриками (например, <em>+24,2% к конверсии</em> или <em>рост видимости в 10 раз</em>).</li>
        <li><strong>Прокачайте внешний контур бренда (Entity SEO).</strong> Карточка в Яндекс Бизнесе, профили на отраслевых площадках, публикации, отзывы и единое написание бренда, телефона и сайта по всему рунету помогают LLM связать ваш бренд с конкретной нишей.</li>
        <li><strong>Настройте быструю индексацию сразу в трёх системах:</strong> Яндекс Вебмастер + IndexNow, Google Search Console и Bing Webmaster Tools.</li>
      </ol>

      <div class="sr-cta">
        <h3>Нужно комплексное SEO + GEO-продвижение под ключ?</h3>
        <p>В SEOROST вы получаете классическое SEO-продвижение в Яндексе и Google <strong>от 59,9 тыс. ₽ в месяц</strong> + GEO-продвижение вашего бренда в ChatGPT, Алисе и Gemini. 18 лет опыта, более 53 проектов, вхожу в команду 100 лучших специалистов по версии Яндекса.</p>
        <div class="sr-cta-actions">
          <a class="sr-btn" href="https://seorost.ru/#contacts">Оставить заявку на сайте</a>
          <a class="sr-btn-sec" href="https://t.me/livencev" target="_blank" rel="noopener">Написать в Telegram @livencev</a>
          <a class="sr-btn-sec" href="tel:+79161270635">+7 (916) 127-06-35</a>
        </div>
      </div>

      <h2 id="mistakes">Типовые ошибки, из-за которых сайт не попадает в нейровыдачу</h2>
      <ul>
        <li><strong>«Водяные» тексты без фактов.</strong> Если статья состоит из общих фраз без цифр, цен, сроков и конкретных шагов, модель предпочтёт более плотный источник.</li>
        <li><strong>Контент спрятан за JS-рендерингом.</strong> Часть AI-ботов читает только исходный HTML без выполнения тяжёлого JavaScript — ключевой текст, таблицы и FAQ должны отдаваться в чистом HTML.</li>
        <li><strong>Отсутствие авторства и реквизитов.</strong> Анонимные статьи без указания эксперта, опыта и реальной компании проигрывают по факторам доверия.</li>
        <li><strong>Игнорирование Bing и IndexNow.</strong> Многие российские сайты следят только за Яндексом и Google, из-за чего полностью выпадают из экосистемы ChatGPT Search.</li>
      </ul>

      <h2 id="faq">Частые вопросы о GEO-продвижении</h2>
      <div class="sr-faq">
        <details open>
          <summary>Чем GEO-продвижение отличается от классического SEO?</summary>
          <p>Классическое SEO выводит ссылки сайта в ТОП-10 Яндекса и Google, а GEO делает сайт и бренд первоисточником, который нейросети (ChatGPT, Яндекс Алиса, Gemini, Perplexity) цитируют и рекомендуют прямо внутри готового ответа.</p>
        </details>
        <details>
          <summary>Через сколько времени сайт начинает попадать в ответы нейросетей?</summary>
          <p>В поисковых нейросетях с живым индексом (Яндекс Алиса, Perplexity, ChatGPT Search) первые упоминания появляются через 1–4 недели после публикации структурированных страниц и прохождения индексации в Яндексе и Bing.</p>
        </details>
        <details>
          <summary>Нужно ли отказываться от SEO ради GEO?</summary>
          <p>Нет. Генеративные модели опираются на поисковые индексы Яндекса, Google и Bing. Без сильной технической и контентной SEO-базы сайт не попадает в выборку источников для RAG-ответа нейросети.</p>
        </details>
        <details>
          <summary>Сколько стоит комплексное SEO + GEO-продвижение?</summary>
          <p>В SEOROST комплексное SEO-продвижение с включённым GEO-продвижением в нейросетях (ChatGPT, Алиса, Gemini) стоит от 59,9 тыс. ₽ в месяц.</p>
        </details>
      </div>
    </article>

    <aside class="sr-toc">
      <h3>Содержание</h3>
      <ul>
        <li><a href="#what-is-geo">Что такое GEO-продвижение</a></li>
        <li><a href="#seo-vs-geo">Отличия SEO и GEO</a></li>
        <li><a href="#how-ai-picks">Как ИИ выбирает источники</a></li>
        <li><a href="#checklist">План внедрения GEO</a></li>
        <li><a href="#mistakes">Типовые ошибки</a></li>
        <li><a href="#faq">Частые вопросы (FAQ)</a></li>
      </ul>
    </aside>
  </div>
</main>

<footer class="sr-footer">
  © 2010–2026 Илья Ливенцев — частный SEO-специалист · <a href="mailto:livencev@yandex.ru">livencev@yandex.ru</a> · <a href="tel:+79161270635">+7 (916) 127-06-35</a> · <a href="https://t.me/livencev" target="_blank" rel="noopener">@livencev</a>
</footer>
<script>
(function(){
  var toggles=document.querySelectorAll('.sr-page .sr-geo-toggle');
  var fill=document.getElementById('sr-geo-ready-fill');
  var score=document.getElementById('sr-geo-ready-score');
  if(!toggles.length||!fill||!score)return;
  function update(){
    var on=0;
    toggles.forEach(function(b){if(b.getAttribute('aria-checked')==='true')on++;});
    var pct=Math.round(on/toggles.length*100);
    fill.style.width=pct+'%';
    score.textContent='Готовность: '+pct+'%';
  }
  toggles.forEach(function(btn){
    btn.addEventListener('click',function(){
      var next=btn.getAttribute('aria-checked')!=='true';
      btn.setAttribute('aria-checked',next?'true':'false');
      update();
    });
  });
  update();
})();
</script>
<?php wp_footer(); ?>
</body>
</html>
