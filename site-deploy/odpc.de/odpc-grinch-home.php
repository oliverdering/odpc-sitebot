<?php
/**
 * Plugin Name: ODPC Grinch Takeover
 * Description: Reversible, site-wide seasonal visual layer for ODPC.
 * Version: 1.0.0
 */
if (!defined('ABSPATH')) exit;
add_action('wp_footer', function () {
    if (is_admin()) return;
    ?>
    <style id="odpc-grinch-home-style">
    body.odpc-grinch-on{--grinch-lime:#b9f244;--grinch-green:#438a20;--grinch-dark:#102a1a;--grinch-red:#d32640;--grinch-cream:#fff9e8}
    body.odpc-grinch-on{background:repeating-linear-gradient(135deg,#142719 0 26px,#193b23 26px 52px)!important}
    body.odpc-grinch-on #page,body.odpc-grinch-on .site,body.odpc-grinch-on main,body.odpc-grinch-on .site-content,body.odpc-grinch-on #content{background-image:radial-gradient(ellipse at 10% 14%,rgba(185,242,68,.19),transparent 37%),radial-gradient(ellipse at 92% 68%,rgba(211,38,64,.12),transparent 38%)!important}
    body.odpc-grinch-on header,body.odpc-grinch-on .site-header,body.odpc-grinch-on footer,body.odpc-grinch-on .site-footer{border-color:var(--grinch-lime)!important;box-shadow:inset 0 -5px 0 var(--grinch-lime),0 6px 0 var(--grinch-red)}
    body.odpc-grinch-on main :is(section,article,.wp-block-group,.elementor-section,.card,.entry-content),body.odpc-grinch-on .site-content :is(section,article){border-image:none;outline:2px dashed rgba(123,192,40,.38);outline-offset:-5px}
    body.odpc-grinch-on :is(h1,h2,h3){text-shadow:2px 3px 0 rgba(87,151,29,.28)}
    body.odpc-grinch-on :is(a.button,button:not(#odpc-grinch-toggle),.wp-block-button__link,.elementor-button){box-shadow:3px 4px 0 #438a20!important;border-radius:13px!important}
    body.odpc-grinch-on :is(img,video,iframe){max-width:100%}
    #odpc-grinch-toggle{position:fixed;right:12px;top:76px;bottom:auto;z-index:99990;border:2px solid #b9f244;border-radius:24px;background:#142a1b;color:white;padding:9px 13px;cursor:pointer;font:700 13px system-ui,sans-serif;box-shadow:0 4px 18px #0007;max-width:calc(100vw - 24px)}
    #odpc-grinch-toggle:focus-visible{outline:3px solid #fff;outline-offset:3px}
    #odpc-grinch-banner{display:none;position:relative;isolation:isolate;overflow:hidden;background:linear-gradient(125deg,#11291a,#2d6824 48%,#18351d);color:white;padding:clamp(28px,5vw,70px) clamp(18px,5vw,65px);text-align:left;border-block:8px solid #d32640;font-family:system-ui,sans-serif}
    body.odpc-grinch-on #odpc-grinch-banner{display:block}
    #odpc-grinch-banner:before{content:"";position:absolute;inset:0;z-index:-1;background:radial-gradient(circle at 15% 15%,#a9e63b 0 4px,transparent 6px),radial-gradient(circle at 80% 72%,#d32640 0 9px,transparent 12px),repeating-linear-gradient(160deg,transparent 0 38px,rgba(185,242,68,.09) 39px 43px,transparent 45px 88px);background-size:150px 120px,240px 180px,auto;transform:rotate(-2deg) scale(1.1)}
    #odpc-grinch-banner .odpc-grinch-kicker{display:inline-block;transform:rotate(-3deg);background:#d32640;padding:7px 15px;font-weight:900;letter-spacing:.1em}
    #odpc-grinch-banner h2{color:#fff!important;font-size:clamp(30px,6vw,76px)!important;line-height:1.05!important;margin:18px 0!important;max-width:900px;text-transform:uppercase;text-shadow:4px 5px 0 #122b17!important}
    #odpc-grinch-banner h2 span{color:#b9f244}
    #odpc-grinch-banner p{font-size:clamp(16px,2.2vw,23px);font-weight:700;max-width:700px;margin:0}
    #odpc-grinch-banner .odpc-grinch-sticker{position:absolute;right:3%;top:10%;font-size:clamp(70px,13vw,180px);transform:rotate(14deg);filter:drop-shadow(8px 10px 0 #0d2315);opacity:.88;pointer-events:none}
    #odpc-grinch-splatter{display:none;position:fixed;inset:0;z-index:20;pointer-events:none;background:radial-gradient(circle at 1% 22%,rgba(173,238,51,.55) 0 14px,transparent 17px),radial-gradient(circle at 98% 48%,rgba(211,38,64,.55) 0 24px,transparent 27px),radial-gradient(circle at 2% 85%,rgba(115,195,30,.55) 0 33px,transparent 37px),radial-gradient(circle at 96% 90%,rgba(185,242,68,.35) 0 17px,transparent 21px)}
    body.odpc-grinch-on #odpc-grinch-splatter{display:block}
    body.odpc-grinch-on .site-header,body.odpc-grinch-on #masthead{background-image:repeating-linear-gradient(110deg,rgba(185,242,68,.13) 0 12px,transparent 12px 42px)!important}
    @media(max-width:700px){#odpc-grinch-toggle{top:175px;right:10px;padding:7px 10px;font-size:12px}#odpc-grinch-banner{padding:30px 18px 70px}#odpc-grinch-banner .odpc-grinch-sticker{right:12px;top:auto;bottom:0;font-size:65px;opacity:.55}}
    @media(prefers-reduced-motion:no-preference){body.odpc-grinch-on #odpc-grinch-banner{animation:odpcGrinchReveal .5s ease-out}@keyframes odpcGrinchReveal{from{opacity:0;transform:translateY(-12px)}to{opacity:1;transform:none}}}
    </style>
    <script id="odpc-grinch-home-script">
    (function(){'use strict';
      function init(){
        if(document.getElementById('odpc-grinch-toggle'))return;
        var banner=document.createElement('section');banner.id='odpc-grinch-banner';banner.setAttribute('aria-label','ODPC Grinch Takeover');
        banner.innerHTML='<div class="odpc-grinch-kicker">ACHTUNG: WEIHNACHTEN GEKAPERT!</div><h2>DER GRINCH HAT DIE SEITE <span>ÜBERTAPEZIERT!</span></h2><p>Er klaut die Geschenke. ODPC rettet deine IT. 25+ Jahre Erfahrung schlagen jedes Weihnachtschaos.</p><div class="odpc-grinch-sticker" aria-hidden="true">🎁💚</div>';
        var main=document.querySelector('main, #content, .site-content');
        if(main&&main.parentNode)main.parentNode.insertBefore(banner,main);else document.body.insertBefore(banner,document.body.firstChild);
        var splatter=document.createElement('div');splatter.id='odpc-grinch-splatter';splatter.setAttribute('aria-hidden','true');document.body.appendChild(splatter);
        var btn=document.createElement('button');btn.id='odpc-grinch-toggle';btn.type='button';btn.setAttribute('aria-label','Grinch-Design umschalten');
        function apply(on){document.body.classList.toggle('odpc-grinch-on',on);btn.setAttribute('aria-pressed',String(on));btn.textContent=on?'💚 Grinch: AN':'💚 Grinch: AUS';}
        var on=true;try{var saved=localStorage.getItem('odpc-grinch-mode');if(saved!==null)on=saved==='1'}catch(e){}
        apply(on);btn.addEventListener('click',function(){on=!document.body.classList.contains('odpc-grinch-on');apply(on);try{localStorage.setItem('odpc-grinch-mode',on?'1':'0')}catch(e){}});
        document.body.appendChild(btn);
      }
      if(document.readyState==='loading')document.addEventListener('DOMContentLoaded',init);else init();
    })();
    </script>
    <?php
}, 100);
