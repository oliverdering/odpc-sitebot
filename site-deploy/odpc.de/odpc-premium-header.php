<?php
/**
 * Plugin Name: ODPC Premium Header
 * Description: Responsive header presentation and compact navigation; no content changes.
 * Version: 1.2.2
 */
if (!defined('ABSPATH')) { exit; }

add_filter('wp_get_attachment_image_attributes', function ($attr, $attachment) {
  if (is_admin() || (int) $attachment->ID !== (int) get_theme_mod('custom_logo')) {
    return $attr;
  }
  $metadata = wp_get_attachment_metadata($attachment->ID);
  $source = wp_get_attachment_url($attachment->ID);
  if (!$source || empty($metadata['width']) || empty($metadata['height'])) {
    return $attr;
  }
  $attr['src'] = $source;
  $attr['width'] = (int) $metadata['width'];
  $attr['height'] = (int) $metadata['height'];
  $srcset = wp_calculate_image_srcset(
    array($attr['width'], $attr['height']), $source, $metadata, $attachment->ID
  );
  if ($srcset) {
    $attr['srcset'] = $srcset;
  }
  $attr['sizes'] = '(max-width: 800px) calc(100vw - 24px), (max-width: 1316px) calc(100vw - 56px), 1260px';
  // The above-the-fold masthead image is a likely mobile LCP candidate.
  // Prioritize it without changing its source, dimensions, crop, or layout.
  $attr['loading'] = 'eager';
  $attr['fetchpriority'] = 'high';
  $attr['decoding'] = 'async';
  return $attr;
}, 99, 2);

add_action('wp_head', function () {
  if (is_admin()) { return; }
  ?>
  <style id="odpc-premium-header-style">
  :root{--odpc-ink:#111823;--odpc-dark:#0b111a;--odpc-silver:#e9e6e1;--odpc-muted:#adb4ba;--odpc-warm:#bb916f;--odpc-surface:#f6f4ef}
  html,body{overflow-x:clip}
  body{background:var(--odpc-surface)}
  #masthead{background:linear-gradient(145deg,#111824,#202733 65%,#161a22)!important;padding:14px clamp(12px,3vw,28px) 0}
  #masthead #ast-desktop-header,
  #masthead #ast-mobile-header{background:transparent!important}
  #masthead .ast-above-header-bar,
  #masthead .site-above-header-wrap{background:transparent!important;border:0!important;box-shadow:none!important}
  #masthead .site-above-header-wrap{width:100%;max-width:1260px;margin:auto;padding:0!important}
  #masthead .ast-above-header-bar .ast-builder-grid-row,
  #masthead .site-above-header-wrap .ast-builder-grid-row{display:block!important}
  #masthead .site-header-above-section-left{display:block!important;width:100%!important;max-width:none!important}
  #masthead .site-header-above-section-right{display:none!important}
  #masthead .site-branding{display:flex!important;flex-direction:column;align-items:stretch;width:100%;gap:0}
  #masthead .site-logo-img,
  #masthead .custom-logo-link{display:block!important;width:100%;max-width:100%!important}
  #masthead img.custom-logo{display:block;width:100%!important;max-width:100%!important;height:auto!important;max-height:430px;object-fit:cover;object-position:center;border-radius:16px 16px 0 0;box-shadow:none}
  #masthead .ast-site-title-wrap{display:block;width:100%;padding:14px clamp(16px,3vw,30px) 15px;background:linear-gradient(110deg,#181e2a,#111923);border-top:1px solid rgba(233,230,225,.14)}
  #masthead .site-title,
  #masthead .site-title a{font-size:clamp(22px,3.3vw,35px)!important;font-weight:720!important;line-height:1.22;color:var(--odpc-silver)!important;letter-spacing:-.025em;text-decoration:none}
  #masthead .site-description{font-size:clamp(12px,1.4vw,15px)!important;color:var(--odpc-muted)!important;margin:5px 0 0!important;line-height:1.45}
  #masthead .ast-primary-header-bar,
  #masthead .main-header-bar-wrap,
  #masthead .ast-below-header-wrap{display:none!important}
  #odpc-navigation{max-width:1260px;margin:0 auto 0;padding:0 clamp(12px,3vw,28px) 16px;box-sizing:border-box;background:#111823;color:var(--odpc-silver);font-family:system-ui,-apple-system,"Segoe UI",Arial,sans-serif}
  #odpc-navigation .odpc-menu-bar{display:flex;align-items:center;justify-content:space-between;gap:12px;min-height:54px;padding:7px 12px 7px clamp(12px,2vw,23px);border:1px solid rgba(233,230,225,.2);border-top:0;border-radius:0 0 15px 15px;background:linear-gradient(125deg,#1c2530,#101721)}
  #odpc-navigation .odpc-nav-note{font-size:12px;letter-spacing:.06em;text-transform:uppercase;color:#b9bfc3;font-weight:650}
  #odpc-navigation .odpc-nav-toggle{display:inline-flex;gap:11px;align-items:center;justify-content:center;min-width:116px;padding:10px 15px;border:1px solid rgba(224,200,177,.55);border-radius:9px;background:rgba(255,255,255,.055);color:#f5efea;font:750 14px/1.2 system-ui,Arial,sans-serif;cursor:pointer;transition:background .16s ease,border-color .16s ease}
  #odpc-navigation .odpc-nav-toggle:hover,
  #odpc-navigation .odpc-nav-toggle:focus-visible{background:#34302f;border-color:#d9b18d;outline-offset:3px}
  #odpc-navigation .odpc-nav-toggle svg{width:19px;height:19px;flex:none}
  #odpc-navigation #odpc-nav-panel{margin:9px 0 0;padding:12px;border:1px solid rgba(233,230,225,.18);border-radius:13px;background:#171e28;box-shadow:0 15px 35px rgba(0,0,0,.2)}
  #odpc-navigation #odpc-nav-panel[hidden]{display:none!important}
  #odpc-navigation .odpc-menu-list{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:5px 12px;margin:0;padding:0;list-style:none}
  #odpc-navigation .odpc-menu-list li{list-style:none;margin:0;padding:0;min-width:0}
  #odpc-navigation .odpc-menu-list a{display:block;padding:11px 12px;color:#e5e4e2!important;font-size:14px;font-weight:560;line-height:1.5;text-decoration:none;border-radius:8px;border:1px solid transparent;overflow-wrap:anywhere}
  #odpc-navigation .odpc-menu-list a:hover,
  #odpc-navigation .odpc-menu-list a:focus-visible,
  #odpc-navigation .odpc-menu-list .current-menu-item>a{background:#2d3540;color:#fff!important;border-color:#625447}
  #odpc-navigation .odpc-nav-group{position:relative}
  #odpc-navigation .odpc-nav-group summary{display:block;padding:11px 12px;color:#e5e4e2;font-size:14px;font-weight:650;line-height:1.5;border:1px solid transparent;border-radius:8px;cursor:pointer;list-style:none}
  #odpc-navigation .odpc-nav-group summary::-webkit-details-marker{display:none}
  #odpc-navigation .odpc-nav-group summary:after{content:" ▾";color:#d8b392}
  #odpc-navigation .odpc-nav-group[open] summary,#odpc-navigation .odpc-nav-group summary:hover{background:#2d3540;border-color:#625447}
  #odpc-navigation .odpc-nav-sub{padding:4px 0 7px 12px;border-left:2px solid #bc967b}
  #odpc-navigation .odpc-nav-sub a{font-size:13px;padding:9px 10px}
  #odpc-navigation .odpc-nav-highlight>a{background:transparent!important;color:#e5e4e2!important;font-weight:560!important;border-color:transparent!important}
  #odpc-navigation .odpc-search{margin-top:13px;padding:12px 0 2px;border-top:1px solid rgba(233,230,225,.15)}
  #odpc-navigation .odpc-search form{display:flex;gap:10px;flex-wrap:wrap}
  #odpc-navigation .odpc-search input[type=search]{flex:1 1 180px;min-width:0;border:1px solid #64707b;border-radius:8px;background:#fff;color:#151b24;padding:10px 12px}
  #odpc-navigation .odpc-search button{border:1px solid #d1ab89;border-radius:8px;background:#bc9371;color:#141922;padding:10px 17px;font-weight:750;cursor:pointer}
  #content{background:var(--odpc-surface)}
  .site-content>.ast-container{max-width:1260px;margin:0 auto;padding-left:clamp(12px,3vw,28px);padding-right:clamp(12px,3vw,28px)}
  @media(max-width:800px){
    #masthead{padding:12px 12px 0}
    #masthead .ast-site-title-wrap{padding:13px 16px 15px}
    #masthead img.custom-logo{border-radius:12px 12px 0 0;max-height:none}
    #odpc-navigation{padding:0 12px 13px}
    #odpc-navigation .odpc-menu-list{grid-template-columns:repeat(2,minmax(0,1fr))}
    #odpc-navigation .odpc-nav-note{font-size:11px}
    #odpc-navigation .odpc-menu-bar{padding:7px 9px 7px 14px}
    .site-content>.ast-container{padding-left:12px;padding-right:12px}
  }
  @media(max-width:520px){
    #odpc-navigation .odpc-menu-list{grid-template-columns:1fr}
    #odpc-navigation .odpc-nav-toggle{min-width:106px}
    #masthead .site-title,#masthead .site-title a{font-size:clamp(20px,5.5vw,27px)!important}
    #masthead .site-description{font-size:12px!important}
  }

  /* ODPC redesign v1.1: unified silver/bronze instead of WP/Astra blue or old green */
  body.home #masthead .ast-site-title-wrap{display:none!important}
  body.home .site-content .entry-header,body.home .site-content .entry-title,
  body.home .site-content .page-title{display:none!important}
  #masthead,#masthead .ast-above-header-wrap{background:#161b24!important}
  #masthead .custom-logo-link{line-height:0}
  #masthead img.custom-logo{object-fit:contain;max-height:none}
  #odpc-navigation{background:#161b24!important;max-width:none!important;padding-bottom:13px!important}
  #odpc-navigation .odpc-menu-bar{width:min(100%,1210px);margin:0 auto;background:#171e28;border:1px solid #48505b;border-top:0;border-radius:0 0 13px 13px}
  #odpc-navigation .odpc-nav-toggle{color:#efece7;background:#262932;border:1px solid #ad907a}
  #odpc-navigation .odpc-nav-toggle:hover{background:#34333a}
  #odpc-navigation #odpc-nav-panel{width:min(100%,1210px);margin:8px auto 0}
  #odpc-navigation .odpc-search{display:block}
  #odpc-navigation .odpc-search form.search-form{display:flex;align-items:center;gap:9px;padding:0}
  #odpc-navigation .odpc-search .search-field{flex:1;min-width:0;max-width:none;background:#f7f6f3!important;color:#1b222d!important;border:1px solid #9ca3ae!important;border-radius:9px!important;min-height:44px}
  #odpc-navigation .odpc-search button.search-submit,
  #odpc-navigation .odpc-search input.search-submit,
  #odpc-navigation .odpc-search button[type=submit],
  #odpc-navigation .odpc-search input[type=submit]{display:inline-flex!important;align-items:center;justify-content:center;flex:0 0 auto;min-height:44px;padding:10px 18px!important;background:#bc967b!important;color:#171b23!important;border:1px solid #bc967b!important;border-radius:9px!important;box-shadow:none!important;font-weight:750}
  #odpc-navigation .odpc-search button.search-submit:hover,
  #odpc-navigation .odpc-search input.search-submit:hover{background:#dec0a3!important}
  #ast-scroll-top,.ast-scroll-to-top,#scrollUp{background:#bc967b!important;color:#171b23!important;border-radius:11px!important;border:1px solid #9b785e!important;box-shadow:0 5px 19px rgba(0,0,0,.2)!important}
  #ast-scroll-top svg,#ast-scroll-top .ast-icon{fill:#171b23!important;color:#171b23!important}
  body.home #content{background:#f3f2ef!important}
  body.home .site-content>.ast-container{max-width:1250px!important;padding:0 clamp(10px,2.6vw,25px)!important}
  body.home article.page{background:transparent!important;border:0!important;box-shadow:none!important;margin:0!important;padding:0!important}
  body.home article.page>.entry-content,
  body.home .entry-content{margin:0!important}
  body.home .ast-article-single{padding:0!important}
  body.home .ast-container .site-main{padding:0!important}
  .odpc-home,.odpc-home *{box-sizing:border-box}
  .odpc-home{--oh-dark:#151c27;--oh-dark2:#202a35;--oh-muted:#9ba7b3;--oh-bronze:#bc967b;--oh-silver:#ebe8e4;--oh-ink:#242b35;--oh-line:#d7d5d0;max-width:1170px;margin:0 auto;padding:clamp(17px,3vw,34px) 0 40px;color:var(--oh-ink);font:400 16px/1.58 system-ui,-apple-system,"Segoe UI",Arial,sans-serif}
  .odpc-home a{transition:background-color .18s ease,border-color .18s ease,transform .18s ease}
  .odpc-home .oh-hero{background:linear-gradient(120deg,#18212c 0%,#272e37 76%,#39302d 100%);border-radius:20px;padding:clamp(23px,5vw,49px);color:#f5f2ee;position:relative;overflow:hidden;border:1px solid #55545b}
  .odpc-home .oh-eyebrow{margin:0 0 10px;color:#d5bda7;font-size:12px;font-weight:790;letter-spacing:.14em;text-transform:uppercase}
  .odpc-home .oh-hero h1{color:#fff!important;font-size:clamp(29px,4.5vw,49px)!important;line-height:1.12;letter-spacing:-.035em;margin:0 0 14px}
  .odpc-home .oh-hero h1 em{color:#d4b39b;font-style:normal}
  .odpc-home .oh-lead{max-width:750px;color:#e5e2df;font-size:clamp(15px,1.9vw,18px);line-height:1.65;margin:0 0 19px}
  .odpc-home .oh-actions{display:flex;flex-wrap:wrap;gap:10px}
  .odpc-home .oh-button{display:inline-flex;align-items:center;justify-content:center;gap:7px;min-height:44px;padding:12px 17px;border-radius:9px;font-weight:760;font-size:14px;text-decoration:none!important}
  .odpc-home .oh-button-primary{color:#1c2027!important;background:#c5a083!important;border:1px solid #c5a083}
  .odpc-home .oh-button-primary:hover{background:#e0bda1!important}
  .odpc-home .oh-button-outline{color:#ece8e4!important;border:1px solid #b8aa9e;background:transparent}
  .odpc-home .oh-button-outline:hover{background:#3e4044}
  .odpc-home .oh-button-soft{color:#313640!important;background:#f1e6dc;border:1px solid #e0c9b6}
  .odpc-home .oh-stats{display:flex;flex-wrap:wrap;gap:9px;margin:23px 0 0}
  .odpc-home .oh-stats span{border:1px solid rgba(232,224,215,.22);color:#dedfe1;border-radius:999px;padding:6px 11px;font-size:12px;font-weight:650}
  .odpc-home .oh-section{margin-top:clamp(32px,4.5vw,55px)}
  .odpc-home .oh-section-head{display:flex;align-items:end;justify-content:space-between;gap:14px;flex-wrap:wrap;margin-bottom:17px}
  .odpc-home .oh-section-kicker{color:#7c6554;font-size:11px;letter-spacing:.13em;font-weight:820;text-transform:uppercase;margin:0 0 5px}
  .odpc-home .oh-section h2{color:#1b2736!important;font-size:clamp(24px,3vw,34px)!important;line-height:1.17;margin:0!important}
  .odpc-home .oh-section-sub{color:#5c6673;margin:7px 0 0;max-width:760px;font-size:15px}
  .odpc-home .oh-cards{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:15px}
  .odpc-home .oh-card{display:flex;flex-direction:column;gap:11px;min-width:0;background:#fff;border:1px solid #d9d7d4;border-top:3px solid #b59a85;border-radius:14px;padding:clamp(17px,2.1vw,25px);box-shadow:0 5px 25px rgba(20,27,35,.045)}
  .odpc-home .oh-card:hover{border-color:#bba08a;box-shadow:0 10px 33px rgba(20,27,35,.09)}
  .odpc-home .oh-card-head{display:flex;align-items:center;gap:12px;min-width:0}
  .odpc-home .oh-monogram{flex:none;display:flex;align-items:center;justify-content:center;width:47px;height:47px;border-radius:11px;background:#242d38;color:#e7d2bd;font-size:15px;font-weight:840;letter-spacing:-.03em}
  .odpc-home .oh-logo{flex:0 0 72px;width:72px;height:72px;display:flex;align-items:center;justify-content:center;overflow:hidden;border-radius:14px;border:1px solid #e6e2dd;background:#fff;box-shadow:0 2px 8px rgba(25,32,44,.06)}
  .odpc-home .oh-logo img{display:block;width:100%!important;height:100%!important;max-width:100%!important;max-height:100%!important;object-fit:contain;object-position:center;padding:3px;margin:0!important;border-radius:10px}
  .odpc-home .oh-logo-station{background:#26303b;color:#e9d1bb;border-color:#26303b}
  .odpc-home .oh-logo-station svg{display:block;width:52px;height:52px}
  .odpc-home .oh-card-head>div{flex:1;min-width:0}
  @media(max-width:390px){.odpc-home .oh-logo{flex-basis:64px;width:64px;height:64px}.odpc-home .oh-logo-station svg{width:46px;height:46px}}
  .odpc-home .oh-label{color:#826b5b;text-transform:uppercase;font-weight:800;font-size:10.5px;letter-spacing:.09em}
  .odpc-home .oh-card h3{font-size:clamp(17px,2.1vw,21px)!important;color:#1c2836!important;line-height:1.2;margin:2px 0 0}
  .odpc-home .oh-card p{font-size:14px;line-height:1.59;color:#56616d;margin:0;flex:1}
  .odpc-home .oh-card .oh-status{font-size:12px;color:#6e7780;font-weight:670}
  .odpc-home .oh-card a.oh-card-link{align-self:flex-start;font-size:13px;font-weight:800;color:#755845!important;text-underline-offset:4px;text-decoration:underline}
  .odpc-home .oh-card a.oh-card-link:hover{color:#30241f!important}
  .odpc-home .oh-products{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:12px}
  .odpc-home .oh-product{background:#fff;border:1px solid #d9d8d5;border-radius:12px;padding:20px 19px;min-width:0}
  .odpc-home .oh-product small{display:block;font-size:11px;font-weight:800;color:#89715f;letter-spacing:.07em;text-transform:uppercase;margin-bottom:8px}
  .odpc-home .oh-product h3{color:#1e2a38!important;font-size:19px!important;line-height:1.25;margin:0 0 10px}
  .odpc-home .oh-product p{font-size:14px;color:#59636e;line-height:1.6;margin:0 0 14px}
  .odpc-home .oh-product a{color:#755845!important;font-size:13px;font-weight:800;text-underline-offset:4px}
  .odpc-home .oh-wide{display:grid;grid-template-columns:minmax(0,1.3fr) minmax(240px,.7fr);gap:20px;align-items:center;background:linear-gradient(125deg,#222b35,#151e28);color:#f4f0eb;border-radius:18px;padding:clamp(22px,3vw,34px);margin-top:39px}
  .odpc-home .oh-wide h2{color:#fff!important;font-size:clamp(23px,3vw,31px)!important;margin:0 0 12px}
  .odpc-home .oh-wide p{color:#d0d4d7;margin:0;font-size:15px}
  .odpc-home .oh-wide .oh-actions{justify-content:flex-end}
  .odpc-home .oh-links{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:9px}
  .odpc-home .oh-links a{display:block;padding:12px 14px;background:#fff;border:1px solid #dbd8d4;border-radius:9px;color:#3b424e!important;font-weight:700;font-size:13px;text-decoration:none}
  .odpc-home .oh-links a:hover{border-color:#bc967b;background:#faf6f1}
  .odpc-home .oh-transparency{font-size:12px;color:#6a737f;margin:21px 0 0}
  @media(max-width:800px){.odpc-home .oh-products{grid-template-columns:repeat(2,minmax(0,1fr))}.odpc-home .oh-wide{grid-template-columns:1fr}.odpc-home .oh-wide .oh-actions{justify-content:flex-start}}
  @media(max-width:550px){
    .odpc-home{padding-top:15px}
    .odpc-home .oh-hero{border-radius:14px;padding:25px 20px}
    .odpc-home .oh-cards,.odpc-home .oh-products,.odpc-home .oh-links{grid-template-columns:1fr}
    .odpc-home .oh-card{padding:19px}
    .odpc-home .oh-section{margin-top:31px}
    .odpc-home .oh-section-head{gap:8px}
    #odpc-navigation .odpc-nav-note{font-size:10px}
    #odpc-navigation .odpc-menu-bar{padding:5px 9px 5px 11px}
    #odpc-navigation .odpc-nav-toggle{min-width:96px;padding:9px 10px}
    #odpc-navigation .odpc-search form.search-form{flex-wrap:nowrap}
    #odpc-navigation .odpc-search .search-field{width:100%;min-width:0}
  }
  </style>
  <?php
}, 99);

add_action('wp_footer', function () {
  if (is_admin()) { return; }
  ?>
  <div id="odpc-navigation">
    <div class="odpc-menu-bar">
      <span class="odpc-nav-note">ODPC · IT, KI &amp; Projekte</span>
      <button type="button" class="odpc-nav-toggle" aria-controls="odpc-nav-panel" aria-expanded="false" aria-label="Navigation öffnen">
        <span>Menü</span><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><path d="M4 7h16M4 12h16M4 17h16"/></svg>
      </button>
    </div>
    <nav id="odpc-nav-panel" hidden aria-label="ODPC Hauptnavigation">
      <ul class="odpc-menu-list">
        <li><a href="<?php echo esc_url(home_url('/')); ?>">Startseite</a></li>
        <li><details class="odpc-nav-group"><summary>Über ODPC</summary><div class="odpc-nav-sub"><a href="<?php echo esc_url(home_url('/about-me/')); ?>">Über mich</a><a href="<?php echo esc_url(home_url('/unser-team/')); ?>">Unser Team</a></div></details></li>
        <li><details class="odpc-nav-group"><summary>Unsere KI-Methode</summary><div class="odpc-nav-sub"><a href="<?php echo esc_url(home_url('/prompt-engineering-digitale-mitarbeiter-ki-sinnvoll-nutzen/')); ?>">Prompt Engineering &amp; digitale Mitarbeiter</a></div></details></li>
        <li><details class="odpc-nav-group"><summary>Leistungen &amp; Projekte</summary><div class="odpc-nav-sub"><a href="<?php echo esc_url(home_url('/ki-gestuetzte-dienstleistungen-automatisierung/')); ?>">KI-Automatisierung</a><a href="<?php echo esc_url(home_url('/struktur-portfolio/')); ?>">Struktur &amp; Portfolio</a><a href="<?php echo esc_url(home_url('/einsatz-von-ki-je-nach-branche/')); ?>">KI nach Branche</a></div></details></li>
        <li data-odpc-prices="1"><a href="<?php echo esc_url(home_url('/preise-angebote/')); ?>"<?php if (is_page('preise-angebote')) echo ' aria-current="page"'; ?>>Preise &amp; Angebote</a></li>
        <li><a href="<?php echo esc_url(home_url('/kunden-referenzen/')); ?>">Kunden &amp; Referenzen</a></li>
        <li><a href="<?php echo esc_url(home_url('/aktuelles/')); ?>">Aktuelles</a></li>
        <li><a href="<?php echo esc_url(home_url('/contact-me/')); ?>">Kontakt</a></li>
        <li><a href="https://ai.odpc.de/" target="_blank" rel="noopener noreferrer">Helper Monkey ↗</a></li>
        <li><a href="<?php echo esc_url(home_url('/remote-fernwartung/')); ?>">Fernhilfe / Fernwartung</a></li>
        <li><a href="<?php echo esc_url(home_url('/impressum/')); ?>">Impressum</a></li>
        <li><a href="<?php echo esc_url(home_url('/datenschutzerklaerung/')); ?>">Datenschutz</a></li>
      </ul>
      <div class="odpc-search"><form role="search" method="get" class="search-form" action="<?php echo esc_url(home_url('/')); ?>"><label style="flex:1;min-width:0"><span class="screen-reader-text">Website durchsuchen</span><input type="search" name="s" class="search-field" placeholder="Website durchsuchen …" aria-label="Suchbegriff" required></label><button type="submit" class="search-submit">Suchen</button></form></div>
    </nav>
  </div>
  <script>
  (function(){
    function init(){
      var w=document.getElementById('odpc-navigation');
      var h=document.getElementById('masthead');
      if(!w||!h||w.dataset.init==='1')return;
      w.dataset.init='1';
      h.insertAdjacentElement('afterend',w);
      var b=w.querySelector('.odpc-nav-toggle'),p=w.querySelector('#odpc-nav-panel');
      if(!b||!p)return;
      function open(v){p.hidden=!v;b.setAttribute('aria-expanded',String(v));b.setAttribute('aria-label',v?'Navigation schließen':'Navigation öffnen')}
      b.addEventListener('click',function(){open(p.hidden)});
      document.addEventListener('keydown',function(e){if(e.key==='Escape'&&!p.hidden){open(false);b.focus()}});
      document.addEventListener('click',function(e){if(!p.hidden&&!w.contains(e.target))open(false)});
      p.addEventListener('click',function(e){if(e.target.closest('a')&&!e.target.closest('.menu-item-has-children'))open(false)});
    }
    if(document.readyState==='loading')document.addEventListener('DOMContentLoaded',init);
    else init();
  })();
  </script>
  <?php
}, 98);

/* ODPC homepage product branding: original image assets only. */
add_filter('the_content', function ($content) {
  if (is_admin() || !is_front_page() || strpos($content, 'oh-products') === false) return $content;
  $logos = array(
    'PraeLex.ai' => 'https://odpc.de/wp-content/uploads/2026/01/file_00000000b1ac71f492324d1b811d7c51.png',
    'initIQ' => 'https://odpc.de/wp-content/uploads/2025/07/logo1.png',
    'PRAEDIUM' => 'https://odpc.de/wp-content/uploads/2026/02/file_00000000b79c724697fdb5aaef72772e.png',
    'PraeDoc.ai' => 'https://odpc.de/wp-content/uploads/2026/02/PraeDoc-Logo.png',
    'PraeTax' => 'https://odpc.de/wp-content/uploads/2026/03/file_0000000067e87246b5f14960de0779eb.png',
  );
  $content = preg_replace_callback('~<article\\b[^>]*class=["\\x27][^"\\x27]*\\boh-product\\b[^"\\x27]*["\\x27][^>]*>.*?</article>~is', function ($match) use ($logos) {
    $card = $match[0];
    foreach ($logos as $name => $url) {
      if (strpos($card, '<h3>' . $name . '</h3>') === false) continue;
      if (strpos($card, $url) !== false) return $card;
      $img = '<img class="odpc-product-original-logo" src="' . esc_url($url) . '" alt="' . esc_attr($name . ' Original-Logo') . '" width="72" height="72" loading="lazy" decoding="async" style="width:72px;height:72px;object-fit:contain;display:block;margin:0 0 12px">';
      return str_replace('<h3>' . $name . '</h3>', $img . '<h3>' . $name . '</h3>', $card);
    }
    return $card;
  }, $content);
  if (strpos($content, '<h3>PraeTax</h3>') === false) {
    $tax = '<article class="oh-product"><small>Buchhaltung &amp; Lohn</small><img class="odpc-product-original-logo" src="' . esc_url($logos['PraeTax']) . '" alt="PraeTax Original-Logo" width="72" height="72" loading="lazy" decoding="async" style="width:72px;height:72px;object-fit:contain;display:block;margin:0 0 12px"><h3>PraeTax</h3><p>KI-gestützte Beleg-, Buchhaltungs- und Lohnprozesse vorbereiten – mit fachlicher Prüfung.</p><a href="https://odpc.de/praetax">PraeTax ansehen ↗</a></article>';
    $content = preg_replace('~(<div\\s+class=["\\x27]oh-products["\\x27]\\s*>)(.*?)(</div>)~is', '$1$2' . $tax . '$3', $content, 1);
  }
  return $content;
}, 30);

/* Homepage actual layout (ob): remove duplicate Helper Monkey feature, retain product cards. */
add_filter('the_content', function ($content) {
  if (is_admin() || !is_front_page() || strpos($content, 'ob-product-grid') === false) return $content;
  $content = preg_replace(
    '~<div class="ob-ki-head">.*?</div>\\s*</div>\\s*<p class="ob-intro">.*?</p>\\s*<p class="ob-intro">.*?</p>~is',
    '<h2 id="ob-ki-heading">KI-Fachlösungen und Anwendungen</h2>',
    $content, 1
  );
  $logos = array(
    'PraeLex.ai' => 'https://odpc.de/wp-content/uploads/2026/01/file_00000000b1ac71f492324d1b811d7c51.png',
    'PraeTax' => 'https://odpc.de/wp-content/uploads/2026/03/file_0000000067e87246b5f14960de0779eb.png',
    'PRAEDIUM' => 'https://odpc.de/wp-content/uploads/2026/02/file_00000000b79c724697fdb5aaef72772e.png',
  );
  foreach ($logos as $name => $url) {
    $heading = '<h3>' . $name . '</h3>';
    if (strpos($content, $heading) === false || strpos($content, $url) !== false) continue;
    $img = '<p><img src="' . esc_url($url) . '" alt="' . esc_attr($name . ' Original-Logo') . '" width="72" height="72" loading="lazy" decoding="async" style="width:72px;height:72px;object-fit:contain;display:block;margin:0 0 12px"></p>';
    $content = str_replace($heading, $img . $heading, $content);
  }
  return $content;
}, 40);


/* ODPC Prompt Engineering: replace legacy FireScale sample prompts with Microsoft AdminMonkey.
 * The editorial foundations and all other sections remain untouched.
 * Scoped to the published Prompt Engineering page only.
 */
add_action('wp_footer', function () {
  if (is_admin() || !is_page(1210)) return;
  ?>
  <script id="odpc-adminmonkey-prompt-examples">
  (function(){
    function updateExamples(){
      var root=document.querySelector('.entry-content');if(!root)return;
      var headings=Array.from(root.querySelectorAll('h2,h3,h4'));
      var start=headings.find(function(h){return /Beispiele:\s*unpräzise\s*vs\.\s*professionell/i.test(h.textContent||'')});
      var end=headings.find(function(h){return /Was die .Studie. in der Praxis wirklich bedeutet/i.test(h.textContent||'')});
      if(!start||!end||start.dataset.adminmonkeyUpdated==='1')return;
      var relation=start.compareDocumentPosition(end);
      if(!(relation&Node.DOCUMENT_POSITION_FOLLOWING))return;
      var range=document.createRange();range.setStartAfter(start);range.setEndBefore(end);
      var fragment=document.createElement('div');fragment.className='odpc-adminmonkey-reference';
      fragment.innerHTML=
        '<p><strong>Unpräzise Arbeitsanweisung:</strong> „Überprüfe bitte unsere Microsoft-365-Umgebung und mach alles sicher.“ Diese Anweisung enthält weder Prüfbereich noch Berechtigungsgrenzen oder Abnahmekriterien.</p>'+
        '<p><strong>Professionelle Arbeitsanweisung:</strong> „Du agierst als Microsoft-365-Administrationsassistent im Projekt AdminMonkey. Erstelle für eine definierte Testumgebung eine nachvollziehbare Bestandsaufnahme zu Entra-ID-Benutzern, Rollen, MFA-Status und Lizenzzuordnung. Arbeite ausschließlich lesend, dokumentiere Datenquellen und offene Fragen, kennzeichne Risiken nach Priorität und lege jede Änderung vor Ausführung zur menschlichen Freigabe vor. Liefere eine Prüfliste mit Befund, Evidenz, Risiko und nächstem Schritt.“</p>'+
        '<h3>Praxisreferenz: Microsoft AdminMonkey</h3>'+
        '<p><strong>Vom Prompt zum kontrollierten Administrationsworkflow.</strong> AdminMonkey ist das ODPC-Entwicklungsprojekt für KI-unterstützte Microsoft-Administration. Der Ansatz verbindet präzise Rollen- und Aufgabenbeschreibungen mit Microsoft Learn, dokumentiertem Fachwissen, Tests, Berechtigungsgrenzen und nachvollziehbaren Ergebnissen. Eine produktive Automatisierung wird erst dann als verfügbar bezeichnet, wenn Zugriff, Ausführung und Prüfung nachgewiesen sind.</p>'+
        '<h4>Prompt-Vorlage 1 · Microsoft-365-Bestandsaufnahme</h4>'+
        '<p><strong>Rolle:</strong> Microsoft-365-Systemadministrator mit Audit-Fokus. <strong>Ziel:</strong> Benutzer, Gruppen, Rollen, Lizenzverteilung und relevante Konfigurationen strukturiert erfassen. <strong>Kontext:</strong> Definierter Tenant, freigegebene lesende Schnittstellen, Microsoft-365- und Entra-ID-Dokumentation. <strong>Anforderungen:</strong> Keine Änderungen, keine erfundenen Daten, Quellen und Zeitstempel dokumentieren. <strong>Ausgabe:</strong> Bestandsbericht mit Evidenz, Abweichungen und priorisierten Empfehlungen.</p>'+
        '<h4>Prompt-Vorlage 2 · Sicherheits- und Berechtigungsprüfung</h4>'+
        '<p><strong>Rolle:</strong> Security-Analyst für Microsoft 365 und Entra ID. <strong>Ziel:</strong> Privilegierte Rollen, MFA-/Conditional-Access-Konfigurationen und auffällige Berechtigungen bewerten. <strong>Kontext:</strong> Autorisierte Test- oder Kundenumgebung mit klar definiertem Prüfauftrag. <strong>Anforderungen:</strong> Least Privilege, keine ungeprüften Eingriffe, Risiken von gesicherten Befunden unterscheiden. <strong>Ausgabe:</strong> Risikomatrix, Prüfpfade und Freigabeempfehlungen.</p>'+
        '<h4>Prompt-Vorlage 3 · Administrationsautomatisierung</h4>'+
        '<p><strong>Rolle:</strong> Automatisierungsarchitekt für Microsoft Graph und PowerShell. <strong>Ziel:</strong> Einen wiederkehrenden Administrationsprozess als überprüfbaren Workflow konzipieren. <strong>Kontext:</strong> Dokumentierte Schnittstellen, Berechtigungsmodell, Testtenant und bestehende Betriebsprozesse. <strong>Anforderungen:</strong> Simulation oder Dry Run vor produktiver Ausführung, Protokollierung, Fehlerbehandlung, Rollback-Plan und menschliche Freigabe. <strong>Ausgabe:</strong> Technisches Konzept, Testfälle, Freigabepunkte und Betriebsdokumentation.</p>'+
        '<p><a href="https://ai.odpc.de/" rel="noopener">Helper Monkey und AdminMonkey kennenlernen →</a> · <a href="https://odpc.de/unser-team/">Unser KI-Team →</a></p>';
      range.deleteContents();start.parentNode.insertBefore(fragment,start.nextSibling);
      start.dataset.adminmonkeyUpdated='1';
    }
    if(document.readyState==='loading')document.addEventListener('DOMContentLoaded',updateExamples);else updateExamples();
  })();
  </script>
  <?php
}, 110);


/* ODPC appearance switch: scoped to this WordPress installation. */
add_action('wp_head', function () {
 if (is_admin()) return;
 ?>
 <script id="odpc-appearance-init">(function(){try{var shared=document.cookie.match(/(?:^|;\s*)odpc_appearance_shared=(green|blue)(?:;|$)/);var m=document.cookie.match(/(?:^|;\s*)odpc_appearance=(green|blue)(?:;|$)/);var v=shared?shared[1]:(m?m[1]:localStorage.getItem('odpc_appearance'));if(v==='green')document.documentElement.setAttribute('data-odpc-appearance','green')}catch(e){}})();</script>
 <style id="odpc-appearance-style">
 :root{--odpc-appearance-green:#123f32;--odpc-appearance-deep:#0b2b22;--odpc-appearance-cream:#f4efe4;--odpc-appearance-card:#fffaf0;--odpc-appearance-ink:#173b30;--odpc-appearance-line:#cbbda5}
 #odpc-appearance-switch{display:inline-flex;align-items:center;gap:6px;padding:7px 10px;min-height:38px;border:1px solid #ad907a;border-radius:9px;background:#262932;color:#fff;font:650 12px/1.2 system-ui,sans-serif;cursor:pointer;white-space:nowrap}
 #odpc-appearance-switch:focus-visible{outline:3px solid #d9b18d;outline-offset:3px}
 html[data-odpc-appearance=green] body,html[data-odpc-appearance=green] #content,html[data-odpc-appearance=green] body.home #content{background:var(--odpc-appearance-cream)!important}
 html[data-odpc-appearance=green] #masthead,html[data-odpc-appearance=green] #masthead .ast-above-header-wrap,html[data-odpc-appearance=green] #odpc-navigation{background:var(--odpc-appearance-deep)!important}
 html[data-odpc-appearance=green] #masthead .ast-site-title-wrap,html[data-odpc-appearance=green] #odpc-navigation .odpc-menu-bar,html[data-odpc-appearance=green] #odpc-navigation #odpc-nav-panel{background:var(--odpc-appearance-green)!important;border-color:#809989!important}
 html[data-odpc-appearance=green] #odpc-appearance-switch,html[data-odpc-appearance=green] #odpc-navigation .odpc-nav-toggle{background:#e9dfca!important;color:#12382d!important;border-color:#e9dfca!important}
 html[data-odpc-appearance=green] #odpc-home .ob-hero{background:linear-gradient(120deg,#103b2e,#245c46)!important;border-color:#7a9b83!important}
 html[data-odpc-appearance=green] #odpc-home .ob-service,html[data-odpc-appearance=green] #odpc-home .ob-reference,html[data-odpc-appearance=green] #odpc-home .ob-product{background:var(--odpc-appearance-card)!important;border-color:var(--odpc-appearance-line)!important}
 html[data-odpc-appearance=green] #odpc-home .ob-section:not(.ob-ki) h2{color:var(--odpc-appearance-ink)!important}
 html[data-odpc-appearance=green] #odpc-home .ob-service a,html[data-odpc-appearance=green] #odpc-home .ob-reference a,html[data-odpc-appearance=green] #odpc-home .ob-product a{color:var(--odpc-appearance-ink)!important}

 /* Reading mode: warm, light surfaces and dark readable type. Homepage only. */
 html[data-odpc-appearance=green] body.home{--odpc-reading-paper:#f5efdf;--odpc-reading-panel:#fff9ec;--odpc-reading-ink:#171b18;--odpc-reading-green:#28513d;--odpc-reading-border:#78917b}
 html[data-odpc-appearance=green] body.home #masthead,
 html[data-odpc-appearance=green] body.home #masthead .ast-above-header-wrap,
 html[data-odpc-appearance=green] body.home #odpc-navigation{background:var(--odpc-reading-paper)!important}
 html[data-odpc-appearance=green] body.home #odpc-navigation .odpc-menu-bar,
 html[data-odpc-appearance=green] body.home #odpc-navigation #odpc-nav-panel{background:var(--odpc-reading-panel)!important;border:1px solid var(--odpc-reading-border)!important;box-shadow:0 3px 14px rgba(30,53,38,.08)!important}
 html[data-odpc-appearance=green] body.home #odpc-navigation .odpc-nav-note,
 html[data-odpc-appearance=green] body.home #odpc-navigation .odpc-menu-list a,
 html[data-odpc-appearance=green] body.home #odpc-navigation .odpc-nav-group summary{color:var(--odpc-reading-ink)!important}
 html[data-odpc-appearance=green] body.home #odpc-navigation .odpc-menu-list a:hover,
 html[data-odpc-appearance=green] body.home #odpc-navigation .odpc-menu-list a:focus-visible,
 html[data-odpc-appearance=green] body.home #odpc-navigation .odpc-nav-group[open] summary,
 html[data-odpc-appearance=green] body.home #odpc-navigation .odpc-nav-group summary:hover{background:#e6ebdf!important;border-color:var(--odpc-reading-border)!important;color:var(--odpc-reading-ink)!important}
 html[data-odpc-appearance=green] body.home #odpc-navigation .odpc-nav-sub{border-color:var(--odpc-reading-green)!important}
 html[data-odpc-appearance=green] body.home #odpc-home{color:var(--odpc-reading-ink)!important;line-height:1.7}
 html[data-odpc-appearance=green] body.home #odpc-home .ob-hero,
 html[data-odpc-appearance=green] body.home #odpc-home .ob-service,
 html[data-odpc-appearance=green] body.home #odpc-home .ob-reference,
 html[data-odpc-appearance=green] body.home #odpc-home .ob-product,
 html[data-odpc-appearance=green] body.home #odpc-home .ob-ki,
 html[data-odpc-appearance=green] body.home #odpc-home .ob-contact{background:var(--odpc-reading-panel)!important;color:var(--odpc-reading-ink)!important;border:1px solid var(--odpc-reading-border)!important;box-shadow:0 3px 14px rgba(30,53,38,.06)!important}
 html[data-odpc-appearance=green] body.home #odpc-home .ob-hero h1,
 html[data-odpc-appearance=green] body.home #odpc-home .ob-hero p,
 html[data-odpc-appearance=green] body.home #odpc-home .ob-hero .ob-proof,
 html[data-odpc-appearance=green] body.home #odpc-home .ob-hero .ob-proof span,
 html[data-odpc-appearance=green] body.home #odpc-home .ob-reference h3,
 html[data-odpc-appearance=green] body.home #odpc-home .ob-reference p,
 html[data-odpc-appearance=green] body.home #odpc-home .ob-product h3,
 html[data-odpc-appearance=green] body.home #odpc-home .ob-product p,
 html[data-odpc-appearance=green] body.home #odpc-home .ob-service h3,
 html[data-odpc-appearance=green] body.home #odpc-home .ob-service p,
 html[data-odpc-appearance=green] body.home #odpc-home .ob-ki h2{color:var(--odpc-reading-ink)!important}
 html[data-odpc-appearance=green] body.home #odpc-home .ob-hero .ob-btn{background:var(--odpc-reading-green)!important;border:1px solid var(--odpc-reading-green)!important;color:#fff!important}
 html[data-odpc-appearance=green] body.home #odpc-home .ob-hero .ob-btn-alt{background:transparent!important;color:var(--odpc-reading-ink)!important}
 html[data-odpc-appearance=green] body.home #odpc-home .ob-hero .ob-proof span{border-color:var(--odpc-reading-border)!important}


 /* ODPC subpages: the same calm header and readable paper surfaces as the reference homepage. */
 html[data-odpc-appearance=green] body:not(.home) #masthead,
 html[data-odpc-appearance=green] body:not(.home) #masthead .ast-above-header-wrap,
 html[data-odpc-appearance=green] body:not(.home) #odpc-navigation{background:#f5efdf!important}
 html[data-odpc-appearance=green] body:not(.home) #masthead .ast-site-title-wrap,
 html[data-odpc-appearance=green] body:not(.home) #odpc-navigation .odpc-menu-bar,
 html[data-odpc-appearance=green] body:not(.home) #odpc-navigation #odpc-nav-panel{background:#fff9ec!important;border:1px solid #78917b!important;box-shadow:0 3px 14px rgba(30,53,38,.08)!important}
 html[data-odpc-appearance=green] body:not(.home) #masthead .site-title,
 html[data-odpc-appearance=green] body:not(.home) #masthead .site-title a,
 html[data-odpc-appearance=green] body:not(.home) #masthead .site-description,
 html[data-odpc-appearance=green] body:not(.home) #odpc-navigation .odpc-nav-note,
 html[data-odpc-appearance=green] body:not(.home) #odpc-navigation .odpc-menu-list a,
 html[data-odpc-appearance=green] body:not(.home) #odpc-navigation .odpc-nav-group summary{color:#171b18!important}
 html[data-odpc-appearance=green] body:not(.home) #odpc-navigation .odpc-menu-list a:hover,
 html[data-odpc-appearance=green] body:not(.home) #odpc-navigation .odpc-menu-list a:focus-visible,
 html[data-odpc-appearance=green] body:not(.home) #odpc-navigation .odpc-nav-group[open] summary,
 html[data-odpc-appearance=green] body:not(.home) #odpc-navigation .odpc-nav-group summary:hover{background:#e6ebdf!important;border-color:#78917b!important;color:#171b18!important}
 html[data-odpc-appearance=green] body:not(.home) #odpc-navigation .odpc-nav-sub{border-color:#28513d!important}
 html[data-odpc-appearance=green] body:not(.home) #content article.ast-article-single{background:#fff9ec!important;color:#171b18!important;border:1px solid #78917b!important;border-radius:16px}


 html[data-odpc-appearance=green] body:not(.home) .odpc-about26 .oa-intro{background:#fff9ec!important;border:1px solid #78917b!important;color:#171b18!important}
 html[data-odpc-appearance=green] body:not(.home) .odpc-about26 .oa-intro h2,
 html[data-odpc-appearance=green] body:not(.home) .odpc-about26 .oa-intro p{color:#171b18!important}
 html[data-odpc-appearance=green] body:not(.home) .odpc-about26 .oa-intro .oa-links a{background:#28513d!important;color:#fff!important;border-color:#28513d!important}

 @media(max-width:520px){#odpc-appearance-switch{padding:7px;font-size:11px}#odpc-navigation .odpc-menu-bar{gap:5px}#odpc-navigation .odpc-nav-note{font-size:9px}}
 </style>
 <?php
}, 999);
add_action('wp_footer', function () {
 if (is_admin()) return;
 ?>
 <script id="odpc-appearance-control">(function(){
 function mount(){var bar=document.querySelector('#odpc-navigation .odpc-menu-bar');if(!bar||document.getElementById('odpc-appearance-switch'))return;
 var b=document.createElement('button');b.id='odpc-appearance-switch';b.type='button';bar.insertBefore(b,bar.querySelector('.odpc-nav-toggle'));
 function sync(){var green=document.documentElement.getAttribute('data-odpc-appearance')==='green';b.textContent=green?'🌿 Klassisch':'◐ Design';b.setAttribute('aria-pressed',String(green));b.setAttribute('aria-label',green?'Tech-Blau aktivieren':'Klassisches Design in Grün und Beige aktivieren');b.title=green?'Zu Tech-Blau wechseln':'Zu Grün und Beige wechseln'}
 b.addEventListener('click',function(){var green=document.documentElement.getAttribute('data-odpc-appearance')!=='green';if(green)document.documentElement.setAttribute('data-odpc-appearance','green');else document.documentElement.removeAttribute('data-odpc-appearance');var v=green?'green':'blue';try{localStorage.setItem('odpc_appearance',v)}catch(e){}document.cookie='odpc_appearance='+v+';path=/;max-age=31536000;SameSite=Lax;Secure';document.cookie='odpc_appearance_shared='+v+';path=/;domain=.odpc.de;max-age=31536000;SameSite=Lax;Secure';sync()});sync()}
 if(document.readyState==='loading')document.addEventListener('DOMContentLoaded',mount);else mount();window.addEventListener('load',mount)
 })();</script>
 <?php
}, 120);

/* Classic contact page: legacy blue panels are page content, not part of the global header. */
add_action('wp_head',function(){
 if(is_admin()||!is_page('contact-me'))return;
 ?>
<style id="odpc-contact-classic-panel-fix">
html[data-odpc-appearance=green] .entry-content :is(section,article,aside,div)[style*="background"],
html[data-odpc-appearance=green] .entry-content :is(section,article,aside,div)[style*="background-color"]{background:#fff9ec!important;background-image:none!important;border-color:#78917b!important;color:#171b18!important;box-shadow:0 3px 14px rgba(30,53,38,.06)!important}
html[data-odpc-appearance=green] .entry-content :is(section,article,aside,div)[style*="background"] :is(h1,h2,h3,h4,p,li,strong,small),
html[data-odpc-appearance=green] .entry-content :is(section,article,aside,div)[style*="background-color"] :is(h1,h2,h3,h4,p,li,strong,small){color:#171b18!important}
</style>
<?php },1001);

/* Harmonize the public header only; preserve navigation and global appearance controls. */
add_action('wp_head', function () {
 if (is_admin()) return;
 ?>
<style id="odpc-header-harmony-v1">
html body{--odpc-header-surface:#161b24;--odpc-header-ink:#f4f3ef}
html[data-odpc-appearance=green] body{--odpc-header-surface:#f5efdf;--odpc-header-ink:#171b18}
html body #masthead,html body #odpc-navigation,
html[data-odpc-appearance=green] body.home #masthead,
html[data-odpc-appearance=green] body.home #odpc-navigation,
html[data-odpc-appearance=green] body:not(.home) #masthead,
html[data-odpc-appearance=green] body:not(.home) #odpc-navigation{background:var(--odpc-header-surface)!important;background-image:none!important;max-width:none!important;width:100%!important;margin:0!important;box-shadow:none!important;border:0!important;box-sizing:border-box}
html body #masthead :is(.ast-above-header-wrap,.ast-above-header-bar,.site-above-header-wrap,.ast-builder-grid-row,.site-branding,.ast-site-title-wrap),
html[data-odpc-appearance=green] body:not(.home) #masthead .ast-site-title-wrap{background:var(--odpc-header-surface)!important;background-image:none!important;border:0!important;box-shadow:none!important}
html body #odpc-navigation .odpc-menu-bar,
html[data-odpc-appearance=green] body.home #odpc-navigation .odpc-menu-bar,
html[data-odpc-appearance=green] body:not(.home) #odpc-navigation .odpc-menu-bar{background:var(--odpc-header-surface)!important;background-image:none!important;border:0!important;box-shadow:none!important;border-radius:0!important;box-sizing:border-box}
html body #masthead :is(.site-title,.site-title a,.site-description){color:var(--odpc-header-ink)!important}
html body.home #content>.ast-container{padding-top:0!important}
html body.home #primary,html body.home .ast-article-single,html body.home .entry-content{margin-top:0!important;padding-top:0!important}
html body.home #odpc-home{margin-top:0!important;padding-top:clamp(12px,2vw,24px)!important}
html body.home #odpc-home .ob-hero{margin-top:0!important}
@media(max-width:768px){
 html body #masthead{padding:12px 12px 0!important}
 html body #odpc-navigation{padding:0 12px 8px!important}
 html body #odpc-navigation .odpc-menu-bar{min-height:48px;padding:5px 0!important}
 html body #masthead .ast-site-title-wrap{padding:10px 12px!important}
 html body.home #odpc-home{padding-top:12px!important}
}
</style>
<?php
}, 10000);

/* Homepage: harmonize the actual branded title block, including legacy injected markup. */
add_action('wp_footer', function () {
 if (is_admin() || !is_front_page()) return;
 ?>
<style id="odpc-title-harmony-v2">
body.home .odpc-title-harmony-target{background:var(--odpc-header-surface,#161b24)!important;background-image:none!important;border-color:transparent!important;border-width:0!important;outline:0!important;box-shadow:none!important;border-radius:0!important;color:var(--odpc-header-ink,#f4f3ef)!important}
body.home .odpc-title-harmony-target::before,body.home .odpc-title-harmony-target::after{border:0!important;box-shadow:none!important;outline:0!important}
</style>
<script id="odpc-title-harmony-detect">
(function(){
 function apply(){
   var nav=document.getElementById('odpc-navigation'), bar=nav&&nav.querySelector('.odpc-menu-bar');
   if(!bar)return;
   var norm=function(s){return (s||'').replace(/\s+/g,' ').trim()};
   var candidates=Array.from(document.querySelectorAll('body *')).filter(function(el){
     if(!/^(DIV|SECTION|HEADER|P|H1|H2|H3|SPAN|STRONG|B|A)$/.test(el.tagName)||el.closest('#odpc-home,main,article,#wpadminbar,#odpc-nav-panel'))return false;
     var t=norm(el.textContent),r=el.getBoundingClientRect();
     return r.width>0&&r.height>0&&t.length<200&&/Oliver Dering\s*IT.Consulting/i.test(t)&&/IT.Betreuung.*Webdesign.*KI.Integration.*Unternehmen/i.test(t)&&r.bottom<=bar.getBoundingClientRect().bottom+4;
   });
   if(!candidates.length)return;
   var box=candidates.sort(function(a,b){return a.getBoundingClientRect().height-b.getBoundingClientRect().height})[0];
   var current=box;
   while(current&&current!==nav&&current!==document.body){
     var r=current.getBoundingClientRect(), br=bar.getBoundingClientRect(), t=norm(current.textContent);
     if(r.bottom>br.top+8||current.querySelector('img,button,nav')||t.length>220)break;
     current.classList.add('odpc-title-harmony-target');
     current=current.parentElement;
   }
 }
 if(document.readyState==='loading')document.addEventListener('DOMContentLoaded',apply);else apply();
 window.addEventListener('load',apply);setTimeout(apply,500);setTimeout(apply,1500);
})();
</script>
<?php
}, 10000);
