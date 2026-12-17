<?php
if (!defined('ABSPATH')) exit;

/*
 * Google Tag Manager konfiguratora Gard House.
 * Kod kontenera trafia na stronę zawsze, ale bez zgody na statystyki moduł zgód (consent.php)
 * zamienia go na type="text/plain" – uruchamia się dopiero po kliknięciu „Akceptuję wszystkie”.
 * Zdarzenia konfiguratora (bridge.php) trafiają do dataLayer jako „konfigurator_*”.
 */

define('SQ_GTM_DEFAULT', 'GTM-T3GDJFJH');

function sq_gtm_id() {
    $id = strtoupper(trim((string) get_option('sq_gtm_id', SQ_GTM_DEFAULT)));
    return preg_match('/^GTM-[A-Z0-9]{4,12}$/', $id) ? $id : '';
}

add_action('wp_head', 'sq_gtm_head', 1);
function sq_gtm_head() {
    if (is_admin()) return;
    $id = sq_gtm_id();
    if (!$id) return;
    ?>
<!-- Google Tag Manager -->
<script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src='https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);})(window,document,'script','dataLayer','<?php echo esc_js($id); ?>');</script>
<!-- End Google Tag Manager -->
    <?php
}

add_action('wp_body_open', 'sq_gtm_body', 1);
function sq_gtm_body() {
    if (is_admin()) return;
    $id = sq_gtm_id();
    if (!$id) return;
    echo '<noscript><iframe src="https://www.googletagmanager.com/ns.html?id=' . esc_attr($id) . '" height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>' . "\n";
}
