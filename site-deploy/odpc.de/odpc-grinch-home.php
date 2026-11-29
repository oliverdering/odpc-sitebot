<?php
/**
 * Plugin Name: ODPC Homepage Grinch Mode
 * Description: Seasonal opt-in homepage-only appearance; no other pages are modified.
 * Version: 0.1.0
 */
if (!defined('ABSPATH')) exit;
add_action('wp_footer', function () {
    if (is_admin() || !is_front_page()) return;
    ?>
    <style id="odpc-grinch-home-style">
    body.odpc-grinch-on{--odpc-grinch-green:#b9ef43;--odpc-grinch-red:#c6283e}
    body.odpc-grinch-on #page,body.odpc-grinch-on .site{background-image:radial-gradient(circle at 85% 5%,rgba(112,177,39,.16),transparent 40%)}
    body.odpc-grinch-on .site-header,body.odpc-grinch-on header.site-header{box-shadow:inset 0 -5px 0 var(--odpc-grinch-green)}
    #odpc-grinch-toggle{position:fixed;right:16px;bottom:82px;z-index:99990;border:2px solid #b9ef43;border-radius:32px;background:#142a1b;color:#fff;padding:11px 15px;cursor:pointer;font:700 14px system-ui,sans-serif;box-shadow:0 4px 18px #0005}
    #odpc-grinch-banner{display:none;background:linear-gradient(120deg,#152d1a,#397222);color:white;padding:18px 20px;text-align:center;font:700 clamp(18px,3vw,30px)/1.35 system-ui,sans-serif;border-bottom:5px solid #c6283e}
    body.odpc-grinch-on #odpc-grinch-banner{display:block}
    #odpc-grinch-banner span{color:#b9ef43}
    @media(prefers-reduced-motion:no-preference){body.odpc-grinch-on #odpc-grinch-banner{animation:odpcGrinchReveal .45s ease-out}@keyframes odpcGrinchReveal{from{opacity:0;transform:translateY(-8px)}to{opacity:1;transform:none}}}
    </style>
    <script id="odpc-grinch-home-script">
    (function(){'use strict';
      function init(){
        if(document.getElementById('odpc-grinch-toggle'))return;
        var banner=document.createElement('div');banner.id='odpc-grinch-banner';
        banner.innerHTML='🎄 Der Grinch klaut Weihnachten. <span>ODPC rettet deine IT!</span>';
        var main=document.querySelector('main, #content, .site-content');
        if(main&&main.parentNode)main.parentNode.insertBefore(banner,main);
        else document.body.insertBefore(banner,document.body.firstChild);
        var btn=document.createElement('button');btn.id='odpc-grinch-toggle';btn.type='button';
        function apply(on){document.body.classList.toggle('odpc-grinch-on',on);btn.setAttribute('aria-pressed',String(on));btn.textContent=on?'🎄 Grinch-Modus: AN':'🎄 Grinch-Modus: AUS';}
        var on=false;try{on=localStorage.getItem('odpc-grinch-mode')==='1'}catch(e){}
        apply(on);btn.addEventListener('click',function(){on=!document.body.classList.contains('odpc-grinch-on');apply(on);try{localStorage.setItem('odpc-grinch-mode',on?'1':'0')}catch(e){}});
        document.body.appendChild(btn);
      }
      if(document.readyState==='loading')document.addEventListener('DOMContentLoaded',init);else init();
    })();
    </script>
    <?php
}, 100);
