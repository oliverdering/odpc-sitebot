<?php
// Run in isolation, without a database or an HTTP server.
define('ABSPATH', __DIR__);
$flags = [];
$hooks = [];
function add_action($hook, $callback, $priority) { global $hooks; $hooks[$hook] = $callback; }
function is_admin() { global $flags; return !empty($flags['admin']); }
function wp_doing_ajax() { global $flags; return !empty($flags['ajax']); }
function is_feed() { global $flags; return !empty($flags['feed']); }
function is_embed() { global $flags; return !empty($flags['embed']); }
function is_trackback() { global $flags; return !empty($flags['trackback']); }
function is_preview() { global $flags; return !empty($flags['preview']); }
function is_customize_preview() { global $flags; return !empty($flags['customize']); }
function wp_is_json_request() { global $flags; return !empty($flags['json']); }
function is_singular() { global $flags; return empty($flags['archive']); }
function get_post_status() { global $flags; return $flags['status'] ?? 'publish'; }
function post_password_required() { global $flags; return !empty($flags['password']); }
function wp_parse_url($value, $component) { return parse_url($value, $component); }
function check($ok, $label) { if (!$ok) { throw new Exception($label); } }
require dirname(__DIR__) . '/site-deploy/odpc.de/odpc-grinch-home.php';
$_SERVER['REQUEST_METHOD'] = 'GET';
foreach (['admin','ajax','feed','embed','trackback','preview','customize','json','password'] as $flag) {
    $flags = [$flag => true];
    check(!odpc_grinch_public_html(), $flag);
}
foreach (['private', 'draft'] as $status) {
    $flags = ['status' => $status];
    check(!odpc_grinch_public_html(), $status);
}
$flags = [];
$_SERVER['REQUEST_METHOD'] = 'POST';
check(!odpc_grinch_public_html(), 'POST must remain untouched');
$_SERVER['REQUEST_METHOD'] = 'GET';
foreach ([[], ['archive' => true]] as $flags) {
    ob_start(); $hooks['wp_footer'](); $html = ob_get_clean();
    check(strpos($html, 'il_510x638.8919362917_i12n.jpg') !== false, 'supplied portrait');
    check(substr_count($html, 'id="odpc-grinch-home-script" data-version="2.1.0"') === 1, 'public HTML');
}
$_SERVER['REQUEST_URI'] = '/remote-fernwartung/?example=1';
http_response_code(200);
ob_start();
$hooks['template_redirect']();
echo '<body><main>Fernwartung</main></body>';
ob_end_flush();
$remote = ob_get_clean();
check(strpos($remote, $html) !== false && str_ends_with($remote, '</body>'), 'standalone HTML');
define('REST_REQUEST', true);
check(!odpc_grinch_public_html(), 'REST');
echo "PASS public pages, exceptions and standalone landing\n";
