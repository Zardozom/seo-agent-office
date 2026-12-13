<?php
/**
 * Template Name: Блог - Реклама застройщика
 */
get_header(); ?>

</div><!-- .container -->
</div><!-- #content -->

<style>
/* Скрыть хлебные крошки, заголовки темы и сайдбары */
.breadcrumbs, .breadcrumb, .woocommerce-breadcrumb,
.rank-math-breadcrumb, .yoast-breadcrumb,
.entry-header, .page-title-section,
.sidebar-wrap, .sidebar { display: none !important; }

/* Сброс отступов темы для бесшовного примыкания Hero к шапке */
#primary, .site-main, .site-content, #content, .content-area {
  padding-top: 0 !important;
  margin-top: 0 !important;
}
</style>

<main id="primary" class="site-main reklama-zastrojshchika-yandeks-direkt-page" role="main" tabindex="-1">
<!-- ========================================================================= -->
<!-- ОДИН БЛОК <style> В САМОМ НАЧАЛЕ (ОБЪЕДИНЯЕТ ВСЕ СТИЛИ СТРАНИЦЫ)           -->
<!-- ========================================================================= -->
<style>
/* 1. СБРОС И СКРЫТИЕ ЭЛЕМЕНТОВ ТЕМЫ (ИЗ longread-visual-spec.md) */
.breadcrumbs, 
.breadcrumb, 
.woocommerce-breadcrumb, 
.rank-math-breadcrumb, 
.yoast-breadcrumb, 
.entry-header, 
.page-title-section,
.sidebar-wrap, 
.sidebar,
#site-navigation + .container .col-md-12 { 
  display: none !important; 
}

#primary, .site-main, .site-content, #content, .content-area {
  padding-top: 0 !important;
  margin-top: 0 !important;
}

/* 2. БАЗОВЫЕ ПРЕМИАЛЬНЫЕ СТИЛИ ЛОНГРИДА (ИЗ longread-page-design-reference.css) */
/* Адаптировано под класс обёртки .reklama-zastrojshchika-yandeks-direkt-page */
.reklama-zastrojshchika-yandeks-direkt-page {
    overflow-x: hidden;
}

:root {
    --mc-container-max: 1170px;
    --mc-container-padding: 15px;
    --ym-bg: #f8fafc;
    --ym-surface: #ffffff;
    --ym-text: #334155;
    --ym-heading: #0f172a;
    --ym-border: #e2e8f0;
    --ym-primary: #fa1825; /* Красный Пример */
    --ym-accent: #0f172a;
    --ym-code-bg: #0f172a;
    --ym-code-text: #38bdf8;
    --ym-highlight: #fa1825;
    --ym-shadow-sm: 0 4px 6px -1px rgba(15, 23, 42, 0.05);
    --ym-shadow: 0 10px 30px -10px rgba(15, 23, 42, 0.08);
    --ym-shadow-lg: 0 20px 40px -10px rgba(250, 24, 37, 0.15);
}

.reklama-zastrojshchika-yandeks-direkt-page {
    background-color: var(--ym-bg);
    color: var(--ym-text);
    font-family: system-ui, -apple-system, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
    padding-bottom: 100px;
    /* Стабильность метрик шрифта темы (меньше CLS при подгрузке Roboto) */
    font-size-adjust: 0.52;
}

.reklama-zastrojshchika-yandeks-direkt-page h1,
.reklama-zastrojshchika-yandeks-direkt-page h2,
.reklama-zastrojshchika-yandeks-direkt-page h3,
.reklama-zastrojshchika-yandeks-direkt-page h4,
.reklama-zastrojshchika-yandeks-direkt-page h5,
.reklama-zastrojshchika-yandeks-direkt-page h6 {
    color: #0f172a !important;
    word-wrap: break-word;
    overflow-wrap: anywhere;
}
.reklama-zastrojshchika-yandeks-direkt-page p,
.reklama-zastrojshchika-yandeks-direkt-page li,
.reklama-zastrojshchika-yandeks-direkt-page span:not(.ym-mac-dot):not(.ym-comment):not(.ym-command):not(.ym-btn-primary span):not(.boris-note-icon):not(.boris-metric-title):not(.boris-slider-title):not(.boris-toggle-label),
.reklama-zastrojshchika-yandeks-direkt-page strong,
.reklama-zastrojshchika-yandeks-direkt-page em {
    color: #334155 !important;
    word-wrap: break-word;
    overflow-wrap: anywhere;
}
.reklama-zastrojshchika-yandeks-direkt-page pre, .reklama-zastrojshchika-yandeks-direkt-page code {
    white-space: pre-wrap !important;
    word-break: break-all !important;
    overflow-x: hidden !important;
}

/* ANIMATIONS (SCROLL REVEAL) — контент виден до гидратации, без CLS */
.reklama-zastrojshchika-yandeks-direkt-page .reveal,
.reklama-zastrojshchika-yandeks-direkt-page .reveal-left,
.reklama-zastrojshchika-yandeks-direkt-page .reveal-right,
.reklama-zastrojshchika-yandeks-direkt-page .reveal-scale {
  opacity: 1;
  transform: none;
  transition: opacity 0.65s cubic-bezier(0.5, 0, 0, 1), transform 0.65s cubic-bezier(0.5, 0, 0, 1);
}
@media (prefers-reduced-motion: no-preference) {
  html.office-reveal-enhanced .reklama-zastrojshchika-yandeks-direkt-page .reveal:not(.active) {
    opacity: 0;
    transform: translateY(24px);
  }
  html.office-reveal-enhanced .reklama-zastrojshchika-yandeks-direkt-page .reveal-left:not(.active) {
    opacity: 0;
    transform: translateX(-24px);
  }
  html.office-reveal-enhanced .reklama-zastrojshchika-yandeks-direkt-page .reveal-right:not(.active) {
    opacity: 0;
    transform: translateX(24px);
  }
  html.office-reveal-enhanced .reklama-zastrojshchika-yandeks-direkt-page .reveal-scale:not(.active) {
    opacity: 0;
    transform: scale(0.98);
  }
}
@media (prefers-reduced-motion: reduce) {
  .reklama-zastrojshchika-yandeks-direkt-page .reveal,
  .reklama-zastrojshchika-yandeks-direkt-page .reveal-left,
  .reklama-zastrojshchika-yandeks-direkt-page .reveal-right,
  .reklama-zastrojshchika-yandeks-direkt-page .reveal-scale {
    opacity: 1 !important;
    transform: none !important;
    transition: none !important;
  }
}
.reveal.active,
.reveal-left.active,
.reveal-right.active,
.reveal-scale.active {
  opacity: 1;
  transform: none;
}

.delay-100 { transition-delay: 100ms; }
.delay-200 { transition-delay: 200ms; }
.delay-300 { transition-delay: 300ms; }
.delay-400 { transition-delay: 400ms; }
.delay-500 { transition-delay: 500ms; }

.ym-container {
    max-width: var(--mc-container-max);
    margin: 0 auto;
    position: relative;
    z-index: 1;
    padding: 0 var(--mc-container-padding);
    box-sizing: border-box;
}

.ym-toc {
    display: flex;
    flex-wrap: wrap;
    gap: 12px;
    justify-content: center;
    margin-top: 40px;
}
.ym-toc a {
    padding: 10px 20px;
    background: rgba(255, 255, 255, 0.9);
    border: 1px solid var(--ym-border);
    border-radius: 30px;
    color: var(--ym-heading);
    font-size: 15px;
    font-weight: 600;
    text-decoration: none;
    transition: all 0.3s;
    backdrop-filter: blur(4px);
    box-shadow: var(--ym-shadow-sm);
}
.ym-toc a:hover {
    background: var(--ym-primary);
    color: #ffffff !important;
    border-color: var(--ym-primary);
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(250,24,37,0.2);
}

.ym-btn-group {
    display: flex;
    gap: 16px;
    justify-content: center;
    flex-wrap: wrap;
}
.ym-btn {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    padding: 16px 32px;
    border-radius: 12px;
    font-weight: 600;
    font-size: 16px;
    text-decoration: none;
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
}
.ym-btn-primary {
    background: var(--ym-primary);
    color: #fff !important;
    box-shadow: 0 10px 20px -5px rgba(250, 24, 37, 0.4);
}
.ym-btn-primary span { color: #fff !important; }
.ym-btn-primary:hover {
    transform: translateY(-3px);
    box-shadow: 0 15px 25px -5px rgba(250, 24, 37, 0.5);
    background: #d1121d;
    color: #fff !important;
}
.ym-btn-secondary {
    background: var(--ym-surface);
    color: var(--ym-heading) !important;
    border: 1px solid var(--ym-border);
    box-shadow: var(--ym-shadow-sm);
}
.ym-btn-secondary:hover {
    border-color: #cbd5e1;
    transform: translateY(-3px);
    box-shadow: var(--ym-shadow);
}

.ym-section { padding: 100px 0; }
.ym-section-alt { background: var(--ym-surface); border-top: 1px solid var(--ym-border); border-bottom: 1px solid var(--ym-border); }

.ym-section-title {
    text-align: center;
    font-size: 40px;
    font-weight: 800;
    margin-bottom: 20px;
    letter-spacing: -1px;
}
.ym-section-subtitle {
    text-align: center;
    font-size: 18px;
    color: #64748b !important;
    max-width: 600px;
    margin: 0 auto 60px;
    line-height: 1.6;
}

.ym-grid-3 { display: grid; grid-template-columns: repeat(3, 1fr); gap: 30px; }
.ym-grid-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 40px; align-items: start; }
.ym-grid-2-cards { display: grid; grid-template-columns: 1fr 1fr; gap: 30px; }

.ym-card {
    background: var(--ym-surface);
    border-radius: 20px;
    padding: 40px;
    box-shadow: var(--ym-shadow-sm);
    border: 1px solid var(--ym-border);
    transition: all 0.4s ease;
    height: 100%;
}
/* В сплит-блоке введения карточки по высоте контента, без «пустого хвоста» */
.ym-card.ym-card--fit,
.intro-decor-col .ym-card {
    height: auto;
}
.ym-card:hover {
    transform: translateY(-5px);
    box-shadow: var(--ym-shadow-lg);
    border-color: rgba(250, 24, 37, 0.2);
}
.ym-card-icon {
    width: 60px; height: 60px;
    background: rgba(250, 24, 37, 0.05);
    color: var(--ym-primary) !important;
    border-radius: 16px;
    display: flex; align-items: center; justify-content: center;
    margin-bottom: 24px;
    transition: all 0.3s ease;
    font-size: 24px;
}
.ym-card:hover .ym-card-icon {
    background: var(--ym-primary);
    color: #fff !important;
    transform: scale(1.1) rotate(5deg);
}
.ym-card h3 { font-size: 22px; font-weight: 700; margin-bottom: 16px; }
.ym-card p { color: #64748b !important; line-height: 1.6; font-size: 15px; margin: 0; }

.ym-mac-window {
    background: var(--ym-code-bg);
    border-radius: 12px;
    overflow: hidden;
    box-shadow: var(--ym-shadow-lg);
    font-family: 'Fira Code', 'Courier New', monospace;
    font-size: 14px;
    margin-bottom: 30px;
    border: 1px solid #1e293b;
}
.ym-mac-header {
    background: #1e293b;
    padding: 12px 16px;
    display: flex;
    align-items: center;
    gap: 8px;
    border-bottom: 1px solid #334155;
}
.ym-mac-dot { width: 12px; height: 12px; border-radius: 50%; }
.ym-mac-dot.r { background: #ff5f56; }
.ym-mac-dot.y { background: #ffbd2e; }
.ym-mac-dot.g { background: #27c93f; }
.ym-mac-title { color: #94a3b8 !important; font-size: 12px; font-family: system-ui, -apple-system, "Segoe UI", sans-serif; margin-left: 10px; font-weight: 500; }
.ym-mac-body { padding: 24px; color: #e2e8f0 !important; overflow-x: auto; line-height: 1.6; }
.ym-command { color: var(--ym-primary) !important; }
.ym-comment { color: #64748b !important; font-style: italic; }

.ym-timeline {
    position: relative;
    padding-left: 40px;
}
.ym-timeline::before {
    content: '';
    position: absolute;
    left: 19px; top: 0; bottom: 0;
    width: 2px;
    background: var(--ym-border);
}
.ym-step {
    position: relative;
    margin-bottom: 40px;
}
.ym-step:last-child { margin-bottom: 0; }
.ym-step-num {
    position: absolute;
    left: -40px; top: 0;
    width: 40px; height: 40px;
    background: var(--ym-surface);
    border: 2px solid var(--ym-primary);
    color: var(--ym-primary) !important;
    border-radius: 50%;
    display: flex; align-items: center; justify-content: center;
    font-weight: 700;
    font-size: 18px;
    z-index: 2;
    box-shadow: 0 0 0 4px var(--ym-bg);
}
.ym-step-content {
    background: var(--ym-surface);
    padding: 30px;
    border-radius: 16px;
    box-shadow: var(--ym-shadow-sm);
    border: 1px solid var(--ym-border);
    margin-left: 20px;
}
.ym-step-content h3 { font-size: 20px; font-weight: 700; margin-bottom: 12px; }

.ym-prompt-card {
    background: var(--ym-bg);
    border: 1px solid var(--ym-border);
    border-radius: 16px;
    padding: 24px;
    margin-bottom: 20px;
    position: relative;
    overflow: hidden;
}
.ym-prompt-card::before {
    content: 'Определение';
    position: absolute;
    top: 0; right: 0;
    background: rgba(250, 24, 37, 0.1);
    color: var(--ym-primary) !important;
    padding: 4px 12px;
    font-size: 12px;
    font-weight: 600;
    border-bottom-left-radius: 12px;
}
.ym-prompt-text {
    font-size: 16px;
    font-style: italic;
    color: #1e293b !important;
    margin-bottom: 16px;
    line-height: 1.5;
}
.ym-prompt-result {
    display: flex; gap: 12px; align-items: center;
    background: var(--ym-surface);
    padding: 12px 16px;
    border-radius: 8px;
    font-size: 14px;
    color: #64748b !important;
    border: 1px solid var(--ym-border);
}
.ym-prompt-result svg { color: var(--ym-primary); width: 20px; height: 20px; flex-shrink: 0; }

.ym-faq-layout {
    display: grid;
    grid-template-columns: 350px 1fr;
    gap: 60px;
    align-items: start;
}
.ym-faq-sidebar {
    position: sticky;
    top: 100px;
    background: var(--ym-surface);
    padding: 30px;
    border-radius: 20px;
    box-shadow: var(--ym-shadow);
    border: 1px solid var(--ym-border);
}
.ym-faq-list { list-style: none; padding: 0; margin: 0; }
.ym-faq-list li { margin-bottom: 12px; }
.ym-faq-list a {
    display: block;
    padding: 12px 16px;
    color: #64748b !important;
    text-decoration: none;
    border-radius: 8px;
    font-weight: 500;
    transition: all 0.2s;
}
.ym-faq-list a:hover { background: #f1f5f9; color: var(--ym-heading) !important; }
.ym-faq-item {
    background: var(--ym-surface);
    border-radius: 16px;
    padding: 30px;
    margin-bottom: 24px;
    box-shadow: var(--ym-shadow-sm);
    border: 1px solid var(--ym-border);
}
.ym-faq-item h3 { font-size: 20px; margin-bottom: 16px; color: var(--ym-heading) !important; font-weight: 700;}
.ym-faq-item p { color: #475569 !important; line-height: 1.6; }

.ym-related-block {
    margin-top: 60px;
    padding: 40px;
    background: linear-gradient(135deg, #f8fafc, #ffffff);
    border-radius: 20px;
    border: 1px solid var(--ym-border);
}
.ym-related-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 20px;
}
.ym-related-card {
    display: flex;
    align-items: center;
    gap: 16px;
    padding: 20px;
    background: #fff;
    border: 1px solid var(--ym-border);
    border-radius: 16px;
    text-decoration: none;
    transition: all 0.3s;
}
.ym-related-card:hover {
    border-color: var(--ym-primary);
    transform: translateY(-3px);
    box-shadow: var(--ym-shadow);
}
.ym-related-card-icon {
    width: 48px; height: 48px;
    border-radius: 12px;
    display: flex; align-items: center; justify-content: center;
    flex-shrink: 0;
    font-size: 24px;
}
.ym-related-card-text span {
    display: block;
    font-size: 12px;
    text-transform: uppercase;
    font-weight: 700;
    color: #64748b;
    margin-bottom: 4px;
}
.ym-related-card-text strong {
    font-size: 16px;
    color: var(--ym-heading);
    line-height: 1.4;
}

@media (max-width: 1024px) {
    .ym-faq-layout { grid-template-columns: 1fr; }
    .ym-faq-sidebar { position: static; margin-bottom: 40px; }
}
@media (max-width: 768px) {
    .ym-grid-3, .ym-grid-2, .ym-grid-2-cards, .ym-related-grid { grid-template-columns: 1fr; }
    .ym-section { padding: 60px 0; }
}

/* 3. ОБЩИЕ CSS СТИЛИ ДЛЯ РЕКЛАМНЫХ БЛОКОВ (АРТУР, MONSTER CONTEXT) */
.mc-cta-container {
  font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
  color: var(--ym-text, #334155);
  margin: 45px auto;
  max-width: 900px;
  width: 100%;
  box-sizing: border-box;
}

.mc-cta-container *, .mc-cta-container *::before, .mc-cta-container *::after {
  box-sizing: border-box;
}

.mc-cta-container h3.mc-cta-title {
  font-family: 'Cuprum', sans-serif;
  color: var(--ym-heading, #0f172a);
  margin-top: 0;
  font-weight: 700;
  letter-spacing: -0.02em;
}

/* Блок 1: Репутационный аудит (SERM) */
.mc-cta-card-serm {
  background: var(--ym-surface, #ffffff);
  border: 1px solid var(--ym-border, #e2e8f0);
  border-radius: 14px;
  padding: 30px;
  box-shadow: var(--ym-shadow, 0 4px 6px -1px rgba(0, 0, 0, 0.1));
  position: relative;
  overflow: hidden;
}

.mc-cta-card-serm::before {
  content: "";
  position: absolute;
  top: 0;
  left: 0;
  width: 5px;
  height: 100%;
  background: var(--ym-primary, #fa1825);
}

.mc-cta-row {
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 30px;
}

@media (max-width: 768px) {
  .mc-cta-row {
    flex-direction: column;
    align-items: stretch;
    gap: 20px;
  }
  .mc-cta-btn-wrapper {
    text-align: center;
  }
  .mc-cta-btn-primary {
    width: 100%;
  }
}

.mc-cta-content {
  flex: 1;
}

.mc-cta-card-serm .mc-cta-title {
  font-size: 24px;
  line-height: 1.25;
  margin-bottom: 12px;
}

.mc-cta-text {
  font-size: 15px;
  line-height: 1.55;
  margin: 0;
  color: var(--ym-text, #334155);
}

.mc-cta-btn-primary {
  display: inline-block;
  background-color: var(--ym-primary, #fa1825);
  color: #ffffff !important;
  font-family: 'Cuprum', sans-serif;
  font-size: 18px;
  font-weight: 700;
  text-decoration: none !important;
  padding: 14px 32px;
  border-radius: 12px;
  text-align: center;
  transition: all 0.2s ease-in-out;
  box-shadow: 0 4px 12px rgba(250, 24, 37, 0.2);
  border: none;
  cursor: pointer;
  white-space: nowrap;
}

.mc-cta-btn-primary:hover {
  background-color: #d1121d;
  box-shadow: 0 6px 18px rgba(250, 24, 37, 0.35);
  transform: translateY(-2px);
}

.mc-cta-btn-primary:active {
  transform: translateY(0);
}

/* Блок 2: Bento-блок */
.mc-cta-bento {
  background: var(--ym-surface, #ffffff);
  border: 1px solid var(--ym-border, #e2e8f0);
  border-radius: 14px;
  padding: 40px;
  box-shadow: var(--ym-shadow-lg, 0 10px 15px -3px rgba(0, 0, 0, 0.1));
  display: grid;
  grid-template-columns: 1.3fr 1fr;
  gap: 40px;
  align-items: center;
}

@media (max-width: 768px) {
  .mc-cta-bento {
    grid-template-columns: 1fr;
    padding: 30px 20px;
    gap: 30px;
  }
}

.mc-cta-bento-info {
  display: flex;
  flex-direction: column;
}

.mc-cta-bento .mc-cta-title {
  font-size: 28px;
  line-height: 1.2;
  margin-bottom: 15px;
}

.mc-cta-benefits {
  list-style: none;
  padding: 0;
  margin: 20px 0 0 0;
}

.mc-cta-benefits li {
  position: relative;
  padding-left: 28px;
  margin-bottom: 12px;
  font-size: 15px;
  line-height: 1.45;
  color: var(--ym-text, #334155);
}

.mc-cta-benefits li::before {
  content: "✓";
  position: absolute;
  left: 0;
  top: 0;
  color: var(--ym-primary);
  font-weight: bold;
  font-size: 18px;
  line-height: 1;
}

.mc-cta-actions {
  display: flex;
  flex-direction: column;
  gap: 15px;
  justify-content: center;
}

.mc-cta-btn-secondary {
  display: inline-block;
  background-color: transparent;
  color: var(--ym-accent, #0f172a) !important;
  font-family: 'Cuprum', sans-serif;
  font-size: 16px;
  font-weight: 700;
  text-decoration: none !important;
  padding: 12px 24px;
  border-radius: 12px;
  text-align: center;
  transition: all 0.2s ease-in-out;
  border: 2px solid var(--ym-accent, #0f172a);
  cursor: pointer;
  width: 100%;
}

.mc-cta-btn-secondary:hover {
  background-color: var(--ym-accent, #0f172a);
  color: #ffffff !important;
  transform: translateY(-2px);
}

.mc-cta-btn-secondary:active {
  transform: translateY(0);
}

.mc-cta-btn-primary.w-full {
  width: 100%;
}

/* Блок 3: Финальный закрывающий блок */
.mc-cta-final {
  background: radial-gradient(circle at top right, rgba(250, 24, 37, 0.03) 0%, var(--ym-surface, #ffffff) 100%);
  border: 2px solid var(--ym-primary, #fa1825);
  border-radius: 14px;
  padding: 45px;
  text-align: center;
  box-shadow: var(--ym-shadow-lg, 0 10px 15px -3px rgba(0, 0, 0, 0.1));
}

@media (max-width: 576px) {
  .mc-cta-final {
    padding: 30px 20px;
  }
}

.mc-cta-final .mc-cta-title {
  font-size: 32px;
  line-height: 1.2;
  margin-bottom: 15px;
}

.mc-cta-final .mc-cta-subtitle {
  font-size: 16px;
  max-width: 650px;
  margin: 0 auto 30px auto;
  line-height: 1.6;
  color: var(--ym-text, #334155);
}

.mc-cta-features-grid {
  display: flex;
  justify-content: center;
  gap: 15px;
  margin-bottom: 35px;
  flex-wrap: wrap;
}

.mc-cta-feature-item {
  background: #ffffff;
  border: 1px solid var(--ym-border, #e2e8f0);
  border-radius: 10px;
  padding: 15px 20px;
  flex: 1;
  min-width: 220px;
  max-width: 260px;
  font-size: 14px;
  font-weight: 600;
  color: var(--ym-heading, #0f172a);
  box-shadow: var(--ym-shadow-sm, 0 1px 2px 0 rgba(0, 0, 0, 0.05));
  display: flex;
  align-items: center;
  justify-content: center;
  gap: 10px;
}

@media (max-width: 768px) {
  .mc-cta-features-grid {
    flex-direction: column;
    align-items: center;
  }
  .mc-cta-feature-item {
    width: 100%;
    max-width: 100%;
  }
}
</style>

<!-- ========================================================================= -->
<!-- ОСНОВНОЙ КАРКАС РАЗМЕТКИ СТРАНИЦЫ                                         -->
<!-- ========================================================================= -->
  <!-- 1. HERO-БЛОК АЛИНЫ (вся ширина = контент страницы, canvas справа от текста) -->
  <section id="factory" class="ym-hero-section">
    <style>
      /* Секция hero — как обычный блок статьи, без растягивания на viewport */
      #factory.ym-hero-section {
        position: relative;
        padding: 48px 0 56px;
        background: transparent;
        box-sizing: border-box;
        font-family: system-ui, -apple-system, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
      }

      /* Карточка hero — ровно ширина .ym-container (1170px), не шире */
      #factory .hero-panel {
        width: 100%;
        max-width: 100%;
        box-sizing: border-box;
        background: #ffffff;
        background-image:
          linear-gradient(to right, rgba(15, 23, 42, 0.03) 1px, transparent 1px),
          linear-gradient(to bottom, rgba(15, 23, 42, 0.03) 1px, transparent 1px);
        background-size: 40px 40px;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: clamp(28px, 4vw, 40px);
        overflow: hidden;
        box-shadow: var(--ym-shadow-sm);
      }

      #factory .ym-hero-inner {
        display: flex;
        flex-direction: row;
        align-items: stretch;
        justify-content: space-between;
        gap: clamp(24px, 3vw, 36px);
        width: 100%;
        max-width: 100%;
        box-sizing: border-box;
      }

      #factory .hero-content-left {
        flex: 0 1 48%;
        max-width: 520px;
        min-width: 0;
        display: flex;
        flex-direction: column;
        justify-content: center;
        z-index: 5;
      }

      #factory .giant-seo {
        font-family: 'Cuprum', sans-serif;
        font-size: clamp(32px, 3.8vw, 52px);
        font-weight: 900;
        line-height: 1.12;
        letter-spacing: -1px;
        color: #0f172a;
        margin: 0 0 20px 0;
      }

      #factory .giant-seo span {
        color: #fa1825;
        display: inline;
      }

      #factory .giant-seo-sub {
        font-size: clamp(15px, 1.5vw, 18px);
        line-height: 1.6;
        color: #475569;
        margin: 0 0 25px 0;
        max-width: 580px;
      }

      #factory .hero-primary-cta {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        padding: 14px 28px;
        background: #fa1825;
        color: #ffffff !important;
        border-radius: 14px;
        font-weight: 700;
        font-size: 15px;
        text-decoration: none;
        transition: all 0.3s ease;
        box-shadow: 0 4px 14px rgba(250, 24, 37, 0.25);
        width: fit-content;
        margin-bottom: 35px;
      }

      #factory .hero-primary-cta:hover {
        transform: translateY(-2px);
        background: #0f172a;
        box-shadow: 0 6px 20px rgba(15, 23, 42, 0.2);
      }

      #factory .vl-ui-tasks {
        display: flex;
        flex-direction: column;
        gap: 10px;
        max-width: 450px;
        width: 100%;
      }

      #factory .vl-ui-task {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 10px 16px;
        background: rgba(255, 255, 255, 0.9);
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        font-size: 13px;
        font-weight: 600;
        color: #475569;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.03);
        backdrop-filter: blur(6px);
        transition: all 0.3s ease;
      }

      #factory .vl-ui-task span {
        width: 26px;
        height: 26px;
        background: #f1f5f9;
        color: #475569;
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 11px;
        font-weight: 800;
        flex-shrink: 0;
        transition: all 0.3s ease;
      }

      #factory .vl-ui-task.active {
        border-color: #fa1825;
        color: #0f172a;
        background: #ffffff;
        box-shadow: 0 6px 16px rgba(250, 24, 37, 0.08);
        transform: translateX(6px);
      }

      #factory .vl-ui-task.active span {
        background: #fa1825;
        color: #ffffff;
      }

      /* Canvas — отдельная правая колонка, не фон hero */
      #factory .hero-animation-right {
        flex: 1 1 52%;
        min-width: 0;
        max-width: 100%;
        position: relative;
        height: 480px;
        overflow: hidden;
        border-radius: 12px;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
      }

      #factory #vibe-factory-canvas {
        position: absolute;
        inset: 0;
        width: 100%;
        height: 100%;
        display: block;
        z-index: 2;
      }

      #factory .vl-ui-pill {
        position: absolute;
        bottom: 12px;
        right: 12px;
        left: auto;
        display: flex;
        flex-direction: column;
        gap: 8px;
        z-index: 4;
        max-width: calc(100% - 24px);
      }

      #factory .vl-ui-pill span {
        padding: 8px 16px;
        background: rgba(255, 255, 255, 0.92);
        border: 1px solid #e2e8f0;
        border-radius: 999px;
        font-size: 12px;
        font-weight: 700;
        color: #1e293b;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.04);
        backdrop-filter: blur(6px);
        display: flex;
        align-items: center;
        gap: 8px;
        width: fit-content;
      }

      #factory .vl-ui-pill span::before {
        content: '';
        display: inline-block;
        width: 8px;
        height: 8px;
        background-color: var(--ym-primary);
        border-radius: 50%;
      }

      #factory .vl-ui-pill span.cpl::before {
        background-color: #fa1825;
      }

      @media (max-width: 1024px) {
        #factory.ym-hero-section {
          padding: 32px 0 40px;
        }

        #factory .ym-hero-inner {
          flex-direction: column;
          align-items: stretch;
        }

        #factory .hero-content-left {
          flex: 1 1 auto;
          max-width: 100%;
          align-items: center;
          text-align: center;
        }

        #factory .giant-seo-sub,
        #factory .vl-ui-tasks {
          margin-left: auto;
          margin-right: auto;
        }

        #factory .hero-animation-right {
          flex: 0 0 auto;
          width: 100%;
          height: 380px;
          margin-top: 8px;
        }

        #factory .vl-ui-pill {
          position: relative;
          bottom: auto;
          right: auto;
          flex-direction: row;
          flex-wrap: wrap;
          justify-content: center;
          margin-top: 12px;
          max-width: 100%;
        }
      }
    </style>

    <div class="ym-container">
      <div class="hero-panel">
        <div class="ym-hero-inner">
          <div class="hero-content-left">
            <h1 class="giant-seo">
              Реклама застройщика в Яндекс.Директ: как получать <span>дешевые лиды</span> на квартиры
            </h1>
            <p class="giant-seo-sub">
              Пошаговое руководство по настройке, ведению и оптимизации контекстной рекламы новостроек от агентства Пример
            </p>

            <a href="https://example.com/#order" class="hero-primary-cta">Получить предложение</a>

            <div class="vl-ui-tasks">
              <div class="vl-ui-task">
                <span>01</span> Семантика & Аудит ЖК
              </div>
              <div class="vl-ui-task">
                <span>02</span> Офферы & Креативы
              </div>
              <div class="vl-ui-task">
                <span>03</span> Запуск ЕПК в Директе
              </div>
              <div class="vl-ui-task">
                <span>04</span> Сквозная CRM-аналитика
              </div>
            </div>
          </div>

          <div class="hero-animation-right">
            <canvas id="vibe-factory-canvas"></canvas>
            <div class="vl-ui-pill">
              <span class="cpl">CPL: 4 500 ₽</span>
              <span>Лидов: +180/мес</span>
              <span>Конверсия: 8.4%</span>
              <span>Броней: 14</span>
            </div>
          </div>
        </div><!-- .ym-hero-inner -->
      </div><!-- .hero-panel -->
    </div><!-- .ym-container -->
  </section>

  <!-- 2. ВВЕДЕНИЕ СРАЗУ ПОСЛЕ HERO (СПЛИТ-СЕТКА: ТЕКСТ ВЫРОВНЕН ПО ЛЕВОМУ КРАЮ И С КРАСНОЙ ПОЛОСОЙ) -->
  <section class="ym-section ym-section-alt" style="padding: 80px 0;">
    <div class="ym-container">
      <div class="ym-grid-2">
        <!-- Левая колонка: Текст введения -->
        <div class="intro-text-col" style="text-align: left !important; border-left: 4px solid var(--ym-primary); padding-left: 30px;">
          <h2 style="font-family: 'Cuprum', sans-serif; font-size: 32px; font-weight: 700; margin-bottom: 20px; color: var(--ym-heading) !important; text-align: left !important;">
            Как застройщику продавать квартиры через Яндекс.Директ в 2026 году
          </h2>
          <p style="font-size: 16px; line-height: 1.6; margin-bottom: 15px; color: var(--ym-text) !important; text-align: left !important;">
            Рынок жилой недвижимости в 2026 году находится в состоянии тектонического сдвига. Эпоха массовой льготной ипотеки с субсидированными нулевыми ставками окончательно осталась в прошлом, а высокая ключевая ставка Центробанка вынуждает девелоперов полностью пересобирать свои маркетинговые стратегии. В условиях, когда классические методы привлечения клиентов стремительно дорожают, профессиональная <strong>реклама застройщика</strong> становится ключевым инструментом выживания бизнеса на рынке.
          </p>
          <p style="font-size: 16px; line-height: 1.6; margin-bottom: 15px; color: var(--ym-text) !important; text-align: left !important;">
            Сегодня <strong>маркетинг недвижимости</strong> — это не просто запуск красивых картинок с планировками. Это сложнейшая интеллектуальная работа с алгоритмами и данными. Потенциальный покупатель принимает решение о сделке в среднем от 3 до 6 месяцев, проходя через сложную воронку касаний. Пытаться выстроить продвижение по старинке, используя исключительно прямой «горячий» поиск — это прямой путь к выжиганию бюджетов. Системный <strong>маркетинг в недвижимости</strong> требует комплексного подхода, при котором традиционная <strong>реклама недвижимости</strong> дополняется новыми технологиями прогрева аудитории.
          </p>
          <p style="font-size: 16px; line-height: 1.6; margin-bottom: 15px; color: var(--ym-text) !important; text-align: left !important;">
            Чтобы выстроить стабильный поток сделок, современный <strong>отдел маркетинг застройщика</strong> должен использовать весь спектр инструментов, которые предлагает современная экосистема Яндекса. В этом материале мы подробно разберем, как правильно запустить кампании, обойти конкурентов и снизить стоимость привлечения реального покупателя. Мы разберем как базовые шаги, так и скрытые механики, о которых умалчивают классические агентства, осуществляющие <strong>продвижение недвижимости</strong> на перегретом рынке. Стратегический <strong>маркетинг застройщика</strong> в условиях <strong>маркетинг в недвижимости 2026</strong> года должен строиться на точных цифрах и инновационных подходах.
          </p>
          <div style="background: rgba(250, 24, 37, 0.05); border-radius: 8px; padding: 15px 20px; margin-top: 20px;">
            <p style="font-size: 14px; line-height: 1.5; font-weight: 600; color: var(--ym-heading) !important; margin: 0; text-align: left !important;">
              <span style="color: var(--ym-primary);">Коротко в 2026:</span> В условиях жесткой денежно-кредитной политики и высокой конкуренции успешное <strong>продвижение недвижимости</strong> строится вокруг тотальной автоматизации, работы с репутацией (SERM) и обучения алгоритмов Яндекса на реальных офлайн-конверсиях из CRM, а не на простых кликах по сайту.
            </p>
          </div>
        </div>
        
        <!-- Правая колонка: Декоративный элемент (KPI / Stats) -->
        <div class="intro-decor-col" style="display: flex; flex-direction: column; gap: 20px; justify-content: flex-start; align-items: stretch;">
          <div class="ym-card ym-card--fit" style="padding: 30px; background: var(--ym-surface); border: 1px solid var(--ym-border); border-radius: 14px; box-shadow: var(--ym-shadow);">
            <div style="display: flex; align-items: center; gap: 15px; margin-bottom: 15px;">
              <div style="width: 40px; height: 40px; background: rgba(250, 24, 37, 0.1); border-radius: 8px; display: flex; align-items: center; justify-content: center; color: var(--ym-primary); font-size: 20px; font-weight: bold;">
                📈
              </div>
              <h4 style="font-family: 'Cuprum', sans-serif; font-size: 20px; font-weight: 700; margin: 0; color: var(--ym-heading) !important;">Эффективность 2026</h4>
            </div>
            <p style="font-size: 14px; line-height: 1.5; color: var(--ym-text) !important; margin-bottom: 20px;">
              Интеграция CRM-аналитики и SERM-оптимизации позволяет застройщикам кратно повысить отдачу от контекстной рекламы.
            </p>
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
              <div style="background: var(--ym-bg); padding: 15px; border-radius: 10px; border: 1px solid var(--ym-border); text-align: center;">
                <div style="font-size: 24px; font-weight: 800; color: var(--ym-primary);">4.5x</div>
                <div style="font-size: 11px; color: #64748b; text-transform: uppercase; font-weight: 600; margin-top: 5px;">Снижение CPL</div>
              </div>
              <div style="background: var(--ym-bg); padding: 15px; border-radius: 10px; border: 1px solid var(--ym-border); text-align: center;">
                <div style="font-size: 24px; font-weight: 800; color: var(--ym-heading);">+398%</div>
                <div style="font-size: 11px; color: #64748b; text-transform: uppercase; font-weight: 600; margin-top: 5px;">Средний ROI</div>
              </div>
            </div>
          </div>
          
          <div class="ym-card ym-card--fit" style="padding: 25px; background: var(--ym-accent); border-radius: 14px; box-shadow: var(--ym-shadow); color: #ffffff;">
            <div style="display: flex; align-items: center; gap: 12px; margin-bottom: 10px;">
              <span style="color: var(--ym-primary); font-size: 18px;">🎯</span>
              <strong style="font-size: 15px; color: #ffffff !important;">Пример Strategy</strong>
            </div>
            <p style="font-size: 13px; line-height: 1.5; color: #cbd5e1 !important; margin: 0 0 14px 0;">
              Мы обучаем искусственный интеллект Яндекс.Директа находить покупателей с подтвержденным бюджетом, отсекая нецелевой трафик и ботов.
            </p>
            <ul style="margin: 0; padding-left: 18px; font-size: 13px; line-height: 1.45; color: #e2e8f0 !important;">
              <li style="margin-bottom: 6px;">CRM → ClientID → офлайн-конверсии</li>
              <li style="margin-bottom: 6px;">SERM и рейтинг ЖК на Картах</li>
              <li>Brandformance + post-view аналитика</li>
            </ul>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- 3. ОГЛАВЛЕНИЕ .ym-toc (ЦЕНТРИРОВАННЫЕ PILL-КНОПКИ) -->
  <div class="ym-toc-wrapper" style="margin: -20px auto 40px; text-align: center; position: relative; z-index: 10;">
    <div class="ym-container">
      <div class="ym-toc">
        <a href="#section-2">⚠️ Боли застройщиков</a>
        <a href="#section-3">⚙️ Пошаговый план & Симулятор</a>
        <a href="#section-4">📊 Кейсы лидогенерации</a>
        <a href="#section-5">❓ Вопросы и ответы</a>
        <a href="#section-6">📚 Полезные материалы</a>
        <a href="#section-7">🔍 Бесплатный аудит</a>
      </div>
    </div>
  </div>

  <!-- 4. РАЗДЕЛ 2 (БОЛИ ЗАСТРОЙЩИКОВ) -->
  <section id="section-2" class="ym-section reveal">
    <div class="ym-container">
      <h2 class="ym-section-title">С какими трудностями сталкиваются девелоперы при продвижении ЖК?</h2>
      <p class="ym-section-subtitle">Анализ ключевых барьеров, юридических рисков и реальной стоимости лида в недвижимости на 2026 год</p>
      
      <div style="font-size: 16px; line-height: 1.6; color: var(--ym-text) !important; margin-bottom: 40px;">
        <p style="margin-bottom: 20px;">
          Запуск рекламной кампании в сфере девелопмента сопряжен с огромным количеством рисков и скрытых барьеров. Большинство рекламодателей совершают фундаментальную ошибку: они рассматривают рекламную систему как изолированный инструмент. Они уверены, что если контекстная реклама настроена технически верно, то продажи пойдут автоматически. На практике это не так, и даже самая качественная <strong>реклама от застройщика жк</strong> может показать нулевую эффективность без должной подготовки.
        </p>
        
        <h3 style="font-family: 'Cuprum', sans-serif; font-size: 24px; font-weight: 700; margin: 35px 0 15px 0; color: var(--ym-heading) !important;">
          Реклама вне вакуума: почему идеальный Директ не продает без управления репутацией (SERM)
        </h3>
        <p style="margin-bottom: 20px;">
          Покупка квартиры — это сделка с высочайшим чеком. Логично, что перед принятием решения пользователь детально изучает застройщика и конкретный жилой комплекс. Как только потенциальный покупатель видит ваше объявление — будь то активная <strong>реклама квартир</strong> на поиске или медийный баннер, он делает простое действие — открывает <strong>Яндекс.Карты</strong> или вбивает в поиск название ЖК, чтобы почитать отзывы. Именно в этот момент решается судьба рекламного бюджета.
        </p>
        <p style="margin-bottom: 20px;">
          Если ваш строящийся объект имеет рейтинг на Картах ниже 4.2–4.5 звезд, если там висят неотвеченные негативные комментарии о задержках сроков, плохом качестве отделки или хамстве менеджеров, то весь ваш горячий платный трафик просто уйдет к конкурентам. Низкий рейтинг ЖК на Картах убивает конверсию даже самой идеальной рекламной кампании в Директе. Именно поэтому <strong>продвижение застройщика</strong> должно быть неразрывно связано с SERM (управлением репутацией в поисковой выдаче). Прежде чем вливать миллионные бюджеты в контекст, необходимо привести в порядок карточки объектов на Картах, мотивировать лояльных дольщиков оставлять положительные отзывы и оперативно отрабатывать негатив. Когда ведется <strong>реклама квартиры застройщик</strong> должен понимать: репутационный фон важнее ставок в рекламном кабинете.
        </p>
      </div>
      
      <h3 style="font-family: 'Cuprum', sans-serif; font-size: 24px; font-weight: 700; margin: 40px 0 20px 0; color: var(--ym-heading) !important; text-align: center;">
        Постоянный рост CPL и расходов на рекламу у застройщика
      </h3>
      <p style="font-size: 16px; line-height: 1.6; color: var(--ym-text) !important; margin-bottom: 30px; text-align: center; max-width: 800px; margin-left: auto; margin-right: auto;">
        Главная боль любого девелопера в последние годы — неудержимый рост стоимости привлечения клиентов. Рынок перегрет, аукцион переполнен крупными игроками, а покупательская способность из-за отмены субсидированных программ падает. В результате стоимость клика на поиске по коммерческим запросам бьет все рекорды, а классическая <strong>контекстная реклама недвижимости</strong> становится поистине золотой. Привлекать дешевые <strong>лиды недвижимость</strong> силами только одного канала становится практически нереальным.
      </p>
      
      <!-- Сетка карточек CPL -->
      <div class="ym-grid-3" style="margin-bottom: 40px;">
        <div class="ym-card">
          <div class="ym-card-icon">🏢</div>
          <h3>Эконом- и комфорт-класс</h3>
          <p style="font-weight: bold; color: var(--ym-primary) !important; font-size: 18px; margin-bottom: 10px;">Регионы</p>
          <ul style="padding-left: 20px; color: var(--ym-text); font-size: 14px; line-height: 1.6; margin: 0;">
            <li>Уникальный первичный лид: <strong>4 000 – 12 000 ₽</strong></li>
            <li>Квалифицированный лид: <strong>10 000 – 20 000 ₽</strong></li>
          </ul>
        </div>
        
        <div class="ym-card">
          <div class="ym-card-icon">✨</div>
          <h3>Комфорт+ и бизнес-класс</h3>
          <p style="font-weight: bold; color: var(--ym-primary) !important; font-size: 18px; margin-bottom: 10px;">Регионы</p>
          <ul style="padding-left: 20px; color: var(--ym-text); font-size: 14px; line-height: 1.6; margin: 0;">
            <li>Уникальный первичный лид: <strong>8 000 – 20 000 ₽</strong></li>
            <li>Квалифицированный лид: <strong>15 500 – 50 000 ₽</strong></li>
          </ul>
        </div>
        
        <div class="ym-card">
          <div class="ym-card-icon">👑</div>
          <h3>Любой сегмент</h3>
          <p style="font-weight: bold; color: var(--ym-primary) !important; font-size: 18px; margin-bottom: 10px;">Москва и СПб</p>
          <ul style="padding-left: 20px; color: var(--ym-text); font-size: 14px; line-height: 1.6; margin: 0;">
            <li>Уникальный первичный лид: <strong>12 000 – 30 000 ₽</strong></li>
            <li>Квалифицированный лид: <strong>25 000 – 80 000 ₽</strong></li>
          </ul>
        </div>
      </div>
      
      <div class="ym-grid-2" style="margin-bottom: 40px; gap: 30px;">
        <div class="ym-card" style="padding: 30px;">
          <div class="ym-card-icon">📈</div>
          <h3>Инвестиционная недвижимость</h3>
          <p style="font-weight: bold; color: var(--ym-primary) !important; font-size: 18px; margin-bottom: 10px;">Апартаменты, доходные программы</p>
          <ul style="padding-left: 20px; color: var(--ym-text); font-size: 14px; line-height: 1.6; margin: 0;">
            <li>Уникальный первичный лид: <strong>20 000 – 50 000 ₽</strong></li>
            <li>Квалифицированный лид: <strong>от 50 000 ₽</strong></li>
          </ul>
        </div>
        
        <div class="ym-card" style="padding: 30px;">
          <div class="ym-card-icon">💎</div>
          <h3>Элитная недвижимость</h3>
          <p style="font-weight: bold; color: var(--ym-primary) !important; font-size: 18px; margin-bottom: 10px;">Премиум и делюкс сегмент</p>
          <ul style="padding-left: 20px; color: var(--ym-text); font-size: 14px; line-height: 1.6; margin: 0;">
            <li>Уникальный первичный лид: <strong>от 50 000 ₽</strong></li>
            <li>Квалифицированный лид: <strong>от 100 000 ₽</strong></li>
          </ul>
        </div>
      </div>
      
      <div style="font-size: 16px; line-height: 1.6; color: var(--ym-text) !important; margin-bottom: 40px;">
        <p style="margin-bottom: 20px;">
          При таких затратах хаотичная <strong>покупка лидов недвижимость</strong> без жесткого контроля окупаемости быстро приводит к убыткам девелопера. Нельзя просто <strong>купить лиды на недвижимость</strong> сомнительного качества на биржах — нужно уметь выстраивать собственную систему лидогенерации. Даже когда ведется <strong>продвижение агентство недвижимости</strong> или крупного девелопера, специалисты сталкиваются с одинаковыми вызовами высокой стоимости привлечения клиентов. Анализируя многочисленные <strong>кейсы продвижение недвижимость</strong>, мы видим, что успешные кампании выигрывают за счет глубокой сегментации аудитории и жесткого контроля воронки продаж, снижая расходы на нецелевые показы.
        </p>
        
        <div class="ym-prompt-card" style="margin-top: 30px;">
          <div class="ym-prompt-text">
            Определение: Квалифицированный лид (квал-лид) — это потенциальный клиент, который в ходе телефонного разговора или переписки подтвердил намерение купить недвижимость, соответствует критериям по бюджету, региону и способу покупки (ипотека, наличные, рассрочка) и согласился на дальнейший контакт.
          </div>
          <div class="ym-prompt-result">
            <span>🎯</span> Квал-лид является главным ориентиром для оптимизации умных кампаний.
          </div>
        </div>
        
        <h3 style="font-family: 'Cuprum', sans-serif; font-size: 24px; font-weight: 700; margin: 40px 0 15px 0; color: var(--ym-heading) !important;">
          Жесткие правила и требования к рекламе застройщика (214-ФЗ и маркировка)
        </h3>
        <p style="margin-bottom: 20px;">
          Помимо жесткой конкуренции, застройщики сталкиваются с серьезным юридическим давлением со стороны государства. Ошибка в тексте объявления или на баннере может обернуться крупными штрафами со стороны ФАС (Федеральной антимонопольной службы).
        </p>
        <p style="margin-bottom: 20px;">
          Прежде всего, <strong>закон о рекламе застройщик</strong> обязывает строго соблюдать нормы Федерального закона № 214-ФЗ. Любая <strong>реклама новостроек</strong> (особенно объектов на стадии котлована или строительства) должна содержать обязательные дисклеймеры. В них должны быть четко указаны:
        </p>
        <ol style="padding-left: 20px; margin-bottom: 20px; color: var(--ym-text) !important;">
          <li style="margin-bottom: 10px;">Официальное наименование застройщика либо коммерческое название проекта, подлежащего рекламированию.</li>
          <li style="margin-bottom: 10px;">Прямая ссылка на сайт единой информационной системы жилищного строительства (наш.дом.рф), где размещена проектная декларация ЖК.</li>
        </ol>
        <p style="margin-bottom: 20px;">
          Кроме того, с введением обязательной маркировки интернет-рекламы каждый креатив (текст, изображение, видео) должен получить уникальный идентификатор — токен (ERID). Все данные по показам, расходам и договорам должны своевременно передаваться в ОРД (Оператор рекламных данных) для последующей отправки в ЕРИР.
        </p>
        <p style="margin-bottom: 20px;">
          Изучая <strong>реклама застройщика требования</strong> законодательства, юристы и маркетологи обязаны тщательно проверять каждый баннер и текст. Правильно настроенный <strong>реклама застройщика дисклеймер</strong> и корректно указанный токен уберегут компанию от штрафных санкций.
        </p>
        
        <div style="background: rgba(250, 24, 37, 0.05); border-left: 4px solid var(--ym-primary); padding: 15px 20px; border-radius: 0 8px 8px 0; margin-top: 25px;">
          <p style="font-size: 14px; line-height: 1.5; margin: 0; color: var(--ym-heading) !important; font-weight: 600;">
            Справочно: Игнорирование требований маркировки или отсутствие дисклеймера подпадает под статью 14.3 КоАП РФ. Штрафы для юридических лиц составляют от 100 000 до 500 000 рублей за каждое незарегистрированное объявление.
          </p>
        </div>
      </div>
    </div>
  </section>

  <!-- 5. БЛОК 1 АРТУРА (SERM-АУДИТ) -->
  <div class="mc-cta-container reveal">
    <div class="mc-cta-card-serm">
      <div class="mc-cta-row">
        <div class="mc-cta-content">
          <h3 class="mc-cta-title">Ваша реклама не продает из-за отзывов на Яндекс.Картах?</h3>
          <p class="mc-cta-text">
            Пока вы бьетесь за ставки в Директе, покупатели гуглят репутацию вашего ЖК и уходят к конкурентам. Получите бесплатный экспресс-анализ SERM и репутационный аудит ваших объектов на Картах от экспертов Пример.
          </p>
        </div>
        <div class="mc-cta-btn-wrapper">
          <a href="https://example.com/#order" class="mc-cta-btn-primary">Получить предложение</a>
        </div>
      </div>
    </div>
  </div>

  <!-- 6. РАЗДЕЛ 3 (РЕШЕНИЕ: ПОШАГОВАЯ ИНСТРУКЦИЯ ПО НАСТРОЙКЕ) -->
  <section id="section-3" class="ym-section ym-section-alt reveal">
    <div class="ym-container">
      <h2 class="ym-section-title">Пошаговая инструкция по настройке Яндекс.Директ для новостроек</h2>
      <p class="ym-section-subtitle">Технологическая карта запуска контекстной рекламы от экспертов Пример</p>
      
      <div class="ym-timeline">
        <!-- Этап 1 -->
        <div class="ym-step">
          <div class="ym-step-num">1</div>
          <div class="ym-step-content">
            <h3>Этап 1. Подготовка посадочной страницы ЖК и сбор семантики</h3>
            <p style="margin-bottom: 15px;">
              Успешное <strong>продвижение объекта недвижимости</strong> начинается с подготовки посадочной страницы. В 2026 году классические перегруженные сайты застройщиков с огромным количеством тяжелой графики уходят в прошлое. Качественная <strong>настройка директа для недвижимости</strong> не принесет плодов, если посадочная страница не адаптирована под требования рынка:
            </p>
            <ul style="padding-left: 20px; margin-bottom: 20px; color: var(--ym-text) !important; font-size: 15px; line-height: 1.6;">
              <li style="margin-bottom: 8px;"><strong>Максимальная скорость загрузки:</strong> Страница должна открываться на мобильных устройствах менее чем за 1.5 секунды. Более 75% трафика в недвижимости сейчас идет со смартфонов.</li>
              <li style="margin-bottom: 8px;"><strong>Конверсионные воронки без давления:</strong> Посетители боятся сразу оставлять контакты для звонка менеджера. Используйте интерактивные квизы (опросы) с легким первым шагом: «Рассчитать платеж по ипотеке», «Пройти тест и скачать каталог планировок под ваш бюджет». Это эффективная <strong>реклама на сайтах застройщиков</strong>, вовлекающая пользователя в диалог.</li>
              <li style="margin-bottom: 8px;"><strong>Чат-лендинги и мессенджеры:</strong> Дайте пользователю возможность связаться с отделом продаж через Telegram или WhatsApp в один клик.</li>
            </ul>
            <p style="margin-bottom: 15px;">
              Параллельно ведется сбор семантического ядра. Вся семантика делится на четыре основных кластера:
            </p>
            <ol style="padding-left: 20px; margin-bottom: 15px; color: var(--ym-text) !important; font-size: 15px; line-height: 1.6;">
              <li style="margin-bottom: 8px;"><strong>Брендовые запросы:</strong> (например, <em>«ЖК название купить квартиру»</em>, <em>«застройщик название»</em>). Это самый горячий трафик, который необходимо выкупать в 100% случаев, чтобы не отдавать его агрегаторам.</li>
              <li style="margin-bottom: 8px;"><strong>Целевые коммерческие запросы:</strong> Например, фразы «<strong>реклама квартира купить</strong>», «купить квартиру в новостройке», «kвартиры от застройщика реклама».</li>
              <li style="margin-bottom: 8px;"><strong>Конкурентные запросы:</strong> Таргетинг по названиям соседних жилых комплексов аналогичного класса. Помогает перехватить аудиторию, которая находится в процессе выбора.</li>
              <li style="margin-bottom: 8px;"><strong>Географические запросы:</strong> Привязанные к конкретным районам, станциям метро или шоссе.</li>
            </ol>
            <p style="margin: 0;">
              Критически важно собрать детальный список минус-слов. Сюда должны войти такие фразы, как <em>«аренда»</em>, <em>«вторичка»</em>, <em>«ремонт»</em>, <em>«посуточно»</em>, <em>«без посредников»</em>, <em>«форум жильцов»</em>, <em>«вакансии»</em>. Это исключит нецелевые показы и сэкономит до 30% бюджета.
            </p>
          </div>
        </div>
        
        <!-- Этап 2 -->
        <div class="ym-step">
          <div class="ym-step-num">2</div>
          <div class="ym-step-content">
            <h3>Этап 2. Эффективные форматы Директа: Поиск, РСЯ, Рекламная сеть и Мастер Кампаний</h3>
            <p style="margin-bottom: 15px;">
              В 2026 году ландшафт контекстной рекламы претерпел революционные изменения. Ручное управление ставками практически изжило себя: доля ручных кампаний упала ниже 10%. На смену ручной работе пришла тотальная алгоритмизация. Вводя в поиск Яндекса фразу «<strong>директ недвижимость</strong>», специалисты ищут новые подходы к автоматическому биддингу.
            </p>
            <p style="margin-bottom: 15px;">
              Главным стандартом для девелоперов стала <strong>Единая перфоманс-кампания (ЕПК)</strong>. Этот инструмент объединяет в рамках одной кампании показы на Поиске, в РСЯ (Рекламной сети Яндекса), в товарной галерее и смарт-баннеры. ЕПК позволяет алгоритмам Яндекса обучать кампании гораздо быстрее, поскольку все данные о поведении пользователей собираются в едином пуле. В этих условиях <strong>реклама застройщиков недвижимости</strong> стала более технологичной и гибкой.
            </p>
            <p style="margin-bottom: 15px;">
              При планировании медиасплита мы используем следующие форматы:
            </p>
            <ul style="padding-left: 20px; margin: 0; color: var(--ym-text) !important; font-size: 15px; line-height: 1.6;">
              <li style="margin-bottom: 8px;"><strong>Поиск Яндекса:</strong> Здесь отлично работают динамические объявления на основе XML-фидов в формате YRL (Yandex Realty Language). Если у вас большой пул квартир, система автоматически формирует объявления под конкретные планировки и площади. Включение опции «динамические места показа» на Поиске увеличивает CTR объявлений на 10–15% без роста стоимости клика.</li>
              <li style="margin-bottom: 8px;"><strong>РСЯ (Рекламная сеть):</strong> Ручное управление ставками здесь полностью отключено. Все кампании работают исключительно на автостратегиях. Главное здесь — правильный выбор таргетингов (интересы, краткосрочные намерения, посещение сайтов конкурентов, автотаргетинг) и качественные креативы.</li>
              <li style="margin-bottom: 8px;"><strong>Мастер Кампаний:</strong> Идеальный инструмент для быстрого тестирования гипотез и запуска простых связок. Позволяет платить только за целевые действия (например, за заполнение лид-формы).</li>
              <li style="margin-bottom: 8px;"><strong>Инструменты Яндекса:</strong> Используя платформу <strong>яндекс недвижимость продвижение</strong> объектов можно масштабировать на новую теплую аудиторию, а инструмент «<strong>яндекс недвижимость реклама</strong>» в котором позволяет показывать карточки квартир прямо в целевом каталоге классифайда, дает прямой коммерческий трафик.</li>
            </ul>
          </div>
        </div>
        
        <!-- Этап 3 -->
        <div class="ym-step">
          <div class="ym-step-num">3</div>
          <div class="ym-step-content">
            <h3>Этап 3. Разработка сильных офферов (ипотека, рассрочка, скидки) и креативов</h3>
            <p style="margin-bottom: 15px; font-weight: bold; color: var(--ym-heading) !important;">
              Борьба с креативной слепотой: как победить однообразие нейросетей (YandexGPT/YandexART)
            </p>
            <p style="margin-bottom: 15px;">
              С одной стороны, появление встроенных инструментов ИИ в Яндекс.Директ упростило жизнь рекламодателям: нейросети могут автоматически генерировать до 25 вариантов заголовков, текстов и картинок по одной лишь ссылке на сайт застройщика. С другой стороны, это породило огромную проблему — «креативное однообразие». Ленты пользователей заполнились абсолютно одинаковыми, рафинированными изображениями идеальных счастливых семей на фоне безликих 3D-рендеров новостроек. Возник эффект баннерной слепоты к ИИ-контенту. Когда настраивается <strong>реклама новых квартир</strong> или запускается <strong>реклама продажи недвижимости</strong>, стандартный подход перестает приносить лиды.
            </p>
            <p style="margin-bottom: 15px;">
              Чтобы выделиться в 2026 году, команда Пример рекомендует использовать комбинированный подход:
            </p>
            <ol style="padding-left: 20px; margin-bottom: 15px; color: var(--ym-text) !important; font-size: 15px; line-height: 1.6;">
              <li style="margin-bottom: 8px;"><strong>Реальные «живые» кадры вместо идеального ИИ:</strong> Качественные фотографии со строительной площадки, реальный вид из окон готовых этажей, настоящие шоу-румы с отделкой работают значительно лучше, чем глянцевые рендеры. Они вызывают доверие и доказывают надежность девелопера.</li>
              <li style="margin-bottom: 8px;"><strong>ИИ как база + ручной дизайн:</strong> Используйте генеративные сети для создания необычных фонов или концепций, но обязательно накладывайте поверх качественную графику, фирменные плашки, реальные планировки и четкий текст оффера. Только так <strong>реклама квартиры в новостройке</strong> будет выделяться в ленте РСЯ.</li>
              <li style="margin-bottom: 8px;"><strong>Сильные финансовые триггеры:</strong> В условиях отсутствия дешевой стандартной ипотеки покупателя привлекают альтернативные схемы покупки. Ваши креативы должны содержать конкретные финансовые решения:
                <ul style="padding-left: 20px; margin-top: 8px;">
                  <li style="margin-bottom: 5px;"><em>Траншевая ипотека:</em> Ипотека за 1 рубль в месяц до момента ввода дома в эксплуатацию.</li>
                  <li style="margin-bottom: 5px;"><em>Рассрочка без переплат:</em> Актуальна <strong>реклама рассрочка от застройщика</strong> с первоначальным взносом от 10% и возможностью последующего перехода в ипотеку.</li>
                  <li style="margin-bottom: 5px;"><em>Субсидированные программы:</em> Совместные программы банков и девелоперов со сниженной ставкой на первые годы. На поиске отлично работает связка «<strong>реклама квартиры ипотека</strong>» с указанием конкретного ежемесячного платежа, рассчитанного для реальных планировок.</li>
                </ul>
              </li>
            </ol>
            <p style="margin: 0;">
              Когда запускается кампания «моя реклама», недвижимость, квартиры в которой рекламируются, должны иметь понятные УТП. Если вы запускаете <strong>реклама продажи квартир</strong>, всегда указывайте выгоды в лоб — например, «чистовая отделка в подарок» или «кухня со всей техникой при бронировании до конца недели».
            </p>
          </div>
        </div>
        
        <!-- Этап 4 -->
        <div class="ym-step">
          <div class="ym-step-num">4</div>
          <div class="ym-step-content">
            <h3>Этап 4. Сквозная аналитика: от первого клика до бронирования квартиры</h3>
            <p style="margin-bottom: 15px; font-weight: bold; color: var(--ym-heading) !important;">
              Пошаговая карта микроконверсий для автостратегий
            </p>
            <p style="margin-bottom: 15px;">
              Покупка квартиры — это не импульсивный выбор. Цикл принятия решения слишком длинный. Если вы настроите автостратегию Яндекса («Максимум конверсий») с оптимизацией под конечную цель «Подписание ДДУ» или даже «Бронирование квартиры», кампания быстро остановится. Алгоритмам Яндекса банально не хватит данных для обучения: за неделю может происходить всего несколько таких крупных транзакций, тогда как искусственному интеллекту требуется минимум 10–20 целевых действий в неделю на одну кампанию для корректной работы.
            </p>
            <p style="margin-bottom: 15px;">
              Решением является построение детальной карты промежуточных микроконверсий, которые выступают в роли «топлива» для автостратегий:
            </p>
            <ol style="padding-left: 20px; margin-bottom: 15px; color: var(--ym-text) !important; font-size: 15px; line-height: 1.6;">
              <li style="margin-bottom: 8px;"><strong>Микроконверсия 1 (холодная):</strong> Прохождение квиза по выбору квартиры до финального экрана или расчет платежа на ипотечном калькуляторе.</li>
              <li style="margin-bottom: 8px;"><strong>Микроконверсия 2 (теплая):</strong> Скачивание PDF-презентации планировок ЖК с обязательным вводом номера телефона.</li>
              <li style="margin-bottom: 8px;"><strong>Микроконверсия 3 (горячая):</strong> Квалифицированный лид (звонок длительностью более 90 секунд или заявка, подтвержденная менеджером в CRM).</li>
              <li style="margin-bottom: 8px;"><strong>Макроконверсия (бизнес-цель):</strong> Визит в офис продаж, бронирование квартиры, подписание договора долевого участия.</li>
            </ol>
            <p style="margin-bottom: 15px;">
              Технически это реализуется через интеграцию CRM-системы (например, amoCRM или Bitrix24) с Яндекс.Директом по ClientID через Центр конверсий. Как только лид продвигается по воронке CRM до статуса «Квалифицирован», эти данные мгновенно улетают обратно в Директ. В результате алгоритм Яндекса оптимизирует показы так, чтобы привлекать не просто дешевые клики, а именно тех пользователей, которые с высокой долей вероятности превратятся в реальных покупателей.
            </p>
            
            <div style="background: rgba(250, 24, 37, 0.05); border-left: 4px solid var(--ym-primary); padding: 15px 20px; border-radius: 0 8px 8px 0; margin-top: 20px;">
              <p style="font-size: 14px; line-height: 1.5; margin: 0; color: var(--ym-heading) !important; font-weight: 600;">
                Итог по аналитике: Передача офлайн-конверсий из CRM в Яндекс.Директ по ClientID позволяет алгоритмам обучаться на реальном поведении покупателей, а не на случайных кликах ботов или "мусорных" заявках.
              </p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- 7. БЛОК БОРИСА (СИМУЛЯТОР ВОРОНКИ И CPL) -->
  <section id="boris-funnel-simulator" class="boris-funnel-section">
    <div class="boris-funnel-container">
      <div class="boris-funnel-card">
        <div class="boris-funnel-split">
          
          <!-- Левая колонка: Управление и Описание -->
          <div class="boris-funnel-left">
            <span class="boris-eyebrow">СИМУЛЯТОР АВТОСТРАТЕГИЙ</span>
            <h3 class="boris-title">Интерактивный симулятор воронки и CPL</h3>
            <p class="boris-desc">
              Настройте параметры воронки и выберите режим обучения алгоритма Яндекс.Директа. Посмотрите в реальном времени, как передача данных из CRM (офлайн-конверсий) перестраивает закупку трафика, снижает стоимость лида (CPL) и увеличивает количество реальных сделок (ДДУ).
            </p>
            
            <!-- Переключатель режимов -->
            <div class="boris-toggle-container">
              <span class="boris-toggle-label">Режим оптимизации Директа:</span>
              <div class="boris-toggle-buttons">
                <button id="boris-btn-click" class="boris-toggle-btn active" onclick="setBorisMode('click')">
                  Оптимизация по кликам
                </button>
                <button id="boris-btn-crm" class="boris-toggle-btn" onclick="setBorisMode('crm')">
                  Обучение по CRM (Офлайн)
                </button>
              </div>
            </div>

            <!-- Слайдеры параметров -->
            <div class="boris-sliders">
              <div class="boris-slider-group">
                <label class="boris-slider-header" for="boris-slider-budget">
                  <span class="boris-slider-title">Месячный бюджет:</span>
                  <span id="boris-val-budget" class="boris-slider-value">500 000 ₽</span>
                </label>
                <input type="range" id="boris-slider-budget" min="200000" max="2000000" step="50000" value="500000" oninput="updateBorisCalculations()">
              </div>

              <div class="boris-slider-group">
                <label class="boris-slider-header" for="boris-slider-cr1">
                  <span class="boris-slider-title">Конверсия в микроконверсию (квиз/планировка):</span>
                  <span id="boris-val-cr1" class="boris-slider-value">5%</span>
                </label>
                <input type="range" id="boris-slider-cr1" min="1" max="15" step="0.5" value="5" oninput="updateBorisCalculations()">
              </div>

              <div class="boris-slider-group">
                <label class="boris-slider-header" for="boris-slider-cr2">
                  <span class="boris-slider-title">Конверсия в квал-лид (CRM):</span>
                  <span id="boris-val-cr2" class="boris-slider-value">15%</span>
                </label>
                <input type="range" id="boris-slider-cr2" min="5" max="40" step="1" value="15" oninput="updateBorisCalculations()">
              </div>

              <div class="boris-slider-group">
                <label class="boris-slider-header" for="boris-slider-cr3">
                  <span class="boris-slider-title">Конверсия из квал-лида в сделку (ДДУ):</span>
                  <span id="boris-val-cr3" class="boris-slider-value">10%</span>
                </label>
                <input type="range" id="boris-slider-cr3" min="2" max="20" step="0.5" value="10" oninput="updateBorisCalculations()">
              </div>
            </div>

            <!-- Мини-инструкция -->
            <div class="boris-notes">
              <div class="boris-note-item">
                <span class="boris-note-icon">💡</span>
                <span class="boris-note-text"><strong>Оптимизация по кликам</strong> ведет много дешевого, но холодного трафика. Алгоритм обучает кампании на кликах и не знает о качестве заявок.</span>
              </div>
              <div class="boris-note-item">
                <span class="boris-note-icon">🚀</span>
                <span class="boris-note-text"><strong>Обучение по CRM</strong> передает данные о сделках обратно в Директ. Алгоритм сужает таргетинг на платежеспособную аудиторию, снижая CPL.</span>
              </div>
            </div>
          </div>

          <!-- Правая колонка: Canvas-визуализация и Живые метрики -->
          <div class="boris-funnel-right">
            <!-- Оболочка Canvas -->
            <div class="boris-canvas-wrapper">
              <canvas id="boris-canvas"></canvas>
            </div>

            <!-- Сетка живых метрик -->
            <div class="boris-metrics-grid">
              <div class="boris-metric-card">
                <span class="boris-metric-title">Клики</span>
                <span id="boris-metric-clicks" class="boris-metric-value">11 111</span>
              </div>
              <div class="boris-metric-card">
                <span class="boris-metric-title">Квал-лиды (CRM)</span>
                <span id="boris-metric-leads" class="boris-metric-value">83</span>
              </div>
              <div class="boris-metric-card highlight-red">
                <span class="boris-metric-title">CPL (Цена квал-лида)</span>
                <span id="boris-metric-cpl" class="boris-metric-value">6 024 ₽</span>
              </div>
              <div class="boris-metric-card highlight-primary">
                <span class="boris-metric-title">Сделки (ДДУ)</span>
                <span id="boris-metric-deals" class="boris-metric-value">8.3</span>
              </div>
              <div class="boris-metric-card">
                <span class="boris-metric-title">CAC (Цена сделки)</span>
                <span id="boris-metric-cac" class="boris-metric-value">60 240 ₽</span>
              </div>
              <div class="boris-metric-card">
                <span class="boris-metric-title">ROI проекта</span>
                <span id="boris-metric-roi" class="boris-metric-value">+398%</span>
              </div>
            </div>
          </div>

        </div>
      </div>
    </div>

    <!-- Стили блока Бориса -->
    <style>
      .boris-funnel-section {
        padding: 80px 0;
        background-color: var(--ym-bg, #f8fafc);
      }
      .boris-funnel-container {
        max-width: var(--mc-container-max);
        margin: 0 auto;
        padding: 0 20px;
      }
      .boris-funnel-card {
        background: var(--ym-surface, #ffffff);
        border-radius: 14px;
        border: 1px solid var(--ym-border, #e2e8f0);
        box-shadow: var(--ym-shadow, 0 10px 30px -10px rgba(15, 23, 42, 0.08));
        padding: 32px;
        overflow: hidden;
      }
      .boris-funnel-split {
        display: grid;
        grid-template-columns: 1.1fr 1.3fr;
        gap: 40px;
        align-items: start;
      }
      @media (max-width: 1023px) {
        .boris-funnel-split {
          grid-template-columns: 1fr;
          gap: 32px;
        }
      }
      .boris-eyebrow {
        display: inline-block;
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 1.5px;
        color: var(--ym-primary, #fa1825);
        text-transform: uppercase;
        margin-bottom: 12px;
      }
      .boris-title {
        font-family: 'Cuprum', sans-serif;
        font-size: 28px;
        font-weight: 700;
        color: var(--ym-heading, #0f172a) !important;
        margin: 0 0 16px 0 !important;
        line-height: 1.2;
      }
      .boris-desc {
        font-size: 15px;
        line-height: 1.6;
        color: var(--ym-text, #334155) !important;
        margin-bottom: 24px;
      }
      .boris-toggle-container {
        margin-bottom: 24px;
      }
      .boris-toggle-label {
        display: block;
        font-size: 13px;
        font-weight: 600;
        color: var(--ym-text, #334155);
        margin-bottom: 8px;
      }
      .boris-toggle-buttons {
        display: flex;
        background: #f1f5f9;
        padding: 4px;
        border-radius: 8px;
        border: 1px solid var(--ym-border, #e2e8f0);
      }
      .boris-toggle-btn {
        flex: 1;
        padding: 10px 16px;
        font-size: 14px;
        font-weight: 600;
        border: none;
        background: transparent;
        color: #475569;
        border-radius: 6px;
        cursor: pointer;
        transition: all 0.2s ease;
      }
      .boris-toggle-btn:hover {
        color: var(--ym-heading, #0f172a);
      }
      .boris-toggle-btn.active {
        background: var(--ym-primary, #fa1825);
        color: #ffffff !important;
        box-shadow: 0 2px 4px rgba(250, 24, 37, 0.2);
      }
      .boris-sliders {
        display: flex;
        flex-direction: column;
        gap: 20px;
        margin-bottom: 24px;
      }
      .boris-slider-group {
        display: flex;
        flex-direction: column;
        gap: 6px;
      }
      .boris-slider-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 8px;
      }
      label.boris-slider-header { cursor: default; }
      .boris-slider-title {
        font-size: 13px;
        font-weight: 600;
        color: var(--ym-text, #334155);
      }
      .boris-slider-value {
        font-size: 14px;
        font-weight: 700;
        color: var(--ym-primary, #fa1825);
      }
      .boris-sliders input[type="range"] {
        -webkit-appearance: none;
        width: 100%;
        height: 6px;
        background: #e2e8f0;
        border-radius: 3px;
        outline: none;
      }
      .boris-sliders input[type="range"]::-webkit-slider-thumb {
        -webkit-appearance: none;
        width: 18px;
        height: 18px;
        border-radius: 50%;
        background: var(--ym-primary, #fa1825);
        cursor: pointer;
        border: 2px solid #ffffff;
        box-shadow: 0 1px 3px rgba(0,0,0,0.15);
        transition: transform 0.1s ease;
      }
      .boris-sliders input[type="range"]::-webkit-slider-thumb:hover {
        transform: scale(1.15);
      }
      .boris-sliders input[type="range"]::-webkit-slider-runnable-track {
        width: 100%;
        height: 6px;
        cursor: pointer;
        background: #e2e8f0;
        border-radius: 3px;
      }
      .boris-sliders input[type="range"]::-moz-range-track {
        width: 100%;
        height: 6px;
        cursor: pointer;
        background: #e2e8f0;
        border-radius: 3px;
      }
      .boris-notes {
        background: #f8fafc;
        border-radius: 8px;
        padding: 16px;
        border: 1px solid var(--ym-border, #e2e8f0);
        display: flex;
        flex-direction: column;
        gap: 12px;
      }
      .boris-note-item {
        display: flex;
        gap: 10px;
        align-items: flex-start;
      }
      .boris-note-icon {
        font-size: 16px;
        line-height: 1;
      }
      .boris-note-text {
        font-size: 12px;
        line-height: 1.5;
        color: var(--ym-text, #334155) !important;
      }
      .boris-funnel-right {
        display: flex;
        flex-direction: column;
        gap: 24px;
      }
      .boris-canvas-wrapper {
        position: relative;
        width: 100%;
        height: 400px;
        background: #0f172a;
        border-radius: 10px;
        overflow: hidden;
        border: 1px solid #1e293b;
      }
      #boris-canvas {
        display: block;
        width: 100%;
        height: 100%;
      }
      .boris-metrics-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 12px;
      }
      @media (max-width: 640px) {
        .boris-metrics-grid {
          grid-template-columns: repeat(2, 1fr);
        }
      }
      .boris-metric-card {
        background: #f8fafc;
        border: 1px solid var(--ym-border, #e2e8f0);
        border-radius: 8px;
        padding: 12px;
        display: flex;
        flex-direction: column;
        justify-content: center;
        transition: all 0.2s ease;
      }
      .boris-metric-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(15, 23, 42, 0.05);
      }
      .boris-metric-title {
        font-size: 11px;
        font-weight: 600;
        color: #64748b;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        margin-bottom: 4px;
      }
      .boris-metric-value {
        font-size: 18px;
        font-weight: 700;
        color: var(--ym-heading, #0f172a);
      }
      .boris-metric-card.highlight-red {
        border-color: rgba(250, 24, 37, 0.2);
        background: rgba(250, 24, 37, 0.02);
      }
      .boris-metric-card.highlight-red .boris-metric-value {
        color: var(--ym-primary, #fa1825);
      }
      .boris-metric-card.highlight-primary {
        border-color: rgba(250, 24, 37, 0.25);
        background: rgba(250, 24, 37, 0.04);
      }
      .boris-metric-card.highlight-primary .boris-metric-value {
        color: var(--ym-primary);
      }
      .boris-metric-card.roi-positive {
        border-color: rgba(250, 24, 37, 0.25);
        background: rgba(250, 24, 37, 0.04);
      }
      .boris-metric-card.roi-positive .boris-metric-value {
        color: var(--ym-primary);
      }
      .boris-metric-card.roi-negative {
        border-color: rgba(239, 68, 68, 0.2);
        background: rgba(239, 68, 68, 0.02);
      }
      .boris-metric-card.roi-negative .boris-metric-value {
        color: #ef4444;
      }
    </style>
  </section>

  <!-- 8. РАЗДЕЛ 4 (ЛИДОГЕНЕРАЦИЯ И КЕЙСЫ) -->
  <section id="section-4" class="ym-section reveal">
    <div class="ym-container">
      <h2 class="ym-section-title">Лидогенерация для застройщиков: стратегии снижения стоимости лида</h2>
      <p class="ym-section-subtitle">Как рассчитывать и снижать стоимость лида в недвижимости с помощью современных подходов</p>
      
      <div style="font-size: 16px; line-height: 1.6; color: var(--ym-text) !important; margin-bottom: 40px;">
        <p style="margin-bottom: 20px;">
          Чтобы кратно снизить CPL и CAC (стоимость привлечения клиента), девелоперы должны выходить за рамки классического перегретого Поиска. Системная <strong>лидогенерация для застройщиков</strong> в 2026 году строится на использовании альтернативных каналов и умном распределении медиабюджета. Одним из мощнейших трендов 2026 года является <strong>Brandformance-сплит: как ПромоСтраницы и post-view аналитика забирают до 70% дешевых лидов у перегретого Поиска</strong>.
        </p>
        <p style="margin-bottom: 20px;">
          Суть стратегии заключается в работе с «холодной» и «теплой» аудиторией через качественный контент. Вместо того чтобы конкурировать на Поиске, где цена клика зашкаливает, мы запускаем <strong>ПромоСтраницы Яндекса</strong> — платформу для размещения экспертных статей со сквозной технологией бесшовного перехода Scroll2Site. Контент подробно объясняет преимущества ЖК, разбирает сложные финансовые инструменты (траншевую ипотеку, программы рассрочки) и мягко переводит прогретого читателя на сайт застройщика.
        </p>
        <p style="margin-bottom: 20px;">
          Однако оценить эффективность контентного продвижения с помощью стандартной аналитики Last Click невозможно. Покупатель может прочитать статью, закрыть её, а через две недели вбить название бренда в поиск и купить квартиру. Чтобы видеть реальный вклад медийных каналов, застройщики внедряют <strong>post-view аналитику</strong> (например, через систему Smartis). Она сопоставляет показы рекламы конкретному пользователю с его последующими действиями на сайте и покупками, даже если он ни разу не кликнул по самому рекламному баннеру.
        </p>
      </div>
      
      <h3 style="font-family: 'Cuprum', sans-serif; font-size: 28px; font-weight: 700; margin: 50px 0 30px 0; color: var(--ym-heading) !important; text-align: center;">
        Кейсы ведения рекламы для застройщиков от команды Пример
      </h3>
      
      <div class="ym-grid-3">
        <!-- Кейс 1 -->
        <div class="ym-card">
          <div class="ym-card-icon">01</div>
          <h3>Оптимизация по квал-лидам для ЖК в Сибири</h3>
          <p style="font-size: 13px; color: #64748b !important; margin-bottom: 15px; font-weight: 600; text-transform: uppercase;">Данные SV Digital</p>
          <p style="margin-bottom: 15px;">
            <strong>Исходная ситуация:</strong> CPL составлял огромные <strong>33 227 ₽</strong> при конверсии из клика в качественного лида всего <strong>5,9%</strong>. Бюджет уходил на нецелевой трафик из РСЯ.
          </p>
          <p style="margin-bottom: 15px;">
            <strong>Что сделано:</strong> Заблокированы мусорные площадки в РСЯ, настроена сквозная передача ClientID из CRM, кампании переведены на автостратегию «Максимум конверсий» с оптимизацией под промежуточные цели и «Квалифицированный лид».
          </p>
          <p style="margin: 0; font-weight: bold; color: var(--ym-primary) !important;">
            Результат: CPL снизился до 8 558 ₽ (в 4 раза!), получено 177 квал-лидов (рост в 6 раз!).
          </p>
        </div>
        
        <!-- Кейс 2 -->
        <div class="ym-card">
          <div class="ym-card-icon">02</div>
          <h3>ПромоСтраницы для ГК «Петербургская Недвижимость»</h3>
          <p style="font-size: 13px; color: #64748b !important; margin-bottom: 15px; font-weight: 600; text-transform: uppercase;">Контент-маркетинг</p>
          <p style="margin-bottom: 15px;">
            <strong>Исходная ситуация:</strong> Необходимость привлечения качественных лидов на новостройки комфорт-класса в условиях жесткого дефицита бюджетов и перегретого поиска в Санкт-Петербурге.
          </p>
          <p style="margin-bottom: 15px;">
            <strong>Что сделано:</strong> Написан экспертный материал о траншевой ипотеке («Как платить за квартиру 1 рубль в месяц до сдачи дома»), объясняющий выгоды для семей, арендующих жилье.
          </p>
          <p style="margin: 0; font-weight: bold; color: var(--ym-primary) !important;">
            Результат: 25 прямых заявок на покупку квартир, дочитываемость статьи составила фантастические 59%.
          </p>
        </div>
        
        <!-- Кейс 3 -->
        <div class="ym-card">
          <div class="ym-card-icon">03</div>
          <h3>Post-view аналитика для ГК «ФСК»</h3>
          <p style="font-size: 13px; color: #64748b !important; margin-bottom: 15px; font-weight: 600; text-transform: uppercase;">Аналитика Smartis</p>
          <p style="margin-bottom: 15px;">
            <strong>Исходная ситуация:</strong> Традиционные каналы атрибуции показывали высокую стоимость лида, из-за чего планировалось урезать расходы на медийные баннеры.
          </p>
          <p style="margin-bottom: 15px;">
            <strong>Что сделано:</strong> Подключен модуль сквозной post-view аналитики Smartis, отслеживающий цепочку касаний пользователей без прямых кликов.
          </p>
          <p style="margin: 0; font-weight: bold; color: var(--ym-primary) !important;">
            Результат: Количество зафиксированных сделок выросло в 11 раз, ДРР снизился с 29.6% до рекордных 1.54% (в 20 раз!).
          </p>
        </div>
      </div>
    </div>
  </section>

  <!-- 9. БЛОК 2 АРТУРА (BENTO-БЛОК ВЫГОД) -->
  <div class="mc-cta-container reveal">
    <div class="mc-cta-bento">
      <div class="mc-cta-bento-info">
        <h3 class="mc-cta-title">Хотите снизить CPL в 4 раза и получать целевые сделки из CRM?</h3>
        <p class="mc-cta-text">
          В Пример мы не оптимизируем рекламу застройщиков под "мусорные" клики. Мы строим Brandformance-сплиты, внедряем сквозную post-view аналитику и обучаем автостратегии на реальных продажах.
        </p>
        <ul class="mc-cta-benefits">
          <li>Снижение стоимости квалифицированного лида до 4 раз</li>
          <li>Пошаговая карта микроконверсий для автостратегий Яндекса</li>
          <li>Обучение алгоритмов на реальных бизнес-целях из вашей CRM</li>
        </ul>
      </div>
      <div class="mc-cta-actions">
        <a href="https://example.com/#order" class="mc-cta-btn-primary w-full">Получить предложение</a>
        <a href="https://example.com/#telegram" target="_blank" rel="noopener noreferrer" class="mc-cta-btn-secondary">Больше о Яндекс Директ в нашем Telegram</a>
      </div>
    </div>
  </div>

  <!-- 10. РАЗДЕЛ 5 (FAQ) -->
  <section id="section-5" class="ym-section ym-section-alt reveal">
    <div class="ym-container">
      <h2 class="ym-section-title">Ответы на частые вопросы по продвижению застройщиков</h2>
      <p class="ym-section-subtitle">Популярные вопросы девелоперов и маркетологов о работе с Яндекс.Директом в недвижимости</p>
      
      <div class="ym-faq-layout">
        <div class="ym-faq-sidebar">
          <h4 style="font-family: 'Cuprum', sans-serif; font-size: 20px; font-weight: 700; margin-top: 0; margin-bottom: 20px; color: var(--ym-heading) !important;">Разделы FAQ</h4>
          <ul class="ym-faq-list">
            <li><a href="#faq-1">⚖️ Юридические требования</a></li>
            <li><a href="#faq-2">💰 Стартовый бюджет</a></li>
            <li><a href="#faq-3">🏡 Мастер Кампаний для ИЖС</a></li>
            <li><a href="#faq-4">⭐ Работа с отзывами (SERM)</a></li>
          </ul>
        </div>
        
        <div class="ym-faq-content">
          <!-- FAQ 1 -->
          <div id="faq-1" class="ym-faq-item">
            <h3>Какие юридические требования обязательны для рекламы квартир от застройщика?</h3>
            <p>
              Любая реклама объектов, строящихся по ДДУ, обязана содержать коммерческое наименование застройщика (или наименование ЖК) и активную ссылку на сайт наш.дом.рф, где опубликована проектная декларация. Также обязательна маркировка рекламы: получение токена ERID в ОРД и указание наименования рекламодателя. Штрафы за нарушение составляют до 500 000 ₽.
            </p>
          </div>
          
          <!-- FAQ 2 -->
          <div id="faq-2" class="ym-faq-item">
            <h3>Какой стартовый бюджет необходим для продвижения новостройки в Директе?</h3>
            <p>
              С учетом того, что современные кампании работают на автостратегиях Яндекса, им необходим объем данных для обучения. В 2026 году для одного жилого комплекса в регионах рекомендуется стартовать с бюджетом не менее 300 000 ₽ в месяц. Для Москвы и Санкт-Петербурга комфортный стартовый бюджет начинается от 500 000 – 1 000 000 ₽ в месяц. При меньших бюджетах кампаниям просто не хватит средств для успешного прохождения фазы обучения алгоритмов. Любой профессиональный <strong>директор по маркетингу недвижимости</strong> должен закладывать эти цифры в медиаплан.
            </p>
          </div>
          
          <!-- FAQ 3 -->
          <div id="faq-3" class="ym-faq-item">
            <h3>Эффективен ли Мастер Кампаний для продажи загородных домов от застройщика?</h3>
            <p>
              Да, Мастер Кампаний отлично подходит для ИЖС (индивидуального жилищного строительства) и загородных поселков. Поскольку аудитория загородной недвижимости более рассредоточена, автостратегии Мастера Кампаний эффективно подбирают заинтересованных пользователей по поведенческим факторам. Если продвигаются загородные <strong>дома от застройщика реклама</strong> должна вестись на квизы. Чтобы оказывать качественные <strong>услуги рекламы застройщику</strong> в загородном сегменте, мы всегда настраиваем пошаговые квизы с выбором площади участка и материала стен. Разрабатывая комплексный <strong>маркетинг для застройщиков</strong>, мы рекомендуем Мастер Кампаний как отличный вспомогательный инструмент лидогенерации.
            </p>
          </div>
          
          <!-- FAQ 4 -->
          <div id="faq-4" class="ym-faq-item">
            <h3>Что делать, если идеальная реклама в Директе не приносит продаж из-за плохих отзывов?</h3>
            <p>
              Это классическая проблема репутационного фона (SERM). Если у вашего ЖК низкий рейтинг на Яндекс.Картах, рекламный трафик будет уходить без конверсии. Необходимо срочно внедрить систему работы с отзывами: мотивируйте реальных покупателей и жителей оставлять отзывы за небольшие бонусы, оперативно и вежливо отвечайте на любые негативные комментарии, решая проблемы пользователей публично. Если отзывы содержат откровенную клевету или нападки конкурентов, официально оспаривайте их через службу поддержки Яндекса с предоставлением доказательств.
            </p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- 11. РАЗДЕЛ 6 (ССЫЛКА НА БЛОГ) -->
  <section id="section-6" class="ym-section reveal">
    <div class="ym-container">
      <h2 class="ym-section-title">Полезные материалы по маркетингу и продвижению недвижимости</h2>
      <p class="ym-section-subtitle">Изучите экспертные статьи в блоге Пример, чтобы детально разобраться в тонкостях продвижения</p>
      
      <div class="ym-related-block">
        <div class="ym-related-grid">
          <a href="/blog/" class="ym-related-card">
            <div class="ym-related-card-icon" style="background: rgba(250, 24, 37, 0.1); color: var(--ym-primary);">📚</div>
            <div class="ym-related-card-text">
              <span>Блог Пример</span>
              <strong>Все лонгриды и гайды по контекстной рекламе и маркетингу недвижимости</strong>
            </div>
          </a>
        </div>
        
        <p style="font-size: 15px; line-height: 1.6; color: var(--ym-text) !important; margin-top: 30px; text-align: center; max-width: 800px; margin-left: auto; margin-right: auto;">
          В этих материалах описано, как <strong>реклама новостройки застройщиком</strong> должна оптимизироваться с первых дней запуска, а также как эффективно вести <strong>продвижение новостроек в регионах</strong> с учётом покупательской способности на местах.
        </p>
      </div>
    </div>
  </section>

  <!-- 12. РАЗДЕЛ 7 (БЛОК 3 АРТУРА — ФИНАЛЬНЫЙ ЗАКРЫВАЮЩИЙ АУДИТ) -->
  <section id="section-7" class="ym-section ym-section-alt reveal">
    <div class="ym-container">
      <h2 class="ym-section-title" style="display: none;">Получите целевые лиды на покупку квартир от Пример</h2>
      
      <!-- Блок 3 Артура -->
      <div class="mc-cta-container">
        <div class="mc-cta-final">
          <h3 class="mc-cta-title">Начните получать горячие лиды на квартиры от Пример</h3>
          <p class="mc-cta-subtitle">
            Хватит жечь рекламный бюджет на перегретом поиске. Оставьте заявку сегодня — и мы бесплатно проведем глубокий аудит текущих кампаний в Яндекс.Директ и полный репутационный аудит карточек ваших ЖК на Картах.
          </p>
          <div class="mc-cta-features-grid">
            <div class="mc-cta-feature-item">
              <span>🔍</span> Поиск утечек бюджета в ЕПК и РСЯ
            </div>
            <div class="mc-cta-feature-item">
              <span>📊</span> Передача офлайн-конверсий по ClientID
            </div>
            <div class="mc-cta-feature-item">
              <span>⭐</span> План поднятия рейтинга ЖК на Картах
            </div>
          </div>
          <div class="mc-cta-final-action">
            <a href="https://example.com/#order" class="mc-cta-btn-primary" style="padding: 16px 40px; font-size: 20px;">Получить предложение</a>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Нижний рекламный баннер (AD_BANNER_* из env) -->
  <section class="ym-section reveal" aria-label="Реклама Пример">
    <div class="ym-container" style="text-align: center;">
      <a href="https://example.com/#telegram" target="_blank" rel="noopener noreferrer" aria-label="Больше о Яндекс Директ в Telegram Пример">
        <img src="https://example.com/wp-content/uploads/2026/06/blog-banner.png" width="1024" height="357" alt="Агентство контекстной рекламы Яндекс Директ" loading="lazy" decoding="async" style="max-width:100%; height:auto; border-radius:12px; box-shadow:var(--ym-shadow-sm);">
      </a>
    </div>
  </section>

</main>

<!-- ========================================================================= -->
<!-- БЛОКИ <script> В САМОМ КОНЦЕ HTML                                         -->
<!-- ========================================================================= -->

<!-- 1. JS-ДВИЖОК АЛИНЫ (HERO CANVAS) -->
<script id="alina-hero-script">
document.addEventListener("DOMContentLoaded", () => {
    const canvas = document.getElementById("vibe-factory-canvas");
    if (!canvas) return;
    const ctx = canvas.getContext("2d");

    let cw = 0, ch = 0, scale = 1;
    let cx = 0, cy = 0;
    let frame = 0;
    
    function resizeCanvas() {
        const parent = canvas.parentElement;
        if (!parent) return;
        canvas.width = parent.clientWidth;
        canvas.height = parent.clientHeight;
        cw = canvas.width;
        ch = canvas.height;

        // Canvas в правой колонке внутри ym-container — центрируем сцену в колонке
        cx = cw / 2;
        cy = (ch / 2) + 20;
        if (cw < 480) {
            scale = cw / 700;
        } else {
            scale = Math.min(cw / 900, ch / 700) * 1.15;
        }
    }
    window.addEventListener('resize', resizeCanvas);
    resizeCanvas();

    const C = {
        outline: '#0f172a',
        windowBg: '#ffffff', windowTop: '#f1f5f9', windowBtn: '#fa1825', 
        deskTop: '#ffffff', deskFront: '#f1f5f9',
        beltTop: '#fa1825', beltRoll: '#0f172a',
        agentYellow: '#eab308', agentGreen: '#10b981', agentBlue: '#3b82f6', agentPink: '#ec4899', agentPurple: '#8b5cf6', 
        serverBase: '#0f172a', serverLight: '#38bdf8',
        boxPrompt: '#ffffff', boxSEO: '#fa1825', boxCode: '#3b82f6', boxDesign: '#ec4899',
        bubbleBg: '#ffffff', moneyGreen: '#10b981'
    };

    function drawPolyRound(ctx, x, y, w, h, radius, fill, stroke) {
        ctx.fillStyle = fill;
        ctx.beginPath();
        if (ctx.roundRect) ctx.roundRect(x, y, w, h, radius);
        else ctx.rect(x, y, w, h);
        ctx.fill();
        if(stroke) { ctx.lineWidth = 2; ctx.strokeStyle = stroke; ctx.stroke(); }
    }

    // КЛАСС 1: Световой кабель трафика (вместо конвейера)
    class TrafficCable {
        constructor(x, y, w, h) {
            this.x = x; this.y = y; this.w = w; this.h = h;
        }
        draw(ctx) {
            ctx.lineJoin = 'round';
            // Основание кабельной трассы
            drawPolyRound(ctx, this.x + 20, this.y + 10, this.w - 40, 25, 4, '#e2e8f0', C.outline);
            // Корпус кабеля
            drawPolyRound(ctx, this.x, this.y - 5, this.w, 15, 6, '#0f172a', C.outline);
            // Светящаяся оптоволоконная жила
            drawPolyRound(ctx, this.x + 5, this.y - 2, this.w - 10, 9, 4, '#fa1825', null);
            
            // Бегущие световые импульсы кликов внутри кабеля
            let offset = (frame * 0.5) % 40;
            ctx.save();
            ctx.beginPath();
            if (ctx.roundRect) ctx.roundRect(this.x + 5, this.y - 2, this.w - 10, 9, 4);
            else ctx.rect(this.x + 5, this.y - 2, this.w - 10, 9);
            ctx.clip();
            ctx.fillStyle = '#ffffff';
            for (let i = this.x; i < this.x + this.w + 80; i += 40) {
                ctx.beginPath();
                ctx.arc(i - offset, this.y + 2, 3, 0, Math.PI * 2);
                ctx.fill();
            }
            ctx.restore();
        }
    }

    // КЛАСС 2: Строящийся Жилой Комплекс «Монстр-Сити» (вместо WebsiteTerminal)
    class ResidentialComplex {
        constructor(x, y) {
            this.x = x; this.y = y;
            this.buildProgress = 0; 
            this.keyY = 0;
            this.moneyY = 0;
            this.keySpeed = 0;
        }

        draw(ctx) {
            // Медленный цикл строительства
            this.buildProgress = (frame * 0.05) % 200; 
            ctx.lineJoin = 'round';
            
            // Строительная площадка (плита основания)
            drawPolyRound(ctx, this.x - 10, this.y + 230, 220, 20, 4, '#cbd5e1', C.outline);
            
            // Основной каркас здания (бетонная коробка)
            drawPolyRound(ctx, this.x, this.y, 200, 230, 8, '#1e293b', C.outline);
            
            let wx = this.x + 10; let wy = this.y + 10; let ww = 180; let wh = 210;
            
            // Башенный кран на крыше
            let craneX = this.x + 150;
            let craneY = this.y - 40;
            ctx.strokeStyle = '#64748b';
            ctx.lineWidth = 4;
            // Башня крана
            ctx.beginPath();
            ctx.moveTo(craneX, this.y);
            ctx.lineTo(craneX, craneY);
            ctx.stroke();
            // Стрела крана
            ctx.beginPath();
            ctx.moveTo(craneX - 120, craneY);
            ctx.lineTo(craneX + 30, craneY);
            ctx.stroke();
            // Противовес крана
            drawPolyRound(ctx, craneX + 20, craneY - 8, 15, 12, 2, '#fa1825', C.outline);
            
            // Анимация крюка крана под активную фазу
            let hookX = craneX - 80;
            let hookY = craneY + 15;
            
            let prg = this.buildProgress;
            if (prg > 15 && prg < 40) {
                hookX = 180;
                hookY = this.y + 170; // Опускается к 1 этажу
            } else if (prg > 55 && prg < 80) {
                hookX = 180;
                hookY = this.y + 125; // Опускается ко 2 этажу
            } else if (prg > 95 && prg < 120) {
                hookX = 180;
                hookY = this.y + 80;  // Опускается к 3 этажу
            } else if (prg > 135 && prg < 160) {
                hookX = 180;
                hookY = this.y + 50;  // Опускается к 4 этажу
            }
            
            // Трос крана
            ctx.strokeStyle = '#475569';
            ctx.lineWidth = 1.5;
            ctx.beginPath();
            ctx.moveTo(hookX, craneY);
            ctx.lineTo(hookX, hookY);
            ctx.stroke();
            // Крюк
            ctx.strokeStyle = '#0f172a';
            ctx.lineWidth = 2;
            ctx.beginPath();
            ctx.arc(hookX, hookY + 4, 4, -Math.PI/2, Math.PI/2);
            ctx.stroke();

            if (this.buildProgress > 180) {
                // ФИНАЛ ЦИКЛА: Сдача дома Госкомиссии и вылет золотого ключа
                let fallPrg = this.buildProgress - 180;
                
                if (fallPrg === 0.05) this.keySpeed = 0;
                this.keySpeed += 0.4;
                this.keyY -= this.keySpeed;
                this.moneyY += 2;
                
                let ky = wy + this.keyY + 100;
                ctx.save();
                ctx.translate(wx + ww/2, ky);
                
                // Отрисовка Золотого Ключа
                ctx.fillStyle = '#fbbf24';
                ctx.strokeStyle = C.outline;
                ctx.lineWidth = 2;
                
                // Головка ключа
                ctx.beginPath();
                ctx.arc(0, -20, 12, 0, Math.PI*2);
                ctx.fill();
                ctx.stroke();
                // Отверстие
                ctx.fillStyle = '#1e293b';
                ctx.beginPath();
                ctx.arc(0, -20, 5, 0, Math.PI*2);
                ctx.fill();
                
                // Стержень
                ctx.fillStyle = '#fbbf24';
                ctx.fillRect(-3, -8, 6, 30);
                ctx.strokeRect(-3, -8, 6, 30);
                
                // Бородка ключа
                ctx.fillRect(3, 10, 8, 5);
                ctx.strokeRect(3, 10, 8, 5);
                ctx.fillRect(3, 18, 8, 5);
                ctx.strokeRect(3, 18, 8, 5);
                
                ctx.restore();

                // Всплывающая надпись об успешной сдаче
                if (this.moneyY > 10) {
                    ctx.save();
                    let alpha = 1 - (fallPrg / 20); 
                    ctx.globalAlpha = Math.max(0, alpha);
                    ctx.font = 'bold 16px sans-serif';
                    ctx.textAlign = "center";
                    ctx.fillStyle = C.moneyGreen;
                    ctx.strokeStyle = '#fff'; ctx.lineWidth = 4;
                    ctx.strokeText('ЖК СДАН! +150 лидов в CRM', wx + ww/2, wy - 30 + this.moneyY * 3);
                    ctx.fillText('ЖК СДАН! +150 лидов в CRM', wx + ww/2, wy - 30 + this.moneyY * 3);
                    ctx.restore();
                }
            } else {
                this.keyY = 0;
                this.moneyY = 0;
                this.keySpeed = 0;
                
                // Фасад ЖК
                drawPolyRound(ctx, wx, wy, ww, wh, 6, '#f8fafc', C.outline);
                
                // Вывеска ЖК на крыше
                drawPolyRound(ctx, wx + 10, wy + 10, ww - 20, 25, 4, '#fa1825', C.outline);
                ctx.fillStyle = '#ffffff';
                ctx.font = 'bold 11px sans-serif';
                ctx.textAlign = 'center';
                ctx.fillText('ЖК МОНСТР-СИТИ', wx + ww/2, wy + 26);

                // Этаж 1: Семантика
                if (this.buildProgress > 25) {
                    drawPolyRound(ctx, wx + 10, wy + 160, ww - 20, 40, 4, '#fef08a', C.outline);
                    ctx.fillStyle = C.outline;
                    ctx.font = 'bold 10px sans-serif';
                    ctx.fillText('ЭТАЖ 1: СЕМАНТИКА', wx + ww/2, wy + 175);
                    ctx.font = '9px sans-serif';
                    ctx.fillText('1500+ горячих ключей', wx + ww/2, wy + 190);
                } else {
                    ctx.strokeStyle = '#cbd5e1';
                    ctx.lineWidth = 1;
                    ctx.strokeRect(wx + 10, wy + 160, ww - 20, 40);
                }
                
                // Этаж 2: Креативы
                if (this.buildProgress > 65) {
                    drawPolyRound(ctx, wx + 10, wy + 115, ww - 20, 40, 4, '#bbf7d0', C.outline);
                    ctx.fillStyle = C.outline;
                    ctx.font = 'bold 10px sans-serif';
                    ctx.fillText('ЭТАЖ 2: КРЕАТИВЫ', wx + ww/2, wy + 130);
                    ctx.font = '9px sans-serif';
                    ctx.fillText('УТП: Ипотека 0.1%', wx + ww/2, wy + 145);
                } else {
                    ctx.strokeStyle = '#cbd5e1';
                    ctx.lineWidth = 1;
                    ctx.strokeRect(wx + 10, wy + 115, ww - 20, 40);
                }
                
                // Этаж 3: Яндекс.Директ
                if (this.buildProgress > 105) {
                    drawPolyRound(ctx, wx + 10, wy + 70, ww - 20, 40, 4, '#93c5fd', C.outline);
                    ctx.fillStyle = C.outline;
                    ctx.font = 'bold 10px sans-serif';
                    ctx.fillText('ЭТАЖ 3: ЯНДЕКС.ДИРЕКТ', wx + ww/2, wy + 85);
                    ctx.font = '9px sans-serif';
                    ctx.fillText('Запуск ЕПК и автостратегий', wx + ww/2, wy + 100);
                } else {
                    ctx.strokeStyle = '#cbd5e1';
                    ctx.lineWidth = 1;
                    ctx.strokeRect(wx + 10, wy + 70, ww - 20, 40);
                }
                
                // Этаж 4: Аналитика CRM
                if (this.buildProgress > 145) {
                    drawPolyRound(ctx, wx + 10, wy + 40, ww - 20, 25, 4, '#fbcfe8', C.outline);
                    ctx.fillStyle = C.outline;
                    ctx.font = 'bold 9px sans-serif';
                    ctx.fillText('ЭТАЖ 4: АНАЛИТИКА CRM', wx + ww/2, wy + 52);
                    ctx.font = '8px sans-serif';
                    ctx.fillText('Оптимизация по сделкам', wx + ww/2, wy + 62);
                } else {
                    ctx.strokeStyle = '#cbd5e1';
                    ctx.lineWidth = 1;
                    ctx.strokeRect(wx + 10, wy + 40, ww - 20, 25);
                }
            }
        }
    }

    // КЛАСС 3: Персонаж-агент
    class Agent {
        constructor(x, y, color, role, stepTrig, dialogs) {
            this.x = x; this.y = y; this.baseX = x; this.baseY = y;
            this.color = color; this.role = role;
            this.timer = Math.random() * 100;
            this.stepTrig = stepTrig; 
            this.dialogs = dialogs; 
            this.hitAnimation = 0;
        }

        draw(ctx) {
            this.timer += 0.03; 
            let isMoving = false;
            let carryType = null;
            let faceDir = 1;
            
            let prg = (frame * 0.05) % 200; 
            let targetX = 180; 
            let targetY = 0;
            
            // Сопоставление высоты движения агента с конкретным этажом ЖК
            if (this.role === '1_architect') targetY = 70;
            else if (this.role === '2_seo') targetY = 25;
            else if (this.role === '3_coder') targetY = -20;
            else if (this.role === '4_designer') targetY = -50;
            else if (this.role === '5_deployer') targetY = -80;
            
            if (prg >= this.stepTrig && prg < this.stepTrig + 25) {
                let localPrg = prg - this.stepTrig; 
                if (localPrg < 10) {
                    isMoving = true; faceDir = 1; carryType = this.color; 
                    this.x = this.baseX + (targetX - this.baseX) * (localPrg / 10);
                    this.y = this.baseY + (targetY - this.baseY) * (localPrg / 10);
                } else if (localPrg < 15) {
                    isMoving = false; faceDir = 1; this.x = targetX; this.y = targetY;
                } else {
                    isMoving = true; faceDir = -1;
                    this.x = targetX - (targetX - this.baseX) * ((localPrg - 15) / 10);
                    this.y = targetY - (targetY - this.baseY) * ((localPrg - 15) / 10);
                }
            } else {
                this.x = this.baseX; this.y = this.baseY; isMoving = false;
                carryType = prg >= this.stepTrig - 10 ? this.color : null; 
            }

            if (!isMoving) {
                // Эффект покачивания при прохождении импульса по кабелю трафика
                let bX1 = -350 + ((frame * 0.4) % 450);
                let bX2 = -350 + ((frame * 0.4 + 150) % 450);
                let bX3 = -350 + ((frame * 0.4 + 300) % 450);
                if (Math.abs(bX1 - this.x) < 25 || Math.abs(bX2 - this.x) < 25 || Math.abs(bX3 - this.x) < 25) {
                    this.hitAnimation = Math.sin(frame * 0.3) * 6; 
                } else {
                    this.hitAnimation = 0;
                }

                // Случайные тематические реплики
                if (frame % 200 === 0 && Math.random() < 0.1) {
                    let rnd = this.dialogs[Math.floor(Math.random() * this.dialogs.length)];
                    createBubble(this.x, this.y - 20, rnd, 250); 
                }
            } else {
                this.hitAnimation = 0;
            }

            let bob = Math.abs(Math.sin(this.timer * 3)) * 2;
            if(!isMoving) bob = Math.sin(this.timer * 1.5) * 1; 
            
            ctx.save();
            ctx.translate(this.x, this.y);
            ctx.lineJoin = 'round';
            
            // Ноги
            let legL = 0, legR = 0;
            if (isMoving) {
                let walkPhase = this.timer * 6;
                legL = Math.sin(walkPhase) * 5; legR = Math.sin(walkPhase + Math.PI) * 5;
            }
            drawPolyRound(ctx, -10, -5 + Math.max(0, legL), 8, 14, 2, C.outline, null);
            drawPolyRound(ctx, -12, 5 + Math.max(0, legL), 12, 6, 2, C.outline, null); 
            drawPolyRound(ctx, 2, -5 + Math.max(0, legR), 8, 14, 2, C.outline, null);
            drawPolyRound(ctx, 0, 5 + Math.max(0, legR), 12, 6, 2, C.outline, null); 
            
            // Тело
            drawPolyRound(ctx, -15, -12 - bob, 30, 20, 6, this.color, C.outline);
            
            // Голова
            let hx = 0, hy = -28 - bob;
            ctx.fillStyle = this.color;
            ctx.beginPath(); ctx.arc(hx, hy, 12, 0, Math.PI*2); ctx.fill();
            ctx.lineWidth = 2; ctx.strokeStyle = C.outline; ctx.stroke();

            ctx.save();
            ctx.scale(faceDir, 1);
            ctx.fillStyle = '#fff';
            ctx.beginPath(); ctx.arc(hx+4, hy-2, 4, 0, Math.PI*2); ctx.fill();
            ctx.beginPath(); ctx.arc(hx-4, hy-2, 4, 0, Math.PI*2); ctx.fill();
            ctx.fillStyle = C.outline;
            ctx.beginPath(); ctx.arc(hx+5, hy-2, 2, 0, Math.PI*2); ctx.fill();
            ctx.beginPath(); ctx.arc(hx-3, hy-2, 2, 0, Math.PI*2); ctx.fill();
            
            // Кастомизация внешности под роли
            if (this.role === '1_architect') {
                ctx.strokeStyle = C.outline; ctx.lineWidth = 1;
                ctx.strokeRect(hx+1, hy-5, 6, 6); ctx.strokeRect(hx-7, hy-5, 6, 6); // Очки архитектора
            } else if (this.role === '2_seo') {
                drawPolyRound(ctx, hx-12, hy-14, 24, 8, [6,6,0,0], C.outline, null); // Кепка копирайтера
                drawPolyRound(ctx, hx, hy-8, 15, 3, 1, C.outline, null); 
            } else if (this.role === '3_coder') {
                ctx.fillStyle = C.outline;
                ctx.beginPath(); ctx.moveTo(hx-10, hy-8); ctx.lineTo(hx-14, hy-18); ctx.lineTo(hx-4, hy-12);
                ctx.lineTo(hx, hy-20); ctx.lineTo(hx+4, hy-12); ctx.lineTo(hx+12, hy-16); ctx.lineTo(hx+10, hy-8); ctx.fill(); // Прическа трафик-менеджера
                if(this.hitAnimation !== 0) {
                    ctx.lineWidth = 3; ctx.strokeStyle = C.outline;
                    ctx.beginPath(); ctx.moveTo(10, 0); ctx.lineTo(20, -10 + this.hitAnimation); ctx.stroke(); 
                    drawPolyRound(ctx, 16, -15 + this.hitAnimation, 12, 10, 2, '#94a3b8', C.outline); 
                }
            } else if (this.role === '4_designer') {
                drawPolyRound(ctx, hx-14, hy-12, 28, 6, 3, '#f43f5e', C.outline); // Бантик аналитика
                drawPolyRound(ctx, hx-2, hy-15, 4, 4, 2, C.outline, null);
                if(this.hitAnimation !== 0) {
                    ctx.lineWidth = 2; ctx.strokeStyle = C.outline;
                    ctx.beginPath(); ctx.moveTo(10, 0); ctx.lineTo(20, -5 + this.hitAnimation); ctx.stroke(); 
                    drawPolyRound(ctx, 18, -10 + this.hitAnimation, 6, 12, 2, C.agentPink, C.outline);
                }
            } else if (this.role === '5_deployer') {
                ctx.strokeStyle = C.outline; ctx.lineWidth = 2;
                ctx.beginPath(); ctx.arc(hx, hy, 14, Math.PI, Math.PI*2); ctx.stroke(); // Каска девелопера
                drawPolyRound(ctx, hx-16, hy-2, 4, 8, 2, C.outline, null);
                drawPolyRound(ctx, hx+12, hy-2, 4, 8, 2, C.outline, null);
                ctx.beginPath(); ctx.moveTo(hx+12, hy+4); ctx.lineTo(hx+6, hy+8); ctx.stroke(); 
            }
            ctx.restore();

            if (carryType) {
                drawPolyRound(ctx, -20 * faceDir, -18 - bob, 16, 16, 2, carryType, C.outline);
            }
            ctx.restore();
        }
    }

    const entities = [];
    const bubbles = [];

    let cable = new TrafficCable(-350, 60, 500, 40);
    let complex = new ResidentialComplex(180, -100);
    entities.push(cable);
    entities.push(complex);

    // Инициализация 5 агентов
    entities.push(new Agent(-330, 40, C.agentYellow, '1_architect', 15, ["Анализ ЖК...", "Ищу горячие ключи", "Семантика готова!", "Минус-слова собраны"])); 
    entities.push(new Agent(-200, 110, C.agentGreen, '2_seo', 55, ["Пишу тексты...", "Оффер: Ипотека 0.1%", "Нейрообъявления готовы", "Креатив согласован!"]));        
    entities.push(new Agent(-80, 20, C.agentBlue, '3_coder', 95, ["Настройка ЕПК...", "Запускаю РСЯ", "Оптимизация ставок", "Лиды пошли!"]));       
    entities.push(new Agent(20, 100, C.agentPink, '4_designer', 135, ["Сквозная аналитика", "Передаю ClientID", "CPL снижается!", "Офлайн-конверсии в CRM"]));     
    entities.push(new Agent(70, 0, C.agentPurple, '5_deployer', 175, ["Проверяю лиды в CRM", "Бронь подтверждена!", "Сделка закрыта!", "ЖК сдан на 100%!"]));    

    function createBubble(x, y, text, customLife = 300) {
        bubbles.push({ x: x, y: y, text: text, life: customLife, maxLife: customLife }); 
    }

    // Синхронизация HTML-карточек с фазами на холсте
    function updateHtmlTasks(prg) {
        const tasks = document.querySelectorAll('.vl-ui-task');
        if (!tasks || tasks.length === 0) return;
        
        tasks.forEach(t => t.classList.remove('active'));
        
        if (prg >= 15 && prg < 55) {
            tasks[0].classList.add('active');
        } else if (prg >= 55 && prg < 95) {
            tasks[1].classList.add('active');
        } else if (prg >= 95 && prg < 135) {
            tasks[2].classList.add('active');
        } else if (prg >= 135 && prg < 175) {
            tasks[3].classList.add('active');
        } else if (prg >= 175 || prg < 15) {
            tasks.forEach(t => t.classList.add('active'));
        }
    }

    function engineloop() {
        frame++;
        ctx.clearRect(0, 0, cw, ch); 
        ctx.save();
        ctx.translate(cx, cy);
        ctx.scale(scale, scale);

        entities.sort((a, b) => (a.y || 0) - (b.y || 0));
        entities.forEach(ent => ent.draw(ctx));

        // Импульсы кликов, лидов и броней на кабеле трафика
        let cY = 60;
        let itmX1 = -350 + ((frame * 0.4) % 450);
        if(itmX1 < 100) {
            drawPolyRound(ctx, itmX1, cY - 12, 24, 14, 4, '#fef08a', C.outline);
            ctx.fillStyle = C.outline; ctx.font = 'bold 8px sans-serif'; ctx.textAlign = 'center';
            ctx.fillText('клик', itmX1 + 12, cY - 3);
        }
        
        let itmX2 = -350 + ((frame * 0.4 + 150) % 450);
        if(itmX2 < 100) {
            drawPolyRound(ctx, itmX2, cY - 12, 24, 14, 4, '#bbf7d0', C.outline);
            ctx.fillStyle = C.outline; ctx.font = 'bold 8px sans-serif'; ctx.textAlign = 'center';
            ctx.fillText('ЛИД', itmX2 + 12, cY - 3);
        }

        let itmX3 = -350 + ((frame * 0.4 + 300) % 450);
        if(itmX3 < 100) {
            drawPolyRound(ctx, itmX3, cY - 12, 24, 14, 4, '#fa1825', C.outline);
            ctx.fillStyle = '#ffffff'; ctx.font = 'bold 8px sans-serif'; ctx.textAlign = 'center';
            ctx.fillText('БРОНЬ', itmX3 + 12, cY - 3);
        }

        let prg = (frame * 0.05) % 200;
        updateHtmlTasks(prg);

        // Сценические подсказки
        if (prg >= 14 && prg < 14.05) createBubble(-330, -10, "1. Сбор семантики ЖК!");
        if (prg >= 54 && prg < 54.05) createBubble(-200, 60, "2. Написание УТП!");
        if (prg >= 94 && prg < 94.05) createBubble(-80, -30, "3. Запуск Яндекс.Директ!");
        if (prg >= 134 && prg < 134.05) createBubble(20, 50, "4. Интеграция CRM!");
        if (prg >= 174 && prg < 174.05) createBubble(70, -50, "5. Сдача ЖК Госкомиссии!");

        // Рендеринг пузырей диалогов
        ctx.font = 'bold 11px sans-serif'; 
        ctx.textAlign = 'center';
        ctx.textBaseline = 'middle';
        ctx.lineJoin = 'round';
        
        for (let i = bubbles.length - 1; i >= 0; i--) {
            let bub = bubbles[i];
            bub.life--;
            if (bub.life <= 0) {
                bubbles.splice(i, 1);
                continue;
            }
            
            let alpha = Math.min(1, bub.life / 30);
            if (bub.life > bub.maxLife - 10) alpha = (bub.maxLife - bub.life) / 10;
            
            ctx.globalAlpha = alpha;
            let tw = ctx.measureText(bub.text).width + 16; 
            let th = 20; 
            let bx = bub.x;
            let by = bub.y - (bub.maxLife - bub.life) * 0.05; 
            
            ctx.lineWidth = 2; ctx.strokeStyle = C.outline;
            drawPolyRound(ctx, bx - tw/2, by - th, tw, th, 6, C.bubbleBg, C.outline);
            ctx.fillStyle = C.bubbleBg;
            ctx.beginPath(); ctx.moveTo(bx - 4, by); ctx.lineTo(bx + 4, by); ctx.lineTo(bx, by + 5); ctx.fill(); ctx.stroke();
            ctx.fillRect(bx - 3, by - 2, 6, 4);

            ctx.fillStyle = C.outline;
            ctx.fillText(bub.text, bx, by - th/2);
            ctx.globalAlpha = 1.0;
        }

        ctx.restore();
        requestAnimationFrame(engineloop);
    }
    
    document.fonts.ready.then(() => engineloop());
});
</script>

<!-- 2. JS-ДВИЖОК БОРИСА (СИМУЛЯТОР ВОРОНКИ) -->

<!-- 2. JS-ДВИЖОК БОРИСА (СИМУЛЯТОР ВОРОНКИ) -->
<script id="boris-script">
document.addEventListener("DOMContentLoaded", () => {
    const canvas = document.getElementById("boris-canvas");
    if (!canvas) return;
    const ctx = canvas.getContext("2d");
    const wrapper = canvas.parentElement;

    let cw = 0, ch = 400, cx = 0;
    let funnelScale = 1;
    let frame = 0;
    let spawnTimer = 0;

    const particles = [];
    const impulses = [];
    const pulses = [];

    // Глобальный режим
    window.borisMode = 'click';

    function resizeCanvas() {
        if (!wrapper) return;
        const rect = wrapper.getBoundingClientRect();
        const dpr = window.devicePixelRatio || 1;
        canvas.width = rect.width * dpr;
        canvas.height = 400 * dpr;
        ctx.scale(dpr, dpr);
        cw = rect.width;
        ch = 400;
        cx = cw / 2;
        funnelScale = Math.min(1, cw / 400);
    }
    window.addEventListener('resize', resizeCanvas);
    resizeCanvas();

    const stages = [
      { name: 'ТРАФИК', y: 40, w: 280, color: 'rgba(56, 189, 248, 0.25)', dotColor: '#38bdf8' },
      { name: 'КЛИКИ', y: 120, w: 200, color: 'rgba(59, 130, 246, 0.25)', dotColor: '#3b82f6' },
      { name: 'МИКРОКОНВЕРСИИ', y: 200, w: 140, color: 'rgba(168, 85, 247, 0.25)', dotColor: '#a855f7' },
      { name: 'КВАЛ-ЛИДЫ (CRM)', y: 280, w: 90, color: 'rgba(249, 115, 22, 0.25)', dotColor: '#f97316' },
      { name: 'СДЕЛКИ (ДДУ)', y: 360, w: 50, color: 'rgba(16, 185, 129, 0.25)', dotColor: '#10b981' }
    ];

    class BorisParticle {
        constructor(isOptimized = false) {
            this.stage = 0;
            this.y = 40;
            this.yStart = 40;
            this.yEnd = 120;
            
            const w0 = 280 * funnelScale;
            this.xStart = cx - w0 / 2 + Math.random() * w0;
            this.x = this.xStart;
            
            const w1 = 200 * funnelScale;
            this.xEnd = cx - w1 / 2 + Math.random() * w1;
            
            this.speed = 1.2 + Math.random() * 0.8;
            this.size = 2 + Math.random() * 1.5;
            this.color = isOptimized ? '#fa1825' : '#38bdf8';
            this.active = true;
            this.isDropout = false;
            this.vx = 0;
            this.vy = 0;
            this.alpha = 1.0;
        }

        update(conversionRates) {
            if (this.isDropout) {
                this.x += this.vx;
                this.y += this.vy;
                this.alpha -= 0.025;
                if (this.alpha <= 0) {
                    this.active = false;
                }
                return;
            }

            this.y += this.speed;

            const t = (this.y - this.yStart) / (this.yEnd - this.yStart);
            this.x = this.xStart * (1 - t) + this.xEnd * t;

            if (this.y >= this.yEnd) {
                this.y = this.yEnd;
                const nextStage = this.stage + 1;

                if (nextStage < 5) {
                    const cr = conversionRates[this.stage];
                    if (Math.random() < cr) {
                        this.stage = nextStage;
                        this.yStart = this.y;
                        
                        const stageY = [40, 120, 200, 280, 360];
                        const stageW = [280, 200, 140, 90, 50];
                        const stageColors = ['#38bdf8', '#3b82f6', '#a855f7', '#f97316', '#10b981'];
                        
                        this.yEnd = stageY[nextStage + 1] || 360;
                        this.xStart = this.x;
                        const nextW = (stageW[nextStage + 1] || 50) * funnelScale;
                        this.xEnd = cx - nextW / 2 + Math.random() * nextW;
                        
                        if (this.color !== '#fa1825') {
                            this.color = stageColors[nextStage];
                        }
                    } else {
                        this.isDropout = true;
                        this.vx = (this.x - cx) * 0.04 + (Math.random() - 0.5) * 1.5;
                        this.vy = 0.4 + Math.random() * 0.8;
                    }
                } else {
                    this.active = false;
                    createBorisPulse(this.x, this.y, '#10b981', 25);
                    if (window.borisMode === 'crm') {
                        spawnBorisImpulse(this.x, this.y, 'crm');
                    }
                }

                if (nextStage === 1 && !this.isDropout && window.borisMode === 'click') {
                    if (Math.random() < 0.25) {
                        spawnBorisImpulse(this.x, this.y, 'click');
                    }
                }
            }
        }

        draw() {
            ctx.save();
            ctx.globalAlpha = this.alpha;
            ctx.fillStyle = this.color;
            ctx.beginPath();
            ctx.arc(this.x, this.y, this.size, 0, Math.PI * 2);
            ctx.fill();
            ctx.restore();
        }
    }

    class BorisImpulse {
        constructor(startX, startY, type) {
            this.startX = startX;
            this.startY = startY;
            this.type = type;
            this.t = 0;
            this.active = true;
            this.side = Math.random() < 0.5 ? -1 : 1;
            this.ctrlX = cx + this.side * (140 * funnelScale + 40);
            this.ctrlY = 200;
            this.endX = cx;
            this.endY = 40;
            this.speed = 0.012 + Math.random() * 0.008;
            this.color = type === 'crm' ? '#fa1825' : '#3b82f6';
            this.size = type === 'crm' ? 3.5 : 2.5;
            this.history = [];
        }

        update() {
            this.t += this.speed;
            if (this.t >= 1) {
                this.t = 1;
                this.active = false;
                createBorisPulse(this.endX, this.endY, this.color, 35);
                spawnBorisOptimizedParticles();
            }

            const t1 = 1 - this.t;
            this.x = t1 * t1 * this.startX + 2 * t1 * this.t * this.ctrlX + this.t * this.t * this.endX;
            this.y = t1 * t1 * this.startY + 2 * t1 * this.t * this.ctrlY + this.t * this.t * this.endY;

            this.history.push({ x: this.x, y: this.y });
            if (this.history.length > 10) {
                this.history.shift();
            }
        }

        draw() {
            ctx.save();
            if (this.history.length > 1) {
                ctx.beginPath();
                ctx.moveTo(this.history[0].x, this.history[0].y);
                for (let i = 1; i < this.history.length; i++) {
                    ctx.lineTo(this.history[i].x, this.history[i].y);
                }
                ctx.strokeStyle = this.color;
                ctx.lineWidth = this.size - 0.5;
                ctx.lineCap = 'round';
                ctx.stroke();
            }

            ctx.fillStyle = this.color;
            ctx.beginPath();
            ctx.arc(this.x, this.y, this.size, 0, Math.PI * 2);
            ctx.fill();
            ctx.restore();
        }
    }

    class BorisPulse {
        constructor(x, y, color, maxRadius) {
            this.x = x;
            this.y = y;
            this.color = color;
            this.radius = 2;
            this.maxRadius = maxRadius;
            this.active = true;
            this.alpha = 1.0;
        }

        update() {
            this.radius += 1.2;
            this.alpha = 1 - (this.radius / this.maxRadius);
            if (this.radius >= this.maxRadius) {
                this.active = false;
            }
        }

        draw() {
            ctx.save();
            ctx.globalAlpha = Math.max(0, this.alpha);
            ctx.strokeStyle = this.color;
            ctx.lineWidth = 1.5;
            ctx.beginPath();
            ctx.arc(this.x, this.y, this.radius, 0, Math.PI * 2);
            ctx.stroke();
            ctx.restore();
        }
    }

    function spawnBorisImpulse(x, y, type) {
        impulses.push(new BorisImpulse(x, y, type));
    }

    function createBorisPulse(x, y, color, maxRadius) {
        pulses.push(new BorisPulse(x, y, color, maxRadius));
    }

    function spawnBorisOptimizedParticles() {
        const count = window.borisMode === 'crm' ? 4 + Math.floor(Math.random() * 3) : 2;
        for (let i = 0; i < count; i++) {
            const p = new BorisParticle(window.borisMode === 'crm');
            if (window.borisMode === 'crm') {
                const w0 = 60 * funnelScale;
                p.xStart = cx - w0 / 2 + Math.random() * w0;
                p.x = p.xStart;
                const w1 = 40 * funnelScale;
                p.xEnd = cx - w1 / 2 + Math.random() * w1;
                p.speed = 1.5 + Math.random() * 0.8;
            }
            particles.push(p);
        }
    }

    function getBorisVisualRates() {
        const cr1Val = parseFloat(document.getElementById('boris-slider-cr1').value) / 5;
        const cr2Val = parseFloat(document.getElementById('boris-slider-cr2').value) / 15;
        const cr3Val = parseFloat(document.getElementById('boris-slider-cr3').value) / 10;
        
        if (window.borisMode === 'click') {
            return [
                0.8,
                0.15 * cr1Val,
                0.05 * cr2Val,
                0.02 * cr3Val
            ];
        } else {
            return [
                0.5,
                0.45 * cr1Val,
                0.40 * cr2Val,
                0.30 * cr3Val
            ];
        }
    }

    function getSpawnInterval() {
        const budget = parseInt(document.getElementById('boris-slider-budget').value);
        const ratio = budget / 500000;
        return Math.max(3, Math.round(12 / ratio));
    }

    // Главный цикл анимации
    function loop() {
        frame++;
        
        // Полупрозрачный фон для эффекта шлейфа
        ctx.fillStyle = 'rgba(15, 23, 42, 0.22)';
        ctx.fillRect(0, 0, cw, ch);

        // Отрисовка контура воронки
        ctx.strokeStyle = 'rgba(255, 255, 255, 0.04)';
        ctx.lineWidth = 1;
        ctx.beginPath();
        ctx.moveTo(cx - 140 * funnelScale, 40);
        ctx.lineTo(cx - 100 * funnelScale, 120);
        ctx.lineTo(cx - 70 * funnelScale, 200);
        ctx.lineTo(cx - 45 * funnelScale, 280);
        ctx.lineTo(cx - 25 * funnelScale, 360);
        ctx.lineTo(cx + 25 * funnelScale, 360);
        ctx.lineTo(cx + 45 * funnelScale, 280);
        ctx.lineTo(cx + 70 * funnelScale, 200);
        ctx.lineTo(cx + 100 * funnelScale, 120);
        ctx.lineTo(cx + 140 * funnelScale, 40);
        ctx.closePath();
        ctx.stroke();

        // Градиентная заливка воронки
        const funnelGrad = ctx.createLinearGradient(cx, 40, cx, 360);
        funnelGrad.addColorStop(0, 'rgba(56, 189, 248, 0.02)');
        funnelGrad.addColorStop(0.5, 'rgba(168, 85, 247, 0.02)');
        funnelGrad.addColorStop(1, 'rgba(16, 185, 129, 0.02)');
        ctx.fillStyle = funnelGrad;
        ctx.fill();

        // Отрисовка платформ этапов воронки и подписей
        stages.forEach((s) => {
            const w = s.w * funnelScale;
            ctx.strokeStyle = s.color;
            ctx.lineWidth = 2;
            ctx.beginPath();
            ctx.moveTo(cx - w / 2, s.y);
            ctx.lineTo(cx + w / 2, s.y);
            ctx.stroke();

            // Подписи этапов на Canvas
            ctx.fillStyle = 'rgba(255, 255, 255, 0.35)';
            ctx.font = '900 9px sans-serif';
            ctx.textAlign = 'left';
            ctx.fillText(s.name, 16, s.y + 3);
            
            ctx.fillStyle = s.dotColor;
            ctx.beginPath();
            ctx.arc(8, s.y, 2.5, 0, Math.PI * 2);
            ctx.fill();
        });

        // Генерация частиц трафика
        spawnTimer++;
        if (spawnTimer >= getSpawnInterval()) {
            spawnTimer = 0;
            particles.push(new BorisParticle());
        }

        // Обновление и отрисовка частиц
        const rates = getBorisVisualRates();
        for (let i = particles.length - 1; i >= 0; i--) {
            const p = particles[i];
            p.update(rates);
            if (p.active) {
                p.draw();
            } else {
                particles.splice(i, 1);
            }
        }

        // Обновление и отрисовка импульсов обратной связи
        for (let i = impulses.length - 1; i >= 0; i--) {
            const imp = impulses[i];
            imp.update();
            if (imp.active) {
                imp.draw();
            } else {
                impulses.splice(i, 1);
            }
        }

        // Обновление и отрисовка пульсаций
        for (let i = pulses.length - 1; i >= 0; i--) {
            const pulse = pulses[i];
            pulse.update();
            if (pulse.active) {
                pulse.draw();
            } else {
                pulses.splice(i, 1);
            }
        }

        requestAnimationFrame(loop);
    }

    // Запуск симулятора
    loop();

    // Функция переключения режимов
    window.setBorisMode = function(mode) {
        window.borisMode = mode;
        document.getElementById('boris-btn-click').classList.toggle('active', mode === 'click');
        document.getElementById('boris-btn-crm').classList.toggle('active', mode === 'crm');
        window.updateBorisCalculations();
    };

    // Функция обновления расчетов
    window.updateBorisCalculations = function() {
        const budget = parseInt(document.getElementById('boris-slider-budget').value);
        const cr1 = parseFloat(document.getElementById('boris-slider-cr1').value) / 100;
        const cr2 = parseFloat(document.getElementById('boris-slider-cr2').value) / 100;
        const cr3 = parseFloat(document.getElementById('boris-slider-cr3').value) / 100;

        document.getElementById('boris-val-budget').innerText = budget.toLocaleString('ru-RU') + ' ₽';
        document.getElementById('boris-val-cr1').innerText = (cr1 * 100).toFixed(1) + '%';
        document.getElementById('boris-val-cr2').innerText = (cr2 * 100).toFixed(0) + '%';
        document.getElementById('boris-val-cr3').innerText = (cr3 * 100).toFixed(1) + '%';

        let cpc, finalCr1, finalCr2, finalCr3;
        if (window.borisMode === 'click') {
            cpc = 45;
            finalCr1 = cr1 * 0.6;
            finalCr2 = cr2 * 0.4;
            finalCr3 = cr3 * 0.3;
        } else {
            cpc = 65;
            finalCr1 = cr1 * 1.3;
            finalCr2 = cr2 * 1.8;
            finalCr3 = cr3 * 2.2;
        }

        finalCr1 = Math.min(finalCr1, 0.25);
        finalCr2 = Math.min(finalCr2, 0.50);
        finalCr3 = Math.min(finalCr3, 0.35);

        const clicks = Math.round(budget / cpc);
        const microConvs = Math.round(clicks * finalCr1);
        const leads = Math.round(microConvs * finalCr2);
        const deals = Math.round(leads * finalCr3 * 10) / 10;

        const cpl = leads > 0 ? Math.round(budget / leads) : 0;
        const cac = deals > 0 ? Math.round(budget / deals) : 0;
        
        const revenue = Math.round(deals * 350000);
        const profit = revenue - budget;
        const roi = budget > 0 ? Math.round((profit / budget) * 100) : 0;

        document.getElementById('boris-metric-clicks').innerText = clicks.toLocaleString('ru-RU');
        document.getElementById('boris-metric-leads').innerText = leads.toLocaleString('ru-RU');
        document.getElementById('boris-metric-cpl').innerText = cpl > 0 ? cpl.toLocaleString('ru-RU') + ' ₽' : '—';
        document.getElementById('boris-metric-deals').innerText = deals.toLocaleString('ru-RU');
        document.getElementById('boris-metric-cac').innerText = cac > 0 ? cac.toLocaleString('ru-RU') + ' ₽' : '—';
        document.getElementById('boris-metric-roi').innerText = (roi >= 0 ? '+' : '') + roi.toLocaleString('ru-RU') + '%';

        const roiCard = document.getElementById('boris-metric-roi').parentElement;
        if (roi >= 0) {
            roiCard.classList.remove('roi-negative');
            roiCard.classList.add('roi-positive');
        } else {
            roiCard.classList.remove('roi-positive');
            roiCard.classList.add('roi-negative');
        }
    };

    // Первоначальный расчет
    window.updateBorisCalculations();
});
</script>

<!-- 3. SCRIPT REVEAL INTERSECTIONOBSERVER (ДЛЯ АНИМАЦИИ ПОЯВЛЕНИЯ ПРИ СКРОЛЛЕ) -->
<script id="reveal-script">
document.addEventListener('DOMContentLoaded', function() {
    const revealElements = document.querySelectorAll('.reveal, .reveal-left, .reveal-right, .reveal-scale');

    const revealObserver = new IntersectionObserver((entries, observer) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('active');
                observer.unobserve(entry.target);
            }
        });
    }, {
        root: null,
        rootMargin: '0px',
        threshold: 0.15
    });

    revealElements.forEach(el => revealObserver.observe(el));
});
</script>

<!-- 4. СГЕНЕРИРОВАННЫЙ JSON-LD (FAQPage, Article) ПО СОДЕРЖАНИЮ ЛОНГРИДА -->
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@graph": [
    {
      "@type": "Article",
      "@id": "https://example.com/blog/reklama-zastrojshchika-yandeks-direkt/#article",
      "isPartOf": {
        "@id": "https://example.com/blog/reklama-zastrojshchika-yandeks-direkt/"
      },
      "headline": "Реклама застройщика в Яндекс.Директ: как получать дешевые лиды на квартиры в 2026 году",
      "description": "Пошаговое руководство по настройке, ведению и оптимизации контекстной рекламы новостроек от агентства Пример. Реальные кейсы и симулятор воронки.",
      "inLanguage": "ru-RU",
      "mainEntityOfPage": "https://example.com/blog/reklama-zastrojshchika-yandeks-direkt/",
      "datePublished": "2026-06-03T10:00:00+03:00",
      "dateModified": "2026-06-03T10:00:00+03:00",
      "publisher": {
        "@type": "Organization",
        "name": "Пример",
        "logo": {
          "@type": "ImageObject",
          "url": "https://example.com/logo.png"
        }
      },
      "author": {
        "@type": "Organization",
        "name": "Пример"
      }
    },
    {
      "@type": "FAQPage",
      "@id": "https://example.com/blog/reklama-zastrojshchika-yandeks-direkt/#faq",
      "mainEntity": [
        {
          "@type": "Question",
          "name": "Какие юридические требования обязательны для рекламы квартир от застройщика?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "Любая реклама объектов, строящихся по ДДУ, обязана содержать коммерческое наименование застройщика (или наименование ЖК) и активную ссылку на сайт наш.дом.рф, где опубликована проектная декларация. Также обязательна маркировка рекламы: получение токена ERID в ОРД и указание наименования рекламодателя. Штрафы за нарушение составляют до 500 000 ₽."
          }
        },
        {
          "@type": "Question",
          "name": "Какой стартовый бюджет необходим для продвижения новостройки в Директе?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "С учетом того, что современные кампании работают на автостратегиях Яндекса, им необходим объем данных для обучения. В 2026 году для одного жилого комплекса в регионах рекомендуется стартовать с бюджетом не менее 300 000 ₽ в месяц. Для Москвы и Санкт-Петербурга комфортный стартовый бюджет начинается от 500 000 – 1 000 000 ₽ в месяц. При меньших бюджетах кампаниям просто не хватит средств для успешного прохождения фазы обучения алгоритмов."
          }
        },
        {
          "@type": "Question",
          "name": "Эффективен ли Мастер Кампаний для продажи загородных домов от застройщика?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "Да, Мастер Кампаний отлично подходит для ИЖС (индивидуального жилищного строительства) и загородных поселков. Поскольку аудитория загородной недвижимости более рассредоточена, автостратегии Мастера Кампаний эффективно подбирают заинтересованных пользователей по поведенческим факторам. Если продвигаются загородные дома от застройщика реклама должна вестись на квизы."
          }
        },
        {
          "@type": "Question",
          "name": "Что делать, если идеальная реклама в Директе не приносит продаж из-за плохих отзывов?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "Это классическая проблема репутационного фона (SERM). Если у вашего ЖК низкий рейтинг на Яндекс.Картах, рекламный трафик будет уходить без конверсии. Необходимо срочно внедрить систему работы с отзывами: мотивируйте реальных покупателей и жителей оставлять отзывы за небольшие бонусы, оперативно и вежливо отвечайте на любые негативные комментарии, решая проблемы пользователей публично."
          }
        }
      ]
    }
  ]
}
</script>
</main>

<div id="content" class="site-content">
<div class="container">

<?php get_footer(); ?>
