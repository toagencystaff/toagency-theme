<?php
/**
 * Schema markup avanzato — TOAgency
 * FIX 2026-05-30 marco — schema-markup #33
 *
 * 1) wpseo_schema_organization → arricchisce il grafo Yoast (address, phone, email, priceRange, areaServed, contactPoint)
 * 2) wp_head Service           → nodo Service su 5 pagine servizio
 * 3) (tolto 08/11/2026) JobPosting generico su /collabora/ — i JobPosting veri sono sui singoli casting
 *
 * NON duplica Organization: si aggancia al grafo Yoast esistente via filtro.
 *
 * NB: le chiavi di $map sono i basename reali dei template (verificati via wp-cli _wp_page_template):
 *     hostess-steward → page-hostess.php ; b2bservices → page-services.php
 */

if ( ! defined( 'ABSPATH' ) ) exit;

// === Helper: basename del template corrente ===
function _toa_schema_tpl() {
    static $cached = null;
    if ( $cached !== null ) return $cached;
    $full   = get_page_template();
    $cached = $full ? basename( $full ) : '';
    return $cached;
}


// === 1) ORGANIZATION — arricchisce il nodo Yoast ===
add_filter( 'wpseo_schema_organization', function ( $data ) {
    $data['@type']      = [ 'Organization', 'ProfessionalService' ];
    // 01/12/2026 TEMA ChatGpt — stesso nome del marchio e dei nodi #localbusiness negli articoli città (Yoast stampava «TOAGENCY»)
    $data['name']       = 'TOAgency';
    // 2026-10-15 (TEMA LP-FRANCIA) — sulla landing Ads FR niente numero di telefono (richiesta Marco): solo email france@
    $__toa_nophone = ( _toa_schema_tpl() === 'page-landing-ads.php' && function_exists('toa_current_lang') && toa_current_lang() === 'fr' );
    if ( ! $__toa_nophone ) { $data['telephone'] = '+39 351 789 9225'; }
    $data['email']      = 'info@toagency.it';
    $data['priceRange'] = '€€€';
    // 27/11/2026 TEMA SEO AI EVENTI 2 (fase 4): due sedi (Torino e Parigi) e anno di fondazione, come nella presentazione agenzia («dal 2009 · Torino e Parigi»)
    $data['foundingDate'] = '2009';
    $data['address']    = [
        [
            '@type'           => 'PostalAddress',
            'streetAddress'   => 'Via Cavour, 21',
            'addressLocality' => 'Torino',
            'addressRegion'   => 'TO',
            'postalCode'      => '10123',
            'addressCountry'  => 'IT',
        ],
        [
            '@type'           => 'PostalAddress',
            'addressLocality' => 'Paris',
            'addressCountry'  => 'FR',
        ],
    ];
    $data['areaServed'] = [
        [ '@type' => 'Country', 'name' => 'Italy' ],
        [ '@type' => 'Country', 'name' => 'France' ],
        [ '@type' => 'Country', 'name' => 'Spain' ],
        [ '@type' => 'Country', 'name' => 'United Kingdom' ],
        [ '@type' => 'Country', 'name' => 'Germany' ],
        [ '@type' => 'Country', 'name' => 'Monaco' ],
        [ '@type' => 'Country', 'name' => 'Belgium' ],
        [ '@type' => 'Country', 'name' => 'Switzerland' ],
        [ '@type' => 'Country', 'name' => 'Portugal' ],
    ];
    $data['contactPoint'] = [ array_merge( [
        '@type'             => 'ContactPoint',
        'contactType'       => 'customer service',
        'availableLanguage' => [ 'Italian', 'English', 'French', 'Spanish' ],
    ], $__toa_nophone ? [ 'email' => 'france@toagency.it' ] : [ 'telephone' => '+39 351 789 9225' ] ) ];
    // 2026-09-16 marco -- sameAs profili social ufficiali (chat TEMA SEO-AI)
    $data['sameAs'] = [
        'https://www.facebook.com/toagency/',
        'https://www.instagram.com/toagency/',
        // 01/12/2026 TEMA ChatGpt — scheda Google verificata (Via Cavour 21, 4,7 stelle): collega sito e Maps come stessa azienda
        'https://www.google.com/maps?cid=14372543237259412849',
    ];
    return $data;
} );


// === 2) SERVICE — pagine servizio ===
add_action( 'wp_head', function () {
    if ( is_admin() ) return;

    $org = 'https://toagency.it/#organization';

    $map = [
        'page-models3.php' => [
            'name'        => 'Selezione e casting modelli',
            'serviceType' => 'Model & Talent Casting',
            'description' => 'Selezione professionale di modelli per campagne pubblicitarie, sfilate, eventi e produzioni video. Talent pool con oltre 20.000 profili verificati in Italia ed Europa.',
            'url'         => home_url( '/models/' ),
        ],
        'page-hostess-eventi20.php' => [
            'name'        => 'Hostess e steward per eventi',
            'serviceType' => 'Event Staffing',
            'description' => 'Fornitura di hostess, steward e personale eventi per fiere, congressi, lanci di prodotto e attività di promoter in Italia ed Europa.',
            'url'         => home_url( '/hostess-steward/' ),
        ],
        'page-actors3.php' => [
            'name'        => 'Attori per spot pubblicitari e produzioni',
            'serviceType' => 'Commercial & Film Casting',
            'description' => 'Casting di attori professionisti per spot pubblicitari, video istituzionali, produzioni cinematografiche e teatrali.',
            'url'         => home_url( '/actors/' ),
        ],
        'page-visuals.php' => [
            'name'        => 'Produzione visual e contenuti fotografici',
            'serviceType' => 'Visual Production',
            'description' => 'Produzione di contenuti fotografici e visual per campagne di comunicazione, lookbook, e-commerce e social media.',
            'url'         => home_url( '/visuals/' ),
        ],
        'page-services.php' => [
            'name'        => 'Servizi B2B — Casting e talent management',
            'serviceType' => 'B2B Talent Management',
            'description' => 'Servizi completi di casting, selezione talent e gestione contrattuale per brand, agenzie creative e case di produzione.',
            'url'         => home_url( '/b2bservices/' ),
        ],
    ];

    $tpl = _toa_schema_tpl();
    if ( ! isset( $map[ $tpl ] ) ) return;
    $s = $map[ $tpl ];

    $schema = [
        '@context'    => 'https://schema.org',
        '@type'       => 'Service',
        '@id'         => $s['url'] . '#service',
        'name'        => $s['name'],
        'serviceType' => $s['serviceType'],
        'description' => $s['description'],
        'url'         => $s['url'],
        'provider'    => [ '@id' => $org ],
        'areaServed'  => [
            [ '@type' => 'Country',   'name' => 'Italy' ],
            [ '@type' => 'Continent', 'name' => 'Europe' ],
        ],
    ];

    echo '<script type="application/ld+json">' . "\n"
        . wp_json_encode( $schema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT )
        . "\n</script>\n";
}, 20 );


// === 3) JOB POSTING — /collabora/ TOLTO 08/11/2026 (chat TEMA GEO AI) ===
// Era un annuncio generico «cerchiamo sempre talent» con datePosted = oggi e lavoro da remoto:
// Google Jobs vieta annunci non legati a una posizione reale e date di pubblicazione rinnovate,
// con rischio di penalizzare anche gli annunci veri. I JobPosting veri sono sui singoli casting
// (meta toa_jobposting, scritto dal CRM).
