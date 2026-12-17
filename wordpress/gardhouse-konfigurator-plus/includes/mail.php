<?php
if (!defined('ABSPATH')) exit;

/*
 * Poczta konfiguratora: adres odbiorcy zapytań, adres nadawcy i mail testowy.
 * Serwery (np. MyDevil) często odrzucają maile od nieistniejącego nadawcy wordpress@…,
 * dlatego nadawcą może być prawdziwa skrzynka, a powód ostatniego błędu jest zapisywany.
 */

add_action('wp_mail_failed', 'sq_remember_mail_error');
function sq_remember_mail_error($error) {
    $message = is_wp_error($error) ? $error->get_error_message() : 'nieznany błąd';
    $GLOBALS['sq_last_mail_error'] = $message;
    update_option('sq_last_mail_error', array('time' => current_time('mysql'), 'message' => mb_substr((string) $message, 0, 500)), false);
}

function sq_last_mail_error_text() {
    return isset($GLOBALS['sq_last_mail_error']) ? (string) $GLOBALS['sq_last_mail_error'] : '';
}

function sq_mail_from_address() {
    return sanitize_email((string) get_option('sq_mail_from', ''));
}

add_filter('wp_mail_from', 'sq_filter_mail_from', 20);
function sq_filter_mail_from($from) {
    $own = sq_mail_from_address();
    return $own ? $own : $from;
}

add_filter('wp_mail_from_name', 'sq_filter_mail_from_name', 20);
function sq_filter_mail_from_name($name) {
    return sq_mail_from_address() ? 'Gard House' : $name;
}

// Koperta (Return-Path) zgodna z nadawcą – część serwerów bez tego odrzuca pocztę.
add_action('phpmailer_init', 'sq_mail_envelope_sender');
function sq_mail_envelope_sender($phpmailer) {
    $own = sq_mail_from_address();
    if ($own && empty($phpmailer->Sender)) $phpmailer->Sender = $own;
}

add_action('admin_menu', 'sq_mail_menu', 30);
function sq_mail_menu() {
    add_submenu_page('edit.php?post_type=sq_quote', 'Ustawienia konfiguratora', 'Ustawienia', 'manage_options', 'sq-mail', 'sq_mail_page');
}

function sq_mail_page() {
    if (!current_user_can('manage_options')) return;
    $notice = '';
    if (isset($_POST['sq_mail_save']) && check_admin_referer('sq_mail_settings')) {
        $to = sanitize_email(wp_unslash((string) ($_POST['sq_quote_email'] ?? '')));
        $from = sanitize_email(wp_unslash((string) ($_POST['sq_mail_from'] ?? '')));
        update_option('garage_quote_email', $to ? $to : SQ_COMPANY_EMAIL_DEFAULT, false);
        update_option('sq_mail_from', $from, false);
        $gtm = sanitize_text_field(wp_unslash((string) ($_POST['sq_gtm_id'] ?? '')));
        update_option('sq_gtm_id', function_exists('sq_gtm_ids') ? implode(', ', sq_gtm_ids($gtm)) : '', false);
        $gsc = (string) wp_unslash($_POST['sq_gsc_code'] ?? '');
        if (preg_match('/content=["\']([^"\']+)["\']/', $gsc, $m)) $gsc = $m[1];
        update_option('sq_gsc_code', preg_replace('/[^A-Za-z0-9_\-]/', '', $gsc), false);
        $notice = '<div class="notice notice-success"><p>Zapisano ustawienia poczty.</p></div>';
    }
    if (isset($_POST['sq_mail_test']) && check_admin_referer('sq_mail_settings')) {
        unset($GLOBALS['sq_last_mail_error']);
        $ok = wp_mail(sq_company_email(), 'Test poczty konfiguratora Gard House', "To jest wiadomość testowa z konfiguratora na " . home_url('/') . ".\nJeśli ją widzisz, zapytania o wycenę będą docierać na ten adres.");
        $notice = $ok
            ? '<div class="notice notice-success"><p>Serwer przyjął mail testowy do wysłania na <strong>' . esc_html(sq_company_email()) . '</strong>. Sprawdź skrzynkę (także SPAM).</p></div>'
            : '<div class="notice notice-error"><p>Serwer odrzucił mail testowy. Powód: <strong>' . esc_html(sq_last_mail_error_text() ?: 'brak szczegółów') . '</strong></p></div>';
    }
    $last = get_option('sq_last_mail_error');
    echo '<div class="wrap"><h1>Ustawienia konfiguratora</h1>' . $notice;
    echo '<form method="post">';
    wp_nonce_field('sq_mail_settings');
    echo '<table class="form-table"><tr><th><label for="sq_quote_email">Zapytania przychodzą na</label></th><td><input type="email" class="regular-text" id="sq_quote_email" name="sq_quote_email" value="' . esc_attr(sq_company_email()) . '"></td></tr>';
    echo '<tr><th><label for="sq_gtm_id">Google Tag Manager</label></th><td><input type="text" class="regular-text" id="sq_gtm_id" name="sq_gtm_id" value="' . esc_attr(function_exists('sq_gtm_id') ? sq_gtm_id() : '') . '" placeholder="GTM-XXXXXXX, GTM-YYYYYYY"><p class="description">Jeden lub kilka kontenerów (oddziel przecinkami). Uruchamiają się dopiero po zgodzie na statystyki. Puste = wyłączone.</p></td></tr>';
    echo '<tr><th><label for="sq_gsc_code">Google Search Console</label></th><td><input type="text" class="regular-text" id="sq_gsc_code" name="sq_gsc_code" value="' . esc_attr((string) get_option('sq_gsc_code', '')) . '" placeholder="kod z metatagu google-site-verification"><p class="description">Wklej cały metatag z Search Console albo sam kod z „content”.</p></td></tr>';
    echo '<tr><th><label for="sq_mail_from">Nadawca maili</label></th><td><input type="email" class="regular-text" id="sq_mail_from" name="sq_mail_from" value="' . esc_attr(sq_mail_from_address()) . '" placeholder="np. konfigurator@konfigurator.gard-house.pl"><p class="description">Musi to być istniejąca skrzynka na tym serwerze (w panelu hostingu). Puste = domyślny adres WordPressa: ' . esc_html('wordpress@' . wp_parse_url(home_url(), PHP_URL_HOST)) . '.</p></td></tr></table>';
    echo '<p><button class="button button-primary" name="sq_mail_save" value="1">Zapisz</button> <button class="button" name="sq_mail_test" value="1">Wyślij mail testowy</button></p></form>';
    if (is_array($last) && !empty($last['message'])) {
        echo '<p><strong>Ostatni błąd poczty</strong> (' . esc_html($last['time']) . '): ' . esc_html($last['message']) . '</p>';
    }
    echo '</div>';
}
