<?php
if (!defined('ABSPATH')) exit;

/*
 * Google Tag Manager konfiguratora Gard House.
 * Kod kontenera trafia na stronę zawsze, ale bez zgody na statystyki moduł zgód (consent.php)
 * zamienia go na type="text/plain" – uruchamia się dopiero po kliknięciu „Akceptuję wszystkie”.
 * Zdarzenia konfiguratora (bridge.php) trafiają do dataLayer jako „konfigurator_*”.
 */

// Kontenery Gard House: GTM-T3GDJFJH (tagi marketingowe) i GTM-PSBPT8XJ (Google Analytics 4, G-5EJGBNTVJ2).
define('SQ_GTM_DEFAULT', 'GTM-T3GDJFJH, GTM-PSBPT8XJ');

/** Lista kontenerów z ustawienia (oddzielone przecinkami), tylko poprawne identyfikatory, bez powtórzeń. */
function sq_gtm_ids($raw = null) {
    $raw = $raw === null ? (string) get_option('sq_gtm_id', SQ_GTM_DEFAULT) : (string) $raw;
    $ids = array();
    foreach (preg_split('/[\s,;]+/', strtoupper($raw)) as $id) {
        if (preg_match('/^GTM-[A-Z0-9]{4,12}$/', $id) && !in_array($id, $ids, true)) $ids[] = $id;
    }
    return array_slice($ids, 0, 3);
}

function sq_gtm_id() {
    return implode(', ', sq_gtm_ids());
}

add_action('wp_head', 'sq_gtm_head', 1);
function sq_gtm_head() {
    if (is_admin()) return;
    foreach (sq_gtm_ids() as $id) {
        ?>
<!-- Google Tag Manager -->
<script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src='https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);})(window,document,'script','dataLayer','<?php echo esc_js($id); ?>');</script>
<!-- End Google Tag Manager -->
        <?php
    }
}

// Weryfikacja Google Search Console (metatag „google-site-verification”).
add_action('wp_head', 'sq_search_console_meta', 0);
function sq_search_console_meta() {
    $code = preg_replace('/[^A-Za-z0-9_\-]/', '', (string) get_option('sq_gsc_code', ''));
    if ($code !== '') echo '<meta name="google-site-verification" content="' . esc_attr($code) . '" data-sq-necessary />' . "\n";
}

add_action('wp_body_open', 'sq_gtm_body', 1);
function sq_gtm_body() {
    if (is_admin()) return;
    foreach (sq_gtm_ids() as $id) {
        echo '<noscript><iframe src="https://www.googletagmanager.com/ns.html?id=' . esc_attr($id) . '" height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>' . "\n";
    }
}
