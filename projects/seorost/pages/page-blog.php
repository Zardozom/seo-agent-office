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
<style>
:root{--bg:#0b1020;--surface:#121933;--card:#172042;--text:#eaf0ff;--muted:#9fb0d8;--accent:#4f8cff;--accent2:#22d3ee;--border:rgba(255,255,255,.1);--max:1040px}
*{box-sizing:border-box}
body{margin:0;font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',Roboto,Inter,sans-serif;background:var(--bg);color:var(--text);line-height:1.65;font-size:17px}
a{color:var(--accent2);text-decoration:none}
.sr-header{position:sticky;top:0;z-index:20;background:rgba(11,16,32,.92);backdrop-filter:blur(10px);border-bottom:1px solid var(--border)}
.sr-header-inner{max-width:var(--max);margin:0 auto;padding:14px 20px;display:flex;align-items:center;justify-content:space-between;gap:16px;flex-wrap:wrap}
.sr-logo{font-weight:800;font-size:19px;color:#fff}
.sr-logo span{color:var(--accent2)}
.sr-nav{display:flex;gap:18px;flex-wrap:wrap;font-size:15px}
.sr-nav a{color:var(--muted)}
.sr-btn{display:inline-block;background:linear-gradient(135deg,var(--accent),var(--accent2));color:#071021!important;font-weight:700;padding:10px 18px;border-radius:10px}
.sr-wrap{max-width:var(--max);margin:0 auto;padding:40px 20px 80px}
h1{font-size:clamp(28px,4vw,40px);margin:0 0 12px;color:#fff}
.sr-sub{color:var(--muted);margin:0 0 32px;max-width:720px}
.sr-cards{display:grid;grid-template-columns:repeat(auto-fill,minmax(300px,1fr));gap:22px}
.sr-card{background:var(--surface);border:1px solid var(--border);border-radius:16px;padding:24px;display:flex;flex-direction:column;gap:12px;transition:transform .2s,border-color .2s}
.sr-card:hover{transform:translateY(-3px);border-color:var(--accent2)}
.sr-tag{font-size:12px;font-weight:700;color:var(--accent2);text-transform:uppercase;letter-spacing:.5px}
.sr-card h2{margin:0;font-size:20px;line-height:1.35;color:#fff}
.sr-card p{margin:0;font-size:15px;color:var(--muted);flex:1}
.sr-card-meta{font-size:13px;color:var(--muted)}
.sr-footer{border-top:1px solid var(--border);padding:28px 20px;text-align:center;font-size:14px;color:var(--muted)}
</style>
<?php wp_head(); ?>
</head>
<body>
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
