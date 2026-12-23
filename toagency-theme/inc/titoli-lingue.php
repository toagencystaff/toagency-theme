<?php
/**
 * Titolo scheda e descrizione (Google, anteprime link) nella lingua della pagina, dove WPML/Yoast
 * hanno lasciato il testo italiano (23/12/2026). L'italiano non viene toccato.
 */
if (!function_exists('toa_titoli_lingue')) {
    function toa_titoli_lingue($campo) {
        if (is_admin() || !is_page()) return '';
        $l = function_exists('toa_current_lang') ? toa_current_lang() : 'it';
        if (!in_array($l, array('en', 'fr', 'es'), true)) return '';
        static $T = array(
            'form-b2b' => array(
                'titolo' => array('en' => 'Free B2B casting quote | TOAgency', 'fr' => 'Devis casting gratuit pour entreprises | TOAgency', 'es' => 'Presupuesto de casting gratis para empresas | TOAgency'),
                'descr'  => array(
                    'en' => 'Tell us what you need: within 30 minutes you get a quote for models, hostesses and actors for events in Italy and across Europe.',
                    'fr' => 'Décrivez votre besoin : en 30 minutes, un devis pour mannequins, hôtesses et acteurs, en Italie et partout en Europe.',
                    'es' => 'Cuéntanos qué necesitas: en 30 minutos tienes un presupuesto de modelos, azafatas y actores para eventos en Italia y en toda Europa.'),
            ),
            'b2bservices' => array(
                'titolo' => array('en' => 'Models for ad campaigns, hostesses for trade shows and events | TOAgency', 'fr' => 'Mannequins pour vos campagnes, hôtesses pour salons et événements | TOAgency'),
                'descr'  => array(
                    'en' => 'TOAgency casts models for ad campaigns, plus hostesses and stewards for trade shows and events. Casting and staff for companies and brands.',
                    'fr' => 'TOAgency sélectionne des mannequins pour vos campagnes, des hôtesses et stewards pour vos salons et événements. Casting et personnel pour entreprises et marques.'),
            ),
            'registrati-talent' => array('titolo' => array('en' => 'Talent sign-up | TOAgency', 'fr' => 'Inscription talents | TOAgency', 'es' => 'Registro de talentos | TOAgency')),
            'registrati-crew'   => array('titolo' => array('en' => 'Crew sign-up | TOAgency', 'fr' => 'Inscription équipe technique | TOAgency', 'es' => 'Registro de equipo técnico | TOAgency')),
            'mia-agenda'        => array('titolo' => array('en' => 'My calendar | TOAgency', 'fr' => 'Mon agenda | TOAgency', 'es' => 'Mi agenda | TOAgency')),
        );
        foreach ($T as $slug => $v) {
            if (is_page($slug)) return isset($v[$campo][$l]) ? $v[$campo][$l] : '';
        }
        return '';
    }
}
foreach (array('pre_get_document_title', 'wpseo_title', 'wpseo_opengraph_title', 'wpseo_twitter_title') as $h) {
    add_filter($h, function ($v) { $n = toa_titoli_lingue('titolo'); return $n !== '' ? $n : $v; }, 100);
}
foreach (array('wpseo_metadesc', 'wpseo_opengraph_desc', 'wpseo_twitter_description') as $h) {
    add_filter($h, function ($v) { $n = toa_titoli_lingue('descr'); return $n !== '' ? $n : $v; }, 100);
}
