<?php
/**
 * Plugin Name: ODPC Grinch Takeover
 * Description: Reversible seasonal artwork for public ODPC HTML pages.
 * Version: 2.0.0
 */
defined('ABSPATH') || exit;

function odpc_grinch_public_html() {
    return !(is_singular() && (get_post_status() !== 'publish' || post_password_required()))
        && !is_admin() && !wp_doing_ajax() && !is_feed() && !is_embed()
        && !is_trackback() && !is_preview() && !is_customize_preview()
        && !(defined('REST_REQUEST') && REST_REQUEST) && !wp_is_json_request()
        && in_array($_SERVER['REQUEST_METHOD'] ?? '', ['GET', 'HEAD'], true);
}

function odpc_grinch_render() {
    if (!odpc_grinch_public_html()) {
        return;
    }
    ?>
<style id="odpc-grinch-home-style">
#og-stage[hidden],#og-stage[hidden] *{display:none!important}
#odpc-grinch-toggle{display:inline-flex;align-items:center;justify-content:center;gap:.4em;min-height:44px;flex:none;white-space:nowrap;border:1px solid #526349;border-radius:8px;background:#17241d;color:#f8faeb;padding:5px 10px;font:700 13px/1.1 system-ui,sans-serif;cursor:pointer}
#odpc-grinch-toggle:focus-visible{outline:3px solid #e89713;outline-offset:2px}
#odpc-grinch-toggle[aria-pressed=true]{background:#cff45a;color:#17241d;border-color:#8aa536}
#odpc-navigation .odpc-menu-bar:has(#odpc-grinch-toggle){flex-wrap:wrap}
.og-control-row{display:flex;justify-content:flex-end;padding:4px 12px}
#og-stage{position:relative;isolation:isolate;overflow:hidden;display:grid;align-items:center;grid-template-columns:minmax(0,1fr) minmax(0,1fr);width:100%;max-width:100%;box-sizing:border-box;min-height:clamp(240px,26vw,390px);padding:clamp(20px,3vw,48px) max(5%,calc((100% - 1170px)/2));border-bottom:5px solid #a6ee37;background-color:#11251b;background-image:radial-gradient(ellipse at 20% 115%,#314c22 0,transparent 60%),repeating-linear-gradient(120deg,#ffffff08 0 1px,transparent 1px 7px);color:#fcf9e6;text-align:left;font-family:system-ui,sans-serif}
#og-stage::before{content:"";position:absolute;z-index:-1;inset:-16% -9% -19% 43%;transform:rotate(-8deg);clip-path:polygon(3% 0,100% 0,100% 100%,0 100%,11% 89%,3% 88%,13% 77%,7% 79%,16% 61%,8% 66%,16% 49%,4% 57%,14% 39%,7% 40%,16% 25%,5% 28%,12% 13%);background:radial-gradient(ellipse at 35% 55%,#e4fc71,#a4e22c 63%,#6db222)}
#og-stage::after{content:"";position:absolute;pointer-events:none;z-index:-1;right:-5%;bottom:9%;width:59%;height:7%;transform:rotate(-15deg);background:repeating-linear-gradient(90deg,#a51931 0 8px,#c6263e 8px 12px);border-block:2px dashed #f37d75}
#og-copy{position:relative;z-index:1}
#og-copy small{display:block;color:#c4f64e;font:800 clamp(10px,1vw,14px)/1.4 system-ui,sans-serif;letter-spacing:.15em;text-transform:uppercase}
#og-copy strong{display:block;margin:.16em 0 .19em;color:#fffbea;font:900 clamp(42px,5.3vw,85px)/.98 system-ui,sans-serif;letter-spacing:-.065em}
#og-copy em{display:block;color:#bef046;font:inherit;transform:rotate(-2deg);transform-origin:left}
#og-copy p{margin:0;color:#f8f5df;font:550 clamp(13px,1.15vw,18px)/1.4 system-ui,sans-serif}
#og-beast{position:absolute;right:max(3%,calc((100% - 1170px)/2));bottom:-1px;width:min(50%,590px);height:101%;overflow:visible;pointer-events:none}
@media(min-width:761px){html.odpc-grinch-on #masthead .site-branding{align-items:center!important}html.odpc-grinch-on #masthead img.custom-logo{max-height:65px;object-fit:contain}}
html.odpc-grinch-on body,html.odpc-grinch-on #page{background-color:#eff4dc!important;background-image:radial-gradient(ellipse 95px 28px at 1% 12%,#a6db48a8 98%,transparent),radial-gradient(ellipse 19px 10px at 5% 13%,#91bc40 97%,transparent),radial-gradient(ellipse 85px 24px at 98% 85%,#95bf4280 97%,transparent),repeating-linear-gradient(122deg,transparent 0 7px,#6387320f 7px 8px)!important;background-size:100% 580px!important}
html.odpc-grinch-on :is(#masthead,#odpc-navigation,.site-footer){background:#193626!important}
html.odpc-grinch-on #odpc-navigation .odpc-menu-bar{background:#203a26!important;border-color:#74924e!important}
html.odpc-grinch-on :is(.site-main,main) :is(h1,h2,.entry-title){text-decoration:underline;text-decoration-color:#8fc331;text-decoration-thickness:.085em;text-underline-offset:.15em}
html.odpc-grinch-on :is(.ob-service,.ob-product,.ob-reference,.kg-card,.kg-station,.wp-block-post,.ast-article-post,.wp-block-group.is-style-card){border-inline-start:4px solid #80af36!important;box-shadow:0 3px 0 #344d2255!important}
html.odpc-grinch-on :is(.ob-btn,.kg-btn,.wp-block-button__link,.om-button,.search-submit){background:#315424!important;color:#fffce7!important;border:1px solid #9bb959!important;box-shadow:inset 0 -3px #be3542!important}
html.odpc-grinch-on :is(.ob-section,.kg-hero,.entry-content){border-block-start:3px solid #89b43e}
@media(max-width:760px){#og-stage{min-height:225px;padding-inline:5%}#og-copy strong{font-size:clamp(33px,6.7vw,52px)}#og-beast{width:49%;right:0}html.odpc-grinch-on #masthead img.custom-logo{max-height:66px;object-fit:contain}#odpc-navigation .odpc-menu-bar:has(#odpc-grinch-toggle){justify-content:flex-end;gap:5px}#odpc-navigation .odpc-menu-bar:has(#odpc-grinch-toggle) .odpc-nav-note{flex:1 1 65px}}
@media(max-width:480px){#og-stage{min-height:218px;grid-template-columns:54% 46%;padding:21px 4%}#og-stage::before{left:58%}#og-copy strong{font-size:clamp(23px,6.8vw,32px)}#og-copy p{width:100%;max-width:23ch}#og-beast{width:53%;height:86%;right:-3%}#og-copy small{letter-spacing:.06em}#odpc-grinch-toggle{font-size:12px;padding-inline:7px}}
@media(prefers-reduced-motion:no-preference){html.odpc-grinch-on #og-beast{animation:og-peek .65s cubic-bezier(.2,.8,.2,1) both;transform-origin:65% 100%}html.odpc-grinch-on #og-bow{transform-origin:70% 80%;animation:og-bow 1.2s ease-in-out 2 alternate}@keyframes og-peek{from{transform:translateY(12%) rotate(3deg)}to{transform:none}}@keyframes og-bow{to{transform:rotate(-4deg)}}}
</style>
<template id="og-template">
<div id="og-stage" hidden>
  <div id="og-copy"><small>odpc.de / Grinch-Modus</small><strong>Weihnachten?<em>Nicht mit mir!</em></strong><p>Weihnachten geklaut. Performance gerettet.</p></div>
  <!-- Original vector illustration for ODPC: a horned winter gremlin with a gift-ribbon scarf. -->
  <svg id="og-beast" viewBox="0 0 500 330" preserveAspectRatio="xMidYMax meet" xmlns="http://www.w3.org/2000/svg" aria-hidden="true" focusable="false">
   <defs>
    <linearGradient id="og-fur" x2=".7" y2="1" gradientUnits="objectBoundingBox"><stop stop-color="#e4f77b"/><stop offset=".45" stop-color="#a9db38"/><stop offset="1" stop-color="#69a62d"/></linearGradient>
    <pattern id="og-hatch" width="8" height="8" patternUnits="userSpaceOnUse" patternTransform="rotate(30)"><path d="M0 0v8" stroke="#354f25" stroke-opacity=".19" stroke-width="2"/></pattern>
    <path id="og-face" d="M125 143Q88 133 44 93q1 45 31 62l-16-3 25 23-10-1q12 15 50 16l-16 21 17-6-10 23 19-9q5 35 44 55l-7 4 36 8q33 20 66 12l-5 7q40-4 61-26l-1 8 23-21-2 9q27-23 33-57l13 8-6-23 14 6-13-25q46-4 68-34l-13 4q26-24 30-64-25 24-73 34-6-38-43-53l7-8-28 1 8-12-33 5 7-12-28 8q-22-18-42-18l11 11-35-3 9 9-27-1 5 8q-36 8-54 45z"/>
   </defs>
   <g fill="#32502c" opacity=".8"><circle cx="73" cy="70" r="5"/><circle cx="53" cy="59" r="3"/><path d="m427 43 4 12 12 4-12 4-4 12-4-12-12-4 12-4zM68 215l3 9 9 3-9 3-3 9-3-9-9-3 9-3z"/></g>
   <g stroke="#192b1e" stroke-width="5" stroke-linejoin="round">
    <path fill="#56782c" d="M105 345q7-54 79-81l45-18 74-2q67 13 103 101z"/>
    <path fill="#f5d288" d="M162 111q-36-34-12-90 0 39 43 63zm138-31q28-28 26-69 37 39 6 88z"/>
    <path fill="none" stroke="#91683a" stroke-width="3" d="m151 52 10 4m-10 9 16 6m155-31 10 4m-14 9 15 6"/>
    <use href="#og-face" fill="url(#og-fur)"/><use href="#og-face" fill="url(#og-hatch)" stroke="none"/>
    <path fill="#659533" stroke-width="2" d="M69 119q20 19 55 29l-6 24q-31-9-49-53zm320 26q33-8 57-22-16 28-48 42z"/>
    <path fill="#ffde76" d="M151 145q32-26 78 20-4 30-37 29-30-7-41-49zm113 23q31-39 76-34-2 39-43 50-22 7-33-16z"/>
    <g fill="#182b1e" stroke="none"><ellipse cx="208" cy="166" rx="7" ry="14"/><ellipse cx="288" cy="162" rx="7" ry="14"/></g>
    <path fill="#385127" d="m137 129 18-1-8-11q34 4 63 28l21 17q-30-7-54-16l-30-8 8-2zm118 28q28-37 79-53l-7 12 21-2-11 10 14-1q-40 7-69 25z"/>
    <path fill="#395335" d="M224 185q14-9 33-6 6 9-12 21-15-5-21-15z"/>
    <path fill="#243828" d="M155 200q69 58 165 8l24-17q-22 59-83 66-58 8-106-57z"/>
    <path fill="#fff0bf" stroke-width="2.5" d="m172 212 21 10-5 12zm134 5 15-7-9 18z"/>
    <g fill="none" stroke="#557a31" stroke-width="3" stroke-linecap="round"><path d="m144 176 16 8m-24-1 14 8m194-28-14 10m21-4-13 11m-151 62 10 9m115-9-10 8m-75 12q20 7 37 2"/></g>
    <path fill="#bd2837" d="M157 263q82 57 179-9l8 24q-102 64-190 6z"/>
    <g id="og-bow"><path fill="#cd3146" d="M320 282q-38-34-54-18-12 20 4 39 21 4 49-13 16 26 43 31 21-17 16-38-17-16-51 0z"/><path fill="#9a1b34" d="m315 285-22 42 15-5 8 11 13-43 12 40 8-10 14 1-32-37z"/><path fill="#ed5e59" d="m316 275 16 4-2 19-17-3z"/></g>
   </g>
  </svg>
</div>
</template>
<script id="odpc-grinch-home-script" data-version="2.0.0">
(function () {
    'use strict';
    function mount() {
        if (document.getElementById('odpc-grinch-toggle')) return;
        var template = document.getElementById('og-template');
        var stage = template.content.firstElementChild.cloneNode(true);
        var header = document.querySelector('#masthead, body > header, header');
        var anchor = header || document.querySelector('main') || document.body.firstElementChild;
        anchor.before(stage);
        var button = document.createElement('button');
        button.type = 'button';
        button.id = 'odpc-grinch-toggle';
        button.setAttribute('aria-label', 'Grinch-Modus');
        button.setAttribute('aria-controls', 'og-stage');
        var bar = document.querySelector('#odpc-navigation .odpc-menu-bar');
        if (bar) {
            bar.insertBefore(button, bar.querySelector('.odpc-nav-toggle'));
        } else {
            var row = document.createElement('div');
            row.className = 'og-control-row';
            stage.after(row);
            row.append(button);
        }
        function apply(on) {
            stage.hidden = !on;
            document.documentElement.classList.toggle('odpc-grinch-on', on);
            button.setAttribute('aria-pressed', String(on));
            button.textContent = on ? 'Grinch AN' : 'Grinch AUS';
        }
        function restore() {
            var on = true;
            try { on = localStorage.getItem('odpc-grinch-mode') !== '0'; } catch (error) {}
            apply(on);
        }
        restore();
        button.addEventListener('click', function () {
            var on = button.getAttribute('aria-pressed') !== 'true';
            apply(on);
            try { localStorage.setItem('odpc-grinch-mode', on ? '1' : '0'); } catch (error) {}
        });
        window.addEventListener('storage', function (event) {
            if (event.key === 'odpc-grinch-mode' || event.key === null) restore();
        });
        window.addEventListener('pageshow', function (event) { if (event.persisted) restore(); });
    }
    if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', mount);
    else mount();
})();
</script>
    <?php
}
add_action('wp_footer', 'odpc_grinch_render', 100);

// The remote support landing serves a standalone HTML document and exits before wp_footer.
add_action('template_redirect', static function () {
    $path = wp_parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH);
    if (trim((string) $path, '/') !== 'remote-fernwartung' || !odpc_grinch_public_html()) {
        return;
    }
    ob_start();
    odpc_grinch_render();
    $module = ob_get_clean();
    ob_start(static function ($html) use ($module) {
        $end = strripos($html, '</body>');
        if ($end === false || http_response_code() !== 200 || strpos($html, 'id="odpc-grinch-home-script"') !== false) {
            return $html;
        }
        return substr_replace($html, $module, $end, 0);
    });
}, -1);
