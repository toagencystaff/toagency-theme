<?php
/**
 * Numero e media delle recensioni Google: UN solo punto per tutto il sito (#1252).
 * Nei testi si scrive {voto} (4,7), {voto_en} (4.7) e {recensioni}, poi si passa da toa_rating_testo().
 *
 * Aggiornamento: una volta al giorno il sito legge il numero dal CRM (TOA_RATING_FONTE).
 * Se la lettura fallisce o il numero è strano resta il valore di prima.
 * Funziona anche fuori da WordPress (generazione del PDF di presentazione).
 */
if (!defined('TOA_RATING_FONTE')) define('TOA_RATING_FONTE', '/crm_toagency/actions/google-rating.php');

if (!function_exists('toa_rating')) {

    function toa_rating_base() {
        return array('recensioni' => 397, 'media' => 4.7); // scheda Google, 15/12/2026
    }

    function toa_rating() {
        $v = function_exists('get_option') ? get_option('toa_google_rating') : null;
        if (is_array($v) && !empty($v['recensioni']) && !empty($v['media'])) return $v;
        return toa_rating_base();
    }

    function toa_rating_testo($testo) {
        $r = toa_rating();
        return str_replace(
            array('{voto}', '{voto_en}', '{recensioni}'),
            array(number_format((float) $r['media'], 1, ',', ''), number_format((float) $r['media'], 1, '.', ''), (int) $r['recensioni']),
            (string) $testo
        );
    }

    /** Il numero nuovo è credibile rispetto a quello di adesso? Non cala, non salta, media quasi uguale. */
    function toa_rating_valido($nuovo, $attuale) {
        if (!is_array($nuovo) || !isset($nuovo['recensioni'], $nuovo['media'])) return false;
        if (!is_numeric($nuovo['recensioni']) || !is_numeric($nuovo['media'])) return false;
        $n = (int) $nuovo['recensioni'];
        $m = (float) $nuovo['media'];
        if ($n < (int) $attuale['recensioni'] || $n > (int) $attuale['recensioni'] * 1.15) return false;
        return $m >= 1 && $m <= 5 && abs($m - (float) $attuale['media']) <= 0.21;
    }

    function toa_rating_aggiorna() {
        $res = wp_remote_get(site_url(TOA_RATING_FONTE), array('timeout' => 10));
        if (is_wp_error($res) || (int) wp_remote_retrieve_response_code($res) !== 200) return false;
        $nuovo = json_decode(wp_remote_retrieve_body($res), true);
        $attuale = toa_rating();
        if (!toa_rating_valido($nuovo, $attuale)) return false;
        $salva = array('recensioni' => (int) $nuovo['recensioni'], 'media' => round((float) $nuovo['media'], 1), 'letto' => time());
        update_option('toa_google_rating', $salva, false);
        $cambiato = $salva['recensioni'] !== (int) $attuale['recensioni'] || abs($salva['media'] - (float) $attuale['media']) > 0.01;
        if ($cambiato && function_exists('sg_cachepress_purge_cache')) sg_cachepress_purge_cache();
        return true;
    }
}

if (function_exists('add_action')) {
    add_action('init', function () {
        if (!wp_next_scheduled('toa_rating_cron')) wp_schedule_event(time() + 3600, 'daily', 'toa_rating_cron');
    });
    add_action('toa_rating_cron', 'toa_rating_aggiorna');
}
