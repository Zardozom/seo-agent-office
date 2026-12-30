<?php
/* SEOROST_TITLE: Блог о SEO и GEO-продвижении сайтов */
/**
 * Template Name: SEOROST — Блог (хаб статей)
 */
if (!defined('ABSPATH')) { exit; }
?>
<!DOCTYPE html>
<html lang="ru">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Блог о SEO и GEO-продвижении сайтов — Илья Ливенцев | SEOROST</title>
<meta name="description" content="Практические статьи и руководства по SEO-продвижению в Яндексе и Google, GEO-оптимизации под нейросети, техническим аудитам и росту заявок с сайта.">
<link rel="canonical" href="https://seorost.ru/blog/">
<?php wp_head(); ?>
<style id="seorost-blog-css">
body.sr-page{margin:0!important;padding:0!important;background:#f8fafc!important;color:#111827!important;font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',Roboto,Inter,sans-serif!important;line-height:1.65!important;font-size:17px!important}
.sr-page *{box-sizing:border-box}
.sr-page a{text-decoration:none}
.sr-header{position:sticky;top:0;z-index:30;background:#0f172a!important;border-bottom:1px solid rgba(255,255,255,.12)}
body.admin-bar .sr-header{top:32px}
.sr-header-inner{max-width:1080px;margin:0 auto;padding:14px 20px;display:flex;align-items:center;justify-content:space-between;gap:16px;flex-wrap:wrap}
.sr-logo{font-weight:800;font-size:20px;color:#ffffff!important}
.sr-logo span{color:#38bdf8!important}
.sr-nav{display:flex;gap:18px;flex-wrap:wrap;font-size:15px}
.sr-nav a{color:#cbd5e1!important;font-weight:500}
.sr-btn{display:inline-block;background:linear-gradient(135deg,#2563eb,#06b6d4)!important;color:#ffffff!important;font-weight:700!important;padding:10px 18px;border-radius:10px}
.sr-wrap{max-width:1080px;margin:0 auto;padding:40px 20px 80px}
.sr-wrap h1{font-size:clamp(28px,4vw,40px)!important;margin:0 0 12px!important;color:#0f172a!important;font-weight:800!important;text-transform:none!important}
.sr-sub{color:#475569!important;margin:0 0 32px!important;max-width:740px}
.sr-cards{display:grid;grid-template-columns:repeat(auto-fill,minmax(310px,1fr));gap:22px}
.sr-card{background:#ffffff!important;border:1px solid #e2e8f0;border-radius:16px;padding:24px;display:flex;flex-direction:column;gap:12px;box-shadow:0 4px 16px rgba(15,23,42,.04);transition:transform .2s,border-color .2s}
.sr-card:hover{transform:translateY(-3px);border-color:#2563eb}
.sr-tag{font-size:12px;font-weight:700;color:#2563eb!important;text-transform:uppercase;letter-spacing:.5px}
.sr-card h2{margin:0!important;font-size:20px!important;line-height:1.35!important;color:#0f172a!important;font-weight:800!important;text-transform:none!important}
.sr-card p{margin:0!important;font-size:15px!important;color:#475569!important;flex:1}
.sr-card-meta{font-size:13px;color:#64748b!important}
.sr-footer{border-top:1px solid #e2e8f0;background:#ffffff;padding:28px 20px;text-align:center;font-size:14px;color:#64748b!important}
.sr-footer a{color:#2563eb!important}
</style>
</head>
<body class="sr-page">
<header class="sr-header">
  <div class="sr-header-inner">
    <a class="sr-logo" href="https://seorost.ru/">SEO<span>ROST</span></a>
    <nav class="sr-nav">
      <a href="https://seorost.ru/">Главная</a>
      <a href="https://seorost.ru/blog/">Блог</a>
      <a href="https://t.me/livencev" target="_blank" rel="noopener">Telegram @livencev</a>
    </nav>
    <a class="sr-btn" href="https://seorost.ru/#contacts">Заказать консультацию</a>
  </div>
</header>

<main class="sr-wrap">
  <h1>Блог о SEO и GEO-продвижении</h1>
  <p class="sr-sub">Практические разборы, чек-листы и стратегии продвижения сайтов в Яндексе, Google и нейросетях (ChatGPT, Алиса, Gemini) от Ильи Ливенцева.</p>

  <section class="sr-cards">
    <a class="sr-card" href="https://seorost.ru/chastnyi-seo-specialist-ili-agentstvo/">
      <span class="sr-tag">Выбор подрядчика</span>
      <h2>Частный SEO-специалист или агентство: как выбрать подрядчика без слива бюджета</h2>
      <p>Сравнение форматов, красные флаги, Wordstat и интерактивный подбор: когда выгоднее частник с GEO, а когда команда агентства.</p>
      <span class="sr-card-meta">30.12.2026 · ~11 мин чтения</span>
    </a>
    <a class="sr-card" href="https://seorost.ru/stoimost-seo-prodvizheniya-saita/">
      <span class="sr-tag">Цены / SEO</span>
      <h2>Сколько стоит SEO-продвижение сайта в 2026–2027 году: из чего складывается бюджет</h2>
      <p>Открытые прайсы, частотность Wordstat и состав месячной сметы: что входит в цену, что оплачивается отдельно и когда SEO не окупится.</p>
      <span class="sr-card-meta">28.12.2026 · ~12 мин чтения</span>
    </a>
    <a class="sr-card" href="https://seorost.ru/geo-prodvizhenie-v-neirosetyah/">
      <span class="sr-tag">GEO / AI-поиск</span>
      <h2>GEO-продвижение сайта в нейросетях: как попасть в ответы ChatGPT, Алисы и Gemini</h2>
      <p>Разбираем отличия GEO от классического SEO, работу AI-краулеров и пошаговый чек-лист вывода бренда в генеративную выдачу.</p>
      <span class="sr-card-meta">25.12.2026 · ~8 мин чтения</span>
    </a>
  </section>
</main>

<footer class="sr-footer">
  © 2010–2026 Илья Ливенцев — частный SEO-специалист · <a href="mailto:livencev@yandex.ru">livencev@yandex.ru</a> · <a href="tel:+79161270635">+7 (916) 127-06-35</a>
</footer>
<?php wp_footer(); ?>
</body>
</html>
