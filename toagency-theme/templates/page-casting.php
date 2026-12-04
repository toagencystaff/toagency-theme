<?php
/**
 * Template Name: Casting
 * Description: Pagina casting con stile TOAgency dark theme
 * PATCH 2026-05-22 marco — badge lingua + filtro pill + tax_query lingua
 */
$lang = function_exists('toa_current_lang') ? toa_current_lang() : 'it';
$_t = function($a) use ($lang) { return isset($a[$lang]) ? $a[$lang] : $a['it']; };
// 04/12/2026 ticket #1185 — i Free Test (Student Program) stanno solo in /free-test/, mai qui
require_once get_theme_file_path('inc/free-test.php');
$toa_ft_excl = toa_ft_post_ids_all();

$t = array(
    'hero_title' => array('it' => 'Casting in Corso', 'en' => 'Active Castings', 'fr' => 'Castings en Cours', 'es' => 'Castings Activos'),
    'hero_sub' => array('it' => 'Ultimi annunci pubblicati', 'en' => 'Latest published listings', 'fr' => 'Derni&egrave;res annonces publi&eacute;es', 'es' => '&Uacute;ltimos anuncios publicados'),
    'social_title' => array('it' => 'Ricevi i casting in tempo reale', 'en' => 'Get castings in real time', 'fr' => 'Recevez les castings en temps r&eacute;el', 'es' => 'Recibe los castings en tiempo real'),
    'social_sub' => array(
        'it' => 'Iscriviti ai nostri canali per non perdere nessuna opportunit&agrave;: ogni nuovo casting, direttamente sul tuo telefono.',
        'en' => 'Subscribe to our channels so you never miss an opportunity: every new casting, straight to your phone.',
        'fr' => 'Abonnez-vous &agrave; nos canaux pour ne manquer aucune opportunit&eacute; : chaque nouveau casting, directement sur votre t&eacute;l&eacute;phone.',
        'es' => 'Suscr&iacute;bete a nuestros canales para no perder ninguna oportunidad: cada nuevo casting, directamente en tu tel&eacute;fono.',
    ),
    'wa_desc' => array('it' => 'Entra nella Community', 'en' => 'Join the Community', 'fr' => 'Rejoignez la Communaut&eacute;', 'es' => '&Uacute;nete a la Comunidad'),
    'ig_desc' => array('it' => 'Segui il Canale Broadcast', 'en' => 'Follow the Broadcast Channel', 'fr' => 'Suivez le Canal Broadcast', 'es' => 'Sigue el Canal Broadcast'),
    // PATCH 2026-10-05 marco — ticket #497: canale Telegram della zona (link dinamico CRM, 4 lingue)
    'tg_desc' => array('it' => 'Il canale della tua zona', 'en' => 'The channel for your area', 'fr' => 'Le canal de votre r&eacute;gion', 'es' => 'El canal de tu zona'),
    'fb_desc' => array('it' => 'Unisciti al Gruppo', 'en' => 'Join the Group', 'fr' => 'Rejoignez le Groupe', 'es' => '&Uacute;nete al Grupo'),
    'filter_all' => array('it' => 'Tutta Italia', 'en' => 'All Italy', 'fr' => 'Toute l\'Italie', 'es' => 'Toda Italia'),
    'filter_nord' => array('it' => 'Nord Italia', 'en' => 'Northern Italy', 'fr' => 'Italie du Nord', 'es' => 'Norte de Italia'),
    'filter_tutto_nord' => array('it' => 'Tutto il Nord', 'en' => 'All North', 'fr' => 'Tout le Nord', 'es' => 'Todo el Norte'),
    'filter_centro_label' => array('it' => 'Centro Italia', 'en' => 'Central Italy', 'fr' => 'Italie Centrale', 'es' => 'Centro de Italia'),
    'filter_tutto_centro' => array('it' => 'Tutto il Centro', 'en' => 'All Centre', 'fr' => 'Tout le Centre', 'es' => 'Todo el Centro'),
    'filter_sud_label' => array('it' => 'Sud e Isole', 'en' => 'South &amp; Islands', 'fr' => 'Sud et &Icirc;les', 'es' => 'Sur e Islas'),
    'filter_tutto_sud' => array('it' => 'Tutto il Sud', 'en' => 'All South', 'fr' => 'Tout le Sud', 'es' => 'Todo el Sur'),
    'filter_piemonte_liguria' => array('it' => 'Piemonte e Liguria', 'en' => 'Piedmont &amp; Liguria', 'fr' => 'Pi&eacute;mont et Ligurie', 'es' => 'Piamonte y Liguria'),
    'filter_marche_etc' => array('it' => 'Marche, Umbria, Abruzzo', 'en' => 'Marche, Umbria, Abruzzo', 'fr' => 'Marches, Ombrie, Abruzzes', 'es' => 'Marcas, Umbr&iacute;a, Abruzos'),
    'filter_molise_etc' => array('it' => 'Molise, Basilicata, Calabria', 'en' => 'Molise, Basilicata, Calabria', 'fr' => 'Molise, Basilicate, Calabre', 'es' => 'Molise, Basilicata, Calabria'),
    'filter_estero' => array('it' => 'Estero', 'en' => 'International', 'fr' => 'International', 'es' => 'Internacional'),
    'filter_francia' => array('it' => 'Francia', 'en' => 'France', 'fr' => 'France', 'es' => 'Francia'),
    'filter_spagna' => array('it' => 'Spagna', 'en' => 'Spain', 'fr' => 'Espagne', 'es' => 'Espa&ntilde;a'),
    // PATCH 2026-11-07 marco — TEMA CASTING FILTRI
    'filter_italia' => array('it' => '&#127470;&#127481; Italia', 'en' => '&#127470;&#127481; Italy', 'fr' => '&#127470;&#127481; Italie', 'es' => '&#127470;&#127481; Italia'),
    'filter_germania' => array('it' => '&#127465;&#127466; Germania', 'en' => '&#127465;&#127466; Germany', 'fr' => '&#127465;&#127466; Allemagne', 'es' => '&#127465;&#127466; Alemania'),
    'filter_paese_label' => array('it' => 'Paese', 'en' => 'Country', 'fr' => 'Pays', 'es' => 'Pa&iacute;s'),
    'filter_zona_label' => array('it' => 'Zona', 'en' => 'Area', 'fr' => 'Zone', 'es' => 'Zona'),
    'badge_paese_germania' => array('it' => '&#127465;&#127466; Germania', 'en' => '&#127465;&#127466; Germany', 'fr' => '&#127465;&#127466; Allemagne', 'es' => '&#127465;&#127466; Alemania'),
    'filter_uk' => array('it' => 'Regno Unito', 'en' => 'United Kingdom', 'fr' => 'Royaume-Uni', 'es' => 'Reino Unido'),
    'filter_altri' => array('it' => 'Altri Paesi', 'en' => 'Other Countries', 'fr' => 'Autres Pays', 'es' => 'Otros Pa&iacute;ses'),
    'scopri' => array('it' => 'Scopri', 'en' => 'Discover', 'fr' => 'D&eacute;couvrir', 'es' => 'Descubrir'),
    'no_casting_zona' => array('it' => 'Nessun casting attivo per questa zona.', 'en' => 'No active castings for this area.', 'fr' => 'Aucun casting actif pour cette zone.', 'es' => 'No hay castings activos para esta zona.'),
    'no_casting' => array('it' => 'Nessun casting attivo al momento.', 'en' => 'No active castings at the moment.', 'fr' => 'Aucun casting actif pour le moment.', 'es' => 'No hay castings activos en este momento.'),
    'vedi_tutti' => array('it' => 'Vedi tutti i casting', 'en' => 'View all castings', 'fr' => 'Voir tous les castings', 'es' => 'Ver todos los castings'),
    'prev' => array('it' => 'Precedente', 'en' => 'Previous', 'fr' => 'Pr&eacute;c&eacute;dent', 'es' => 'Anterior'),
    'next' => array('it' => 'Successivo', 'en' => 'Next', 'fr' => 'Suivant', 'es' => 'Siguiente'),
    // PATCH 2026-10-21 marco — ticket #706: link "Le mie candidature"
    // 04/12/2026 ticket #1185 — link alla sezione Free Test (Student Program)
    'free_test_link' => array('it' => 'Free Test Studenti (Senza Compenso)', 'en' => 'Student Free Tests (Unpaid)', 'fr' => 'Free Tests Étudiants (Non Rémunérés)', 'es' => 'Free Tests de Estudiantes (Sin Remuneración)'),
    'my_apps' => array('it' => 'Hai già inviato candidature? Controllale o ritirale', 'en' => 'Already applied? Check or withdraw your applications', 'fr' => 'Vous avez déjà postulé ? Consultez ou retirez vos candidatures', 'es' => '¿Ya te has presentado? Consulta o retira tus candidaturas'),
    // PATCH 2026-05-22 marco — filtro lingua
    'filter_lingua_label' => array('it' => 'Lingua', 'en' => 'Language', 'fr' => 'Langue', 'es' => 'Idioma'),
    'filter_lingua_all'   => array('it' => 'Tutte le lingue', 'en' => 'All languages', 'fr' => 'Toutes langues', 'es' => 'Todos los idiomas'),
    'filter_lingua_it'    => array('it' => '🇮🇹 Italiano',   'en' => '🇮🇹 Italian',    'fr' => '🇮🇹 Italien',    'es' => '🇮🇹 Italiano'),
    'filter_lingua_en'    => array('it' => '🇬🇧 Inglese',    'en' => '🇬🇧 English',    'fr' => '🇬🇧 Anglais',    'es' => '🇬🇧 Inglés'),
    'filter_lingua_fr'    => array('it' => '🇫🇷 Francese',   'en' => '🇫🇷 French',     'fr' => '🇫🇷 Français',   'es' => '🇫🇷 Francés'),
    'filter_lingua_es'    => array('it' => '🇪🇸 Spagnolo',   'en' => '🇪🇸 Spanish',    'fr' => '🇪🇸 Espagnol',   'es' => '🇪🇸 Español'),
    'filter_lingua_de'    => array('it' => '🇩🇪 Tedesco',    'en' => '🇩🇪 German',     'fr' => '🇩🇪 Allemand',   'es' => '🇩🇪 Alemán'),
    'filter_lingua_multi' => array('it' => '🌐 Multilingua', 'en' => '🌐 Multilingual','fr' => '🌐 Multilingue', 'es' => '🌐 Multilingüe'),
    // PATCH 2026-09-11 marco — menu paese-di-casa per lingua (TEMA-CASTING-PAESE-LINGUA)
    'filter_svizzera'            => array('it' => 'Svizzera', 'en' => 'Switzerland', 'fr' => 'Suisse', 'es' => 'Suiza'),
    'filter_tutti_paesi'         => array('it' => 'Tutti i paesi', 'en' => 'All countries', 'fr' => 'Tous les pays', 'es' => 'Todos los pa&iacute;ses'),
    'filter_international_group'=> array('it' => 'Internazionale', 'en' => 'International', 'fr' => 'International', 'es' => 'Internacional'),
    'home_country_title'         => array('it' => '', 'en' => 'Castings in the UK', 'fr' => 'Castings en France', 'es' => 'Castings en España'),
    'home_country_empty'         => array('it' => '', 'en' => 'No active castings in the UK at the moment.', 'fr' => 'Aucun casting en France en ce moment.', 'es' => 'No hay castings en España en este momento.'),
    'home_rest_title'            => array('it' => '', 'en' => 'Internationally', 'fr' => 'À l\'international', 'es' => 'En el extranjero'),
    // PATCH 2026-09-11 marco — badge paese sul card, letto SEMPRE dall'originale italiano (punto 5)
    'badge_paese_italia'         => array('it' => '🇮🇹 Italia', 'en' => '🇮🇹 Italy', 'fr' => '🇮🇹 Italie', 'es' => '🇮🇹 Italia'),
    'badge_paese_francia'        => array('it' => '🇫🇷 Francia', 'en' => '🇫🇷 France', 'fr' => '🇫🇷 France', 'es' => '🇫🇷 Francia'),
    'badge_paese_spagna'         => array('it' => '🇪🇸 Spagna', 'en' => '🇪🇸 Spain', 'fr' => '🇪🇸 Espagne', 'es' => '🇪🇸 España'),
    'badge_paese_svizzera'       => array('it' => '🇨🇭 Svizzera', 'en' => '🇨🇭 Switzerland', 'fr' => '🇨🇭 Suisse', 'es' => '🇨🇭 Suiza'),
    'badge_paese_uk'             => array('it' => '🇬🇧 Regno Unito', 'en' => '🇬🇧 United Kingdom', 'fr' => '🇬🇧 Royaume-Uni', 'es' => '🇬🇧 Reino Unido'),
    'badge_paese_internazionale' => array('it' => '🌍 Internazionale', 'en' => '🌍 International', 'fr' => '🌍 International', 'es' => '🌍 Internacional'),
);

toa_component('header');
?>

<style>
/* RESET E BASE - DARK THEME */
.casting-wrapper {
    max-width: 100%;
    margin: 0;
    padding: 140px 8px 60px;
    font-family: var(--font-body);
}
/* HEADER */
.casting-hero {
    text-align: center;
    padding: 20px 8px;
    border-bottom: 1px solid var(--gray-2);
    margin-bottom: 20px;
}
.casting-hero h1 {
    font-family: var(--font-display);
    font-size: 24px;
    font-weight: 900;
    text-transform: uppercase;
    letter-spacing: 1px;
    margin-bottom: 8px;
    color: var(--white);
}
.casting-hero p {
    font-size: 11px;
    color: var(--gray-4);
    text-transform: uppercase;
    letter-spacing: 0.5px;
}
/* SOCIAL BOX */
.casting-my-apps { text-align: center; margin: 0 0 16px; font-size: 14px; }
.casting-my-apps a { color: inherit; text-decoration: underline; }
.social-box {
    background: var(--gray-1);
    border: 1px solid var(--gray-2);
    padding: 16px;
    margin: 20px 8px;
    text-align: center;
}
.social-box p {
    font-size: 12px;
    margin-bottom: 12px;
    text-transform: uppercase;
    letter-spacing: 0.3px;
    color: var(--gray-5);
}
.social-buttons {
    display: flex;
    gap: 4px;
    justify-content: center;
}
.social-btn {
    flex: 1;
    max-width: 100px;
    padding: 8px 4px;
    background: var(--white);
    color: var(--black);
    text-decoration: none;
    font-size: 10px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.3px;
    border: 1px solid var(--white);
    transition: all 0.2s;
}
.social-btn:hover {
    background: var(--accent);
    border-color: var(--accent);
    color: var(--black);
}
/* FILTRO REGIONI */
.region-filter-container {
    display: flex;
    flex-wrap: wrap;
    justify-content: center;
    align-items: flex-end;
    gap: 14px 16px;
    margin: 30px 8px 28px;
}
.casting-filter-field {
    display: flex;
    flex-direction: column;
    gap: 8px;
    flex: 1 1 220px;
    max-width: 320px;
    text-align: center;
}
.casting-filter-label {
    font-size: 10px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 1px;
    color: var(--gray-4, #555);
}
.casting-select {
    width: 100%;
    padding: 12px;
    font-size: 13px;
    border: 1px solid var(--gray-2);
    background: var(--gray-1);
    color: var(--white);
    text-transform: uppercase;
    font-weight: 600;
    cursor: pointer;
    -webkit-appearance: none;
    appearance: none;
    background-image: url("data:image/svg+xml;charset=UTF-8,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='white' stroke-width='2'%3e%3cpolyline points='6 9 12 15 18 9'/%3e%3c/svg%3e");
    background-repeat: no-repeat;
    background-position: right 12px center;
    background-size: 16px;
    padding-right: 36px;
}
.casting-select option {
    background: var(--black);
    color: var(--white);
}
.casting-select:focus {
    outline: none;
    border-color: var(--accent);
}
/* PATCH 2026-05-22 marco — filtro lingua pill */
.language-filter-wrap {
    text-align: center;
    margin: 0 8px 28px;
}
.language-filter-label {
    font-size: 10px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 1px;
    color: var(--gray-4, #555);
    margin-bottom: 10px;
    display: block;
}
.language-filter-pills {
    display: flex;
    gap: 8px;
    justify-content: center;
    flex-wrap: wrap;
}
.langue-btn {
    padding: 6px 14px;
    background: rgba(255,255,255,0.04);
    border: 1px solid rgba(255,255,255,0.1);
    border-radius: 100px;
    color: #888;
    font-size: 12px;
    font-weight: 600;
    cursor: pointer;
    text-decoration: none;
    transition: all 0.18s;
    letter-spacing: 0.2px;
    white-space: nowrap;
    display: inline-block;
}
.langue-btn:hover {
    border-color: rgba(200,255,0,0.35);
    color: #c8ff00;
    background: rgba(200,255,0,0.06);
}
.langue-btn.active {
    border-color: #c8ff00;
    color: #c8ff00;
    background: rgba(200,255,0,0.1);
}
/* PATCH 2026-05-22 marco — badge lingua sul card */
.casting-badge-lingua {
    position: absolute;
    top: 14px;
    right: 14px;
    z-index: 2;
    background: rgba(0,0,0,0.6);
    backdrop-filter: blur(10px);
    -webkit-backdrop-filter: blur(10px);
    padding: 4px 8px;
    border-radius: 100px;
    font-size: 14px;
    border: 1px solid rgba(255,255,255,0.15);
    line-height: 1.2;
}
/* PATCH 2026-09-11 marco — titoli dei due blocchi (paese di casa / resto) FR-ES home */
.casting-block-title {
    font-family: var(--font-display);
    font-size: 16px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 1px;
    color: var(--white);
    margin: 32px 20px 16px;
}
.casting-block-empty {
    color: rgba(255,255,255,0.5);
    font-size: 13px;
    margin: 0 20px 24px;
}
/* === CASTING CARDS REDESIGN === */
.casting-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 24px;
    padding: 0 20px;
}
.casting-item {
    display: block;
    text-decoration: none;
    color: #fff;
    border-radius: 16px;
    overflow: hidden;
    background: #111;
    border: 1px solid rgba(255,255,255,0.06);
    transition: transform 0.35s cubic-bezier(.2,.8,.3,1), box-shadow 0.35s;
    position: relative;
}
.casting-item:hover {
    transform: translateY(-6px);
    box-shadow: 0 20px 50px rgba(0,0,0,0.5);
    border-color: rgba(255,255,255,0.12);
}
/* THUMB */
.casting-thumb {
    position: relative;
    aspect-ratio: 4/3;
    overflow: hidden;
}
.casting-thumb img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    object-position: center 15%; /* FIX 2026-09-25 marco: teste tagliate */
    transition: transform 0.5s cubic-bezier(.2,.8,.3,1);
}
.casting-item:hover .casting-thumb img {
    transform: scale(1.06);
}
.casting-thumb::after {
    content: "";
    position: absolute;
    bottom: 0;
    left: 0;
    right: 0;
    height: 50%;
    background: linear-gradient(to top, rgba(0,0,0,0.6), transparent);
    pointer-events: none;
}
.casting-thumb-placeholder {
    width: 100%;
    height: 100%;
    display: flex;
    align-items: center;
    justify-content: center;
    background: #1a1a1a;
    color: #333;
    font-size: 14px;
    letter-spacing: 3px;
}
/* BADGE LOCATION */
.casting-badge {
    position: absolute;
    top: 14px;
    left: 14px;
    z-index: 2;
    background: rgba(0,0,0,0.55);
    backdrop-filter: blur(10px);
    -webkit-backdrop-filter: blur(10px);
    padding: 5px 14px;
    border-radius: 100px;
    font-size: 11px;
    font-weight: 600;
    letter-spacing: 1.2px;
    text-transform: uppercase;
    color: #fff;
    border: 1px solid rgba(255,255,255,0.12);
}
/* INFO */
.casting-info {
    padding: 22px 20px 20px;
}
.casting-title {
    font-family: var(--font-display, Georgia, serif);
    font-size: 18px;
    font-weight: 400;
    line-height: 1.35;
    margin-bottom: 8px;
    color: #fff;
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}
.casting-description {
    font-size: 13px;
    color: rgba(255,255,255,0.5);
    margin-bottom: 4px;
    text-transform: capitalize;
}
.casting-meta-row {
    display: flex;
    gap: 16px;
    margin-bottom: 16px;
}
.casting-meta-item {
    font-size: 12px;
    color: rgba(255,255,255,0.45);
    display: flex;
    align-items: center;
    gap: 5px;
}
.casting-meta-item strong {
    color: rgba(255,255,255,0.7);
    font-weight: 500;
}
/* FOOTER */
.casting-footer {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding-top: 14px;
    border-top: 1px solid rgba(255,255,255,0.08);
}
.casting-date {
    font-size: 12px;
    color: rgba(255,255,255,0.4);
    letter-spacing: 0.3px;
}
.casting-link {
    font-size: 12px;
    color: #c8ff00;
    font-weight: 600;
    letter-spacing: 1.5px;
    text-transform: uppercase;
    transition: letter-spacing 0.3s;
}
.casting-item:hover .casting-link {
    letter-spacing: 2.5px;
}
/* RESPONSIVE */
/* === PAGINATION === */
.casting-pagination {
    display: flex;
    justify-content: center;
    align-items: center;
    gap: 8px;
    margin: 48px 0 32px;
    padding: 0 20px;
    flex-wrap: wrap;
}
.casting-pagination .page-numbers {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-width: 44px;
    height: 44px;
    padding: 0 14px;
    border-radius: 10px;
    background: rgba(255,255,255,0.06);
    border: 1px solid rgba(255,255,255,0.1);
    color: #aaa;
    font-size: 15px;
    font-weight: 500;
    text-decoration: none;
    transition: all 0.2s ease;
}
.casting-pagination .page-numbers:hover {
    background: rgba(200,255,0,0.12);
    border-color: rgba(200,255,0,0.3);
    color: #c8ff00;
}
.casting-pagination .page-numbers.current {
    background: #c8ff00;
    border-color: #c8ff00;
    color: #000;
    font-weight: 700;
}
.casting-pagination .page-numbers.dots {
    background: transparent;
    border-color: transparent;
    cursor: default;
    min-width: 30px;
    padding: 0 4px;
}
.casting-pagination .next,
.casting-pagination .prev {
    padding: 0 20px;
    font-weight: 600;
    letter-spacing: 0.5px;
    text-transform: uppercase;
    font-size: 13px;
}
@media (max-width: 900px) {
    .casting-grid {
        grid-template-columns: repeat(2, 1fr);
        gap: 16px;
    }
}
@media (max-width: 560px) {
    .casting-grid {
        grid-template-columns: 1fr;
        gap: 14px;
    }
    .casting-title {
        font-size: 16px;
    }
    .casting-info {
        padding: 18px 16px 16px;
    }
}
</style>

<div class="casting-wrapper">

    <!-- HEADER -->
    <div class="casting-hero">
        <h1><?php echo $_t($t['hero_title']); ?></h1>
        <p><?php echo $_t($t['hero_sub']); ?></p>
    </div>

    <p class="casting-my-apps"><a href="https://toagency.it/crm_toagency/le-mie-candidature-richiedi.php?lang=<?php echo esc_attr($lang); ?>" rel="noopener"><?php echo $_t($t['my_apps']); ?> &rarr;</a></p>
    <?php // 04/12/2026 ticket #1185 — link alla sezione Free Test (solo se la pagina /free-test/ e' pubblicata)
    $toa_ft_page = get_page_by_path('free-test');
    if ($toa_ft_page && $toa_ft_page->post_status === 'publish') :
        $toa_ft_tid = (int) apply_filters('wpml_object_id', $toa_ft_page->ID, 'page', false, $lang);
        $toa_ft_href = ($toa_ft_tid && get_post_status($toa_ft_tid) === 'publish') ? get_permalink($toa_ft_tid)
            : ($lang === 'it' ? get_permalink($toa_ft_page->ID) : add_query_arg('lang', $lang, get_permalink($toa_ft_page->ID))); ?>
    <p class="casting-my-apps"><a href="<?php echo esc_url($toa_ft_href); ?>"><?php echo $_t($t['free_test_link']); ?> &rarr;</a></p>
    <?php endif; ?>

    <!-- SOCIAL -->
    <div class="social-box">
        <p class="social-box-title"><?php echo $_t($t['social_title']); ?></p>
        <p class="social-box-sub"><?php echo $_t($t['social_sub']); ?></p>
        <div class="social-buttons">
            <a href="https://toagency.it/itacommunities/" class="social-btn" target="_blank">
                <span class="social-btn-name">WhatsApp</span>
                <span class="social-btn-desc"><?php echo $_t($t['wa_desc']); ?></span>
            </a>
            <a href="https://www.instagram.com/toagency/" class="social-btn" target="_blank">
                <span class="social-btn-name">Instagram</span>
                <span class="social-btn-desc"><?php echo $_t($t['ig_desc']); ?></span>
            </a>
            <?php // PATCH 2026-10-05 marco — ticket #497: Telegram, pagina CRM mostra prima i canali del paese e sotto tutti gli altri
            $tg_iso = array('it'=>'IT','en'=>'GB','fr'=>'FR','es'=>'ES'); ?>
            <a href="https://toagency.it/crm_toagency/onboarding-community.php?lang=<?php echo esc_attr($lang); ?>&amp;paese=<?php echo isset($tg_iso[$lang]) ? $tg_iso[$lang] : 'IT'; ?>" class="social-btn" target="_blank" rel="noopener">
                <span class="social-btn-name">Telegram</span>
                <span class="social-btn-desc"><?php echo $_t($t['tg_desc']); ?></span>
            </a>
            <a href="https://www.facebook.com/groups/hostessmodelscastingcalls" class="social-btn" target="_blank">
                <span class="social-btn-name">Facebook</span>
                <span class="social-btn-desc"><?php echo $_t($t['fb_desc']); ?></span>
            </a>
        </div>
    </div>

    <!-- FILTRO REGIONI -->
    <?php
    $current_region = isset($_GET['regione']) ? sanitize_text_field($_GET['regione']) : '';
    // PATCH 2026-05-22 marco — lettura filtro lingua
    $current_lingua = isset($_GET['lingua']) ? sanitize_text_field($_GET['lingua']) : '';
    $valid_lingue   = array('it','en','fr','es','de','multi');
    if (!in_array($current_lingua, $valid_lingue, true)) $current_lingua = '';
    $base_url = get_permalink();

    // PATCH 2026-09-11 marco — paese "di casa" per lingua di visualizzazione (TEMA-CASTING-PAESE-LINGUA)
    // (resta solo per il blocco "paese di casa" in cima alla griglia FR/ES/EN)
    $home_country_by_lang = array('fr' => 'francia', 'es' => 'spagna', 'en' => 'uk');
    $home_country = isset($home_country_by_lang[$lang]) ? $home_country_by_lang[$lang] : '';

    // PATCH 2026-11-07 marco — TEMA CASTING FILTRI: lingua + paese in alto (stessa riga), Italia con menu zone,
    // niente voci vuote (lingue/paesi senza casting non compaiono), nessun paese "al centro".
    $italian_regions = array('italia','nord-italia','centro-italia','sud-isole','lombardia','piemonte-liguria','triveneto','emilia-romagna','lazio','toscana','centro','campania','puglia','sud','sicilia','sardegna');
    $in_italy        = in_array($current_region, $italian_regions, true);
    $current_country = $in_italy ? 'italia' : $current_region;
    $toa_filter_url  = function ($region, $lingua) use ($base_url) {
        $q = array();
        if ($region) $q['regione'] = $region;
        if ($lingua) $q['lingua']  = $lingua;
        return $q ? add_query_arg($q, $base_url) : $base_url;
    };

    // Disponibilita': quali lingue e paesi hanno almeno un casting pubblicato (cache 10 minuti).
    $toa_avail = get_transient('toa_casting_avail_v2');
    if (!is_array($toa_avail)) {
        global $wpdb;
        $casting_tt = (int) $wpdb->get_var($wpdb->prepare(
            "SELECT tt.term_taxonomy_id FROM {$wpdb->term_taxonomy} tt
             INNER JOIN {$wpdb->terms} t ON t.term_id = tt.term_id
             WHERE tt.taxonomy = 'category' AND t.slug = %s LIMIT 1",
            'casting'
        ));
        $toa_has = function ($slugs) use ($wpdb, $casting_tt) {
            if (!$casting_tt) return false;
            $ph     = implode(',', array_fill(0, count($slugs), '%s'));
            $tt_ids = $wpdb->get_col($wpdb->prepare(
                "SELECT tt.term_taxonomy_id FROM {$wpdb->term_taxonomy} tt
                 INNER JOIN {$wpdb->terms} t ON t.term_id = tt.term_id
                 WHERE tt.taxonomy = 'category' AND t.slug IN ($ph)",
                $slugs
            ));
            if (empty($tt_ids)) return false;
            $in = implode(',', array_map('intval', $tt_ids));
            return (bool) $wpdb->get_var($wpdb->prepare(
                "SELECT tr1.object_id FROM {$wpdb->term_relationships} tr1
                 INNER JOIN {$wpdb->term_relationships} tr2 ON tr1.object_id = tr2.object_id
                 INNER JOIN {$wpdb->posts} p ON p.ID = tr1.object_id
                 WHERE tr1.term_taxonomy_id = %d AND tr2.term_taxonomy_id IN ($in)
                 AND p.post_type = 'post' AND p.post_status = 'publish' LIMIT 1",
                $casting_tt
            ));
        };
        $toa_avail = array('lingua' => array(), 'paese' => array());
        foreach ($valid_lingue as $lc) {
            $toa_avail['lingua'][$lc] = $toa_has(array('lingua-' . $lc));
        }
        // PATCH 2026-11-07 marco — TEMA CASTING LINGUA: i casting NON hanno il tag lingua-*; senza tag = italiano.
        // Quindi "Italiano" e' disponibile anche se esiste almeno un casting senza alcun tag lingua.
        if (!$toa_avail['lingua']['it'] && $casting_tt) {
            $lingua_tt_ids = $wpdb->get_col("SELECT tt.term_taxonomy_id FROM {$wpdb->term_taxonomy} tt
                 INNER JOIN {$wpdb->terms} t ON t.term_id = tt.term_id
                 WHERE tt.taxonomy = 'category' AND t.slug LIKE 'lingua-%'");
            $excl = empty($lingua_tt_ids) ? '' : "AND p.ID NOT IN (SELECT tr2.object_id FROM {$wpdb->term_relationships} tr2 WHERE tr2.term_taxonomy_id IN (" . implode(',', array_map('intval', $lingua_tt_ids)) . "))";
            $toa_avail['lingua']['it'] = (bool) $wpdb->get_var($wpdb->prepare(
                "SELECT p.ID FROM {$wpdb->posts} p
                 INNER JOIN {$wpdb->term_relationships} tr ON tr.object_id = p.ID AND tr.term_taxonomy_id = %d
                 WHERE p.post_type = 'post' AND p.post_status = 'publish' $excl LIMIT 1",
                $casting_tt
            ));
        }
        $paese_cats = array(
            'francia'        => array('francia'),
            'spagna'         => array('spagna'),
            'uk'             => array('regno-unito', 'uk'),
            'germania'       => array('germania', 'germany'),
            'svizzera'       => array('svizzera'),
            'internazionale' => array('internazionale', 'estero'),
        );
        foreach ($paese_cats as $pk => $cats) {
            $toa_avail['paese'][$pk] = $toa_has($cats);
        }
        set_transient('toa_casting_avail_v2', $toa_avail, 600);
    }

    // Paesi nel menu: Italia sempre, gli altri solo se hanno casting (o sono gia' selezionati).
    $country_flags = array('francia' => '🇫🇷', 'spagna' => '🇪🇸', 'uk' => '🇬🇧', 'svizzera' => '🇨🇭', 'internazionale' => '🌍');
    $country_menu_labels = array('italia' => $_t($t['filter_italia']));
    foreach (array('francia', 'spagna', 'uk', 'germania', 'svizzera', 'internazionale') as $pk) {
        if (!empty($toa_avail['paese'][$pk]) || $current_country === $pk) {
            $country_menu_labels[$pk] = (isset($country_flags[$pk]) ? $country_flags[$pk] . ' ' : '') . $_t($t['filter_' . ($pk === 'internazionale' ? 'altri' : $pk)]);
        }
    }

    // Zone d'Italia (mostrate solo dopo aver scelto Italia).
    $italy_zones = array(
        array($t['filter_nord'], array(
            'nord-italia' => $_t($t['filter_tutto_nord']), 'lombardia' => 'Lombardia',
            'piemonte-liguria' => $_t($t['filter_piemonte_liguria']), 'triveneto' => 'Triveneto',
            'emilia-romagna' => 'Emilia Romagna')),
        array($t['filter_centro_label'], array(
            'centro-italia' => $_t($t['filter_tutto_centro']), 'lazio' => 'Lazio', 'toscana' => 'Toscana',
            'centro' => $_t($t['filter_marche_etc']))),
        array($t['filter_sud_label'], array(
            'sud-isole' => $_t($t['filter_tutto_sud']), 'campania' => 'Campania', 'puglia' => 'Puglia',
            'sud' => $_t($t['filter_molise_etc']), 'sicilia' => 'Sicilia', 'sardegna' => 'Sardegna')),
    );

    // Lingue nel menu: solo quelle con casting (o la selezionata).
    $lingua_opts = array();
    foreach ($valid_lingue as $lc) {
        if (!empty($toa_avail['lingua'][$lc]) || $current_lingua === $lc) $lingua_opts[] = $lc;
    }
    ?>
    <div class="region-filter-container">
        <!-- LINGUA (in alto, prima del paese) -->
        <?php if (!empty($lingua_opts)) : ?>
        <label class="casting-filter-field">
            <span class="casting-filter-label"><?php echo $_t($t['filter_lingua_label']); ?></span>
            <select id="linguaFilter" class="casting-select" onchange="window.location.href=this.value">
                <option value="<?php echo esc_url($toa_filter_url($current_region, '')); ?>" <?php echo !$current_lingua ? 'selected' : ''; ?>><?php echo $_t($t['filter_lingua_all']); ?></option>
                <?php foreach ($lingua_opts as $lc) : ?>
                <option value="<?php echo esc_url($toa_filter_url($current_region, $lc)); ?>" <?php echo $current_lingua === $lc ? 'selected' : ''; ?>><?php echo $_t($t['filter_lingua_' . $lc]); ?></option>
                <?php endforeach; ?>
            </select>
        </label>
        <?php endif; ?>

        <!-- PAESE -->
        <label class="casting-filter-field">
            <span class="casting-filter-label"><?php echo $_t($t['filter_paese_label']); ?></span>
            <select id="countryFilter" class="casting-select" onchange="window.location.href=this.value">
                <option value="<?php echo esc_url($toa_filter_url('', $current_lingua)); ?>" <?php echo !$current_region ? 'selected' : ''; ?>><?php echo $_t($t['filter_tutti_paesi']); ?></option>
                <?php foreach ($country_menu_labels as $slug => $label) : ?>
                <option value="<?php echo esc_url($toa_filter_url($slug, $current_lingua)); ?>" <?php echo $current_country === $slug ? 'selected' : ''; ?>><?php echo $label; ?></option>
                <?php endforeach; ?>
            </select>
        </label>

        <!-- ZONE D'ITALIA (solo con Italia selezionata) -->
        <?php if ($in_italy) : ?>
        <label class="casting-filter-field">
            <span class="casting-filter-label"><?php echo $_t($t['filter_zona_label']); ?></span>
            <select id="regionFilter" class="casting-select" onchange="window.location.href=this.value">
                <option value="<?php echo esc_url($toa_filter_url('italia', $current_lingua)); ?>" <?php echo $current_region === 'italia' ? 'selected' : ''; ?>><?php echo $_t($t['filter_all']); ?></option>
                <?php foreach ($italy_zones as $zone_group) : ?>
                <optgroup label="<?php echo esc_attr($_t($zone_group[0])); ?>">
                    <?php foreach ($zone_group[1] as $zslug => $zlabel) : ?>
                    <option value="<?php echo esc_url($toa_filter_url($zslug, $current_lingua)); ?>" <?php echo $current_region === $zslug ? 'selected' : ''; ?>><?php echo $zlabel; ?></option>
                    <?php endforeach; ?>
                </optgroup>
                <?php endforeach; ?>
            </select>
        </label>
        <?php endif; ?>
    </div>

    <!-- GRIGLIA CASTING -->
    <?php
    // PAGINAZIONE
    $paged = (get_query_var('paged')) ? get_query_var('paged') : 1;

    // MAPPATURA FILTRI -> CATEGORIE WORDPRESS
    $region_mapping = array(
        'nord-italia'    => array('lombardia', 'piemonte', 'liguria', 'valle-daosta', 'veneto', 'trentino-alto-adige', 'fvg', 'emilia-romagna', 'tutta-italia'),
        'centro-italia'  => array('lazio', 'toscana', 'marche', 'umbria', 'abruzzo', 'tutta-italia'),
        'sud-isole'      => array('campania', 'puglia', 'molise', 'basilicata', 'calabria', 'sicilia', 'sardegna', 'tutta-italia'),
        'lombardia'      => array('lombardia', 'tutta-italia'),
        'piemonte-liguria' => array('piemonte', 'valle-daosta', 'liguria', 'tutta-italia'),
        'triveneto'      => array('veneto', 'trentino-alto-adige', 'friuli-venezia-giulia', 'tutta-italia'),
        'emilia-romagna' => array('emilia-romagna', 'tutta-italia'),
        'lazio'          => array('lazio', 'tutta-italia'),
        'toscana'        => array('toscana', 'tutta-italia'),
        'centro'         => array('marche', 'umbria', 'abruzzo', 'tutta-italia'),
        'campania'       => array('campania', 'tutta-italia'),
        'puglia'         => array('puglia', 'tutta-italia'),
        'sud'            => array('molise', 'basilicata', 'calabria', 'tutta-italia'),
        'sicilia'        => array('sicilia', 'tutta-italia'),
        'sardegna'       => array('sardegna', 'tutta-italia'),
        'francia'        => array('francia'),
        'spagna'         => array('spagna'),
        'svizzera'       => array('svizzera'),
        'uk'             => array('regno-unito', 'uk'),
        'germania'       => array('germania', 'germany'),
        'internazionale' => array('internazionale', 'estero'),
        // PATCH 2026-09-11 marco — voce aggregata "Italia" per i menu FR/ES/EN (tutte le regioni)
        'italia'         => array('lombardia', 'piemonte', 'liguria', 'valle-daosta', 'veneto', 'trentino-alto-adige', 'fvg', 'emilia-romagna', 'lazio', 'toscana', 'marche', 'umbria', 'abruzzo', 'campania', 'puglia', 'molise', 'basilicata', 'calabria', 'sicilia', 'sardegna', 'tutta-italia'),
    );

    // PATCH 2026-05-22 marco — mappa flag per badge sul card
    $lingua_flag_map = array(
        'lingua-it'    => '🇮🇹',
        'lingua-en'    => '🇬🇧',
        'lingua-fr'    => '🇫🇷',
        'lingua-es'    => '🇪🇸',
        'lingua-de'    => '🇩🇪',
        'lingua-multi' => '🌐',
    );

    // PATCH 2026-09-11 marco — helper WPML: il "paese" di un casting si legge SEMPRE dall'originale
    // italiano (mai dalla traduzione), perché WPML spesso non sincronizza la categoria paese sulle
    // traduzioni. Usato sia dal filtro (sotto) sia dal badge sulla card. Vedi TEMA-CASTING-PAESE-LINGUA punto 5.
    if (!function_exists('toa_casting_country_slug')) {
        function toa_casting_country_slug($post_id) {
            $it_id = apply_filters('wpml_object_id', $post_id, 'post', true, 'it');
            $cats  = wp_get_post_categories($it_id ? $it_id : $post_id, array('fields' => 'slugs'));
            $map = array(
                'francia'        => 'francia',
                'spagna'         => 'spagna',
                'svizzera'       => 'svizzera',
                'regno-unito'    => 'uk',
                'uk'             => 'uk',
                'germania'       => 'germania',
                'germany'        => 'germania',
                'internazionale' => 'internazionale',
                'estero'         => 'internazionale',
            );
            foreach ($map as $slug => $country) {
                if (in_array($slug, $cats, true)) {
                    return $country;
                }
            }
            return 'italia';
        }
    }
    if (!function_exists('toa_casting_region_post_ids')) {
        // Dati gli slug regione/paese, torna gli ID dei casting nella lingua $target_lang,
        // risalendo SEMPRE dalla categoria dell'originale italiano (stessa ragione sopra) —
        // così i vecchi link ?regione=... continuano a dare lo stesso risultato in ogni lingua.
        // FIX 2026-09-11 marco — il parametro 'lang' di WPML su WP_Query non è affidabile qui: senza
        // filtro esplicito, la query può includere una TRADUZIONE con categorie diverse dall'originale
        // (es. una traduzione francese taggata per errore "Francia", con l'originale italiano che
        // non lo è) — falso positivo. Per questo controlliamo la lingua post per post con l'API WPML,
        // tenendo SOLO i post che sono davvero l'originale italiano.
        function toa_casting_region_post_ids($slugs, $target_lang, $debug = false) {
            // FIX 2026-09-11-quater marco — via WP_Query/tax_query, WPML si reinserisce SEMPRE
            // (anche con 'lang'=>'all' e 'suppress_filters'=>true) e filtra i risultati in base
            // alla lingua della pagina corrente. Unica strada robusta: leggere le relazioni
            // categoria->post DIRETTAMENTE dal database, senza passare da WP_Query, poi
            // controllare la lingua di ogni post uno per uno con l'API ufficiale WPML.
            global $wpdb;
            $slugs = (array) $slugs;

            $casting_tt_id = $wpdb->get_var($wpdb->prepare(
                "SELECT tt.term_taxonomy_id FROM {$wpdb->term_taxonomy} tt
                 INNER JOIN {$wpdb->terms} t ON t.term_id = tt.term_id
                 WHERE tt.taxonomy = 'category' AND t.slug = %s LIMIT 1",
                'casting'
            ));
            if (!$casting_tt_id) {
                return array();
            }

            $slug_placeholders = implode(',', array_fill(0, count($slugs), '%s'));
            $slug_tt_ids = $wpdb->get_col($wpdb->prepare(
                "SELECT tt.term_taxonomy_id FROM {$wpdb->term_taxonomy} tt
                 INNER JOIN {$wpdb->terms} t ON t.term_id = tt.term_id
                 WHERE tt.taxonomy = 'category' AND t.slug IN ($slug_placeholders)",
                $slugs
            ));
            if (empty($slug_tt_ids)) {
                return array();
            }
            $slug_tt_ids_sql = implode(',', array_map('intval', $slug_tt_ids));

            $candidate_ids = $wpdb->get_col($wpdb->prepare(
                "SELECT tr1.object_id FROM {$wpdb->term_relationships} tr1
                 INNER JOIN {$wpdb->term_relationships} tr2 ON tr1.object_id = tr2.object_id
                 INNER JOIN {$wpdb->posts} p ON p.ID = tr1.object_id
                 WHERE tr1.term_taxonomy_id = %d
                 AND tr2.term_taxonomy_id IN ($slug_tt_ids_sql)
                 AND p.post_type = 'post' AND p.post_status = 'publish'",
                $casting_tt_id
            ));

            $ids = array();
            foreach ($candidate_ids as $post_id) {
                $post_id      = (int) $post_id;
                $lang_details = apply_filters('wpml_post_language_details', null, $post_id);
                $post_lang    = (is_array($lang_details) && !empty($lang_details['language_code'])) ? $lang_details['language_code'] : null;
                if ($post_lang !== 'it') {
                    continue; // tiene solo l'originale italiano, mai una traduzione
                }
                $translated_id = apply_filters('wpml_object_id', $post_id, 'post', false, $target_lang);
                if ($translated_id) {
                    $ids[] = (int) $translated_id;
                }
            }
            $ids = array_values(array_unique($ids));
            // 04/12/2026 ticket #1185 — niente Free Test (stanno solo in /free-test/)
            if (function_exists('toa_ft_post_ids_all')) $ids = array_values(array_diff($ids, toa_ft_post_ids_all()));
            return $ids;
        }
    }
    if (!function_exists('toa_casting_render_card')) {
        // Markup di UNA card casting. Estratta in funzione perché serve in due punti:
        // la griglia principale e il blocco "paese di casa" (FR/ES) qui sotto.
        function toa_casting_render_card($t, $_t, $lingua_flag_map) {
            $content = get_the_content();
            $titolo  = get_the_title();

            $quando = '';
            if (preg_match('/Quando:<\/strong>\s*<span[^>]*>([^<]+)<\/span>/i', $content, $matches)) {
                $quando = trim(strip_tags($matches[1]));
            }
            $budget = '';
            if (preg_match('/budget:<\/strong>\s*<span[^>]*>€\s*([^<]+)<\/span>/i', $content, $matches)) {
                $budget = trim($matches[1]);
            }
            $profilo = '';
            if (preg_match('/Genere:<\/strong>\s*([^<]+)/i', $content, $matches)) {
                $profilo = trim(strip_tags($matches[1]));
            }
            $titolo_pulito = preg_replace('/^[A-Z]{2,3}-[A-Z]{2}-\\d{3}\\s*[-\xe2\x80\x93\xe2\x80\x94]?\\s*/i', '', $titolo);
            $titolo_pulito = trim($titolo_pulito) ?: $titolo;

            // PATCH 2026-05-22 marco — badge lingua dal tag WP category
            $lingua_badge = '';
            $post_cats = wp_get_post_categories(get_the_ID(), array('fields' => 'slugs'));
            foreach ($lingua_flag_map as $slug => $flag) {
                if (in_array($slug, $post_cats)) {
                    $lingua_badge = $flag;
                    break;
                }
            }

            // PATCH 2026-09-11 marco — badge paese (non più città), letto dall'originale IT
            $paese_slug  = toa_casting_country_slug(get_the_ID());
            $paese_badge = $_t($t['badge_paese_' . $paese_slug]);
            ?>
            <!-- CARD CASTING -->
            <a href="<?php the_permalink(); ?>" class="casting-item">
                <div class="casting-thumb">
                    <?php if (has_post_thumbnail()) : ?>
                        <?php the_post_thumbnail('medium_large', array('alt' => esc_attr($titolo_pulito), 'loading' => 'lazy')); ?>
                    <?php else : ?>
                        <div class="casting-thumb-placeholder">TOAGENCY</div>
                    <?php endif; ?>
                    <span class="casting-badge"><?php echo esc_html($paese_badge); ?></span>
                    <?php if ($lingua_badge) : ?>
                        <span class="casting-badge-lingua"><?php echo $lingua_badge; ?></span>
                    <?php endif; ?>
                </div>
                <div class="casting-info">
                    <h3 class="casting-title"><?php echo esc_html($titolo_pulito); ?></h3>
                    <?php if ($profilo) : ?>
                        <div class="casting-description"><?php echo esc_html($profilo); ?></div>
                    <?php endif; ?>
                    <div class="casting-meta-row">
                        <?php if ($quando) : ?>
                            <span class="casting-meta-item">&#128197; <?php echo esc_html($quando); ?></span>
                        <?php endif; ?>
                        <?php if ($budget) : ?>
                            <span class="casting-meta-item">&#128176; &euro;<?php echo esc_html($budget); ?></span>
                        <?php endif; ?>
                    </div>
                    <div class="casting-footer">
                        <span class="casting-date"><?php echo get_the_date('j M Y'); ?></span>
                        <span class="casting-link"><?php echo $_t($t['scopri']); ?> &#8594;</span>
                    </div>
                </div>
            </a>
            <?php
        }
    }

    // PATCH 2026-09-11 marco — blocco "paese di casa" (FR/ES), solo home (nessun filtro) e pagina 1
    // PATCH 2026-09-12-sexies marco — stesso bypass totale di WP_Query del filtro principale
    // (vedi nota piu' sotto): niente WP_Query nemmeno qui, post per post via get_post().
    $show_home_block = $home_country && !$current_region && !$current_lingua && $paged == 1;
    if ($show_home_block) {
        $home_ids = toa_casting_region_post_ids($region_mapping[$home_country], $lang);
        $home_posts_all = array_values(array_filter(array_map('get_post', $home_ids)));
        $sessanta_giorni_fa = strtotime('-60 days');
        $home_posts_all = array_values(array_filter($home_posts_all, function ($p) use ($sessanta_giorni_fa) {
            return strtotime($p->post_date) >= $sessanta_giorni_fa;
        }));
        usort($home_posts_all, function ($a, $b) {
            return strtotime($b->post_date) <=> strtotime($a->post_date);
        });
        ?>
        <h2 class="casting-block-title"><?php echo esc_html($_t($t['home_country_title'])); ?></h2>
        <?php if (!empty($home_posts_all)) : ?>
            <div class="casting-grid casting-grid-home">
            <?php global $post; foreach ($home_posts_all as $post) :
                setup_postdata($post);
                toa_casting_render_card($t, $_t, $lingua_flag_map);
            endforeach; ?>
            </div>
        <?php else : ?>
            <p class="casting-block-empty"><?php echo esc_html($_t($t['home_country_empty'])); ?></p>
        <?php endif;
        wp_reset_postdata();
        ?>
        <h2 class="casting-block-title"><?php echo esc_html($_t($t['home_rest_title'])); ?></h2>
    <?php } ?>

    <div class="casting-grid">
    <?php
    // PREPARA LA QUERY
    $args = array(
        'posts_per_page' => 12,
        'paged'          => $paged,
        'orderby'        => 'date',
        'order'          => 'DESC'
    );

    // PATCH 2026-09-12-sexies marco — BYPASS TOTALE per il filtro regione/paese.
    // Qualcosa (mai identificato con certezza: cache/plugin) continuava ad aggiungere un post
    // estraneo ai risultati di WP_Query per questo filtro, ignorando ogni contromisura provata
    // (lang=all, suppress_filters, cache_results=false, posts_pre_query forzato, SQL sempre
    // diverso). Gli ID giusti (toa_casting_region_post_ids, verificati) sono affidabili: qui
    // evitiamo del tutto WP_Query per elencarli, prendendo i post uno per uno per ID e
    // paginando noi stessi — un singolo get_post() per ID non passa da nessun filtro di lista.
    $manual_mode      = false;
    $manual_posts     = array();
    $manual_max_pages = 1;

    if ($current_region && isset($region_mapping[$current_region])) {
        $matched_ids = toa_casting_region_post_ids($region_mapping[$current_region], $lang);

        if ($current_lingua) {
            // PATCH 2026-11-07 marco — TEMA CASTING LINGUA: nessun casting ha il tag lingua-*, quindi il filtro
            // restituiva sempre vuoto. Lingua = tag lingua-* se c'e', altrimenti la lingua WPML del post (IT per gli originali).
            $matched_ids = array_values(array_filter($matched_ids, function ($pid) use ($current_lingua) {
                $cats = wp_get_post_categories($pid, array('fields' => 'slugs'));
                $tagged = false;
                foreach ($cats as $cs) {
                    if (strpos($cs, 'lingua-') === 0) { $tagged = true; break; }
                }
                if ($tagged) return in_array('lingua-' . $current_lingua, $cats, true);
                $ld = apply_filters('wpml_post_language_details', null, $pid);
                $pl = (is_array($ld) && !empty($ld['language_code'])) ? $ld['language_code'] : 'it';
                return $pl === $current_lingua;
            }));
        }

        $manual_posts_all = array_values(array_filter(array_map('get_post', $matched_ids)));
        usort($manual_posts_all, function ($a, $b) {
            return strtotime($b->post_date) <=> strtotime($a->post_date);
        });

        $manual_mode      = true;
        $manual_max_pages = max(1, (int) ceil(count($manual_posts_all) / 12));
        $manual_posts     = array_slice($manual_posts_all, ($paged - 1) * 12, 12);
    } elseif ($current_lingua === 'it') {
        // PATCH 2026-11-07 marco — TEMA CASTING LINGUA: italiano = tag lingua-it oppure nessun tag lingua-*
        $args['tax_query'] = array(
            'relation' => 'AND',
            array('taxonomy' => 'category', 'field' => 'slug', 'terms' => 'casting'),
            array(
                'relation' => 'OR',
                array('taxonomy' => 'category', 'field' => 'slug', 'terms' => 'lingua-it'),
                array('taxonomy' => 'category', 'field' => 'slug', 'terms' => array('lingua-it','lingua-en','lingua-fr','lingua-es','lingua-de','lingua-multi'), 'operator' => 'NOT IN'),
            ),
        );
    } elseif ($current_lingua) {
        $args['tax_query'] = array(
            'relation' => 'AND',
            array('taxonomy' => 'category', 'field' => 'slug', 'terms' => 'casting'),
            array('taxonomy' => 'category', 'field' => 'slug', 'terms' => 'lingua-' . $current_lingua),
        );
    } else {
        // nessun filtro: query semplice per categoria casting (comportamento invariato)
        $args['category_name'] = 'casting';
    }

    if (!$manual_mode) {
        if (!empty($toa_ft_excl)) $args['post__not_in'] = $toa_ft_excl; // 04/12/2026 ticket #1185
        $casting_query = new WP_Query($args);
    }

    // LOOP CASTING
    if ($manual_mode) :
        if (!empty($manual_posts)) :
            global $post;
            foreach ($manual_posts as $post) :
                setup_postdata($post);
                toa_casting_render_card($t, $_t, $lingua_flag_map);
            endforeach;
            wp_reset_postdata();
        else : ?>
            <!-- NESSUN CASTING -->
            <div class="no-casting">
                <p><?php echo $_t($t['no_casting_zona']); ?></p>
                <p><a href="<?php echo $base_url; ?>"><?php echo $_t($t['vedi_tutti']); ?></a></p>
            </div>
        <?php endif;
    elseif ($casting_query->have_posts()) :
        while ($casting_query->have_posts()) : $casting_query->the_post();
            toa_casting_render_card($t, $_t, $lingua_flag_map);
        endwhile;
        wp_reset_postdata(); ?>

    <?php else : ?>
        <!-- NESSUN CASTING -->
        <div class="no-casting">
            <p>
                <?php
                if ($current_region || $current_lingua) {
                    echo $_t($t['no_casting_zona']);
                } else {
                    echo $_t($t['no_casting']);
                }
                ?>
            </p>
            <?php if ($current_region || $current_lingua) : ?>
                <p><a href="<?php echo $base_url; ?>"><?php echo $_t($t['vedi_tutti']); ?></a></p>
            <?php endif; ?>
        </div>
    <?php
        wp_reset_postdata();
    endif;
    ?>
    </div>

    <!-- PAGINAZIONE -->
    <?php $toa_display_max_pages = $manual_mode ? $manual_max_pages : $casting_query->max_num_pages; ?>
    <?php if ($toa_display_max_pages > 1) : ?>
    <div class="casting-pagination">
        <?php
        // PATCH 2026-05-22 marco — paginazione preserva regione + lingua
        $qs_pagina = array();
        if ($current_region) $qs_pagina[] = 'regione=' . $current_region;
        if ($current_lingua) $qs_pagina[] = 'lingua=' . $current_lingua;
        $pagination_args = array(
            'total'     => $toa_display_max_pages,
            'current'   => $paged,
            'prev_text' => $_t($t['prev']),
            'next_text' => $_t($t['next']),
            'type'      => 'plain',
            'end_size'  => 2,
            'mid_size'  => 2
        );
        if (!empty($qs_pagina)) {
            $pagination_args['format'] = '?paged=%#%&' . implode('&', $qs_pagina);
        }
        echo paginate_links($pagination_args);
        ?>
    </div>
    <?php endif; ?>

</div>

<?php toa_component('footer'); ?>
