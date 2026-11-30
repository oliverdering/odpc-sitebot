<?php
/**
 * Plugin Name: ODPC Grinch Takeover
 * Description: Reversible seasonal artwork for public ODPC HTML pages.
 * Version: 2.1.0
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
#og-stage[hidden]{display:none!important}
#odpc-grinch-toggle{display:inline-flex;min-height:44px;align-items:center;justify-content:center;gap:.45em;padding:5px 12px;background:#16251d;color:#fff9eb;border:1px solid #76846b;border-radius:8px;font:750 13px/1.1 system-ui,sans-serif;white-space:nowrap;cursor:pointer}
#odpc-grinch-toggle::before{content:"";width:.56em;height:.56em;border:1px solid currentColor;border-radius:100%}
#odpc-grinch-toggle[aria-pressed=true]{background:#d0ef70;color:#1b3022;border-color:#9bb844}
#odpc-grinch-toggle[aria-pressed=true]::before{background:currentColor}
#odpc-grinch-toggle:focus-visible,#og-brand:focus-visible{outline:3px solid #ffbd54;outline-offset:3px}
#odpc-navigation .odpc-menu-bar:has(#odpc-grinch-toggle){flex-wrap:wrap}
.og-control-row{display:flex;justify-content:flex-end;padding:4px 12px}
#og-stage{box-sizing:border-box;position:relative;isolation:isolate;overflow:hidden;width:100%;color:#fff7db;background:#112d22;background-image:radial-gradient(ellipse at 12% 90%,#274d31,transparent 55%),repeating-linear-gradient(112deg,#ffffff06 0 1px,transparent 1px 5px);border-block:1px solid #334632;text-align:left}
#og-stage::before{content:"";position:absolute;z-index:-1;right:-8%;top:-65%;width:54%;height:205%;transform:rotate(17deg);background:radial-gradient(#618534 1px,transparent 1.6px) 0 0/9px 9px,#a9ce50;clip-path:polygon(8% 0,100% 0,100% 100%,2% 100%,7% 88%,3% 90%,7% 77%,1% 78%,6% 64%,2% 65%,8% 50%,0 52%,5% 41%,2% 40%,8% 27%,1% 29%,8% 14%,3% 15%)}
#og-inner{position:relative;display:grid;align-items:center;grid-template-columns:minmax(0,1.1fr) minmax(0,1fr);gap:5%;max-width:1180px;margin:auto;padding:clamp(18px,2.8vw,42px) clamp(18px,4vw,58px) clamp(28px,3vw,48px);box-sizing:content-box}
#og-brand{display:inline-block;font:800 15px/1.2 system-ui,sans-serif;letter-spacing:-.04em;color:#fff5d9!important;text-decoration:none!important}
#og-copy strong{display:block;margin:.22em 0 .16em;color:#fff5d9;font:800 clamp(50px,6.4vw,98px)/.87 Georgia,serif;letter-spacing:-.072em;text-align:left}
#og-copy strong em{display:block;margin-left:.03em;color:#c6ec64;font:italic 800 1.06em/.99 Georgia,serif;letter-spacing:-.085em}
#og-copy p{margin:0;max-width:33ch;color:#f2efdb;font:550 clamp(14px,1.4vw,20px)/1.35 system-ui,sans-serif}
#og-print{position:relative;justify-self:center;display:grid;place-items:center;grid-template: minmax(0,1fr) / minmax(0,1fr);width:min(100%,370px);height:clamp(220px,25vw,338px);transform:rotate(4deg);isolation:isolate;background:radial-gradient(#b9ae811f .9px,transparent 1.2px) 0 0/4px 4px,#faf0ca;box-shadow:7px 9px 0 #11241c,0 0 0 2px #172b20;border:6px solid #fff5d9}
#og-print::before{content:"";position:absolute;inset:3px;pointer-events:none;border:1px solid #b4aa7c}
#og-beast{grid-area:1/1;display:block;position:relative;width:91%;height:91%;min-height:0;object-fit:contain;mix-blend-mode:multiply;transform:rotate(-5deg)}
#og-ribbon{position:absolute;z-index:1;right:-14px;top:6%;height:13%;width:26%;transform:rotate(17deg);pointer-events:none}
#og-ribbon::before,#og-ribbon::after{content:"";position:absolute;top:0;width:51%;height:65%;border:6px solid #c92b3c;border-bottom-color:#93192f;background:#7b152d;box-shadow:inset 0 2px #f0796f,2px 2px #50202b}
#og-ribbon::before{left:0;transform:skewY(14deg);border-radius:75% 65% 24% 42%}
#og-ribbon::after{right:0;transform:skewY(-14deg);border-radius:65% 75% 42% 24%}
#og-ribbon i{position:absolute;inset:46% 23% -55%;background:linear-gradient(90deg,#aa2037,#ec4450 35%,#8e1830 55%,#d32c47 74%);clip-path:polygon(31% 0,70% 0,100% 95%,76% 78%,65% 100%,48% 31%,20% 98%,13% 73%,0 80%)}
#og-stage::after{content:"";position:absolute;inset:auto 0 0;height:8px;background:repeating-linear-gradient(135deg,#b32536 0 13px,#fff0c9 13px 19px,#223c2d 19px 27px,#fff0c9 27px 33px)}
html.odpc-grinch-on body,html.odpc-grinch-on #page{background-color:#eaf0cf!important;background-image:radial-gradient(ellipse 75px 18px at 0% 9%,#a6c7559c 98%,transparent),radial-gradient(ellipse 10px 6px at 4% 10%,#83a746a8 97%,transparent),radial-gradient(ellipse 66px 19px at 100% 81%,#adcb6990 97%,transparent),repeating-linear-gradient(126deg,transparent 0 6px,#506b390d 6px 7px)!important;background-size:100% 470px!important}
html.odpc-grinch-on #masthead .site-logo-img{display:none!important}
html.odpc-grinch-on body.home #masthead .ast-above-header-wrap{display:none!important}
html.odpc-grinch-on body.home #masthead{padding-block:0!important}
html.odpc-grinch-on :is(#masthead,#odpc-navigation,.site-footer){background:#163628!important}
html.odpc-grinch-on #odpc-navigation{box-sizing:border-box;width:100%;max-width:none!important;padding-block:6px!important}
html.odpc-grinch-on body.home #odpc-navigation::before{display:none!important}
html.odpc-grinch-on #odpc-navigation .odpc-menu-bar{background:#203d2d!important;border-color:#86a255!important}
html.odpc-grinch-on :is(main,.entry-content) :is(h1,h2,.entry-title){text-decoration:underline;text-decoration-color:#9dbd43;text-decoration-thickness:.074em;text-underline-offset:.15em}
html.odpc-grinch-on :is(.ob-service,.ob-product,.ob-reference,.kg-card,.kg-station,.wp-block-post,.ast-article-post){border-inline-start:4px solid #7da834!important;box-shadow:0 3px 0 #395a2f48!important}
html.odpc-grinch-on :is(.ob-btn,.kg-btn,.wp-block-button__link,.om-button,.search-submit){background:#31572c!important;color:#fffce6!important;border-color:#8fad4e!important;box-shadow:inset 0 -3px #b32d42!important}
html.odpc-grinch-on :is(.ob-section,.kg-hero,.entry-content){border-block-start:3px solid #9cbd4a}
@media(max-width:760px){#og-inner{grid-template-columns:minmax(0,1.3fr) minmax(0,1fr);gap:3%;padding-inline:5%}#og-copy strong{font-size:clamp(37px,7.3vw,56px)}#og-print{height:clamp(125px,30vw,222px);border-width:4px}#og-brand{font-size:13px}#og-copy p{font-size:13px}#og-ribbon{right:-8px}#og-ribbon::before,#og-ribbon::after{border-width:3px}#odpc-navigation .odpc-menu-bar:has(#odpc-grinch-toggle){justify-content:flex-end;gap:5px}#odpc-navigation .odpc-menu-bar:has(#odpc-grinch-toggle) .odpc-nav-note{flex:1 1 65px}}
@media(max-width:480px){#og-inner{padding:25px 5% 30px;grid-template-columns:1.13fr 1fr;gap:5%}#og-stage::before{right:-21%;width:65%}#og-copy strong{font-size:clamp(28px,8.5vw,41px);margin-block:.35em .22em}#og-copy p{max-width:19ch;line-height:1.35}#og-print{height:clamp(138px,40vw,182px)}#odpc-grinch-toggle{padding-inline:7px;font-size:12px}}
@media(prefers-reduced-motion:no-preference){html.odpc-grinch-on #og-print{animation:og-pin .6s ease-out both;transform-origin:65% 0}@keyframes og-pin{from{transform:translateY(-6px) rotate(1deg)}70%{transform:rotate(5deg)}to{transform:rotate(4deg)}}}
#og-choices{display:flex;align-items:center;gap:8px;flex-wrap:wrap;margin-top:18px}
#og-choices>span{color:#e1ebbe;font:650 12px/1.2 system-ui,sans-serif}
#og-choices button{display:grid;place-items:center;width:48px;height:48px;min-width:44px;padding:3px;overflow:hidden;border:2px solid #758b6b;border-radius:5px;background:#fff6dc;cursor:pointer}
#og-choices img{width:100%;height:100%;max-height:38px;object-fit:contain}
#og-choices button[aria-pressed=true]{outline:2px solid #d2ed69;outline-offset:2px}
#og-choices button:focus-visible{outline:3px solid white;outline-offset:3px}
html.odpc-grinch-on #odpc-home.ob :is(.ob-hero,.ob-service){background:radial-gradient(ellipse at 98% 0%,#395c31,transparent 60%),#182e25!important;border-top-color:#adc85a!important}
@media(max-width:760px){#og-choices{grid-column:1/-1;margin:8px 0 0;gap:7px}#og-choices button{width:44px;height:44px}#og-choices>span{width:100%}}
@media(min-width:761px){#og-copy{grid-row:1}#og-print{grid-column:2;grid-row:1/3}#og-inner{row-gap:0}#og-choices{align-self:start;margin-top:0}#og-copy{align-self:end;padding-bottom:22px}}
</style>
<template id="og-template">
<div id="og-stage" hidden>
  <div id="og-inner">
    <div id="og-copy"><a id="og-brand" href="/" aria-label="odpc.de – Startseite">odpc.de</a><strong>Frohes<em>Grinchmas!</em></strong><p>Weihnachten geklaut. Deine IT läuft.</p></div>
    <div id="og-print"><img id="og-beast" width="510" height="638" decoding="async" alt="Der grinsende Grinch mit roter Weihnachtsmütze"><span id="og-ribbon" aria-hidden="true"><i></i></span></div>
    <div id="og-choices" role="group" aria-label="Grinch-Motiv wählen"><span>Motiv wählen</span></div>
  </div>
</div>
</template>
<script id="odpc-grinch-home-script" data-version="2.1.0">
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
        var base = '/wp-content/uploads/2026/11/';
        var motifs = [
            ['il_510x638.8919362917_i12n.jpg', 'Grinch mit Weihnachtsmütze', 'Weihnachten geklaut. Deine IT läuft.'],
            ['il_794xN.8755618508_l745.jpg', 'Grinch als Geschenkpapier', 'Alles eingepackt. Sogar das Backup.'],
            ['p_72223.jpg', 'Grinch auf dem Filmplakat', 'Großes Kino. Selbst der Grinch braucht IT.'],
            ['il_680x540.7487668588_21wf-1.jpg', 'Das grüne Grinsen', 'So grinst er, wenn das WLAN wieder läuft.'],
            ['il_680x540.8794435276_s204.jpg', 'Merry Grinchmas', 'Ho ho halt! Erst das Update, dann die Plätzchen.']
        ];
        var choices = stage.querySelector('#og-choices');
        var portrait = stage.querySelector('#og-beast');
        var caption = stage.querySelector('#og-copy p');
        caption.setAttribute('aria-live', 'polite');
        var selected = 0;
        try { selected = Number(localStorage.getItem('odpc-grinch-art')); } catch (error) {}
        if (!Number.isInteger(selected) || !motifs[selected]) selected = 0;
        function select(index) {
            selected = index;
            var motif = motifs[index];
            portrait.src = base + motif[0];
            portrait.alt = motif[1];
            caption.textContent = motif[2];
            choices.querySelectorAll('button').forEach(function (item, i) {
                item.setAttribute('aria-pressed', String(i === index));
            });
        }
        function showGallery() {
            if (choices.querySelector('button')) return;
            motifs.forEach(function (motif, i) {
                var item = document.createElement('button');
                item.type = 'button';
                item.setAttribute('aria-label', motif[1]);
                item.setAttribute('aria-controls', 'og-beast');
                var thumb = document.createElement('img');
                thumb.alt = '';
                thumb.src = base + motif[0];
                item.append(thumb);
                choices.append(item);
                item.addEventListener('click', function () {
                    select(i);
                    try { localStorage.setItem('odpc-grinch-art', String(i)); } catch (error) {}
                });
            });
            select(selected);
        }
        function apply(on) {
            if (on) showGallery();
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
