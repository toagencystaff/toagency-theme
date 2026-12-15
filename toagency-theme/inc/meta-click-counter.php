<?php
/**
 * Contatore clic Meta SENZA cookie — ticket #1247 (TEMA 1247), 15/12/2026
 *
 * PROBLEMA: Meta dichiara 1.586 clic ma pixel e GA4 vedono ~540 visite: il pixel parte
 * solo con il consenso cookie (Complianz). Non si sapeva se il resto fosse consenso o
 * pagina che non si carica. Serve un conteggio che NON dipenda dai cookie.
 *
 * COME FUNZIONA: sulle pagine /collabora/, /registrati-talent/, /registrati-crew/ (tutte le
 * lingue, riconosciute dal template) uno script minuscolo, solo se l'indirizzo contiene
 * fbclid o utm_source=ig|fb|facebook|instagram|meta, manda UN ping al server appena la
 * pagina si apre. Il server incrementa un contatore per giorno + pagina + tipo + app.
 *
 * PRIVACY: nessun cookie, nessun storage nel browser, nessun IP, nessun identificativo:
 * si salvano solo numeri aggregati (es. 20261215 / collabora / fbclid / ig = 42).
 *
 * LETTURA: wp-admin > Strumenti > Clic Meta. Righe in wp_options (autoload 'no'),
 * quelle oltre 60 giorni si cancellano da sole. Per toglierlo: togliere il require_once
 * in functions.php.
 */

if (!defined('ABSPATH')) exit;

/** Template -> chiave pagina (whitelist: tiene il numero di righe piccolo e fisso). */
function toa_mc_page_key() {
    $map = array(
        'templates/page-collabora.php'        => 'collabora',
        'templates/page-registrati-talent.php' => 'registrati_talent',
        'templates/page-registrati-crew.php'   => 'registrati_crew',
    );
    foreach ($map as $tpl => $key) {
        if (is_page_template($tpl)) return $key;
    }
    return '';
}

/** Script di conteggio nell'head (solo pagine whitelist). */
add_action('wp_head', function () {
    if (is_admin()) return;
    $key = toa_mc_page_key();
    if ($key === '') return;
    $url = admin_url('admin-ajax.php');
    ?>
<script>
/* #1247 contatore clic Meta senza cookie: solo numeri aggregati, niente storage */
(function(){try{
var q=location.search,t='';
if(/[?&]fbclid=/.test(q))t='fbclid';
else if(/[?&]utm_source=(ig|fb|facebook|instagram|meta)(&|$)/i.test(q))t='utm';
if(!t)return;
var b='action=toa_mc&p=<?php echo esc_js($key); ?>&t='+t;
if(navigator.sendBeacon){navigator.sendBeacon(<?php echo wp_json_encode($url); ?>,new Blob([b],{type:'application/x-www-form-urlencoded'}));}
else{fetch(<?php echo wp_json_encode($url); ?>,{method:'POST',headers:{'Content-Type':'application/x-www-form-urlencoded'},body:b,keepalive:true});}
}catch(e){}})();
</script>
    <?php
}, 1);

/** Incrementa il contatore (ping dal browser). */
function toa_mc_ajax() {
    $p = isset($_POST['p']) ? sanitize_key($_POST['p']) : '';
    $t = isset($_POST['t']) ? sanitize_key($_POST['t']) : '';
    if (!in_array($p, array('collabora', 'registrati_talent', 'registrati_crew'), true)) wp_die('', '', array('response' => 204));
    if (!in_array($t, array('fbclid', 'utm'), true)) wp_die('', '', array('response' => 204));

    $ua = isset($_SERVER['HTTP_USER_AGENT']) ? (string) $_SERVER['HTTP_USER_AGENT'] : '';
    if ($ua === '' || preg_match('/bot|crawl|spider|facebookexternalhit|slurp|preview|headless/i', $ua)) wp_die('', '', array('response' => 204));
    if (stripos($ua, 'Instagram') !== false)                         $app = 'ig';
    elseif (preg_match('/FBAN|FBAV|FB_IAB|FBIOS/i', $ua))           $app = 'fb';
    else                                                             $app = 'altro';

    global $wpdb;
    $name = 'toa_mc_' . wp_date('Ymd') . '_' . $p . '_' . $t . '_' . $app;
    $wpdb->query($wpdb->prepare(
        "INSERT INTO {$wpdb->options} (option_name, option_value, autoload) VALUES (%s, '1', 'no')
         ON DUPLICATE KEY UPDATE option_value = option_value + 1",
        $name
    ));
    // pulizia: ogni tanto cancella i giorni oltre 60
    if (mt_rand(1, 50) === 1) {
        $limit = 'toa_mc_' . wp_date('Ymd', time() - 60 * DAY_IN_SECONDS);
        $wpdb->query($wpdb->prepare(
            "DELETE FROM {$wpdb->options} WHERE option_name LIKE %s AND option_name < %s",
            $wpdb->esc_like('toa_mc_') . '%', $limit
        ));
    }
    wp_die('', '', array('response' => 204));
}
add_action('wp_ajax_nopriv_toa_mc', 'toa_mc_ajax');
add_action('wp_ajax_toa_mc', 'toa_mc_ajax');

/** Pagina di lettura: Strumenti > Clic Meta. */
add_action('admin_menu', function () {
    add_management_page('Clic Meta', 'Clic Meta', 'manage_options', 'toa-clic-meta', 'toa_mc_admin_page');
});

/** Dati aggregati: array [giorno][pagina] => righe; usata anche dalla pagina admin. */
function toa_mc_rows($days = 35) {
    global $wpdb;
    $from = 'toa_mc_' . wp_date('Ymd', time() - $days * DAY_IN_SECONDS);
    $res = $wpdb->get_results($wpdb->prepare(
        "SELECT option_name, option_value FROM {$wpdb->options} WHERE option_name LIKE %s AND option_name >= %s ORDER BY option_name DESC",
        $wpdb->esc_like('toa_mc_') . '%', $from
    ));
    $out = array();
    foreach ($res as $r) {
        if (!preg_match('/^toa_mc_(\d{8})_(collabora|registrati_talent|registrati_crew)_(fbclid|utm)_(ig|fb|altro)$/', $r->option_name, $m)) continue;
        $out[] = array('giorno' => $m[1], 'pagina' => $m[2], 'tipo' => $m[3], 'app' => $m[4], 'n' => (int) $r->option_value);
    }
    return $out;
}

function toa_mc_admin_page() {
    if (!current_user_can('manage_options')) return;
    $rows = toa_mc_rows(35);
    $per_giorno = array();
    $tot = 0;
    foreach ($rows as $r) {
        $g = $r['giorno'];
        if (!isset($per_giorno[$g])) $per_giorno[$g] = array('tot' => 0, 'ig' => 0, 'fb' => 0, 'altro' => 0);
        $per_giorno[$g]['tot'] += $r['n'];
        $per_giorno[$g][$r['app']] += $r['n'];
        $tot += $r['n'];
    }
    krsort($per_giorno);
    echo '<div class="wrap"><h1>Clic Meta (senza cookie)</h1>';
    echo '<p>Pagine aperte da un link con fbclid o utm_source Meta, contate senza cookie. Confrontare con i clic sul link di Meta Ads Manager. Ultimi 35 giorni: <strong>' . (int) $tot . '</strong>.</p>';
    echo '<table class="widefat striped" style="max-width:640px"><thead><tr><th>Giorno</th><th>Totale</th><th>Browser Instagram</th><th>Browser Facebook</th><th>Altro</th></tr></thead><tbody>';
    foreach ($per_giorno as $g => $v) {
        echo '<tr><td>' . esc_html(substr($g, 6, 2) . '/' . substr($g, 4, 2) . '/' . substr($g, 0, 4)) . '</td><td><strong>' . (int) $v['tot'] . '</strong></td><td>' . (int) $v['ig'] . '</td><td>' . (int) $v['fb'] . '</td><td>' . (int) $v['altro'] . '</td></tr>';
    }
    if (!$per_giorno) echo '<tr><td colspan="5">Ancora nessun dato.</td></tr>';
    echo '</tbody></table>';
    echo '<h2>Per pagina</h2><table class="widefat striped" style="max-width:640px"><thead><tr><th>Pagina</th><th>Totale</th></tr></thead><tbody>';
    $per_pagina = array();
    foreach ($rows as $r) { $per_pagina[$r['pagina']] = (isset($per_pagina[$r['pagina']]) ? $per_pagina[$r['pagina']] : 0) + $r['n']; }
    foreach ($per_pagina as $p => $n) echo '<tr><td>' . esc_html($p) . '</td><td>' . (int) $n . '</td></tr>';
    echo '</tbody></table></div>';
}
