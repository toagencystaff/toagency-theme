<?php
/**
 * Free Test (Student Program) — ticket #1185, 04/12/2026, TEMA Ticket #1185.
 * I casting Free Test sono post WordPress con la categoria «free-test» (messa dal CRM in publish_casting,
 * insieme a «casting»). Qui: riconoscerli, toglierli da /casting/ e mostrarli solo in /free-test/.
 * Lettura diretta dal database (come toa_casting_region_post_ids in page-casting.php): WPML filtra
 * WP_Query per lingua e su questo sito non e' affidabile.
 */
if (!defined('ABSPATH')) exit;

if (!function_exists('toa_ft_term_tt_ids')) {
    // term_taxonomy_id delle categorie Free Test (anche eventuali copie WPML: free-test-en, free-test-2...)
    function toa_ft_term_tt_ids() {
        static $ids = null;
        if ($ids !== null) return $ids;
        global $wpdb;
        $ids = array_map('intval', $wpdb->get_col(
            "SELECT tt.term_taxonomy_id FROM {$wpdb->term_taxonomy} tt
             INNER JOIN {$wpdb->terms} t ON t.term_id = tt.term_id
             WHERE tt.taxonomy = 'category' AND (t.slug = 'free-test' OR t.slug LIKE 'free-test-%')"
        ));
        return $ids;
    }
}

if (!function_exists('toa_ft_post_ids_all')) {
    // Tutti gli ID Free Test (pubblicati), in OGNI lingua: anche le traduzioni a cui WPML non ha copiato la categoria.
    function toa_ft_post_ids_all() {
        static $all = null;
        if ($all !== null) return $all;
        $all = array();
        $tt = toa_ft_term_tt_ids();
        if (empty($tt)) return $all;
        global $wpdb;
        $base = array_map('intval', $wpdb->get_col(
            "SELECT DISTINCT tr.object_id FROM {$wpdb->term_relationships} tr
             INNER JOIN {$wpdb->posts} p ON p.ID = tr.object_id
             WHERE tr.term_taxonomy_id IN (" . implode(',', $tt) . ")
             AND p.post_type = 'post' AND p.post_status = 'publish'"
        ));
        foreach ($base as $id) {
            $all[$id] = $id;
            $trid = apply_filters('wpml_element_trid', null, $id, 'post_post');
            if ($trid) {
                $tr = apply_filters('wpml_get_element_translations', null, $trid, 'post_post');
                if (is_array($tr)) {
                    foreach ($tr as $t) {
                        if (!empty($t->element_id)) $all[(int) $t->element_id] = (int) $t->element_id;
                    }
                }
            }
        }
        $all = array_values($all);
        return $all;
    }
}

if (!function_exists('toa_ft_is')) {
    function toa_ft_is($post_id) {
        return in_array((int) $post_id, toa_ft_post_ids_all(), true);
    }
}

if (!function_exists('toa_ft_list')) {
    // Free Test da mostrare in $lang: uno per annuncio (originale italiano -> sua traduzione, se c'e'), piu' recenti prima.
    function toa_ft_list($lang) {
        $out = array();
        foreach (toa_ft_post_ids_all() as $id) {
            $ld = apply_filters('wpml_post_language_details', null, $id);
            $pl = (is_array($ld) && !empty($ld['language_code'])) ? $ld['language_code'] : 'it';
            if ($pl !== 'it') continue;
            $show = (int) apply_filters('wpml_object_id', $id, 'post', true, $lang);
            $p = get_post($show ? $show : $id);
            if ($p && $p->post_status === 'publish') $out[$p->ID] = $p;
        }
        $out = array_values($out);
        usort($out, function ($a, $b) { return strtotime($b->post_date) <=> strtotime($a->post_date); });
        return $out;
    }
}

if (!function_exists('toa_ft_frase')) {
    // Frase fissa scheda conoscenza CRM #427 (non letterale nelle 4 lingue)
    function toa_ft_frase($lang) {
        $f = array(
            'it' => 'Il Student Program di TOAgency è riservato a progetti senza scopo commerciale: le immagini si possono usare solo per studio, tesi, portfolio e canali personali, non per pubblicità o vendita.',
            'en' => 'TOAgency\'s Student Program is only for non-commercial projects: the images can be used for study, thesis, portfolio and personal channels only, not for advertising or sales.',
            'fr' => 'Le Student Program de TOAgency est réservé aux projets sans but commercial : les images servent uniquement aux études, au mémoire, au portfolio et aux réseaux personnels, jamais à la publicité ni à la vente.',
            'es' => 'El Student Program de TOAgency es solo para proyectos sin fines comerciales: las imágenes pueden usarse únicamente para estudios, tesis, portfolio y redes personales, nunca para publicidad ni venta.',
        );
        return isset($f[$lang]) ? $f[$lang] : $f['it'];
    }
}

if (!function_exists('toa_ft_banner')) {
    // Riquadro con la frase fissa, in cima a ogni annuncio Free Test e alla pagina /free-test/
    function toa_ft_banner($lang) {
        $tit = array('it' => 'Free Test · Student Program', 'en' => 'Free Test · Student Program', 'fr' => 'Free Test · Student Program', 'es' => 'Free Test · Student Program');
        return '<div class="toa-ft-banner" style="border:1px solid #c8ff00;background:rgba(200,255,0,.06);padding:14px 18px;margin:0 0 24px">'
             . '<div style="font-size:.68rem;font-weight:700;letter-spacing:2px;text-transform:uppercase;color:#c8ff00;margin-bottom:6px">' . esc_html($tit[isset($tit[$lang]) ? $lang : 'it']) . '</div>'
             . '<p style="margin:0;font-size:.88rem;line-height:1.6">' . esc_html(toa_ft_frase($lang)) . '</p></div>';
    }
}

/* Prima installazione (una volta sola): categoria «free-test» e pagina /free-test/ col template Free Test.
 * Cosi' Marco non deve entrare in WordPress. Pagina in italiano (lingua WPML forzata); EN/FR/ES via ?lang=.
 * add_option e' atomico sul nome: due visite contemporanee non creano due pagine. */
if (!function_exists('toa_ft_setup')) {
    function toa_ft_setup() {
        if (get_option('toa_ft_setup_v1')) return;
        if (!add_option('toa_ft_setup_lock', time(), '', 'no')) {
            if ((int) get_option('toa_ft_setup_lock') > time() - 120) return;   // altro processo al lavoro
            update_option('toa_ft_setup_lock', time(), 'no');
        }
        $cur = apply_filters('wpml_current_language', null);
        if ($cur && $cur !== 'it') do_action('wpml_switch_language', 'it');
        if (!term_exists('free-test', 'category')) {
            wp_insert_term('Free Test', 'category', array('slug' => 'free-test', 'description' => 'Free Test Student Program (non commerciali): solo in /free-test/, esclusi da /casting/. Ticket #1185.'));
        }
        $p = get_page_by_path('free-test', OBJECT, 'page');
        if (!$p) {
            $id = wp_insert_post(array(
                'post_type'    => 'page',
                'post_status'  => 'publish',
                'post_title'   => 'Free Test',
                'post_name'    => 'free-test',
                'post_content' => '',
                'post_author'  => 1,
            ));
            if ($id && !is_wp_error($id)) update_post_meta($id, '_wp_page_template', 'templates/page-free-test.php');
        } elseif (get_post_meta($p->ID, '_wp_page_template', true) !== 'templates/page-free-test.php') {
            update_post_meta($p->ID, '_wp_page_template', 'templates/page-free-test.php');
        }
        if ($cur && $cur !== 'it') do_action('wpml_switch_language', $cur);
        if (term_exists('free-test', 'category') && get_page_by_path('free-test', OBJECT, 'page')) {
            update_option('toa_ft_setup_v1', current_time('mysql'), 'no');
        }
        delete_option('toa_ft_setup_lock');
    }
    add_action('init', 'toa_ft_setup', 30);
}
