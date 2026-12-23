<?php
/**
 * Template Name: Talent Database
 * v1.0 — 8 Maggio 2026
 *
 * Path: /wp-content/themes/toagency-theme/templates/page-talent-database.php
 *
 * Pagina pubblica /talent-database/ — esplorazione dei talent approvati
 * dallo staff (visibile_pubblico=1, eliminato=0, tipo_talent='immagine',
 * foto_locale presente). Sidebar filtri + grid card + modal scheda con
 * galleria + carrello fluttuante + modal form richiesta info.
 *
 * Multilingua IT/EN/FR/ES (array inline + helper, come page-registrati-talent.php).
 * CSS:    /wp-content/themes/toagency-theme/assets/talent-database.css (STEP 2)
 * JS:     /wp-content/themes/toagency-theme/assets/talent-database.js  (STEP 3)
 * API:    /actions/api-talent-database.php       (STEP 4)
 * Submit: /actions/talent-database-request.php   (STEP 5)
 * Foto:   /actions/foto-talent-public.php        (proxy pubblico, STEP 6)
 */

toa_component('header');

$__l = function_exists('toa_current_lang') ? toa_current_lang() : 'it';
if (!in_array($__l, array('it','en','fr','es'), true)) $__l = 'it';

$_t = function ($a) use ($__l) {
    return isset($a[$__l]) ? $a[$__l] : $a['it'];
};

$theme_uri = get_stylesheet_directory_uri();

// ─── String table (IT/EN/FR/ES) ──────────────────────────────────────
$T = array(
    'hero_eyebrow'   => array('it'=>'TOAGENCY/TALENT','en'=>'TOAGENCY/TALENT','fr'=>'TOAGENCY/TALENT','es'=>'TOAGENCY/TALENT'),
    'hero_title'     => array('it'=>'Talent.','en'=>'Talent.','fr'=>'Talent.','es'=>'Talent.'),
    'hero_subtitle'  => array(
        'it'=>'Filtra per età, look, fisicità e area geografica, poi crea la tua selezione.',
        'en'=>'Filter by age, look, physique and location, then build your selection.',
        'fr'=>'Filtre par âge, look, physique et zone, puis crée ta sélection.',
        'es'=>'Filtra por edad, look, físico y zona, y crea tu selección.',
    ),

    'filters_open'   => array('it'=>'Filtri','en'=>'Filters','fr'=>'Filtres','es'=>'Filtros'),
    'filters_close'  => array('it'=>'Chiudi','en'=>'Close','fr'=>'Fermer','es'=>'Cerrar'),

    'filter_search'  => array('it'=>'Cerca per nome','en'=>'Search by name','fr'=>'Recherche','es'=>'Buscar'),
    'filter_gender'  => array('it'=>'Genere','en'=>'Gender','fr'=>'Genre','es'=>'Género'),
    'filter_any'     => array('it'=>'Tutti','en'=>'All','fr'=>'Tous','es'=>'Todos'),
    'filter_f'       => array('it'=>'F','en'=>'F','fr'=>'F','es'=>'F'),
    'filter_m'       => array('it'=>'M','en'=>'M','fr'=>'M','es'=>'M'),
    'filter_other'   => array('it'=>'Altro','en'=>'Other','fr'=>'Autre','es'=>'Otro'),
    'filter_country' => array('it'=>'Paese','en'=>'Country','fr'=>'Pays','es'=>'País'),
    'filter_province'=> array('it'=>'Provincia / Regione','en'=>'Province / Region','fr'=>'Région','es'=>'Provincia / Región'),
    'filter_ethnicity'=>array('it'=>'Etnia','en'=>'Ethnicity','fr'=>'Origine','es'=>'Etnia'),
    'filter_size'    => array('it'=>'Taglia','en'=>'Size','fr'=>'Taille','es'=>'Talla'),
    'filter_hair'    => array('it'=>'Capelli','en'=>'Hair','fr'=>'Cheveux','es'=>'Cabello'),
    'filter_eyes'    => array('it'=>'Occhi','en'=>'Eyes','fr'=>'Yeux','es'=>'Ojos'),
    'filter_age'     => array('it'=>'Età','en'=>'Age','fr'=>'Âge','es'=>'Edad'),
    'filter_height'  => array('it'=>'Altezza (cm)','en'=>'Height (cm)','fr'=>'Taille (cm)','es'=>'Altura (cm)'),
    'filter_shoes'   => array('it'=>'Numero scarpe','en'=>'Shoe size','fr'=>'Pointure','es'=>'Calzado'),
    'filter_min'     => array('it'=>'Da','en'=>'From','fr'=>'De','es'=>'Desde'),
    'filter_max'     => array('it'=>'A','en'=>'To','fr'=>'À','es'=>'Hasta'),
    'filter_select_any'=> array('it'=>'Tutte','en'=>'Any','fr'=>'Toutes','es'=>'Todas'),
    'filter_apply'   => array('it'=>'Applica','en'=>'Apply','fr'=>'Appliquer','es'=>'Aplicar'),
    'filter_reset'   => array('it'=>'Reset','en'=>'Reset','fr'=>'Reset','es'=>'Reset'),

    'results_loading'=> array('it'=>'Carico talent…','en'=>'Loading talents…','fr'=>'Chargement…','es'=>'Cargando…'),
    'results_count_s'=> array('it'=>'talent trovato','en'=>'talent found','fr'=>'talent trouvé','es'=>'talent encontrado'),
    'results_count_p'=> array('it'=>'talent trovati','en'=>'talents found','fr'=>'talents trouvés','es'=>'talents encontrados'),
    'results_empty'  => array('it'=>'Nessun talent corrisponde ai filtri.','en'=>'No talent matches your filters.','fr'=>'Aucun talent.','es'=>'Ningún talent.'),
    // FIX 2026-09-15 marco — chi cerca il proprio nome e non si trova (scheda non ancora pubblica) deve sapere che puo' recuperarla
    'results_empty_hint' => array(
        'it'=>'Hai già una scheda con noi (magari non ancora pubblicata)?',
        'en'=>'Already have a profile with us (maybe not published yet)?',
        'fr'=>'Tu as déjà une fiche chez nous (peut-être pas encore publiée) ?',
        'es'=>'¿Ya tienes una ficha con nosotros (quizás aún no publicada)?',
    ),
    'results_empty_link' => array('it'=>'Recuperala qui','en'=>'Recover it here','fr'=>'Récupère-la ici','es'=>'Recúperala aquí'),
    'results_more'   => array('it'=>'Carica altri','en'=>'Load more','fr'=>'Charger plus','es'=>'Cargar más'),

    'btn_add'        => array('it'=>'+ Aggiungi alla selezione','en'=>'+ Add to selection','fr'=>'+ Ajouter','es'=>'+ Añadir'),
    'btn_remove'     => array('it'=>'✓ Selezionato','en'=>'✓ Selected','fr'=>'✓ Sélectionné','es'=>'✓ Seleccionado'),

    'modal_close'    => array('it'=>'Chiudi','en'=>'Close','fr'=>'Fermer','es'=>'Cerrar'),
    'modal_prev'     => array('it'=>'Precedente','en'=>'Previous','fr'=>'Précédent','es'=>'Anterior'),
    'modal_next'     => array('it'=>'Successivo','en'=>'Next','fr'=>'Suivant','es'=>'Siguiente'),
    'modal_anonymous'=> array(
        'it'=>'Per privacy mostriamo solo il nome. Contatta TOAgency per dettagli aggiuntivi.',
        'en'=>'For privacy reasons we only show the first name. Contact TOAgency for further details.',
        'fr'=>'Confidentialité : seul le prénom est affiché. Contacte TOAgency pour plus de détails.',
        'es'=>'Privacidad: solo mostramos el nombre. Contacta a TOAgency para más detalles.',
    ),

    'cart_singular'  => array('it'=>'talent selezionato','en'=>'talent selected','fr'=>'talent sélectionné','es'=>'talent seleccionado'),
    'cart_plural'    => array('it'=>'talent selezionati','en'=>'talents selected','fr'=>'talents sélectionnés','es'=>'talents seleccionados'),
    'cart_request'   => array('it'=>'Richiedi info','en'=>'Request info','fr'=>'Demander info','es'=>'Solicitar info'),
    'cart_clear'     => array('it'=>'Svuota','en'=>'Clear','fr'=>'Vider','es'=>'Vaciar'),
    'cart_invite'    => array('it'=>'Seleziona i talent che ti interessano','en'=>'Select the talent you like','fr'=>'Sélectionnez les talents qui vous intéressent','es'=>'Selecciona los talent que te interesan'),
    'cart_reassure'  => array('it'=>'Se è urgente, rispondiamo subito · Nessun impegno','en'=>'If it’s urgent, we reply right away · No commitment','fr'=>'Si c’est urgent, nous répondons tout de suite · Sans engagement','es'=>'Si es urgente, respondemos enseguida · Sin compromiso'),

    'form_title'     => array('it'=>'Richiedi info talent selezionati','en'=>'Request info on selected talents','fr'=>'Demander des infos','es'=>'Solicitar info'),
    'form_intro'     => array(
        'it'=>'Compila il form: ti ricontattiamo con disponibilità e tariffe.',
        'en'=>'Fill the form: we\'ll get back to you with availability and rates.',
        'fr'=>'Remplis le formulaire : nous revenons vers toi avec disponibilités et tarifs.',
        'es'=>'Rellena el formulario: te respondemos con disponibilidad y tarifas.',
    ),
    'form_selection' => array('it'=>'La tua selezione','en'=>'Your selection','fr'=>'Ta sélection','es'=>'Tu selección'),
    'form_name'      => array('it'=>'Nome e cognome','en'=>'Full name','fr'=>'Nom complet','es'=>'Nombre completo'),
    'form_email'     => array('it'=>'Email','en'=>'Email','fr'=>'Email','es'=>'Email'),
    'form_phone'     => array('it'=>'Telefono','en'=>'Phone','fr'=>'Téléphone','es'=>'Teléfono'),
    'form_company'   => array('it'=>'Azienda','en'=>'Company','fr'=>'Société','es'=>'Empresa'),
    'form_project'   => array('it'=>'Descrizione progetto','en'=>'Project description','fr'=>'Description du projet','es'=>'Descripción del proyecto'),
    // 2026-08-26 marco — placeholder + minlength: l'endpoint rifiuta descrizioni <10 caratteri (TEMA FORM-RICHIESTA-TALENT)
    'form_project_ph'=> array(
        'it'=>'Es. evento aziendale a Milano il 12/05, servono 4 hostess per 6 ore',
        'en'=>'E.g. corporate event in Milan on 12/05, 4 hostesses needed for 6 hours',
        'fr'=>'Ex. événement d\'entreprise à Milan le 12/05, 4 hôtesses pour 6 heures',
        'es'=>'Ej. evento corporativo en Milán el 12/05, 4 azafatas durante 6 horas',
    ),
    'form_date'      => array('it'=>'Data ipotetica','en'=>'Tentative date','fr'=>'Date envisagée','es'=>'Fecha estimada'),
    'form_gdpr'      => array(
        'it'=>'Accetto la <a href="/privacy-policy/" target="_blank" rel="noopener">privacy policy</a>.',
        'en'=>'I accept the <a href="/privacy-policy/" target="_blank" rel="noopener">privacy policy</a>.',
        'fr'=>'J\'accepte la <a href="/privacy-policy/" target="_blank" rel="noopener">politique de confidentialité</a>.',
        'es'=>'Acepto la <a href="/privacy-policy/" target="_blank" rel="noopener">política de privacidad</a>.',
    ),
    'form_submit'    => array('it'=>'Invia richiesta','en'=>'Send request','fr'=>'Envoyer','es'=>'Enviar'),
    // 2026-08-26 marco — FALLBACK selezione: se l'invio non parte, il cliente si porta via la selezione (TEMA FORM-RICHIESTA-TALENT)
    'form_fb_intro'  => array(
        'it'=>'Problemi con l\'invio? Copia la selezione e mandacela come preferisci (email, WhatsApp).',
        'en'=>'Trouble sending? Copy your selection and send it however you prefer (email, WhatsApp).',
        'fr'=>'Problème d\'envoi ? Copie ta sélection et envoie-la comme tu préfères (email, WhatsApp).',
        'es'=>'¿Problemas al enviar? Copia tu selección y envíanosla como prefieras (email, WhatsApp).',
    ),
    'form_fb_copy'   => array('it'=>'📋 Copia selezione','en'=>'📋 Copy selection','fr'=>'📋 Copier la sélection','es'=>'📋 Copiar selección'),
    'form_fb_mail'   => array('it'=>'✉️ Invia per email','en'=>'✉️ Send by email','fr'=>'✉️ Envoyer par email','es'=>'✉️ Enviar por email'),
    'form_back'      => array('it'=>'← Indietro','en'=>'← Back','fr'=>'← Retour','es'=>'← Atrás'),
    'form_success'   => array('it'=>'Richiesta inviata!','en'=>'Request sent!','fr'=>'Envoyée !','es'=>'¡Enviada!'),
    'form_success_msg'=> array(
        'it'=>'Ti ricontattiamo con disponibilità e tariffe dei talent selezionati.',
        'en'=>'We\'ll get back to you with availability and rates.',
        'fr'=>'Nous revenons vers toi avec disponibilités et tarifs.',
        'es'=>'Te responderemos con disponibilidad y tarifas.',
    ),
    'form_error'     => array(
        'it'=>'Errore nell\'invio. Riprova oppure scrivi a info@toagency.it',
        'en'=>'Send error. Try again or write to info@toagency.it',
        'fr'=>'Erreur. Réessaye ou écris à info@toagency.it',
        'es'=>'Error. Inténtalo o escribe a info@toagency.it',
    ),
);
?>
<!-- TOA-TALENT-DATABASE-V1 — PATCH 2026-05-22 marco hub sezioni categoria -->
<link rel="stylesheet" href="<?php echo esc_url($theme_uri . '/assets/talent-database-v81.css?v=' . filemtime(get_stylesheet_directory() . '/assets/talent-database-v81.css')); ?>"><?php /* 2026-08-11 marco — cache-buster filemtime anche sul CSS */ ?>
<script>
window.toaThemeUri      = "<?php echo esc_js($theme_uri); ?>";
window.toaTdbLang       = "<?php echo esc_js($__l); ?>";
window.toaTdbApiUrl     = "/actions/api-talent-database.php";
window.toaTdbRequestUrl = "/actions/talent-database-request.php";
window.toaTdbFotoUrl    = "/actions/foto-talent-public.php";
</script>

<?php /* 2026-06-02 marco — REDESIGN: rimosso l'intero <style> della sezione hub (markup hub eliminato). Le chip usano .toa-tdb-cat-chip in talent-database.css. */ ?>

<?php
// PATCH 2026-05-22 marco — sezioni hub con traduzioni
$hub_labels = array(
    'eyebrow'  => array('it'=>'TOAgency / Talent Database','en'=>'TOAgency / Talent Database','fr'=>'TOAgency / Talent Database','es'=>'TOAgency / Talent Database'),
    'title'    => array('it'=>'Esplora i Talent.','en'=>'Explore the Talent.','fr'=>'Explorez les Talents.','es'=>'Explora los Talents.'),
    'subtitle' => array(
        'it' => 'Scegli la categoria che ti interessa e trova il profilo giusto per il tuo progetto.',
        'en' => 'Choose the category you need and find the right profile for your project.',
        'fr' => 'Choisissez la catégorie qui vous intéresse et trouvez le profil idéal.',
        'es' => 'Elige la categoría que necesitas y encuentra el perfil ideal para tu proyecto.',
    ),
    'cta_all'  => array('it'=>'Esplora tutto il database','en'=>'Browse the full database','fr'=>'Explorer toute la base','es'=>'Explorar toda la base'),
    'explore'  => array('it'=>'Esplora','en'=>'Explore','fr'=>'Explorer','es'=>'Explorar'),
);
$tdb_url = get_permalink();
$hub_sections = array(
    array(
        'icon'   => '🎭',
        'ruolo'  => 'actor',
        'title'  => array('it'=>'Attori e comparse','en'=>'Actors & Cinema','fr'=>'Acteurs & Cinéma','es'=>'Actores & Cine'),
        'desc'   => array('it'=>'Attori, attrici e comparse per spot, film, serie TV e video.','en'=>'Actors, actresses and extras for commercials, films, series and videos.','fr'=>'Acteurs, actrices et figurants pour pubs, films, séries et vidéos.','es'=>'Actores, actrices y figurantes para spots, películas, series y vídeos.'),
    ),
    array(
        'icon'   => '👗',
        'ruolo'  => 'model',
        'title'  => array('it'=>'Modelli','en'=>'Models','fr'=>'Modèles','es'=>'Modelos'),
        'desc'   => array('it'=>'Modelli e modelle per sfilate, shooting fotografici, cataloghi e brand.','en'=>'Male and female models for fashion shows, photo shoots, catalogues and brands.','fr'=>'Mannequins pour défilés, shootings photo, catalogues et marques.','es'=>'Modelos para desfiles, shootings, catálogos y marcas.'),
    ),
    array(
        'icon'   => '✈️',
        'ruolo'  => 'hostess',
        'title'  => array('it'=>'Hostess e steward','en'=>'Hostess & Steward','fr'=>'Hôtesses & Stewards','es'=>'Azafatas & Steward'),
        'desc'   => array('it'=>'Hostess e steward per eventi, fiere, congressi e attività promozionali.','en'=>'Hostesses and stewards for events, trade fairs, congresses and promotions.','fr'=>'Hôtesses et stewards pour événements, salons et promotions.','es'=>'Azafatas y stewards para eventos, ferias, congresos y promociones.'),
    ),
    array(
        'icon'   => '👶',
        'ruolo'  => 'comparsa',
        'title'  => array('it'=>'Bambini / ragazzi','en'=>'Kids & Young','fr'=>'Enfants & Jeunes','es'=>'Niños & Jóvenes'),
        'desc'   => array('it'=>'Bambini, ragazzi e giovani adulti per spot, campagne e contenuti digitali.','en'=>'Children, teens and young adults for commercials, campaigns and digital content.','fr'=>'Enfants, ados et jeunes adultes pour pubs, campagnes et contenus.','es'=>'Niños, adolescentes y jóvenes para spots, campañas y contenidos.'),
    ),
    array(
        'icon'   => '📱',
        'ruolo'  => 'creator',
        'title'  => array('it'=>'Creator e influencer','en'=>'Creator & Influencer','fr'=>'Créateurs & Influenceurs','es'=>'Creadores & Influencers'),
        'desc'   => array('it'=>'Content creator e influencer per campagne social, UGC e brand collaboration.','en'=>'Content creators and influencers for social campaigns, UGC and brand collaborations.','fr'=>'Créateurs de contenu et influenceurs pour campagnes sociales et collaborations.','es'=>'Creadores e influencers para campañas sociales, UGC y colaboraciones.'),
    ),
    // 2026-05-24 marco — card "Crew & Tecnici" rimossa per campagna lancio talent.
    // Ripristino: vedi backup page-talent-database.php.bak_20260524 sul server.
);
?>

<!-- 2026-06-02 marco — REDESIGN: blocco hub categorie grande RIMOSSO (occupava mezza pagina).
     Header compatto + chip categoria sottili sopra la griglia (vedi sotto). $hub_sections riusato per le chip. -->
<?php // (hub_sections/hub_labels restano definiti sopra e vengono usati per le chip categoria) ?>

<script>
/* PATCH 2026-05-22 marco — fetch interceptor: inietta ruolo + cache-bust nel payload API search */
(function () {
    var _origFetch = window.fetch;
    window.fetch = function (url, opts) {
        if (typeof url === 'string' &&
            url.indexOf('api-talent-database') !== -1 &&
            url.indexOf('action=search') !== -1 &&
            opts && opts.body) {
            /* Cache-bust: aggiunge _v=timestamp per bypassare Dynamic Cache SiteGround */
            if (url.indexOf('_v=') === -1) {
                url = url + '&_v=' + Date.now();
            }
            try {
                var payload = JSON.parse(opts.body);
                var sel = document.getElementById('tdbFilterRuolo');
                if (sel && sel.value) {
                    /* FIX 2026-06-20 marco — "Bambini / ragazzi" (value="kids") = filtro per ETA
                       (solo minorenni, eta <= 17 da data di nascita), NON per ruolo. */
                    if (sel.value === 'kids') {
                        payload.eta_max = 17;
                        delete payload.ruolo;
                    } else {
                        payload.ruolo = sel.value;
                    }
                    opts = Object.assign({}, opts, { body: JSON.stringify(payload) });
                }
            } catch (e) {}
        }
        return _origFetch.call(this, url, opts);
    };
})();

/* PATCH 2026-07-20 TALENT-DB BYPASS — relay staff/exp per scheda talent nascosta (link firmato CRM, HMAC tid|exp, scad. 12h).
   staff+exp letti UNA VOLTA dall'URL d'ingresso (pushState/replaceState li rimuovono dopo) e appesi alle sole
   chiamate ?action=talent. Nessun token nel tema: puro inoltro del parametro firmato lato CRM. */
(function () {
    var _p     = new URLSearchParams(window.location.search);
    var _staff = _p.get('staff');
    var _exp   = _p.get('exp');
    if (!_staff || !_exp) return;                 // nessun link firmato -> comportamento pubblico identico a prima
    var _origFetch = window.fetch;
    window.fetch = function (url, opts) {
        if (typeof url === 'string' &&
            url.indexOf('api-talent-database') !== -1 &&
            url.indexOf('action=talent')      !== -1 &&
            url.indexOf('&staff=')            === -1) {
            url += '&staff=' + encodeURIComponent(_staff) + '&exp=' + encodeURIComponent(_exp);
        }
        return _origFetch.call(this, url, opts);
    };
})();

/* FIX 2026-06-20 marco — banner tutela minori: mostra #tdbKidsBanner SOLO quando categoria = "kids" (discreto). */
(function () {
    function toggleKidsBanner() {
        var sel = document.getElementById('tdbFilterRuolo');
        var ban = document.getElementById('tdbKidsBanner');
        if (!sel || !ban) return;
        ban.style.display = (sel.value === 'kids') ? 'flex' : 'none';
    }
    function wire() {
        var sel = document.getElementById('tdbFilterRuolo');
        if (!sel) return;
        sel.addEventListener('change', toggleKidsBanner);
        toggleKidsBanner();
    }
    if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', wire);
    else wire();
})();

/* PATCH 2026-05-22 marco — pre-applica filtro ruolo da URL (?ruolo=xxx) */
(function () {
    var params = new URLSearchParams(window.location.search);
    var ruolo  = params.get('ruolo');
    if (!ruolo) return;

    /* Esposto per talent-database.js se in futuro lo legge */
    window.toaTdbPreFilter = { ruolo: ruolo };

    /* Aspetta che DOM + talent-database.js (defer) siano pronti, poi:
       1. Seleziona il valore nel <select> Categoria
       2. Scrolla alla sezione database
       3. Submittà il form filtri per lanciare la ricerca */
    window.addEventListener('load', function () {
        setTimeout(function () {
            /* Imposta il select ruolo */
            var sel = document.getElementById('tdbFilterRuolo');
            if (sel) {
                sel.value = ruolo;
                /* Dispatch change per framework che ascoltano */
                sel.dispatchEvent(new Event('change', { bubbles: true }));
            }
            /* Scrolla alla sezione database */
            var target = document.getElementById('tdb-database');
            if (target) target.scrollIntoView({ behavior: 'smooth', block: 'start' });
            /* Submit il form filtri */
            var form = document.getElementById('tdbFilters');
            if (form) form.dispatchEvent(new Event('submit', { bubbles: true, cancelable: true }));
        }, 400); /* 400ms: abbastanza per il JS defer + primo render */
    });
})();
</script>

<section class="toa-tdb-wrap" id="tdb-database">

    <!-- ═════ Hero compatto (redesign 2026-06-02) ═════ -->
    <header class="toa-tdb-hero toa-tdb-hero-compact">
        <h1 class="toa-tdb-hero-title"><?php echo esc_html($_t($hub_labels['title'])); ?></h1>
        <!-- 2026-06-06 marco — nav switcher Talent ↔ Crew -->
        <nav class="toa-db-switcher" aria-label="<?php echo esc_attr($_t(array('it'=>'Sezione database','en'=>'Database section','fr'=>'Section base de données','es'=>'Sección base de datos'))); ?>">
            <span class="toa-db-switcher__chip toa-db-switcher__chip--active" aria-current="page">
                <?php echo esc_html($_t(array('it'=>'Talent Immagine','en'=>'Image Talent','fr'=>'Talent Image','es'=>'Talent Imagen'))); ?>
            </span>
            <span class="toa-db-switcher__sep" aria-hidden="true"></span>
            <a class="toa-db-switcher__chip toa-db-switcher__chip--link" href="<?php echo esc_url(home_url('/crew-database/')); ?>">
                <?php /* 2026-08-10 CREW-REDESIGN — rename editoriale sezione crew (solo copy, URL intatto) */ ?>
                <?php echo esc_html($_t(array('it'=>'Creative Network','en'=>'Creative Network','fr'=>'Creative Network','es'=>'Creative Network'))); ?>
            </a>
        </nav>
        <p class="toa-tdb-hero-subtitle"><?php echo esc_html($_t($T['hero_subtitle'])); ?></p>
        <?php /* 2026-08-13 UI-COERENZA — ricerca in linguaggio libero, gemella di quella della
                 Creative Network. Traduce la frase in filtri veri (categoria + zona) in
                 talent-database-v76.js, blocco "RICERCA IN LINGUAGGIO LIBERO". */ ?>
        <div class="toa-tdb-hero-search">
            <input type="search" id="tdbSmartSearch" autocomplete="off"
                   placeholder="<?php echo esc_attr($_t(array(
                       'it' => 'Cerca: «modella a Ivrea», «attori a Milano»…',
                       'en' => 'Search: «model in Ivrea», «actors in Milan»…',
                       'fr' => 'Rechercher : «mannequin à Ivrea», «acteurs à Milan»…',
                       'es' => 'Buscar: «modelo en Ivrea», «actores en Milán»…',
                   ))); ?>"
                   aria-label="<?php echo esc_attr($_t(array(
                       'it' => 'Cerca talent per categoria e zona',
                       'en' => 'Search talent by category and area',
                       'fr' => 'Rechercher par catégorie et zone',
                       'es' => 'Buscar por categoría y zona',
                   ))); ?>">
        </div>
        <?php /* 2026-08-13 — invito ai filtri manuali se la ricerca libera non basta */ ?>
        <p class="toa-tdb-hero-hint"><?php echo esc_html($_t(array(
            'it' => 'Non trovi quello che cerchi?',
            'en' => "Can't find what you're looking for?",
            'fr' => 'Vous ne trouvez pas ce que vous cherchez ?',
            'es' => '¿No encuentras lo que buscas?',
        ))); ?> <button type="button" onclick="var b=document.getElementById('tdbFiltersBtn'); if(b) b.click();"><?php echo esc_html($_t(array(
            'it' => 'Usa i filtri',
            'en' => 'Use the filters',
            'fr' => 'Utilisez les filtres',
            'es' => 'Usa los filtros',
        ))); ?></button></p>
    </header>

    <!-- Toggle filtri (mobile) -->
    <button type="button" class="toa-tdb-filters-toggle" id="tdbFiltersToggle" aria-expanded="false" aria-controls="tdbSidebar">
        <span class="open-label">⚙ <?php echo esc_html($_t($T['filters_open'])); ?></span>
        <span class="close-label">✕ <?php echo esc_html($_t($T['filters_close'])); ?></span>
    </button>

            <!-- 2026-06-05 marco — REDESIGN menu: 2 macro compatti ad accordion, niente emoji.
                 Macro1 "Talent Immagine" (default APERTO) → chip Talent (tutti) + sottocategorie bloccate.
                 Macro2 "Backstage Crew" (default CHIUSO) → chip Crew (→/crew-database/) + bloccate.
                 Bloccate = lucchetto (CSS), cliccabili → modale esistente. Pulsante Filtri dentro il blocco sticky. -->
            <?php
            // 2026-06-05 marco — sottocategorie "in arrivo" (bloccate ma cliccabili). Solo display, nessun filtro backend.
            $g1_locked = array($_t(array('it'=>'Modello','en'=>'Model','fr'=>'Mannequin','es'=>'Modelo')), $_t(array('it'=>'Hostess/Steward','en'=>'Hostess/Steward','fr'=>'Hôtesse/Steward','es'=>'Azafata/Auxiliar')), $_t(array('it'=>'Attore','en'=>'Actor','fr'=>'Acteur','es'=>'Actor')), 'Influencer','UGC Creator');
            $g2_locked = array($_t(array('it'=>'Fotografo','en'=>'Photographer','fr'=>'Photographe','es'=>'Fotógrafo')), $_t(array('it'=>'Videomaker','en'=>'Videographer','fr'=>'Vidéaste','es'=>'Videógrafo')), 'Content Creator', $_t(array('it'=>'Truccatore','en'=>'Make-up artist','fr'=>'Maquilleur','es'=>'Maquillador')), $_t(array('it'=>'Hairstylist','en'=>'Hairstylist','fr'=>'Coiffeur','es'=>'Peluquero')), $_t(array('it'=>'Stylist','en'=>'Stylist','fr'=>'Styliste','es'=>'Estilista')), 'DJ', $_t(array('it'=>'Assistente di produzione','en'=>'Production assistant','fr'=>'Assistant de production','es'=>'Asistente de producción')), $_t(array('it'=>'Art Director','en'=>'Art director','fr'=>'Directeur artistique','es'=>'Director de arte')));
            $crew_url  = esc_url(home_url('/crew-database/'));
            $lbl_macro1 = $_t(array('it'=>'Talent Immagine','en'=>'Image Talent','fr'=>'Talent Image','es'=>'Talent Imagen'));
            $lbl_macro2 = $_t(array('it'=>'Creative Network','en'=>'Creative Network','fr'=>'Creative Network','es'=>'Creative Network')); /* 2026-08-10 CREW-REDESIGN */
            $lbl_tal   = $_t(array('it'=>'Talent','en'=>'Talent','fr'=>'Talent','es'=>'Talent'));
            $lbl_crew  = $_t(array('it'=>'Crew','en'=>'Crew','fr'=>'Crew','es'=>'Crew'));
            $lbl_show  = $_t(array('it'=>'Mostra filtri','en'=>'Show filters','fr'=>'Afficher les filtres','es'=>'Mostrar filtros'));
            $lbl_hide  = $_t(array('it'=>'Nascondi filtri','en'=>'Hide filters','fr'=>'Masquer les filtres','es'=>'Ocultar filtros'));
            ?>
            <div class="toa-tdb-catgroups" id="tdbCatGroups">

                <div class="toa-tdb-menubar">
                    <div class="toa-tdb-macros" role="tablist" aria-label="<?php echo esc_attr($_t(array('it'=>'Categorie','en'=>'Categories','fr'=>'Catégories','es'=>'Categorías'))); ?>">
                        <!-- 2026-06-17 marco — #6: pulsante FILTRI a sinistra, apre il pannello full-width sotto -->
                        <button type="button" class="toa-tdb-macro toa-tdb-filters-btn" id="tdbFiltersBtn" aria-expanded="false" aria-controls="tdbSidebar">⚙ <?php echo esc_html($_t($T['filters_open'])); ?></button>
                        <button type="button" class="toa-tdb-macro" id="tdbMacro1" data-macro="1" aria-expanded="false" aria-controls="tdbCatChips"><?php echo esc_html($lbl_macro1); ?></button>
                        <a class="toa-tdb-macro toa-tdb-macro--link" id="tdbMacro2" href="<?php echo $crew_url; ?>"><?php echo esc_html($lbl_macro2); ?></a>
                    </div>
                    <!-- 2026-06-06 marco: count + open-button nel menubar (toggle spostato in cima alla sidebar) -->
                    <div class="toa-tdb-menubar-right">
                        <span class="toa-tdb-results-count" id="tdbResultsCount"><?php echo esc_html($_t($T['results_loading'])); ?></span>
                        <?php /* 2026-08-25 marco — short-link: trasforma i filtri correnti in un link corto da inviare (chat TEMA LINK-FILTRI-CORTI) */ ?>
                        <button type="button" class="toa-tdb-share-btn" id="tdbShareBtn"
                                data-ajax="<?php echo esc_url(admin_url('admin-ajax.php')); ?>"
                                data-label-idle="<?php echo esc_attr($_t(array('it'=>'🔗 Copia link','en'=>'🔗 Copy link','fr'=>'🔗 Copier le lien','es'=>'🔗 Copiar enlace'))); ?>"
                                data-label-wait="<?php echo esc_attr($_t(array('it'=>'…','en'=>'…','fr'=>'…','es'=>'…'))); ?>"
                                data-label-done="<?php echo esc_attr($_t(array('it'=>'✓ Copiato','en'=>'✓ Copied','fr'=>'✓ Copié','es'=>'✓ Copiado'))); ?>"
                                data-label-manual="<?php echo esc_attr($_t(array('it'=>'Copia il link:','en'=>'Copy the link:','fr'=>'Copiez le lien :','es'=>'Copia el enlace:'))); ?>"
                                title="<?php echo esc_attr($_t(array('it'=>'Crea un link breve con i filtri attivi, pronto da inviare','en'=>'Create a short link with the active filters, ready to send','fr'=>'Créer un lien court avec les filtres actifs, prêt à envoyer','es'=>'Crea un enlace corto con los filtros activos, listo para enviar'))); ?>"><?php echo esc_html($_t(array('it'=>'🔗 Copia link','en'=>'🔗 Copy link','fr'=>'🔗 Copier le lien','es'=>'🔗 Copiar enlace'))); ?></button>
                    </div>
                </div>

                <div class="toa-tdb-submenus">
                    <!-- Sottomenu 1 — Talent Immagine (default aperto) -->
                    <div class="toa-tdb-cat-chips toa-tdb-submenu" id="tdbCatChips" role="tabpanel" aria-labelledby="tdbMacro1" hidden>
                        <button type="button" class="toa-tdb-cat-chip is-active" data-ruolo=""><?php echo esc_html($lbl_tal); ?></button>
                        <button type="button" class="toa-tdb-cat-chip" data-ruolo="kids"><?php echo esc_html($_t(array('it'=>'Bambini','en'=>'Kids','fr'=>'Enfants','es'=>'Niños'))); ?></button>
                        <?php foreach ($g1_locked as $label) : ?>
                        <button type="button" class="toa-tdb-cat-chip toa-tdb-cat-chip--locked" data-locked="1" data-cat="<?php echo esc_attr($label); ?>">
                            <span><?php echo esc_html($label); ?></span>
                        </button>
                        <?php endforeach; ?>
                    </div>
                    <!-- Sottomenu 2 — rimosso 2026-06-05 marco: macro2 è ora link diretto a /crew-database/ -->
                </div>

            </div>


    <div class="toa-tdb-layout">

        <!-- ═════ Sidebar filtri ═════ -->
        <aside class="toa-tdb-sidebar" id="tdbSidebar" aria-label="<?php echo esc_attr($_t($T['filters_open'])); ?>">
            <!-- 2026-06-06 marco: close button in cima alla sidebar (risucchia la sidebar) -->
            <button type="button" class="toa-tdb-sidebar-toggle" id="tdbSidebarToggle" aria-controls="tdbSidebar">
                ✕ <?php echo esc_html($_t(array('it'=>'Nascondi filtri','en'=>'Hide filters','fr'=>'Masquer les filtres','es'=>'Ocultar filtros'))); ?>
            </button>
            <form id="tdbFilters" class="toa-tdb-filters" autocomplete="off" novalidate>

                <!-- FIX 2026-06-20 marco — #1: ricerca per nome spostata nel 2° livello (Più filtri) -->
                <div class="toa-tdb-field flt-adv">
                    <label class="toa-tdb-label"><?php echo esc_html($_t($T['filter_search'])); ?></label>
                    <input type="search" name="q" class="toa-tdb-input" placeholder="—">
                </div>

                <!-- PATCH 2026-05-22 marco — filtro categoria/ruolo -->
                <div class="toa-tdb-field flt-adv" id="tdbFieldRuolo">
                    <label class="toa-tdb-label">
                        <?php echo esc_html($_t(array('it'=>'Categoria','en'=>'Category','fr'=>'Catégorie','es'=>'Categoría'))); ?>
                    </label>
                    <select name="ruolo" class="toa-tdb-select" id="tdbFilterRuolo">
                        <option value=""><?php echo esc_html($_t($T['filter_select_any'])); ?></option>
                        <option value="actor"><?php echo esc_html($_t(array('it'=>'Attori e comparse','en'=>'Actors & Cinema','fr'=>'Acteurs & Cinéma','es'=>'Actores & Cine'))); ?></option>
                        <option value="model"><?php echo esc_html($_t(array('it'=>'Modelli','en'=>'Models','fr'=>'Modèles','es'=>'Modelos'))); ?></option>
                        <option value="hostess"><?php echo esc_html($_t(array('it'=>'Hostess e steward','en'=>'Hostess & Steward','fr'=>'Hôtesses & Stewards','es'=>'Azafatas & Steward'))); ?></option>
                        <option value="kids"><?php echo esc_html($_t(array('it'=>'Bambini / ragazzi','en'=>'Kids & Young','fr'=>'Enfants & Jeunes','es'=>'Niños & Jóvenes'))); ?></option>
                        <option value="creator"><?php echo esc_html($_t(array('it'=>'Creator e influencer','en'=>'Creator & Influencer','fr'=>'Créateurs & Influenceurs','es'=>'Creadores & Influencers'))); ?></option>
                        <?php /* #1036: ballerini e performer (l'API accetta gia' ruolo=dancer) */ ?>
                        <option value="dancer"><?php echo esc_html($_t(array('it'=>'Ballerini e performer','en'=>'Dancers & Performers','fr'=>'Danseurs & Performeurs','es'=>'Bailarines & Performers'))); ?></option>
                    </select>
                </div>
                <?php
                // 2026-11-04 (ticket #807, TEMA Ticket 807): con Categoria = Creator un link al mini sito /creators/ (pacchetti, prezzi, video).
                // Solo se la pagina della lingua e' pubblicata (opzione toa_creators_site): mai un link verso una bozza.
                $tdb_cr_map = get_option('toa_creators_site', array());
                $tdb_cr_l   = function_exists('toa_current_lang') ? toa_current_lang() : 'it';
                $tdb_cr_id  = isset($tdb_cr_map['home'][$tdb_cr_l]) ? (int) $tdb_cr_map['home'][$tdb_cr_l] : 0;
                if ($tdb_cr_id && get_post_status($tdb_cr_id) === 'publish'): ?>
                <a class="toa-tdb-creators" id="tdbCreatorsLink" href="<?php echo esc_url(get_permalink($tdb_cr_id)); ?>" hidden style="display:none;margin:4px 0 10px;padding:9px 12px;border:1px solid #3d4a12;background:#1a1f08;border-radius:10px;color:#c8ff00;font-size:13px;font-weight:600;text-decoration:none"><?php echo esc_html($_t(array('it'=>'Cerchi creator per il tuo brand? Pacchetti, prezzi e video su TOA Creators →','en'=>'Looking for creators for your brand? Packages, prices and videos on TOA Creators →','fr'=>'Vous cherchez des créateurs pour votre marque ? Formules, prix et vidéos sur TOA Creators →','es'=>'¿Buscas creadores para tu marca? Paquetes, precios y vídeos en TOA Creators →'))); ?></a>
                <script>(function(){var s=document.getElementById('tdbFilterRuolo'),a=document.getElementById('tdbCreatorsLink');if(!s||!a)return;function f(){if(s.value==='creator'){a.removeAttribute('hidden');a.style.display='block';}else{a.setAttribute('hidden','');a.style.display='none';}}s.addEventListener('change',f);setTimeout(f,0);setTimeout(f,1500);})();</script>
                <?php endif; ?>

                <!-- 2026-08-11 marco — HOSTESS EVENTI: filtri lingua+automunito, visibili SOLO con Categoria=Hostess
                     (toggleHostessFilters in talent-database-v76.js; l'API accetta questi filtri solo con ruolo=hostess) -->
                <div id="tdbHostessFilters" hidden>
                    <div class="toa-tdb-field">
                        <label class="toa-tdb-label"><?php echo esc_html($_t(array('it'=>'Lingue parlate','en'=>'Spoken languages','fr'=>'Langues parlées','es'=>'Idiomas hablados'))); ?></label>
                        <div class="toa-tdb-ms" data-name="lingua" data-any="<?php echo esc_attr($_t($T['filter_select_any'])); ?>">
                            <button type="button" class="toa-tdb-ms-toggle" aria-expanded="false"><span class="toa-tdb-ms-text"><?php echo esc_html($_t($T['filter_select_any'])); ?></span><span class="toa-tdb-ms-ar" aria-hidden="true">▾</span></button>
                            <div class="toa-tdb-ms-menu" hidden></div>
                        </div>
                    </div>
                    <div class="toa-tdb-field">
                        <label class="toa-tdb-check"><input type="checkbox" name="automunito" value="1"> 🚗 <?php echo esc_html($_t(array('it'=>'Solo automuniti','en'=>'Own car only','fr'=>'Véhiculé uniquement','es'=>'Solo con coche'))); ?></label>
                    </div>
                </div>

                <div class="toa-tdb-field">
                    <label class="toa-tdb-label"><?php echo esc_html($_t($T['filter_gender'])); ?></label>
                    <div class="toa-tdb-toggle-group" data-name="sesso">
                        <input type="hidden" name="sesso" value="">
                        <button type="button" class="toa-tdb-toggle active" data-value=""><?php echo esc_html($_t($T['filter_any'])); ?></button>
                        <button type="button" class="toa-tdb-toggle" data-value="F"><?php echo esc_html($_t($T['filter_f'])); ?></button>
                        <button type="button" class="toa-tdb-toggle" data-value="M"><?php echo esc_html($_t($T['filter_m'])); ?></button>
                        <button type="button" class="toa-tdb-toggle" data-value="altro"><?php echo esc_html($_t($T['filter_other'])); ?></button>
                    </div>
                </div>

                <div class="toa-tdb-field">
                    <label class="toa-tdb-label"><?php echo esc_html($_t($T['filter_country'])); ?></label>
                    <select name="paese" class="toa-tdb-select" id="tdbFilterCountry">
                        <option value=""><?php echo esc_html($_t($T['filter_select_any'])); ?></option>
                    </select>
                </div>

                <!-- 2026-06-17 marco — #7 provincia → filtro macro-aree (hub + drill-down), reso da JS -->
                <div class="toa-tdb-field toa-tdb-geo" id="tdbGeoFilter" data-label="<?php echo esc_attr($_t($T['filter_province'])); ?>" data-anyhub="<?php echo esc_attr($_t(array('it'=>'Seleziona prima un Paese','en'=>'Select a country first','fr'=>'Choisis un pays','es'=>'Elige un país'))); ?>"></div>

                <?php // FIX 2026-06-20 marco — #3: etnia/taglia/capelli/occhi → multi-select a tendina (.toa-tdb-ms). JS popola i menu. ?>
                <?php $ms_any = esc_attr($_t($T['filter_select_any'])); ?>
                <div class="toa-tdb-field flt-adv">
                    <label class="toa-tdb-label"><?php echo esc_html($_t($T['filter_ethnicity'])); ?></label>
                    <div class="toa-tdb-ms" data-name="etnia" data-any="<?php echo $ms_any; ?>">
                        <button type="button" class="toa-tdb-ms-toggle" aria-expanded="false"><span class="toa-tdb-ms-text"><?php echo esc_html($_t($T['filter_select_any'])); ?></span><span class="toa-tdb-ms-ar" aria-hidden="true">▾</span></button>
                        <div class="toa-tdb-ms-menu" hidden></div>
                    </div>
                </div>

                <div class="toa-tdb-field flt-adv">
                    <label class="toa-tdb-label"><?php echo esc_html($_t($T['filter_size'])); ?></label>
                    <div class="toa-tdb-ms" data-name="taglia" data-any="<?php echo $ms_any; ?>" data-static="XS,S,M,L,XL,XXL">
                        <button type="button" class="toa-tdb-ms-toggle" aria-expanded="false"><span class="toa-tdb-ms-text"><?php echo esc_html($_t($T['filter_select_any'])); ?></span><span class="toa-tdb-ms-ar" aria-hidden="true">▾</span></button>
                        <div class="toa-tdb-ms-menu" hidden></div>
                    </div>
                </div>

                <div class="toa-tdb-field flt-adv">
                    <label class="toa-tdb-label"><?php echo esc_html($_t($T['filter_hair'])); ?></label>
                    <div class="toa-tdb-ms" data-name="capelli" data-any="<?php echo $ms_any; ?>">
                        <button type="button" class="toa-tdb-ms-toggle" aria-expanded="false"><span class="toa-tdb-ms-text"><?php echo esc_html($_t($T['filter_select_any'])); ?></span><span class="toa-tdb-ms-ar" aria-hidden="true">▾</span></button>
                        <div class="toa-tdb-ms-menu" hidden></div>
                    </div>
                </div>

                <div class="toa-tdb-field flt-adv">
                    <label class="toa-tdb-label"><?php echo esc_html($_t($T['filter_eyes'])); ?></label>
                    <div class="toa-tdb-ms" data-name="occhi" data-any="<?php echo $ms_any; ?>">
                        <button type="button" class="toa-tdb-ms-toggle" aria-expanded="false"><span class="toa-tdb-ms-text"><?php echo esc_html($_t($T['filter_select_any'])); ?></span><span class="toa-tdb-ms-ar" aria-hidden="true">▾</span></button>
                        <div class="toa-tdb-ms-menu" hidden></div>
                    </div>
                </div>

                <div class="toa-tdb-field">
                    <label class="toa-tdb-label"><?php echo esc_html($_t($T['filter_age'])); ?></label>
                    <div class="toa-tdb-range">
                        <input type="number" name="eta_min" class="toa-tdb-input toa-tdb-input-sm" min="6" max="99" placeholder="<?php echo esc_attr($_t($T['filter_min'])); ?>">
                        <span class="toa-tdb-range-sep">—</span>
                        <input type="number" name="eta_max" class="toa-tdb-input toa-tdb-input-sm" min="6" max="99" placeholder="<?php echo esc_attr($_t($T['filter_max'])); ?>">
                    </div>
                </div>

                <div class="toa-tdb-field flt-adv">
                    <label class="toa-tdb-label"><?php echo esc_html($_t($T['filter_height'])); ?></label>
                    <div class="toa-tdb-range">
                        <input type="number" name="altezza_min" class="toa-tdb-input toa-tdb-input-sm" min="80" max="230" placeholder="<?php echo esc_attr($_t($T['filter_min'])); ?>">
                        <span class="toa-tdb-range-sep">—</span>
                        <input type="number" name="altezza_max" class="toa-tdb-input toa-tdb-input-sm" min="80" max="230" placeholder="<?php echo esc_attr($_t($T['filter_max'])); ?>">
                    </div>
                </div>

                <div class="toa-tdb-field flt-adv">
                    <label class="toa-tdb-label"><?php echo esc_html($_t($T['filter_shoes'])); ?></label>
                    <div class="toa-tdb-range">
                        <input type="number" name="scarpe_min" class="toa-tdb-input toa-tdb-input-sm" min="20" max="55" placeholder="<?php echo esc_attr($_t($T['filter_min'])); ?>">
                        <span class="toa-tdb-range-sep">—</span>
                        <input type="number" name="scarpe_max" class="toa-tdb-input toa-tdb-input-sm" min="20" max="55" placeholder="<?php echo esc_attr($_t($T['filter_max'])); ?>">
                    </div>
                </div>

                <div class="toa-tdb-field flt-adv">
                    <label class="toa-tdb-label">Rtg</label>
                    <div class="toa-tdb-range">
                        <input type="number" name="livello_min" class="toa-tdb-input toa-tdb-input-sm" min="0" max="100" placeholder="<?php echo esc_attr($_t($T['filter_min'])); ?>">
                        <span class="toa-tdb-range-sep">—</span>
                        <input type="number" name="livello_max" class="toa-tdb-input toa-tdb-input-sm" min="0" max="100" placeholder="<?php echo esc_attr($_t($T['filter_max'])); ?>">
                    </div>
                </div>

                <button type="button" class="toa-tdb-flt-more" id="tdbMoreFilters" aria-expanded="false"><?php echo esc_html($_t(array('it'=>'Più filtri (etnia, taglia, capelli…)','en'=>'More filters','fr'=>'Plus de filtres','es'=>'Más filtros'))); ?> <span class="toa-tdb-flt-more-ar">▾</span></button>

                <!-- FIX 2026-06-20 marco — #2: rimosso "Applica" (filtri live on change/input). Resta solo Reset. -->
                <div class="toa-tdb-filters-actions">
                    <button type="button" class="toa-tdb-btn toa-tdb-btn-ghost" id="tdbFiltersReset"><?php echo esc_html($_t($T['filter_reset'])); ?></button>
                </div>
            </form>
            <!-- FIX 2026-06-20 marco — barra "Vedi risultati" (solo mobile, CSS): conferma e torna alla griglia. I filtri sono live. -->
            <div class="toa-tdb-mobile-apply">
                <button type="button" class="toa-tdb-btn toa-tdb-btn-primary toa-tdb-mobile-apply-btn" onclick="var b=document.getElementById('tdbFiltersBtn'); if(b){ b.click(); window.scrollTo(0,0); }">
                    <?php echo esc_html($_t(array('it'=>'Vedi risultati','en'=>'See results','fr'=>'Voir les résultats','es'=>'Ver resultados'))); ?>
                </button>
            </div>
        </aside>

        <!-- ═════ Content ═════ -->
        <div class="toa-tdb-content">

            <!-- 2026-06-06: toa-tdb-results-header rimosso — count spostato nel menubar (id=tdbResultsCount) -->
            <!-- FIX 2026-06-20 marco — banner tutela minori (discreto): visibile solo con categoria "Bambini" (value=kids). Toggle JS sopra. -->
            <div id="tdbKidsBanner" style="display:none;margin:0 0 14px;padding:8px 12px;border:1px solid rgba(255,255,255,.14);background:rgba(255,255,255,.04);border-radius:8px;color:#bdbdbd;font-size:12.5px;line-height:1.45;align-items:center;gap:10px;flex-wrap:wrap;">
                <span style="flex:1 1 240px;">🔒 <strong style="color:#e8e8e6;font-weight:600;"><?php echo esc_html($_t(array('it'=>'A tutela dei minori non mostriamo le foto pubblicamente.','en'=>'To protect minors we do not show photos publicly.','fr'=>'Pour protéger les mineurs, nous n’affichons pas les photos publiquement.','es'=>'Para proteger a los menores no mostramos las fotos públicamente.'))); ?></strong> <?php echo esc_html($_t(array('it'=>'Contattaci e ti mostriamo i profili.','en'=>'Contact us and we will share the profiles.','fr'=>'Contactez-nous et nous vous montrerons les profils.','es'=>'Contáctanos y te mostramos los perfiles.'))); ?></span>
                <a href="<?php echo esc_url(home_url('/form-b2b/')); ?>" style="flex:0 0 auto;color:#c8ff00;text-decoration:none;font-weight:600;white-space:nowrap;"><?php echo esc_html($_t(array('it'=>'Contattaci','en'=>'Contact us','fr'=>'Contactez-nous','es'=>'Contáctanos'))); ?> →</a>
            </div>
            <!-- FIX 2026-06-20 marco — barra "filtri attivi": chip removibili, sempre visibile sopra la griglia. Popolata da JS (renderActiveFilters). -->
            <div id="tdbActiveFilters" class="toa-tdb-active" hidden></div>
            <div class="toa-tdb-grid" id="tdbGrid" aria-live="polite"></div>
            <div class="toa-tdb-grid-empty" id="tdbGridEmpty" hidden>
                <p><?php echo esc_html($_t($T['results_empty'])); ?></p>
                <!-- FIX 2026-09-15 marco — chi cerca il proprio nome e non si trova pensa di non essere registrato: suggerisco il recupero scheda -->
                <p style="margin-top:14px;font-size:.85rem;">
                    <?php echo esc_html($_t($T['results_empty_hint'])); ?>
                    <a href="https://toagency.it/crm_toagency/recupera-link.php?lang=<?php echo esc_attr($__l); ?>" style="color:#c8ff00;text-decoration:underline;font-weight:700;">
                        <?php echo esc_html($_t($T['results_empty_link'])); ?>
                    </a>
                </p>
            </div>
            <div class="toa-tdb-loadmore-wrap">
                <button type="button" class="toa-tdb-btn toa-tdb-btn-primary" id="tdbLoadMore" hidden><?php echo esc_html($_t($T['results_more'])); ?></button>
            </div>
        </div>

    </div>

</section>

<!-- FIX 2026-06-20 marco — FAB "Filtri" (solo mobile, CSS): sempre raggiungibile mentre scorri la griglia, riapre il pannello filtri. -->
<button type="button" id="tdbFabFilters" class="toa-tdb-fab-filters" onclick="var b=document.getElementById('tdbFiltersBtn'); if(b) b.click();" aria-label="<?php echo esc_attr($_t($T['filters_open'])); ?>">
    ⚙ <?php echo esc_html($_t($T['filters_open'])); ?>
</button>

<!-- ═════ Modal scheda talent ═════ -->
<div class="toa-tdb-modal" id="tdbTalentModal" role="dialog" aria-modal="true" aria-labelledby="tdbModalName" hidden>
    <div class="toa-tdb-modal-overlay" data-tdb-close="1"></div>
    <div class="toa-tdb-detail-card">
        <button type="button" class="toa-tdb-modal-close" aria-label="<?php echo esc_attr($_t($T['modal_close'])); ?>" data-tdb-close="1">✕</button>
        <div class="toa-tdb-detail-grid">
            <div class="toa-tdb-detail-photo-col">
                <div class="toa-tdb-gallery">
                    <div class="toa-tdb-gallery-main">
                        <img id="tdbGalleryImage" class="toa-tdb-gallery-img" src="" alt="">
                        <button type="button" class="toa-tdb-gallery-arrow toa-tdb-gallery-prev" aria-label="<?php echo esc_attr($_t($T['modal_prev'])); ?>">‹</button>
                        <button type="button" class="toa-tdb-gallery-arrow toa-tdb-gallery-next" aria-label="<?php echo esc_attr($_t($T['modal_next'])); ?>">›</button>
                        <div class="toa-tdb-gallery-counter"><span class="toa-tdb-gallery-current">1</span> / <span class="toa-tdb-gallery-total">1</span></div>
                    </div>
                    <div class="toa-tdb-gallery-thumbs" id="tdbGalleryThumbs"></div>
                </div>
            </div>
            <div class="toa-tdb-detail-info">
                <h2 class="toa-tdb-detail-name" id="tdbModalName">—</h2>
                <div class="toa-tdb-detail-table" id="tdbModalFields"></div>
                <p class="toa-tdb-modal-anonymous"><?php echo esc_html($_t($T['modal_anonymous'])); ?></p>
                <button type="button" class="toa-tdb-btn toa-tdb-btn-primary toa-tdb-detail-add-btn" id="tdbModalAdd"><?php echo esc_html($_t($T['btn_add'])); ?></button>
            </div>
        </div>
    </div>
</div>

<!-- ═════ Modal categoria bloccata ("database in arrivo") — 2026-06-05 marco ═════ -->
<div class="toa-tdb-modal" id="tdbLockedModal" role="dialog" aria-modal="true" aria-labelledby="tdbLockedTitle" hidden>
    <div class="toa-tdb-modal-overlay" data-tdb-close="1"></div>
    <div class="toa-tdb-modal-card toa-tdb-modal-card-narrow toa-tdb-locked-card">
        <button type="button" class="toa-tdb-modal-close" aria-label="<?php echo esc_attr($_t($T['modal_close'])); ?>" data-tdb-close="1">✕</button>
        <div class="toa-tdb-locked-body">
            <h2 id="tdbLockedTitle">🔒 <?php echo esc_html($_t(array('it'=>'Database in arrivo','en'=>'Database coming soon','fr'=>'Base de données à venir','es'=>'Base de datos en camino'))); ?></h2>
            <p><?php echo esc_html($_t(array(
                'it'=>'Stiamo completando questo archivio. TOAgency può inviarti subito la lista dei professionisti per la tua zona, data e budget.',
                'en'=>'We are completing this archive. TOAgency can send you right away the list of professionals for your area, date and budget.',
                'fr'=>'Nous complétons cet archive. TOAgency peut vous envoyer immédiatement la liste des professionnels pour votre zone, date et budget.',
                'es'=>'Estamos completando este archivo. TOAgency puede enviarte enseguida la lista de profesionales para tu zona, fecha y presupuesto.'
            ))); ?></p>
            <div class="toa-tdb-locked-actions">
                <a href="https://wa.me/393517899225" target="_blank" rel="noopener" class="toa-tdb-btn toa-tdb-btn-primary">💬 <?php echo esc_html($_t(array('it'=>'Chiedi su WhatsApp','en'=>'Ask on WhatsApp','fr'=>'Demander sur WhatsApp','es'=>'Pregunta por WhatsApp'))); ?></a>
                <a href="<?php echo esc_url(home_url('/form-b2b/')); ?>" class="toa-tdb-btn toa-tdb-btn-ghost"><?php echo esc_html($_t(array('it'=>'Richiedi preventivo','en'=>'Request a quote','fr'=>'Demander un devis','es'=>'Solicita presupuesto'))); ?></a>
            </div>
        </div>
    </div>
</div>

<!-- ═════ Modal profilo non disponibile — 2026-11-16 marco, ticket #969 (link ?tid= di un talent non pubblico) ═════ -->
<div class="toa-tdb-modal" id="tdbGoneModal" role="dialog" aria-modal="true" aria-labelledby="tdbGoneTitle" hidden>
    <div class="toa-tdb-modal-overlay" data-tdb-close="1"></div>
    <div class="toa-tdb-modal-card toa-tdb-modal-card-narrow toa-tdb-locked-card">
        <button type="button" class="toa-tdb-modal-close" aria-label="<?php echo esc_attr($_t($T['modal_close'])); ?>" data-tdb-close="1">✕</button>
        <div class="toa-tdb-locked-body">
            <h2 id="tdbGoneTitle"><?php echo esc_html($_t(array('it'=>'Profilo non disponibile','en'=>'Profile unavailable','fr'=>'Profil indisponible','es'=>'Perfil no disponible'))); ?></h2>
            <p><?php echo esc_html($_t(array(
                'it'=>'Questo profilo non è più nel database. Scrivici: ti proponiamo subito profili simili.',
                'en'=>'This profile is no longer in the database. Get in touch and we suggest similar profiles right away.',
                'fr'=>'Ce profil n’est plus dans la base. Contactez-nous : nous vous proposons aussitôt des profils similaires.',
                'es'=>'Este perfil ya no está en la base de datos. Escríbenos y te proponemos enseguida perfiles similares.'
            ))); ?></p>
            <div class="toa-tdb-locked-actions">
                <a href="<?php echo esc_url(home_url('/form-b2b/')); ?>" class="toa-tdb-btn toa-tdb-btn-primary"><?php echo esc_html($_t(array('it'=>'Richiedi preventivo','en'=>'Request a quote','fr'=>'Demander un devis','es'=>'Solicita presupuesto'))); ?></a>
                <button type="button" class="toa-tdb-btn toa-tdb-btn-ghost" data-tdb-close="1"><?php echo esc_html($_t(array('it'=>'Vedi i talent','en'=>'Browse talents','fr'=>'Voir les talents','es'=>'Ver talents'))); ?></button>
            </div>
        </div>
    </div>
</div>

<!-- ═════ Carrello fluttuante ═════ -->
<div class="toa-tdb-cart" id="tdbCart" hidden>
    <!-- Stato vuoto: invito (solo desktop, vedi CSS) -->
    <div class="toa-tdb-cart-invite" id="tdbCartInvite">
        <span class="toa-tdb-cart-invite-ico" aria-hidden="true">+</span>
        <span><?php echo esc_html($_t($T['cart_invite'])); ?></span>
    </div>
    <!-- 2026-08-11 marco — MINI-PANNELLO SELEZIONE: lista foto+nome sopra la barra (render da JS) -->
    <div class="toa-tdb-cart-panel" id="tdbCartPanel" hidden>
        <div class="toa-tdb-cartp-head"><?php echo esc_html($_t($T['form_selection'])); ?></div>
        <div class="toa-tdb-cartp-list" id="tdbCartPanelList"></div>
    </div>
    <!-- Stato attivo: contatore + CTA + rassicurazione -->
    <div class="toa-tdb-cart-active">
        <!-- 2026-08-11 marco — contatore ora cliccabile: apre il mini-pannello -->
        <button type="button" class="toa-tdb-cart-info toa-tdb-cart-toggle" id="tdbCartToggle" aria-expanded="false" aria-controls="tdbCartPanel">
            <strong id="tdbCartCount">0</strong>
            <span id="tdbCartLabel"><?php echo esc_html($_t($T['cart_plural'])); ?></span>
            <span class="toa-tdb-cart-toggle-ar" aria-hidden="true">▴</span>
        </button>
        <button type="button" class="toa-tdb-cart-clear" id="tdbCartClear" aria-label="<?php echo esc_attr($_t($T['cart_clear'])); ?>"><?php echo esc_html($_t($T['cart_clear'])); ?></button>
        <div class="toa-tdb-cart-cta">
            <button type="button" class="toa-tdb-btn toa-tdb-btn-primary toa-tdb-btn-cart" id="tdbCartRequest"><?php echo esc_html($_t($T['cart_request'])); ?></button>
            <span class="toa-tdb-cart-reassure"><?php echo esc_html($_t($T['cart_reassure'])); ?></span>
        </div>
    </div>
</div>

<!-- ═════ Modal form richiesta info ═════ -->
<div class="toa-tdb-modal" id="tdbRequestModal" role="dialog" aria-modal="true" aria-labelledby="tdbRequestTitle" hidden>
    <div class="toa-tdb-modal-overlay" data-tdb-close="1"></div>
    <div class="toa-tdb-modal-card toa-tdb-modal-card-narrow">
        <button type="button" class="toa-tdb-modal-close" aria-label="<?php echo esc_attr($_t($T['modal_close'])); ?>" data-tdb-close="1">✕</button>

        <form id="tdbRequestForm" novalidate>
            <h2 id="tdbRequestTitle"><?php echo esc_html($_t($T['form_title'])); ?></h2>
            <p class="toa-tdb-form-intro"><?php echo esc_html($_t($T['form_intro'])); ?></p>

            <div class="toa-tdb-form-summary-wrap">
                <div class="toa-tdb-form-summary-label"><?php echo esc_html($_t($T['form_selection'])); ?></div>
                <div class="toa-tdb-form-summary" id="tdbRequestSummary"></div>
            </div>

            <div class="toa-tdb-field">
                <label class="toa-tdb-label"><?php echo esc_html($_t($T['form_name'])); ?> <span class="req">*</span></label>
                <input type="text" name="nome" class="toa-tdb-input" required autocomplete="name">
            </div>

            <div class="toa-tdb-field-row">
                <div class="toa-tdb-field">
                    <label class="toa-tdb-label"><?php echo esc_html($_t($T['form_email'])); ?> <span class="req">*</span></label>
                    <input type="email" name="email" class="toa-tdb-input" required autocomplete="email">
                </div>
                <div class="toa-tdb-field">
                    <label class="toa-tdb-label"><?php echo esc_html($_t($T['form_phone'])); ?> <span class="req">*</span></label>
                    <input type="tel" name="telefono" class="toa-tdb-input" required autocomplete="tel">
                </div>
            </div>

            <div class="toa-tdb-field">
                <label class="toa-tdb-label"><?php echo esc_html($_t($T['form_company'])); ?></label>
                <input type="text" name="azienda" class="toa-tdb-input" autocomplete="organization">
            </div>

            <div class="toa-tdb-field">
                <label class="toa-tdb-label"><?php echo esc_html($_t($T['form_project'])); ?> <span class="req">*</span></label>
                <textarea name="progetto" class="toa-tdb-textarea" rows="4" required minlength="10" placeholder="<?php echo esc_attr($_t($T['form_project_ph'])); ?>"></textarea>
            </div>

            <div class="toa-tdb-field">
                <label class="toa-tdb-label"><?php echo esc_html($_t($T['form_date'])); ?></label>
                <input type="date" name="data_progetto" class="toa-tdb-input">
            </div>

            <!-- Honeypot anti-spam -->
            <div style="position:absolute; left:-9999px; opacity:0;" aria-hidden="true">
                <label>Non compilare<input type="text" name="honeypot_url" tabindex="-1" autocomplete="off"></label>
            </div>

            <div class="toa-tdb-field">
                <label class="toa-tdb-checkbox">
                    <input type="checkbox" name="gdpr_consent" value="1" required>
                    <span><?php echo wp_kses($_t($T['form_gdpr']), array('a'=>array('href'=>array(),'target'=>array(),'rel'=>array()))); ?></span>
                </label>
            </div>

            <div class="toa-tdb-form-actions">
                <button type="button" class="toa-tdb-btn toa-tdb-btn-ghost" data-tdb-close="1"><?php echo esc_html($_t($T['form_back'])); ?></button>
                <button type="submit" class="toa-tdb-btn toa-tdb-btn-primary" id="tdbRequestSubmit"><?php echo esc_html($_t($T['form_submit'])); ?></button>
            </div>

            <div class="toa-tdb-form-msg" id="tdbRequestMsg" hidden></div>

            <?php /* 2026-08-26 marco — FALLBACK selezione: sempre visibile sotto il form, riempito dal JS al click (TEMA FORM-RICHIESTA-TALENT) */ ?>
            <div id="tdbFallback" style="margin-top:18px; padding-top:14px; border-top:1px solid rgba(255,255,255,.14);">
                <p style="margin:0 0 10px; font-size:13px; line-height:1.45; opacity:.72;"><?php echo esc_html($_t($T['form_fb_intro'])); ?></p>
                <div style="display:flex; gap:10px; flex-wrap:wrap;">
                    <button type="button" class="toa-tdb-btn toa-tdb-btn-ghost" id="tdbFbCopy"><?php echo esc_html($_t($T['form_fb_copy'])); ?></button>
                    <button type="button" class="toa-tdb-btn toa-tdb-btn-ghost" id="tdbFbMail"><?php echo esc_html($_t($T['form_fb_mail'])); ?></button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- ═════ Modal successo ═════ -->
<div class="toa-tdb-success" id="tdbSuccess" role="dialog" aria-modal="true" hidden>
    <div class="toa-tdb-success-card">
        <div class="toa-tdb-success-icon">✓</div>
        <h2><?php echo esc_html($_t($T['form_success'])); ?></h2>
        <p><?php echo esc_html($_t($T['form_success_msg'])); ?></p>
        <button type="button" class="toa-tdb-btn toa-tdb-btn-ghost" data-tdb-close="1"><?php echo esc_html($_t($T['modal_close'])); ?></button>
    </div>
</div>

<?php /* 2026-08-11 marco — v76 (HOSTESS EVENTI) + cache-buster filemtime: risolve la cache browser
         sul file statico segnalata da TEMA FOTO TALENT-DB (prima l'include era senza ?v=) */ ?>
<script src="<?php echo esc_url($theme_uri . '/assets/talent-database-v76.js?v=' . filemtime(get_stylesheet_directory() . '/assets/talent-database-v76.js')); ?>" defer></script>
<?php /* #1249: zoom foto salvato nel CRM (script unico CRM e sito) */ ?>
<script src="<?php echo esc_url(site_url('/crm_toagency/assets/foto-zoom.js')); ?>" defer></script>
<?php /* 2026-10-24 marco — #722: riquadro prezzi indicativi per citta (solo hostess/steward), file isolato; cifre dal CRM */ ?>
<script src="<?php echo esc_url($theme_uri . '/assets/talent-database-prezzi.js?v=' . filemtime(get_stylesheet_directory() . '/assets/talent-database-prezzi.js')); ?>" defer></script>

<?php /* ═══ 2026-08-25 marco — SHORT-LINK FILTRI (chat TEMA LINK-FILTRI-CORTI) ═══
         Tutto isolato qui: NON tocca talent-database-v76.js, che resta com'era.
         Il pulsante legge l'URL corrente (che il JS tiene già aggiornato via replaceState),
         lo manda a inc/toa-shortlink.php e riceve un codice corto da copiare. */ ?>
<style>
.toa-tdb-share-btn{margin-left:12px;padding:6px 12px;font-family:inherit;font-size:.72rem;font-weight:600;letter-spacing:.3px;color:var(--gray-4);background:transparent;border:1px solid var(--gray-2);border-radius:2px;cursor:pointer;white-space:nowrap;transition:color .15s,border-color .15s}
.toa-tdb-share-btn:hover{color:var(--accent);border-color:var(--accent)}
.toa-tdb-share-btn:disabled{opacity:.5;cursor:default}
.toa-tdb-share-btn.is-done{color:var(--accent);border-color:var(--accent)}
@media(max-width:767px){.toa-tdb-share-btn{margin-left:8px;padding:5px 9px;font-size:.68rem}}
</style>
<script>
(function () {
    var b = document.getElementById('tdbShareBtn');
    if (!b) return;

    // Mette il link negli appunti; se il browser lo vieta, lo mostra in un prompt.
    function copia(url) {
        function feedback() {
            b.textContent = b.dataset.labelDone;
            b.classList.add('is-done');
            setTimeout(function () {
                b.textContent = b.dataset.labelIdle;
                b.classList.remove('is-done');
            }, 2200);
        }
        if (navigator.clipboard && window.isSecureContext) {
            navigator.clipboard.writeText(url).then(feedback, function () {
                window.prompt(b.dataset.labelManual, url);
            });
        } else {
            window.prompt(b.dataset.labelManual, url);
        }
    }

    b.addEventListener('click', function () {
        var base = window.location.origin + window.location.pathname;
        var qs = window.location.search.replace(/^\?/, '');
        if (!qs) { copia(base); return; }              // nessun filtro attivo: link già corto

        b.disabled = true;
        b.textContent = b.dataset.labelWait;

        fetch(b.dataset.ajax, {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: 'action=toa_shortlink&q=' + encodeURIComponent(qs)
        })
        .then(function (r) { return r.json(); })
        .then(function (j) {
            b.disabled = false;
            if (j && j.success && j.data && j.data.code) copia(base + '?k=' + j.data.code);
            else copia(window.location.href);          // fallback: link lungo, meglio di niente
        })
        .catch(function () {
            b.disabled = false;
            copia(window.location.href);
        });
    });
})();
</script>

<?php toa_component('footer'); ?>
