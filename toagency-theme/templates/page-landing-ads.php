<?php
/**
 * Template Name: Landing Ads (no chrome)
 * Template Post Type: page
 *
 * Landing dedicata alle campagne Google Ads. NOINDEX, niente header/menu, niente footer SEO.
 * Documento HTML autosufficiente: chiama wp_head()/wp_footer() (= tracking Ads/GTM/pixel + CSS tema)
 * ma NON include toa_component('header')/('footer') → zero nav, zero distrazioni (= più conversioni + Quality Score).
 *
 * Stile: NERO on-brand (come il sito), testi bianchi, accento lime, logo bianco. Form = card bianca (form-b2b-inline).
 * Quale landing: page meta `_toa_ads_key` (casting-torino | hostess-torino | casting-italia).
 * Lingua: ?lang=it|en|fr|es  →  toa_current_lang()  →  'it'.
 * Form preventivo: riusa form-b2b-inline (POST CRM → redirect /tnx/ = conversione Ads).
 *
 * FIX 2026-06-20 marco — landing Ads (v2: restyle nero + logo + CTA Chiama/WhatsApp/Email tracciate)
 */

if (!function_exists('_ht')) {
    function _ht($strings) {
        global $__l;
        $l = (!empty($__l) && in_array($__l, ['it','en','fr','es'], true)) ? $__l : 'it';
        return esc_html(isset($strings[$l]) ? $strings[$l] : ($strings['it'] ?? ''));
    }
}

// --- Lingua: ?lang  →  toa_current_lang() (WPML)  →  'it' ---
$lang = isset($_GET['lang']) ? strtolower(trim($_GET['lang'])) : '';
if (!in_array($lang, ['it','en','fr','es'], true)) {
    $lang = function_exists('toa_current_lang') ? toa_current_lang() : 'it';
}
if (!in_array($lang, ['it','en','fr','es'], true)) $lang = 'it';
$__l = $lang; // pilota _ht() del tema (usata da form-b2b-inline) → form nella stessa lingua dell'hero

// --- Quale landing ---
$post_id = get_queried_object_id();
$key     = get_post_meta($post_id, '_toa_ads_key', true);
if (!$key) { $key = get_post_field('post_name', $post_id) ?: 'casting-italia'; } // fallback: slug pagina = chiave (nessun meta da impostare a mano)
if (isset($_GET['key'])) { $k = preg_replace('/[^a-z0-9-]/', '', (string) $_GET['key']); if ($k !== '') $key = $k; } // override preview/ads

// --- Servizio pre-selezionato per landing ---
$default_service = [
    'casting-torino' => 'shooting',
    'hostess-torino' => 'fiera-salone',
    'casting-roma'   => 'shooting',
    'hostess-roma'   => 'fiera-salone',
    'casting-italia' => 'pubblicita',
    'models-aziende' => 'shooting',
    'hostess-eventi' => 'fiera-salone',
    'attori-produzioni' => 'film',
    'casting-produzioni' => 'film',
][$key] ?? 'pubblicita';

// --- Contatti (da /contatti/) ---
$TEL_RAW  = '+393517899225';
$TEL_DISP = '+39 351 789 9225';
$WA       = 'https://wa.me/393517899225';
$EMAIL    = 'business@toagency.it';
$LOGO     = 'https://toagency.it/wp-content/uploads/2025/09/LogoToanew-150x150.png'; // logo bianco header — thumbnail WP 150x150 (2,2KB vs 41KB dell'originale, mostrato a 38px)

// =================== COPY (3 landing x 4 lingue) ===================
$COPY = [
  'casting-torino' => [
    'h1'  => ['it'=>'Agenzia casting e modelli a Torino per aziende e produzioni','en'=>'Casting and model agency in Turin for companies and productions','fr'=>'Agence de casting et mannequins à Turin pour entreprises et productions','es'=>'Agencia de casting y modelos en Turín para empresas y producciones'],
    'sub' => ['it'=>'Modelli, hostess, attori e comparse selezionati per shooting, campagne ed eventi. Preventivo gratuito. Se è urgente, rispondiamo subito.','en'=>'Selected models, hostesses, actors and extras for shoots, campaigns and events. Free quote. Urgent? We reply right away.','fr'=>'Mannequins, hôtesses, acteurs et figurants sélectionnés pour shootings, campagnes et événements. Devis gratuit. Urgent ? Nous répondons tout de suite.','es'=>'Modelos, azafatas, actores y figurantes seleccionados para sesiones, campañas y eventos. Presupuesto gratuito. ¿Urgente? Respondemos enseguida.'],
    'bul' => [
      'it'=>['20.000+ profili nel database','15+ anni di esperienza, sede a Torino','Operativi a Torino e in tutto il Piemonte','Casting gestiti in 4 lingue'],
      'en'=>['20,000+ profiles in our database','15+ years of experience, based in Turin','Active across Turin and the Piedmont region','Casting managed in 4 languages'],
      'fr'=>['Plus de 20 000 profils en base','Plus de 15 ans d\'expérience, basés à Turin','Actifs à Turin et dans tout le Piémont','Casting géré en 4 langues'],
      'es'=>['Más de 20.000 perfiles en la base de datos','Más de 15 años de experiencia, sede en Turín','Operativos en Turín y en todo el Piamonte','Casting gestionado en 4 idiomas'],
    ],
  ],
  'hostess-torino' => [
    'h1'  => ['it'=>'Agenzia hostess e steward a Torino per fiere, eventi e congressi','en'=>'Hostess and event staff agency in Turin for trade fairs, events and congresses','fr'=>'Agence d\'hôtesses et stewards à Turin pour salons, événements et congrès','es'=>'Agencia de azafatas y stewards en Turín para ferias, eventos y congresos'],
    'sub' => ['it'=>'Personale qualificato e multilingue per fiere, congressi, stand e accoglienza. Preventivo gratuito. Se è urgente, rispondiamo subito.','en'=>'Qualified, multilingual hostesses and stewards for fairs, conferences, stands and reception. Free quote. Urgent? We reply right away.','fr'=>'Personnel qualifié et multilingue pour salons, congrès, stands et accueil. Devis gratuit. Urgent ? Nous répondons tout de suite.','es'=>'Personal cualificado y multilingüe para ferias, congresos, stands y recepción. Presupuesto gratuito. ¿Urgente? Respondemos enseguida.'],
    'bul' => [
      'it'=>['Hostess e steward per fiere, saloni ed eventi','20.000+ profili nel database','15+ anni di esperienza, sede a Torino','Gestione in italiano, inglese, francese e spagnolo'],
      'en'=>['Hostesses and stewards for fairs, shows and events','20,000+ profiles in our database','15+ years of experience, based in Turin','Management in Italian, English, French and Spanish'],
      'fr'=>['Hôtesses et stewards pour salons et événements','Plus de 20 000 profils en base','Plus de 15 ans d\'expérience, basés à Turin','Gestion en italien, anglais, français et espagnol'],
      'es'=>['Azafatas y stewards para ferias, salones y eventos','Más de 20.000 perfiles en la base de datos','Más de 15 años de experiencia, sede en Turín','Gestión en italiano, inglés, francés y español'],
    ],
  ],
  'casting-roma' => [ // FIX 2026-06-22 marco — landing Ads Roma
    'h1'  => ['it'=>'Agenzia casting e modelli a Roma per aziende e produzioni','en'=>'Casting and model agency in Rome for companies and productions','fr'=>'Agence de casting et mannequins à Rome pour entreprises et productions','es'=>'Agencia de casting y modelos en Roma para empresas y producciones'],
    'sub' => ['it'=>'Modelli, hostess, attori e comparse selezionati per shooting, campagne ed eventi. Preventivo gratuito. Se è urgente, rispondiamo subito.','en'=>'Selected models, hostesses, actors and extras for shoots, campaigns and events. Free quote. Urgent? We reply right away.','fr'=>'Mannequins, hôtesses, acteurs et figurants sélectionnés pour shootings, campagnes et événements. Devis gratuit. Urgent ? Nous répondons tout de suite.','es'=>'Modelos, azafatas, actores y figurantes seleccionados para sesiones, campañas y eventos. Presupuesto gratuito. ¿Urgente? Respondemos enseguida.'],
    'bul' => [
      'it'=>['20.000+ profili nel database','15+ anni di esperienza, dal 2009','Operativi a Roma e in tutto il Lazio','Casting gestiti in 4 lingue'],
      'en'=>['20,000+ profiles in our database','15+ years of experience, since 2009','Active across Rome and the Lazio region','Casting managed in 4 languages'],
      'fr'=>['Plus de 20 000 profils en base','Plus de 15 ans d\'expérience, depuis 2009','Actifs à Rome et dans tout le Latium','Casting géré en 4 langues'],
      'es'=>['Más de 20.000 perfiles en la base de datos','Más de 15 años de experiencia, desde 2009','Operativos en Roma y en todo el Lacio','Casting gestionado en 4 idiomas'],
    ],
  ],
  'hostess-roma' => [ // FIX 2026-06-22 marco — landing Ads Roma
    'h1'  => ['it'=>'Agenzia hostess e steward a Roma per fiere, eventi e congressi','en'=>'Hostess and event staff agency in Rome for trade fairs, events and congresses','fr'=>'Agence d\'hôtesses et stewards à Rome pour salons, événements et congrès','es'=>'Agencia de azafatas y stewards en Roma para ferias, eventos y congresos'],
    'sub' => ['it'=>'Personale qualificato e multilingue per fiere, congressi, stand e accoglienza. Preventivo gratuito. Se è urgente, rispondiamo subito.','en'=>'Qualified, multilingual hostesses and stewards for fairs, conferences, stands and reception. Free quote. Urgent? We reply right away.','fr'=>'Personnel qualifié et multilingue pour salons, congrès, stands et accueil. Devis gratuit. Urgent ? Nous répondons tout de suite.','es'=>'Personal cualificado y multilingüe para ferias, congresos, stands y recepción. Presupuesto gratuito. ¿Urgente? Respondemos enseguida.'],
    'bul' => [
      'it'=>['Hostess e steward per fiere, saloni ed eventi','20.000+ profili nel database','15+ anni di esperienza, dal 2009','Gestione in italiano, inglese, francese e spagnolo'],
      'en'=>['Hostesses and stewards for fairs, shows and events','20,000+ profiles in our database','15+ years of experience, since 2009','Management in Italian, English, French and Spanish'],
      'fr'=>['Hôtesses et stewards pour salons et événements','Plus de 20 000 profils en base','Plus de 15 ans d\'expérience, depuis 2009','Gestion en italien, anglais, français et espagnol'],
      'es'=>['Azafatas y stewards para ferias, salones y eventos','Más de 20.000 perfiles en la base de datos','Más de 15 años de experiencia, desde 2009','Gestión en italiano, inglés, francés y español'],
    ],
  ],
  'casting-italia' => [
    'h1'  => ['it'=>'Agenzia casting e modelli in Italia per aziende e produzioni','en'=>'Casting and model agency in Italy for companies and productions','fr'=>'Agence de casting et mannequins en Italie pour entreprises et productions','es'=>'Agencia de casting y modelos en Italia para empresas y producciones'],
    'sub' => ['it'=>'Modelli, attori, comparse e hostess per campagne, shooting e produzioni in tutta Italia. Preventivo gratuito. Se è urgente, rispondiamo subito.','en'=>'Models, actors, extras and hostesses for campaigns, shoots and productions across Italy. Free quote. Urgent? We reply right away.','fr'=>'Mannequins, acteurs, figurants et hôtesses pour campagnes, shootings et productions partout en Italie. Devis gratuit. Urgent ? Nous répondons tout de suite.','es'=>'Modelos, actores, figurantes y azafatas para campañas, sesiones y producciones en toda Italia. Presupuesto gratuito. ¿Urgente? Respondemos enseguida.'],
    'bul' => [
      'it'=>['20.000+ profili in tutte le regioni italiane','15+ anni di esperienza con brand, e-commerce e produzioni','Un solo contatto per casting a Milano, Roma, Torino e in tutta Italia','Gestione progetto in 4 lingue'],
      'en'=>['20,000+ profiles across every Italian region','15+ years of experience with brands, e-commerce and productions','Single point of contact for castings in Milan, Rome, Turin and all of Italy','Project management in 4 languages'],
      'fr'=>['Plus de 20 000 profils dans toutes les régions d\'Italie','Plus de 15 ans d\'expérience avec marques, e-commerce et productions','Un seul interlocuteur pour vos castings à Milan, Rome, Turin et dans toute l\'Italie','Gestion de projet en 4 langues'],
      'es'=>['Más de 20.000 perfiles en todas las regiones de Italia','Más de 15 años de experiencia con marcas, e-commerce y producciones','Un único contacto para castings en Milán, Roma, Turín y toda Italia','Gestión de proyectos en 4 idiomas'],
    ],
  ],
  'models-aziende' => [
    'h1'  => ['it'=>'Agenzia di modelle e modelli per aziende e produzioni','en'=>'Model agency for companies and productions','fr'=>'Agence de mannequins pour entreprises et productions','es'=>'Agencia de modelos para empresas y producciones'],
    'sub' => ['it'=>'Modelle e modelli selezionati per shooting, campagne, spot ed eventi. Preventivo gratuito. Se è urgente, rispondiamo subito.','en'=>'Selected models for shoots, campaigns, commercials and events. Free quote. Urgent? We reply right away.','fr'=>'Mannequins sélectionnés pour shootings, campagnes, spots et événements. Devis gratuit. Urgent ? Nous répondons tout de suite.','es'=>'Modelos seleccionados para sesiones, campañas, spots y eventos. Presupuesto gratuito. ¿Urgente? Respondemos enseguida.'],
    'bul' => [
      'it'=>['20.000+ profili verificati nel database','15+ anni di esperienza, dal 2009','Operativi in tutta Italia','Casting gestiti in 4 lingue'],
      'en'=>['20,000+ verified profiles in our database','15+ years of experience, since 2009','Active throughout Italy','Casting managed in 4 languages'],
      'fr'=>['Plus de 20 000 profils vérifiés en base','Plus de 15 ans d\'expérience, depuis 2009','Actifs dans toute l\'Italie','Casting géré en 4 langues'],
      'es'=>['Más de 20.000 perfiles verificados en la base de datos','Más de 15 años de experiencia, desde 2009','Operativos en toda Italia','Casting gestionado en 4 idiomas'],
    ],
    'serv' => ['it'=>'Modelle e modelli per campagne, e-commerce, sfilate ed eventi; casting mirato per fisico, età e caratteristiche; staff multilingue per produzioni internazionali. Contratti e compensi gestiti da noi.','en'=>'Models for campaigns, e-commerce, runway and events; targeted casting by look, age and features; multilingual staff for international productions. Contracts and fees handled by us.','fr'=>'Mannequins pour campagnes, e-commerce, défilés et événements ; casting ciblé par physique, âge et caractéristiques ; personnel multilingue pour productions internationales. Contrats et rémunérations gérés par nos soins.','es'=>'Modelos para campañas, e-commerce, desfiles y eventos; casting específico por físico, edad y características; personal multilingüe para producciones internacionales. Contratos y honorarios gestionados por nosotros.'],
  ],
  'hostess-eventi' => [
    'h1'  => ['it'=>'Agenzia hostess, steward e promoter per fiere ed eventi','en'=>'Hostess, steward and promoter agency for trade fairs and events','fr'=>'Agence d\'hôtesses, stewards et promoteurs pour salons et événements','es'=>'Agencia de azafatas, stewards y promotores para ferias y eventos'],
    'sub' => ['it'=>'Personale selezionato per fiere, congressi ed eventi aziendali in tutta Italia. Team su misura per il tuo evento. Se è urgente, rispondiamo subito.','en'=>'Selected staff for trade fairs, congresses and corporate events throughout Italy. Teams tailored to your event. Urgent? We reply right away.','fr'=>'Personnel sélectionné pour salons, congrès et événements d\'entreprise partout en France. Devis gratuit. Urgent ? Nous répondons tout de suite.','es'=>'Personal seleccionado para ferias, congresos y eventos corporativos en toda Italia. Equipos a medida para tu evento. ¿Urgente? Respondemos enseguida.'],
    'bul' => [
      'it'=>['20.000+ profili verificati nel database','15+ anni di esperienza, dal 2009','Hostess e staff multilingue','Operativi in tutta Italia'],
      'en'=>['20,000+ verified profiles in our database','15+ years of experience, since 2009','Multilingual hostesses and staff','Active throughout Italy'],
      'fr'=>['Plus de 20 000 profils vérifiés en base','Plus de 15 ans d\'expérience','Hôtesses et personnel multilingue','Actifs partout en France et en Italie'],
      'es'=>['Más de 20.000 perfiles verificados en la base de datos','Más de 15 años de experiencia, desde 2009','Azafatas y personal multilingüe','Operativos en toda Italia'],
    ],
    'serv' => ['it'=>'Hostess e steward per fiere e stand; promoter per attività promozionali e GDO; staff per congressi ed eventi corporate. Gestione completa: contratti, compensi e coordinamento sul posto.','en'=>'Hostesses and stewards for trade fairs and stands; promoters for promotional activities and retail; staff for congresses and corporate events. Full management: contracts, fees and on-site coordination.','fr'=>'Hôtesses et stewards pour salons et stands ; promoteurs pour activités promotionnelles et grande distribution ; personnel pour congrès et événements corporate. Un seul interlocuteur, une seule facture.','es'=>'Azafatas y stewards para ferias y stands; promotores para actividades promocionales y retail; personal para congresos y eventos corporativos. Gestión completa: contratos, honorarios y coordinación in situ.'],
  ],
  'attori-produzioni' => [
    'h1'  => ['it'=>'Agenzia di attori e comparse per produzioni, spot e cinema','en'=>'Actors and extras agency for productions, commercials and film','fr'=>'Agence d\'acteurs et figurants pour productions, spots et cinéma','es'=>'Agencia de actores y figurantes para producciones, spots y cine'],
    'sub' => ['it'=>'Attori, attrici e comparse selezionati per spot pubblicitari, cinema, serie TV e contenuti video. Preventivo gratuito. Se è urgente, rispondiamo subito.','en'=>'Selected actors, actresses and extras for commercials, film, TV series and video content. Free quote. Urgent? We reply right away.','fr'=>'Acteurs, actrices et figurants sélectionnés pour spots publicitaires, cinéma, séries TV et contenus vidéo. Devis gratuit. Urgent ? Nous répondons tout de suite.','es'=>'Actores, actrices y figurantes seleccionados para spots publicitarios, cine, series de TV y contenidos de vídeo. Presupuesto gratuito. ¿Urgente? Respondemos enseguida.'],
    'bul' => [
      'it'=>['20.000+ profili verificati nel database','15+ anni di esperienza, dal 2009','Attori, caratteristi e comparse per ogni ruolo','Operativi in tutta Italia'],
      'en'=>['20,000+ verified profiles in our database','15+ years of experience, since 2009','Actors, character actors and extras for every role','Active throughout Italy'],
      'fr'=>['Plus de 20 000 profils vérifiés en base','Plus de 15 ans d\'expérience, depuis 2009','Acteurs, seconds rôles et figurants pour chaque rôle','Actifs dans toute l\'Italie'],
      'es'=>['Más de 20.000 perfiles verificados en la base de datos','Más de 15 años de experiencia, desde 2009','Actores, secundarios y figurantes para cada papel','Operativos en toda Italia'],
    ],
    'serv' => ['it'=>'Attori e attrici per spot, cinema, serie TV e web; comparse e figurazioni per produzioni di ogni dimensione; casting mirato per età, fisico e caratteristiche. Contratti e compensi gestiti da noi.','en'=>'Actors and actresses for commercials, film, TV series and web; extras and background for productions of any size; targeted casting by age, look and features. Contracts and fees handled by us.','fr'=>'Acteurs et actrices pour spots, cinéma, séries TV et web ; figurants pour productions de toute taille ; casting ciblé par âge, physique et caractéristiques. Contrats et rémunérations gérés par nos soins.','es'=>'Actores y actrices para spots, cine, series de TV y web; figurantes para producciones de cualquier tamaño; casting específico por edad, físico y características. Contratos y honorarios gestionados por nosotros.'],
  ],
  'casting-produzioni' => [
    'h1'  => ['it'=>'Casting per produzioni, spot e campagne pubblicitarie','en'=>'Casting for productions, commercials and advertising campaigns','fr'=>'Casting pour productions, spots et campagnes publicitaires','es'=>'Casting para producciones, spots y campañas publicitarias'],
    'sub' => ['it'=>'Selezioniamo e gestiamo modelli, attori, comparse e figuranti per le tue produzioni: spot, cinema, serie TV, campagne ed e-commerce. Preventivo gratuito. Se è urgente, rispondiamo subito.','en'=>'We select and manage models, actors, extras and background talent for your productions: commercials, film, TV series, campaigns and e-commerce. Free quote. Urgent? We reply right away.','fr'=>'Nous sélectionnons et gérons mannequins, acteurs, figurants et silhouettes pour vos productions : spots, cinéma, séries TV, campagnes et e-commerce. Devis gratuit. Urgent ? Nous répondons tout de suite.','es'=>'Seleccionamos y gestionamos modelos, actores, figurantes y comparsas para tus producciones: spots, cine, series de TV, campañas y e-commerce. Presupuesto gratuito. ¿Urgente? Respondemos enseguida.'],
    'bul' => [
      'it'=>['20.000+ profili verificati nel database','15+ anni di esperienza, dal 2009','Casting mirato per ruolo, età, fisico e caratteristiche','Operativi in tutta Italia'],
      'en'=>['20,000+ verified profiles in our database','15+ years of experience, since 2009','Targeted casting by role, age, look and features','Active throughout Italy'],
      'fr'=>['Plus de 20 000 profils vérifiés en base','Plus de 15 ans, depuis 2009','Casting ciblé par rôle, âge, physique et caractéristiques','Actifs partout en Italie'],
      'es'=>['Más de 20.000 perfiles verificados en la base de datos','Más de 15 años de experiencia, desde 2009','Casting específico por papel, edad, físico y características','Operativos en toda Italia'],
    ],
    'serv' => ['it'=>'Casting completo per produzioni: selezione profili, provini, gestione set e liberatorie. Modelli, attori, comparse e figuranti per spot, cinema, serie TV, campagne ed e-commerce. Contratti e compensi gestiti da noi.','en'=>'Full casting for productions: profile selection, auditions, on-set management and releases. Models, actors, extras and background talent for commercials, film, TV series, campaigns and e-commerce. Contracts and fees handled by us.','fr'=>'Casting complet pour productions : sélection de profils, essais, gestion du plateau et autorisations. Mannequins, acteurs, figurants et silhouettes pour spots, cinéma, séries TV, campagnes et e-commerce. Contrats et rémunérations gérés par nos soins.','es'=>'Casting completo para producciones: selección de perfiles, pruebas, gestión de set y autorizaciones. Modelos, actores, figurantes y comparsas para spots, cine, series de TV, campañas y e-commerce. Contratos y honorarios gestionados por nosotros.'],
  ],
];

$eyebrow_l = ['it'=>'AGENZIA CASTING B2B · DAL 2009','en'=>'B2B CASTING AGENCY · SINCE 2009','fr'=>'AGENCE DE CASTING B2B · DEPUIS 2009','es'=>'AGENCIA DE CASTING B2B · DESDE 2009'];
$call_l    = ['it'=>'Chiama','en'=>'Call','fr'=>'Appeler','es'=>'Llamar'];
$email_l   = ['it'=>'Email','en'=>'Email','fr'=>'Email','es'=>'Email'];
$db_l      = ['it'=>'Visita il nostro database','en'=>'Browse our talent database','fr'=>'Voir notre base de talents','es'=>'Explora nuestra base de talentos'];
$DB_URL    = 'https://toagency.it' . ($lang !== 'it' ? '/' . $lang : '') . '/talent-database/'; // FIX 2026-06-20 marco — era toadatabase.it (sito vecchio) · FIX 2026-10-03 (TEMA LP-FRANCIA) — nella lingua della pagina

// FIX 2026-06-24 marco — form protagonista + WhatsApp taggato (lead qualificabile)
$formhead_l   = ['it'=>'Ricevi una selezione di profili e un preventivo gratuito','en'=>'Get a shortlist of profiles and a free quote','fr'=>'Recevez une sélection de profils et un devis gratuit','es'=>'Recibe una selección de perfiles y un presupuesto gratuito'];
$contacthint_l= ['it'=>'Preferisci sentirci subito?','en'=>'Prefer to talk now?','fr'=>'Vous préférez nous écrire ?','es'=>'¿Prefieres contactarnos ya?'];
// FIX 2026-07-10 marco — WhatsApp card pari peso al form, con etichetta B2B integrata (evitare click di talent)
$wabig_l      = ['it'=>'Preferisci scriverci subito?','en'=>'Prefer to message us right away?','fr'=>'Vous préférez nous écrire tout de suite ?','es'=>'¿Prefieres escribirnos ahora mismo?'];
// Messaggio WhatsApp precompilato per landing → l'utente arriva già contestualizzato (B2B vs talent)
$wa_type  = (strpos($key, 'hostess') === 0) ? 'hostess' : ((strpos($key, 'attori') === 0) ? 'attori' : 'models');
$wa_label = [
  'models'  => ['it'=>'Modelli per aziende','en'=>'Models for companies','fr'=>'Mannequins pour entreprises','es'=>'Modelos para empresas'],
  'hostess' => ['it'=>'Hostess per eventi','en'=>'Hostess for events','fr'=>'Hôtesses pour événements','es'=>'Azafatas para eventos'],
  'attori'  => ['it'=>'Attori e comparse','en'=>'Actors and extras','fr'=>'Acteurs et figurants','es'=>'Actores y figurantes'],
];
$wa_tmpl  = ['it'=>"Buongiorno, siamo un'azienda e cerchiamo personale (%s). Città e data:",'en'=>'Hello, we are a company looking for staff (%s). City and date:','fr'=>'Bonjour, nous sommes une entreprise et nous cherchons du personnel (%s). Ville et date :','es'=>'Hola, somos una empresa y buscamos personal (%s). Ciudad y fecha:']; // FIX 2026-12-15 (#1244) — si capisce subito che scrive un'azienda: un cliente Ads aveva ricevuto la risposta per i talent
$wa_text  = sprintf($wa_tmpl[$lang] ?? $wa_tmpl['it'], $wa_label[$wa_type][$lang] ?? $wa_label[$wa_type]['it']);
$WA_HREF  = $WA . '?text=' . rawurlencode($wa_text);
// FIX 2026-10-14 (TEMA LP-FRANCIA) — su /fr/ niente WhatsApp (richiesta Marco): nascosti card + bottone e fallback errore form
if ($lang === 'fr') { $GLOBALS['toa_no_wa'] = true; }

// FIX 2026-06-24 marco — filtro self-exit talent (no gate, form intatto)
$b2bonly_l    = ['it'=>'Servizio per aziende, agenzie e produzioni — non per candidature.','en'=>'A service for companies, agencies and productions — not for job applications.','fr'=>'Un service pour entreprises, agences et productions — pas pour les candidatures.','es'=>'Un servicio para empresas, agencias y producciones — no para candidaturas.'];
$talentexit_l = ['it'=>'Sei un talent in cerca di lavoro? Registrati qui','en'=>'Are you a talent looking for work? Register here','fr'=>'Vous êtes un talent à la recherche de travail ? Inscrivez-vous ici','es'=>'¿Eres un talento que busca trabajo? Regístrate aquí'];
$REG_TALENT   = 'https://toagency.it' . (['it'=>'/registrati-talent/','en'=>'/en/register-talent/','fr'=>'/fr/inscription-talent/','es'=>'/es/registrate-como-talent/'][$lang] ?? '/registrati-talent/'); // FIX 2026-10-03 (TEMA LP-FRANCIA) — stessi URL di page-collabora.php, nella lingua della pagina
$trust_l = ['it'=>'{voto}/5 · {recensioni} recensioni Google · dal 2009 · 20.000+ profili verificati','en'=>'{voto_en}/5 · {recensioni} Google reviews · since 2009 · 20,000+ verified profiles','fr'=>'{voto}/5 · {recensioni} avis Google · depuis 2009 · 20 000+ profils vérifiés','es'=>'{voto}/5 · {recensioni} reseñas Google · desde 2009 · 20.000+ perfiles verificados'];

$c   = $COPY[$key] ?? $COPY['casting-italia'];
$h1  = $c['h1'][$lang]  ?? $c['h1']['it'];
$sub = $c['sub'][$lang] ?? $c['sub']['it'];
$bullets = $c['bul'][$lang] ?? $c['bul']['it'];
$eyebrow = $eyebrow_l[$lang] ?? $eyebrow_l['it'];
$serv = isset($c['serv']) ? ($c['serv'][$lang] ?? $c['serv']['it']) : '';

// FIX 2026-09-08 marco — landing fiera (TEMA LP-FIERE-QUALITY-SCORE).
// I dati stanno in inc/lp-fiere.php, non qui: le fiere cambiano ogni anno e sono 8.
// Se $key non e' una fiera, o se la sua configurazione e' incompleta, toa_lp_fiera_copy()
// torna null e la pagina resta esattamente quella di prima. Le 9 landing esistenti non
// passano nemmeno da questo if.
$__fiera = function_exists('toa_lp_fiera_copy') ? toa_lp_fiera_copy($key, $lang) : null;
if ($__fiera) {
    $h1              = $__fiera['h1'];
    $sub             = $__fiera['sub'];
    $bullets         = $__fiera['bul'];
    $serv            = $__fiera['serv'];
    $default_service = 'fiera-salone'; // preseleziona il servizio nel form preventivo
}

// FIX 2026-11-24 (TEMA Ticket #1083) — testo con la CITTÀ CERCATA, solo su hostess-eventi.
// Legge (nel browser, dal 15/12 #1244) in ordine ?citta=, utm_term, kw; riconosce la città da una lista chiusa (nomi nelle 4 lingue,
// senza accenti). Il valore grezzo NON viene mai stampato: in pagina esce solo il nome preso dalla lista.
// Se non trova nulla resta il testo di prima. Lista estendibile: aggiungere una riga in $__cities.
if ($key === 'hostess-eventi') {
    $__cities = [
        'milano'  => ['it'=>'Milano','en'=>'Milan','fr'=>'Milan','es'=>'Milán',             'a'=>['milano','milan']],
        'roma'    => ['it'=>'Roma','en'=>'Rome','fr'=>'Rome','es'=>'Roma',                   'a'=>['roma','rome']],
        'torino'  => ['it'=>'Torino','en'=>'Turin','fr'=>'Turin','es'=>'Turín',              'a'=>['torino','turin']],
        'bologna' => ['it'=>'Bologna','en'=>'Bologna','fr'=>'Bologne','es'=>'Bolonia',       'a'=>['bologna','bologne','bolonia']],
        'rimini'  => ['it'=>'Rimini','en'=>'Rimini','fr'=>'Rimini','es'=>'Rímini',           'a'=>['rimini']],
        'genova'  => ['it'=>'Genova','en'=>'Genoa','fr'=>'Gênes','es'=>'Génova',             'a'=>['genova','genoa','genes']],
        'napoli'  => ['it'=>'Napoli','en'=>'Naples','fr'=>'Naples','es'=>'Nápoles',          'a'=>['napoli','naples','napoles']],
        'firenze' => ['it'=>'Firenze','en'=>'Florence','fr'=>'Florence','es'=>'Florencia',   'a'=>['firenze','florence','florencia']],
        'verona'  => ['it'=>'Verona','en'=>'Verona','fr'=>'Vérone','es'=>'Verona',           'a'=>['verona','verone']],
        'padova'  => ['it'=>'Padova','en'=>'Padua','fr'=>'Padoue','es'=>'Padua',             'a'=>['padova','padua','padoue']],
        'bari'    => ['it'=>'Bari','en'=>'Bari','fr'=>'Bari','es'=>'Bari',                   'a'=>['bari']],
        'venezia' => ['it'=>'Venezia','en'=>'Venice','fr'=>'Venise','es'=>'Venecia',         'a'=>['venezia','venice','venise','venecia']],
        'parma'   => ['it'=>'Parma','en'=>'Parma','fr'=>'Parme','es'=>'Parma',               'a'=>['parma','parme']],
    ];
    // FIX 2026-12-15 (#1244) — la città la scrive il BROWSER, mai il server: la cache SiteGround ignora gclid/utm_*,
    // quindi il titolo con la città del primo visitatore finiva a tutti («a Bologna» anche per chi cercava Milano).
    // Da PHP esce sempre il testo generico; lo script sta subito sotto il sottotitolo.
    $__city_js = [
        'h1' => [
            'it' => 'Agenzia hostess e steward per fiere ed eventi a {C}',
            'en' => 'Hostess and steward agency for trade fairs and events in {C}',
            'fr' => "Agence d'hôtesses et stewards pour salons et événements à {C}",
            'es' => 'Agencia de azafatas y stewards para ferias y eventos en {C}',
        ][$lang],
        'sub' => [
            'it' => 'Personale selezionato a {C} e in tutta Italia, per fiere, congressi ed eventi aziendali. Team su misura per il tuo evento. Se è urgente, rispondiamo subito.',
            'en' => 'Selected staff in {C} and across Italy for trade fairs, congresses and corporate events. Teams tailored to your event. Urgent? We reply right away.',
            'fr' => "Personnel sélectionné à {C} et dans toute l'Italie pour salons, congrès et événements d'entreprise. Équipes sur mesure pour votre événement. Urgent ? Nous répondons tout de suite.",
            'es' => 'Personal seleccionado en {C} y en toda Italia para ferias, congresos y eventos corporativos. Equipos a medida para tu evento. ¿Urgente? Respondemos enseguida.',
        ][$lang],
        'c' => array_map(function ($__cv) use ($lang) { return ['n' => $__cv[$lang] ?? $__cv['it'], 'a' => $__cv['a']]; }, array_values($__cities)),
    ];
}

// FIX 2026-11-24 (TEMA Ticket #1083) — meta description (mancava: SEO 58 su PageSpeed). Titolo + sottotitolo, tagliati a ~158 caratteri.
$__meta_desc = trim($h1 . '. ' . $sub);
if (function_exists('mb_strimwidth')) { $__meta_desc = mb_strimwidth($__meta_desc, 0, 158, '…', 'UTF-8'); }

// FIX 2026-11-24 (TEMA Ticket #1083) — velocità mobile: widget chat Amelia dopo la prima interazione o dopo 4 s.
// Il widget arriva da uno snippet fuori dal tema, quindi si riscrive il suo <script> nell'HTML finale
// (il buffer si chiude in fondo alla pagina). Se il tag non si trova, la pagina resta com'era.
ob_start(function ($__html) {
    // FIX 2026-11-24 (TEMA Ticket #1083) — il CSS personalizzato del sito (<style id="sccss">, plugin Simple Custom CSS) apre con
    // @import del font Inter: catena che blocca il disegno della pagina (PageSpeed: 750 ms). Sulla sola LP l'@import esce dal CSS
    // e Inter si carica con un <link> non bloccante (media=print -> all). Stesso font, stesso display=swap.
    $__html = preg_replace("#@import\\s+url\\(\\s*['\"]https://fonts\\.googleapis\\.com/css2\\?family=Inter[^'\")]*['\"]\\s*\\)\\s*;#i", '', $__html, 1, $__n_imp);
    if (!empty($__n_imp)) {
        $__inter = 'https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&amp;display=swap';
        $__html = preg_replace('#</head>#i', '<link rel="stylesheet" href="' . $__inter . '" media="print" onload="this.media=\'all\';this.onload=null;"><noscript><link rel="stylesheet" href="' . $__inter . '"></noscript></head>', $__html, 1);
    }
    return preg_replace_callback('#<script\b[^>]*amelia-loader-v2\.js[^>]*></script>#i', function ($__m) {
        if (!preg_match('/\bsrc=["\']([^"\']+)["\']/i', $__m[0], $__s)) return $__m[0];
        $__ctx = preg_match('/\bdata-context=["\']([^"\']*)["\']/i', $__m[0], $__c) ? $__c[1] : '';
        return '<script type="text/plain" data-toa-late="1" data-src="' . esc_attr($__s[1]) . '" data-context="' . esc_attr($__ctx) . '"></script>';
    }, $__html);
});
?><!DOCTYPE html>
<html lang="<?php echo esc_attr($lang); ?>">
<head>
<meta charset="<?php bloginfo('charset'); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex,nofollow,noarchive">
<meta name="description" content="<?php echo esc_attr($__meta_desc); ?>">
<?php wp_head(); ?>
<style>
/* Landing Ads — tema NERO on-brand, scoped. body.toa-ads-lp + !important per battere il CSS del tema. */
body.toa-ads-lp{margin:0!important;background:#0a0a0a!important;color:#fff!important;-webkit-font-smoothing:antialiased}
body.toa-ads-lp .toa-ads-wrap{max-width:1160px;margin:0 auto;padding:26px 22px 56px}
body.toa-ads-lp .toa-ads-logo{display:block;height:38px;width:auto;margin:0 0 22px}
body.toa-ads-lp .toa-ads-grid{display:grid;grid-template-columns:1.05fr .95fr;gap:48px;align-items:start;min-height:auto}
body.toa-ads-lp .toa-ads-eyebrow{color:#c2f24e!important;font-size:12.5px;font-weight:700;letter-spacing:1.6px;margin:0 0 14px}
body.toa-ads-lp .toa-ads-h1{font-size:38px;line-height:1.14;font-weight:800;margin:0 0 16px;color:#fff!important;-webkit-text-fill-color:#fff!important;background:none!important}
body.toa-ads-lp .toa-ads-sub{font-size:18px;line-height:1.55;color:#d2d2d2!important;margin:0 0 24px}
body.toa-ads-lp .toa-ads-bullets{list-style:none!important;margin:0 0 26px;padding:0}
body.toa-ads-lp .toa-ads-bullets li{position:relative;padding:8px 0 8px 30px;font-size:15.5px;color:#ededed!important;border-bottom:1px solid #232323;list-style:none!important}
body.toa-ads-lp .toa-ads-bullets li:before{content:"";position:absolute;left:2px;top:12px;width:15px;height:8px;border-left:3px solid #c2f24e;border-bottom:3px solid #c2f24e;transform:rotate(-45deg)}
body.toa-ads-lp .toa-ads-serv{color:#a9a9a9!important;font-size:14px;line-height:1.55;margin:0 0 22px;max-width:560px}
body.toa-ads-lp .toa-ads-contact{display:flex;flex-wrap:wrap;gap:10px}
body.toa-ads-lp .toa-ads-btn{display:inline-flex;align-items:center;gap:7px;padding:11px 18px;border-radius:9px;text-decoration:none!important;font-weight:700;font-size:14.5px;border:1.5px solid #3a3a3a;color:#fff!important;background:transparent}
body.toa-ads-lp .toa-ads-btn--call{background:transparent!important;color:#fff!important;border-color:#3a3a3a} /* FIX 2026-06-24 marco — declassato da lime a outline: il form torna protagonista */
body.toa-ads-lp .toa-ads-btn:hover{border-color:#c2f24e}
body.toa-ads-lp .toa-ads-formhead{font-size:18px;line-height:1.35;font-weight:800;color:#fff!important;margin:0 0 14px;padding:0} /* FIX 2026-06-24 marco */
body.toa-ads-lp .toa-ads-contacthint{font-size:13px;color:#9a9a9a!important;margin:18px 0 8px;font-weight:600}
body.toa-ads-lp .toa-ads-b2bnotice{margin:0 0 14px;padding:11px 13px;border:1px solid #2a2a2a;border-left:3px solid #c2f24e;border-radius:8px;background:rgba(194,242,78,0.06)} /* FIX 2026-06-24 marco — avviso self-exit talent */
body.toa-ads-lp .toa-ads-b2bnotice b{display:block;font-size:13.5px;line-height:1.4;color:#fff!important;font-weight:700}
body.toa-ads-lp .toa-ads-b2bnotice a{display:inline-block;margin-top:6px;font-size:13px;color:#c2f24e!important;text-decoration:none!important;font-weight:600}
body.toa-ads-lp .toa-ads-b2bnotice a:hover{text-decoration:underline!important}
/* FIX 2026-07-10 marco — WhatsApp card pari peso al form, etichetta B2B integrata */
body.toa-ads-lp .toa-ads-wacard{margin:0 0 22px;padding:18px 20px;border:1.5px solid #2a2a2a;border-left:4px solid #c2f24e;border-radius:10px;background:rgba(194,242,78,0.06)}
body.toa-ads-lp .toa-ads-wacard-head{font-size:16px;font-weight:800;color:#fff!important;margin:0 0 6px}
body.toa-ads-lp .toa-ads-wacard-b2b{font-size:13px;color:#c2f24e!important;font-weight:700;margin:0 0 12px;line-height:1.4}
body.toa-ads-lp .toa-ads-btn--wabig{display:inline-flex;align-items:center;gap:8px;padding:13px 22px;border-radius:9px;text-decoration:none!important;font-weight:800;font-size:15.5px;background:#c2f24e!important;color:#0a0a0a!important;border:none}
body.toa-ads-lp .toa-ads-btn--wabig:hover{filter:brightness(1.08)}
body.toa-ads-lp .toa-ads-dblink{display:inline-block;margin-top:18px;color:#c2f24e!important;text-decoration:none!important;font-weight:600;font-size:14.5px;border-bottom:1px solid transparent}
body.toa-ads-lp .toa-ads-dblink:hover{border-bottom-color:#c2f24e}
/* il form (form-b2b-inline) è già una card stilata dal tema */
body.toa-ads-lp .toa-ads-formcol .cta-section{padding:0!important;margin:0!important;background:transparent!important}
body.toa-ads-lp .toa-ads-formcol .container{padding:0!important;max-width:none!important}
body.toa-ads-lp .toa-ads-trust{display:inline-flex;flex-wrap:wrap;align-items:center;gap:8px;margin:0 0 18px;padding:9px 14px;border:1px solid #2a2a2a;border-radius:8px;background:rgba(194,242,78,0.06);color:#ededed!important;font-size:13.5px;font-weight:600;line-height:1.4}
body.toa-ads-lp .toa-ads-trust .stars{color:#c2f24e!important;letter-spacing:1px}
body.toa-ads-lp .toa-ads-footer{margin:44px 0 0;padding-top:18px;border-top:1px solid #232323;text-align:center}
body.toa-ads-lp .toa-ads-footer a{color:#8a8a8a!important;text-decoration:none!important;font-size:13px;margin:0 10px}
body.toa-ads-lp .toa-ads-footer a:hover{color:#c2f24e!important}
/* FIX 2026-08-31 marco — mini-gallery foto reali (piccole, come chiesto: qualità foto originali non altissima) */
body.toa-ads-lp .toa-ads-gallery{padding:6px 0 0;text-align:center}
body.toa-ads-lp .toa-ads-gallery-lab{font-size:11px;letter-spacing:2px;text-transform:uppercase;color:#777!important;margin:0 0 12px}
body.toa-ads-lp .toa-ads-gallery-grid{display:flex;flex-wrap:wrap;justify-content:center;gap:6px}
body.toa-ads-lp .toa-ads-gallery-grid img{width:120px;height:120px;object-fit:cover;border-radius:8px;opacity:.75;transition:opacity .2s}
body.toa-ads-lp .toa-ads-gallery-grid img:hover{opacity:1}
/* FIX 2026-11-25 (#1083) - sezione foto vere eventi (hostess-eventi): apertura larga + griglia, WebP/JPG 480-960, brand dei clienti sfocati */
body.toa-ads-lp .toa-ads-evph{max-width:960px;margin:0 auto;padding:28px 16px 8px}
body.toa-ads-lp .toa-ads-evph-lab{font-size:11px;letter-spacing:2px;text-transform:uppercase;color:#777!important;margin:0 0 14px;text-align:center}
body.toa-ads-lp .toa-ads-evph figure{margin:0}
body.toa-ads-lp .toa-ads-evph img{display:block;width:100%;height:auto;border-radius:10px;background:#1a1a1a}
body.toa-ads-lp .toa-ads-evph figcaption{font-size:12px;color:#8a8a8a;margin:6px 2px 0;line-height:1.35}
body.toa-ads-lp .toa-ads-evph-hero{margin-bottom:10px}
body.toa-ads-lp .toa-ads-evph-grid{display:grid;grid-template-columns:repeat(2,1fr);gap:10px}
body.toa-ads-lp .toa-ads-evph-grid img{aspect-ratio:3/4;object-fit:cover}
@media(min-width:768px){body.toa-ads-lp .toa-ads-evph-grid{grid-template-columns:repeat(3,1fr)}}
/* FIX 2026-08-31 marco — ruoli offerti (griglia, quanti ne servono) */
body.toa-ads-lp .toa-ads-roles{padding:28px 0 0;text-align:center}
body.toa-ads-lp .toa-ads-roles-lab{font-size:11px;letter-spacing:2px;text-transform:uppercase;color:#777!important;margin:0 0 14px}
body.toa-ads-lp .toa-ads-roles-grid{display:flex;flex-wrap:wrap;justify-content:center;gap:14px}
body.toa-ads-lp .toa-ads-role-card{width:90px}
body.toa-ads-lp .toa-ads-role-card img{width:90px;height:120px;object-fit:cover;border-radius:8px;display:block}
body.toa-ads-lp .toa-ads-role-card span{display:block;margin-top:6px;font-size:11px;color:#ccc!important;font-weight:600;letter-spacing:.3px}
/* FIX 2026-09-02 marco — ruolo senza foto (in coda): pill di solo testo, stesso posto della card */
/* FIX 2026-09-08 marco — align-self:center: la griglia e' flex, senza questo una pill finita
   accanto a una card si stirava a tutta altezza e sembrava un riquadro vuoto (visto sulle fiere) */
body.toa-ads-lp .toa-ads-role-pill{display:inline-block;align-self:center;padding:10px 18px;border:1px solid #2a2a2a;border-radius:20px;font-size:13px;color:#eee!important;font-weight:600;background:rgba(255,255,255,.02)}
/* FIX 2026-09-01 marco — "Come funziona" 3 passaggi */
body.toa-ads-lp .toa-ads-how{padding:34px 0 0;text-align:center}
body.toa-ads-lp .toa-ads-how-lab{font-size:11px;letter-spacing:2px;text-transform:uppercase;color:#777!important;margin:0 0 20px}
body.toa-ads-lp .toa-ads-how-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:22px;max-width:900px;margin:0 auto;text-align:left}
body.toa-ads-lp .toa-ads-how-step{padding:16px 16px 14px;border:1px solid #2a2a2a;border-radius:10px;background:rgba(255,255,255,.02)}
body.toa-ads-lp .toa-ads-how-num{display:inline-flex;align-items:center;justify-content:center;width:24px;height:24px;border-radius:50%;background:#c2f24e;color:#0a0a0a!important;font-weight:800;font-size:12.5px;margin:0 0 10px}
body.toa-ads-lp .toa-ads-how-step h3{font-size:14.5px;font-weight:800;color:#fff!important;margin:0 0 6px;line-height:1.3}
body.toa-ads-lp .toa-ads-how-step p{font-size:13px;line-height:1.5;color:#a9a9a9!important;margin:0}
/* FIX 2026-09-01 marco — FAQ, <details> nativo, niente JS */
body.toa-ads-lp .toa-ads-faq{padding:34px 0 0;text-align:center;max-width:760px;margin:0 auto}
body.toa-ads-lp .toa-ads-faq-lab{font-size:11px;letter-spacing:2px;text-transform:uppercase;color:#777!important;margin:0 0 16px}
body.toa-ads-lp .toa-ads-faq-item{text-align:left;border-bottom:1px solid #232323;padding:14px 2px}
body.toa-ads-lp .toa-ads-faq-item summary{cursor:pointer;font-size:14.5px;font-weight:700;color:#fff!important;list-style:none;display:flex;align-items:center;justify-content:space-between;gap:10px}
body.toa-ads-lp .toa-ads-faq-item summary::-webkit-details-marker{display:none}
body.toa-ads-lp .toa-ads-faq-item summary::after{content:"+";color:#c2f24e!important;font-size:18px;font-weight:400;flex:0 0 auto}
body.toa-ads-lp .toa-ads-faq-item[open] summary::after{content:"–"}
body.toa-ads-lp .toa-ads-faq-item p{font-size:13.5px;line-height:1.55;color:#a9a9a9!important;margin:10px 0 0}
@media(max-width:768px){
  body.toa-ads-lp .toa-ads-how-grid{grid-template-columns:1fr}
}
@media(max-width:880px){
  body.toa-ads-lp .toa-ads-grid{grid-template-columns:1fr;gap:28px}
  body.toa-ads-lp .toa-ads-h1{font-size:28px}
  body.toa-ads-lp .toa-ads-sub{font-size:16px;margin-bottom:18px}
}
/* FIX 2026-09-08 marco — landing fiera: paragrafo su misura sotto l'hero */
.toa-ads-fiera-note{max-width:820px;margin:34px auto 0;padding:20px 22px;border:1px solid rgba(255,255,255,.14);border-radius:14px;background:rgba(255,255,255,.03)}
.toa-ads-fiera-note p{margin:0;color:#d8d8d8;font-size:1rem;line-height:1.65}
@media(max-width:768px){.toa-ads-fiera-note{margin-top:26px;padding:16px}}
</style>
</head>
<body class="toa-ads-lp">
<div class="toa-ads-wrap">

  <img class="toa-ads-logo" src="<?php echo esc_url($LOGO); ?>" alt="TOAgency" width="38" height="38" decoding="async">

  <div class="toa-ads-grid">
    <!-- COLONNA SINISTRA: messaggio + contatti -->
    <div class="toa-ads-msgcol">
      <p class="toa-ads-eyebrow"><?php echo esc_html($eyebrow); ?></p>
      <h1 class="toa-ads-h1" id="toaLpH1"><?php echo esc_html($h1); ?></h1>
      <div class="toa-ads-trust"><span class="stars">★★★★★</span> <?php echo toa_rating_testo(_ht($trust_l)); ?></div>
      <p class="toa-ads-sub" id="toaLpSub"><?php echo esc_html($sub); ?></p>
      <?php if (!empty($__city_js)): /* #1244 — città cercata, scritta nel browser (pagina in cache uguale per tutti) */ ?>
      <script>
      (function(){
        try {
          var D = <?php echo wp_json_encode($__city_js, JSON_HEX_TAG | JSON_HEX_AMP | JSON_UNESCAPED_UNICODE); ?>;
          var qs = new URLSearchParams(location.search), ks = ['citta','utm_term','kw'], i, j, k, v, name = '';
          for (i = 0; i < ks.length && !name; i++) {
            v = (qs.get(ks[i]) || '').slice(0,200).toLowerCase();
            if (v.normalize) v = v.normalize('NFD').replace(/[\u0300-\u036f]/g, '');
            if (!v) continue;
            for (j = 0; j < D.c.length && !name; j++)
              for (k = 0; k < D.c[j].a.length; k++)
                if (new RegExp('(^|[^a-z])' + D.c[j].a[k] + '([^a-z]|$)').test(v)) { name = D.c[j].n; break; }
          }
          if (!name) return;
          document.getElementById('toaLpH1').textContent = D.h1.replace('{C}', name);
          document.getElementById('toaLpSub').textContent = D.sub.replace('{C}', name);
        } catch(e) {}
      })();
      </script>
      <?php endif; ?>
      <ul class="toa-ads-bullets">
        <?php foreach ($bullets as $b): ?>
          <li><?php echo esc_html($b); ?></li>
        <?php endforeach; ?>
      </ul>
      <?php if ($serv): ?><p class="toa-ads-serv"><?php echo esc_html($serv); ?></p><?php endif; ?>

      <!-- FIX 2026-07-10 marco — card WhatsApp pari peso al form, etichetta B2B integrata -->
      <?php if ($lang !== 'fr'): ?>
      <div class="toa-ads-wacard">
        <p class="toa-ads-wacard-head"><?php echo _ht($wabig_l); ?></p>
        <p class="toa-ads-wacard-b2b"><?php echo _ht($b2bonly_l); ?></p>
        <a class="toa-ads-btn--wabig" href="<?php echo esc_url($WA_HREF); ?>" target="_blank" rel="noopener" onclick="toaLpTrack('whatsapp')">WhatsApp &rarr;</a>
      </div>
      <?php endif; ?>

      <p class="toa-ads-contacthint"><?php echo _ht($contacthint_l); ?></p>
      <div class="toa-ads-contact">
        <?php /* FIX 2026-10-14 (TEMA LP-FRANCIA) — su /fr/ niente numero di telefono: solo email france@ o form (richiesta Marco) */ ?>
        <?php if ($lang === 'fr'): ?>
        <a class="toa-ads-btn toa-ads-btn--call" href="mailto:france@toagency.it" onclick="toaLpTrack('email')">✉️ france@toagency.it</a>
        <?php else: ?>
        <a class="toa-ads-btn toa-ads-btn--call" href="tel:<?php echo esc_attr($TEL_RAW); ?>" onclick="toaLpTrack('call')">📞 <?php echo _ht($call_l); ?> <?php echo esc_html($TEL_DISP); ?></a>
        <?php endif; ?>
        <?php if ($lang !== 'fr'): ?>
        <a class="toa-ads-btn" href="<?php echo esc_url($WA_HREF); ?>" target="_blank" rel="noopener" onclick="toaLpTrack('whatsapp')">WhatsApp</a>
        <?php endif; ?>
      </div>
    </div>

    <!-- COLONNA DESTRA: form preventivo (azione protagonista) -->
    <div class="toa-ads-formcol">
      <p class="toa-ads-formhead"><?php echo _ht($formhead_l); ?></p>
      <div class="toa-ads-b2bnotice">
        <b><?php echo _ht($b2bonly_l); ?></b>
        <a href="<?php echo esc_url($REG_TALENT); ?>"><?php echo _ht($talentexit_l); ?> &rarr;</a>
      </div>
      <?php $GLOBALS['toa_no_gate'] = true; /* #1244 — landing Ads: modulo subito visibile; chi cerca lavoro ha già il link qui sopra */ toa_component('form-b2b-inline'); ?>
    </div>
  </div>

  <?php
  // FIX 2026-09-02 marco — sezioni extra generalizzate a più landing (era solo hostess-eventi); dati per-chiave, un solo blocco HTML per tutte
  $__extra_keys = ['hostess-eventi', 'models-aziende', 'attori-produzioni', 'casting-produzioni'];
  $__how_map = [
    'hostess-eventi' => [
      ['it'=>['t'=>"Raccontaci l'evento",'d'=>'Data, città, quante persone, quali lingue, cosa devono fare. Bastano due righe.'],
       'en'=>['t'=>'Tell us about your event','d'=>'Date, city, how many people, which languages, what they need to do. A couple of lines is enough.'],
       'fr'=>['t'=>'Parlez-nous de votre événement','d'=>'Date, ville, combien de personnes, quelles langues, quelles missions. Deux lignes suffisent.'],
       'es'=>['t'=>'Cuéntanos tu evento','d'=>'Fecha, ciudad, cuántas personas, qué idiomas, qué tienen que hacer. Bastan dos líneas.']],
      ['it'=>['t'=>'Ricevi i profili e il preventivo','d'=>'Ti mandiamo una rosa con foto, esperienza e lingue parlate, insieme al preventivo. Scegli tu chi vuoi in squadra.'],
       'en'=>['t'=>'Get profiles and a quote','d'=>'We send you a shortlist with photos, experience and languages, along with the quote. You pick your team.'],
       'fr'=>['t'=>'Recevez profils et devis','d'=>'Nous vous envoyons une sélection avec photos, expérience et langues parlées, ainsi que le devis. C\'est vous qui choisissez votre équipe.'],
       'es'=>['t'=>'Recibe perfiles y presupuesto','d'=>'Te enviamos una selección con fotos, experiencia e idiomas, junto al presupuesto. Eliges tú a tu equipo.']],
      ['it'=>['t'=>'Al resto pensiamo noi','d'=>'Contratti, compensi e coordinamento sul posto sono a carico nostro. Un solo referente, una sola fattura.'],
       'en'=>['t'=>'We handle the rest','d'=>'Contracts, fees and on-site coordination are on us. One contact, one invoice.'],
       'fr'=>['t'=>'Un seul interlocuteur','d'=>'Vous échangez avec un seul interlocuteur et recevez une seule facture.'],
       'es'=>['t'=>'Del resto nos ocupamos nosotros','d'=>'Contratos, honorarios y coordinación in situ corren por nuestra cuenta. Un solo interlocutor, una sola factura.']],
    ],
    'models-aziende' => [
      ['it'=>['t'=>'Raccontaci il progetto','d'=>'Location, data, che tipo di shooting o campagna, quale look cerchi. Bastano due righe.'],
       'en'=>['t'=>'Tell us about your project','d'=>"Location, date, type of shoot or campaign, what look you're after. A couple of lines is enough."],
       'fr'=>['t'=>'Parlez-nous de votre projet','d'=>'Lieu, date, type de shooting ou de campagne, quel style vous recherchez. Deux lignes suffisent.'],
       'es'=>['t'=>'Cuéntanos tu proyecto','d'=>'Localización, fecha, tipo de sesión o campaña, qué imagen buscas. Bastan dos líneas.']],
      ['it'=>['t'=>'Ricevi i profili e il preventivo','d'=>'Ti mandiamo una selezione di modelle e modelli con foto, misure ed esperienza, insieme al preventivo. Scegli tu chi vuoi.'],
       'en'=>['t'=>'Get profiles and a quote','d'=>'We send you a shortlist of models with photos, measurements and experience, along with the quote. You pick who you want.'],
       'fr'=>['t'=>'Recevez profils et devis','d'=>'Nous vous envoyons une sélection de mannequins avec photos, mensurations et expérience, ainsi que le devis. C\'est vous qui choisissez.'],
       'es'=>['t'=>'Recibe perfiles y presupuesto','d'=>'Te enviamos una selección de modelos con fotos, medidas y experiencia, junto al presupuesto. Eliges tú a quién quieres.']],
      ['it'=>['t'=>'Al resto pensiamo noi','d'=>'Contratti, liberatorie e compensi sono a carico nostro. Un solo referente, una sola fattura.'],
       'en'=>['t'=>'We handle the rest','d'=>'Contracts, releases and fees are on us. One contact, one invoice.'],
       'fr'=>['t'=>'Nous nous occupons du reste','d'=>'Contrats, autorisations et rémunérations sont à notre charge. Un seul interlocuteur, une seule facture.'],
       'es'=>['t'=>'Del resto nos ocupamos nosotros','d'=>'Contratos, autorizaciones y honorarios corren por nuestra cuenta. Un solo interlocutor, una sola factura.']],
    ],
    'attori-produzioni' => [
      ['it'=>['t'=>'Raccontaci il progetto','d'=>'Ruolo cercato, tipo di produzione, location, tempistiche. Bastano due righe.'],
       'en'=>['t'=>'Tell us about your project','d'=>"Role you're casting, type of production, location, timeline. A couple of lines is enough."],
       'fr'=>['t'=>'Parlez-nous de votre projet','d'=>'Rôle recherché, type de production, lieu, calendrier. Deux lignes suffisent.'],
       'es'=>['t'=>'Cuéntanos tu proyecto','d'=>'Papel buscado, tipo de producción, localización, plazos. Bastan dos líneas.']],
      ['it'=>['t'=>'Ricevi i profili e il preventivo','d'=>'Ti mandiamo una selezione di attori, attrici e comparse con foto e provini, insieme al preventivo. Scegli tu il cast.'],
       'en'=>['t'=>'Get profiles and a quote','d'=>'We send you a shortlist of actors and extras with photos and audition tapes, along with the quote. You pick the cast.'],
       'fr'=>['t'=>'Recevez profils et devis','d'=>'Nous vous envoyons une sélection d\'acteurs et de figurants avec photos et bandes d\'essai, ainsi que le devis. C\'est vous qui choisissez le casting.'],
       'es'=>['t'=>'Recibe perfiles y presupuesto','d'=>'Te enviamos una selección de actores y figurantes con fotos y pruebas, junto al presupuesto. Eliges tú el reparto.']],
      ['it'=>['t'=>'Al resto pensiamo noi','d'=>'Contratti, liberatorie e compensi sono a carico nostro. Un solo referente, una sola fattura.'],
       'en'=>['t'=>'We handle the rest','d'=>'Contracts, releases and fees are on us. One contact, one invoice.'],
       'fr'=>['t'=>'Nous nous occupons du reste','d'=>'Contrats, autorisations et rémunérations sont à notre charge. Un seul interlocuteur, une seule facture.'],
       'es'=>['t'=>'Del resto nos ocupamos nosotros','d'=>'Contratos, autorizaciones y honorarios corren por nuestra cuenta. Un solo interlocutor, una sola factura.']],
    ],
    'casting-produzioni' => [ // FIX 2026-09-02 marco — testo diverso da attori-produzioni (stesso dominio, pagina "casting completo" più ampia): evita doppioni SEO
      ['it'=>['t'=>'Raccontaci la produzione','d'=>'Tipo di produzione, ruoli cercati (modelli, attori, comparse...), location, tempistiche. Bastano due righe.'],
       'en'=>['t'=>'Tell us about your production','d'=>"Type of production, roles you're casting (models, actors, extras...), location, timeline. A couple of lines is enough."],
       'fr'=>['t'=>'Parlez-nous de votre production','d'=>'Type de production, rôles recherchés (mannequins, acteurs, figurants...), lieu, calendrier. Deux lignes suffisent.'],
       'es'=>['t'=>'Cuéntanos tu producción','d'=>'Tipo de producción, papeles buscados (modelos, actores, figurantes...), localización, plazos. Bastan dos líneas.']],
      ['it'=>['t'=>'Ricevi il cast e il preventivo','d'=>'Ti mandiamo una selezione di profili con foto e provini, insieme al preventivo. Scegli tu chi vuoi.'],
       'en'=>['t'=>'Get your cast and a quote','d'=>'We send you a shortlist of profiles with photos and audition tapes, along with the quote. You pick who you want.'],
       'fr'=>['t'=>'Recevez le casting et le devis','d'=>'Nous vous envoyons une sélection de profils avec photos et bandes d\'essai, ainsi que le devis. C\'est vous qui choisissez.'],
       'es'=>['t'=>'Recibe el reparto y el presupuesto','d'=>'Te enviamos una selección de perfiles con fotos y pruebas, junto al presupuesto. Eliges tú a quién quieres.']],
      ['it'=>['t'=>'Al resto pensiamo noi','d'=>'Contratti, liberatorie e compensi sono a carico nostro. Un solo referente, una sola fattura.'],
       'en'=>['t'=>'We handle the rest','d'=>'Contracts, releases and fees are on us. One contact, one invoice.'],
       'fr'=>['t'=>'Nous nous occupons du reste','d'=>'Contrats, autorisations et rémunérations sont à notre charge. Un seul interlocuteur, une seule facture.'],
       'es'=>['t'=>'Del resto nos ocupamos nosotros','d'=>'Contratos, autorizaciones y honorarios corren por nuestra cuenta. Un solo interlocutor, una sola factura.']],
    ],
  ];
  $__gallery_map = [
    'hostess-eventi'     => ['g01','g06','g11','g16','g21','g26','g31','g36'],
    'models-aziende'     => [], // in coda: aspetta foto shooting da Marco
    'attori-produzioni'  => [], // in coda: aspetta foto set/produzione da Marco
    'casting-produzioni' => [], // in coda: aspetta foto produzione da Marco
  ];
  // FIX 2026-08-31 marco — etichette al plurale/generico: sono ruoli offerti, non una persona (niente nome proprio a fianco)
  $__roles_map = [
    'hostess-eventi' => [
      ['img'=>'hostess.jpg',   'label'=>['it'=>'Hostess','en'=>'Hostesses','fr'=>'Hôtesses','es'=>'Azafatas']],
      ['img'=>'steward.jpg',   'label'=>['it'=>'Steward','en'=>'Stewards','fr'=>'Stewards','es'=>'Stewards']],
      ['img'=>'security.jpg', 'label'=>['it'=>'Security','en'=>'Security','fr'=>'Sécurité','es'=>'Seguridad']],
      ['img'=>'promoter.jpg', 'label'=>['it'=>'Promoter','en'=>'Promoters','fr'=>'Promoteurs','es'=>'Promotores']],
      ['img'=>'bartender.jpg','label'=>['it'=>'Bartender','en'=>'Bartenders','fr'=>'Barmans','es'=>'Bartenders']],
      ['img'=>'cameriera.jpg','label'=>['it'=>'Camerieri','en'=>'Waiters','fr'=>'Serveurs','es'=>'Camareros']],
      ['img'=>'interprete.jpg','label'=>['it'=>'Interpreti','en'=>'Interpreters','fr'=>'Interprètes','es'=>'Intérpretes']],
      ['img'=>'autista.jpg',  'label'=>['it'=>'Autisti','en'=>'Drivers','fr'=>'Chauffeurs','es'=>'Conductores']],
      ['img'=>'dj.jpg',       'label'=>['it'=>'DJ','en'=>'DJs','fr'=>'DJs','es'=>'DJs']],
      ['img'=>'fotografa.jpg','label'=>['it'=>'Fotografi','en'=>'Photographers','fr'=>'Photographes','es'=>'Fotógrafos']],
      ['img'=>'videomaker.jpg','label'=>['it'=>'Videomaker','en'=>'Videomakers','fr'=>'Vidéastes','es'=>'Videomakers']],
      ['img'=>'runner.jpg',   'label'=>['it'=>'Runner','en'=>'Runners','fr'=>'Coursiers','es'=>'Runners']],
    ],
    'models-aziende' => [ // FIX 2026-09-02 marco — solo etichetta, niente foto (in coda: aspetta foto da Marco)
      ['label'=>['it'=>'Modelle','en'=>'Female Models','fr'=>'Mannequins femmes','es'=>'Modelos mujeres']],
      ['label'=>['it'=>'Modelli','en'=>'Male Models','fr'=>'Mannequins hommes','es'=>'Modelos hombres']],
      ['label'=>['it'=>'Fit Model','en'=>'Fit Models','fr'=>'Fit Models','es'=>'Fit Models']],
      ['label'=>['it'=>'Hand Model','en'=>'Hand Models','fr'=>'Hand Models','es'=>'Hand Models']],
      ['label'=>['it'=>'Hostess Shooting','en'=>'Shoot Hostesses','fr'=>'Hôtesses shooting','es'=>'Azafatas de shooting']],
    ],
    'attori-produzioni' => [ // FIX 2026-09-02 marco — solo etichetta, niente foto (in coda: aspetta foto da Marco)
      ['label'=>['it'=>'Attori','en'=>'Actors','fr'=>'Acteurs','es'=>'Actores']],
      ['label'=>['it'=>'Attrici','en'=>'Actresses','fr'=>'Actrices','es'=>'Actrices']],
      ['label'=>['it'=>'Comparse','en'=>'Extras','fr'=>'Figurants','es'=>'Extras']],
      ['label'=>['it'=>'Figuranti Speciali','en'=>'Featured Extras','fr'=>'Figurants spéciaux','es'=>'Extras especiales']],
      ['label'=>['it'=>'Bambini Attori','en'=>'Child Actors','fr'=>'Enfants acteurs','es'=>'Niños actores']],
    ],
    'casting-produzioni' => [ // FIX 2026-09-02 marco — mix modelli+attori (posizionamento "casting completo" della pagina), diverso da attori-produzioni; solo etichetta, niente foto
      ['label'=>['it'=>'Modelli','en'=>'Models','fr'=>'Mannequins','es'=>'Modelos']],
      ['label'=>['it'=>'Attori','en'=>'Actors','fr'=>'Acteurs','es'=>'Actores']],
      ['label'=>['it'=>'Comparse','en'=>'Extras','fr'=>'Figurants','es'=>'Figurantes']],
      ['label'=>['it'=>'Figuranti','en'=>'Background Talent','fr'=>'Silhouettes','es'=>'Comparsas']],
    ],
  ];
  $__faq_map = [
    'hostess-eventi' => [
      ['it'=>['q'=>'In quanto tempo ricevo il preventivo?','a'=>'Se è urgente, rispondiamo subito. Ti mandiamo preventivo e profili disponibili, gratuito e senza impegno.'],
       'en'=>['q'=>'How soon will I get a quote?','a'=>'Urgent? We reply right away. You get the quote and the available profiles, free and with no commitment.'],
       'fr'=>['q'=>'Sous quel délai vais-je recevoir le devis ?','a'=>'Urgent ? Nous répondons tout de suite. Vous recevez le devis et les profils disponibles, gratuit et sans engagement.'],
       'es'=>['q'=>'¿En cuánto tiempo recibo el presupuesto?','a'=>'¿Urgente? Respondemos enseguida. Recibes el presupuesto y los perfiles disponibles, gratis y sin compromiso.']],
      ['it'=>['q'=>'Quali zone coprite?','a'=>"Tutta Italia. Lavoriamo anche all'estero: Cannes, Parigi, Madrid, Monaco, Amsterdam."],
       'en'=>['q'=>'Which areas do you cover?','a'=>'All of Italy. We also work abroad: Cannes, Paris, Madrid, Monaco, Amsterdam.'],
       'fr'=>['q'=>'Quelles zones couvrez-vous ?','a'=>"Partout en France, ainsi que dans toute l'Italie. Nous intervenons aussi à l'étranger : Madrid, Monaco, Amsterdam."],
       'es'=>['q'=>'¿Qué zonas cubrís?','a'=>'Toda Italia. También trabajamos en el extranjero: Cannes, París, Madrid, Mónaco, Ámsterdam.']],
      ['it'=>['q'=>'Quanto costa una hostess?','a'=>'A partire da 129 € per una giornata piena (+ IVA per clienti italiani soggetti); mezza giornata costa meno. Il prezzo dipende da città, durata, lingue e mansioni. Se hai già un budget, dicci la cifra: con oltre 20.000 profili costruiamo la squadra dentro quella.'],
       'en'=>['q'=>'How much does a hostess cost?','a'=>'From €129 for a full day (VAT applies to Italian VAT-registered clients only); half days cost less. The final price depends on city, duration, languages and duties. If you already have a budget, tell us the figure: with over 20,000 profiles we build the team within it.'],
       'fr'=>['q'=>'Combien coûte une hôtesse ?','a'=>"À partir de 369 € pour une journée complète. Le prix final dépend de la ville, de la durée, des langues et des missions. Indiquez-nous vos dates et votre budget : avec plus de 20 000 profils, nous constituons l'équipe dans cette limite et vous envoyons un devis gratuit."],
       'es'=>['q'=>'¿Cuánto cuesta una azafata?','a'=>'Desde 129 € por una jornada completa (IVA solo para clientes italianos sujetos a IVA); media jornada cuesta menos. El precio depende de la ciudad, la duración, los idiomas y las funciones. Si ya tienes un presupuesto, dinos la cifra: con más de 20.000 perfiles formamos el equipo dentro de esa cantidad.']],
      ['it'=>['q'=>'Con quanto preavviso devo prenotare?','a'=>'Nessun preavviso minimo. Ci attiviamo in qualsiasi momento, anche last minute.'],
       'en'=>['q'=>'How far in advance do I need to book?','a'=>'No minimum notice. We can step in at any time, including last minute.'],
       'fr'=>['q'=>"Combien de temps à l'avance faut-il réserver ?",'a'=>"Aucun délai minimum. Nous intervenons à tout moment, y compris en dernière minute."],
       'es'=>['q'=>'¿Con cuánta antelación hay que reservar?','a'=>'Sin antelación mínima. Nos activamos en cualquier momento, incluso a última hora.']],
      ['it'=>['q'=>'Il personale parla lingue straniere?','a'=>'Sì. Selezioniamo hostess, steward e interpreti multilingue in base alle lingue che ti servono.'],
       'en'=>['q'=>'Does your staff speak foreign languages?','a'=>'Yes. We select multilingual hostesses, stewards and interpreters based on the languages you need.'],
       'fr'=>['q'=>'Votre personnel parle-t-il des langues étrangères ?','a'=>"Oui. Nous sélectionnons hôtesses, stewards et interprètes multilingues selon les langues dont vous avez besoin."],
       'es'=>['q'=>'¿El personal habla idiomas extranjeros?','a'=>'Sí. Seleccionamos azafatas, azafatos e intérpretes multilingües según los idiomas que necesites.']],
      ['it'=>['q'=>'Cosa succede se una persona dà forfait?','a'=>'La sostituiamo subito. Di notte, di domenica, a Natale. La reperibilità fa parte del servizio.'],
       'en'=>['q'=>'What if someone drops out at the last minute?','a'=>'We replace them immediately. At night, on Sundays, on Christmas Day. Availability is part of the service.'],
       'fr'=>['q'=>'Que se passe-t-il si une personne se désiste ?','a'=>'Nous la remplaçons immédiatement. La nuit, le dimanche, à Noël. La disponibilité fait partie du service.'],
       'es'=>['q'=>'¿Qué pasa si alguien no se presenta?','a'=>'Lo sustituimos de inmediato. De noche, en domingo, en Navidad. La disponibilidad forma parte del servicio.']],
      ['it'=>['q'=>"C'è un numero minimo di persone?",'a'=>'No. Lavoriamo anche per una sola hostess, così come per team completi su più giornate.'],
       'en'=>['q'=>'Is there a minimum number of people?','a'=>'No. We work for a single hostess just as we do for full teams over several days.'],
       'fr'=>['q'=>"Y a-t-il un nombre minimum de personnes ?",'a'=>"Non. Nous travaillons aussi bien pour une seule hôtesse que pour des équipes complètes sur plusieurs jours."],
       'es'=>['q'=>'¿Hay un número mínimo de personas?','a'=>'No. Trabajamos tanto para una sola azafata como para equipos completos durante varios días.']],
      ['it'=>['q'=>'Come funziona il pagamento?','a'=>'Le condizioni si concordano caso per caso, in base a durata e dimensione del progetto. Con pagamento anticipato applichiamo in genere uno sconto.'],
       'en'=>['q'=>'How does payment work?','a'=>'Terms are agreed case by case, based on the length and size of the project. We usually offer a discount for advance payment.'],
       'fr'=>['q'=>'Comment se passe le paiement ?','a'=>"Les conditions sont convenues au cas par cas, selon la durée et l'ampleur du projet."],
       'es'=>['q'=>'¿Cómo funciona el pago?','a'=>'Las condiciones se acuerdan caso por caso, según la duración y el tamaño del proyecto. Con pago anticipado solemos aplicar un descuento.']],
    ],
    'models-aziende'     => null, // placeholder sotto
    'attori-produzioni'  => null,
    'casting-produzioni' => null,
  ];
  // FIX 2026-09-02 marco — FAQ confermate da Marco 31/08 (diritti immagine, compenso, tempi, minorenni), stesse 4 su models-aziende/attori-produzioni/casting-produzioni
  $__faq_map['models-aziende'] = $__faq_map['attori-produzioni'] = $__faq_map['casting-produzioni'] = [
    ['it'=>['q'=>'Come funzionano i diritti di immagine?','a'=>"Si definiscono insieme prima della conferma e sono scritti nel preventivo: durata dell'utilizzo, territorio e mezzi (social, web, stampa, TV, affissione). Sai esattamente cosa stai acquistando, senza sorprese a campagna avviata."],
     'en'=>['q'=>'How do image rights work?','a'=>"They are agreed before confirmation and written into the quote: usage period, territory and media (social, web, print, TV, outdoor). You know exactly what you are buying, with no surprises once the campaign is live."],
     'fr'=>['q'=>"Comment fonctionnent les droits à l'image ?",'a'=>"Ils sont définis ensemble avant la confirmation et inscrits dans le devis : durée d'utilisation, territoire et supports (réseaux sociaux, web, presse, TV, affichage). Vous savez exactement ce que vous achetez, sans surprise une fois la campagne lancée."],
     'es'=>['q'=>'¿Cómo funcionan los derechos de imagen?','a'=>'Se definen juntos antes de la confirmación y quedan por escrito en el presupuesto: duración del uso, territorio y medios (redes sociales, web, prensa, TV, exterior). Sabes exactamente qué estás comprando, sin sorpresas una vez lanzada la campaña.']],
    ['it'=>['q'=>'Come viene calcolato il compenso?','a'=>'Dipende dal progetto: pesano il tipo di produzione, le giornate, il profilo richiesto e l\'utilizzo previsto delle immagini. Raccontaci cosa ti serve e ti mandiamo un preventivo dettagliato, voce per voce.'],
     'en'=>['q'=>'How is the fee calculated?','a'=>"It depends on the project: type of production, number of days, profile required and intended use of the images. Tell us what you need and we'll send a detailed quote, item by item."],
     'fr'=>['q'=>'Comment est calculée la rémunération ?','a'=>'Cela dépend du projet : type de production, nombre de journées, profil recherché et utilisation prévue des images. Dites-nous ce dont vous avez besoin et nous vous envoyons un devis détaillé, poste par poste.'],
     'es'=>['q'=>'¿Cómo se calcula el caché?','a'=>'Depende del proyecto: tipo de producción, número de jornadas, perfil requerido y uso previsto de las imágenes. Cuéntanos qué necesitas y te enviamos un presupuesto detallado, partida por partida.']],
    ['it'=>['q'=>'In quanto tempo ricevo i profili?','a'=>'I profili dal nostro database arrivano subito, insieme al preventivo. Se servono self-tape o provini su misura, i tempi dipendono dalla richiesta: te li indichiamo quando ti mandiamo la selezione.'],
     'en'=>['q'=>'How soon do I get the profiles?','a'=>"Profiles from our database come straight away, along with the quote. If you need self-tapes or custom auditions, timing depends on the brief — we'll tell you when we send the selection."],
     'fr'=>['q'=>'Sous quel délai vais-je recevoir les profils ?','a'=>'Les profils de notre base arrivent immédiatement, avec le devis. Si des self-tapes ou des essais sur mesure sont nécessaires, les délais dépendent de la demande : nous vous les indiquons en envoyant la sélection.'],
     'es'=>['q'=>'¿En cuánto tiempo recibo los perfiles?','a'=>'Los perfiles de nuestra base llegan de inmediato, junto al presupuesto. Si necesitas self-tapes o pruebas a medida, los plazos dependen de la petición: te los indicamos al enviarte la selección.']],
    ['it'=>['q'=>'Lavorate con talent minorenni?','a'=>"Sì. Raccogliamo il consenso firmato dei genitori per ogni minore coinvolto. Gli adempimenti verso l'Ispettorato Territoriale del Lavoro restano in capo alla produzione committente."],
     'en'=>['q'=>'Do you work with underage talent?','a'=>'Yes. We collect signed parental consent for every minor involved. Filings with the Labour Inspectorate remain the responsibility of the commissioning production.'],
     'fr'=>['q'=>'Travaillez-vous avec des talents mineurs ?','a'=>"Oui. Nous recueillons le consentement signé des parents pour chaque mineur concerné. Les démarches auprès de l'Inspection du travail restent à la charge de la production commanditaire."],
     'es'=>['q'=>'¿Trabajáis con talentos menores de edad?','a'=>'Sí. Recogemos el consentimiento firmado de los padres para cada menor implicado. Los trámites ante la Inspección de Trabajo quedan a cargo de la producción contratante.']],
  ];
  ?>

  <?php
  // FIX 2026-09-08 marco — landing fiera: "come funziona" e FAQ sono quelle di hostess-eventi
  // (valgono uguali per tutte le fiere), le figure invece sono quelle scelte per QUESTA fiera.
  if ($__fiera) {
    $__extra_keys[]    = $key;
    $__how_map[$key]   = $__how_map['hostess-eventi'];
    $__faq_map[$key]   = $__faq_map['hostess-eventi'];
    $__roles_map[$key] = $__fiera['ruoli'];
  }
  ?>

  <?php if (!empty($__fiera['blocco'])): ?>
  <section class="toa-ads-fiera-note">
    <p><?php echo esc_html($__fiera['blocco']); ?></p>
  </section>
  <?php endif; ?>

  <?php if (in_array($key, $__extra_keys, true)):
    $__how     = $__how_map[$key] ?? [];
    $__gallery = $__gallery_map[$key] ?? [];
    if ($key === 'hostess-eventi') { $__gallery = []; } /* FIX 2026-11-25 (#1083) - le foto vere sostituiscono la mini-gallery */
    $__roles   = $__roles_map[$key] ?? [];
    $__faq     = $__faq_map[$key] ?? [];
    // FIX 2026-10-03 (TEMA LP-FRANCIA) — su /fr/ sospese 2 FAQ (rimpiazzo immediato, nessun preavviso minimo) finche' Marco non conferma che valgono per la Francia (richiesta ADS FRANCIA)
    if ($lang === 'fr') { $__faq = array_values(array_filter($__faq, function($__i){ return !in_array($__i['fr']['q'] ?? '', ['Que se passe-t-il si une personne se désiste ?', "Combien de temps à l'avance faut-il réserver ?"], true); })); }
  ?>

  <?php if ($__how): ?>
  <section class="toa-ads-how">
    <div class="toa-ads-how-lab"><?php echo _ht(['it'=>'Come funziona','en'=>'How it works','fr'=>'Comment ça marche','es'=>'Cómo funciona']); ?></div>
    <div class="toa-ads-how-grid">
      <?php foreach ($__how as $__i => $__s): $__c = $__s[$lang] ?? $__s['it']; ?>
      <div class="toa-ads-how-step">
        <span class="toa-ads-how-num"><?php echo $__i + 1; ?></span>
        <h3><?php echo esc_html($__c['t']); ?></h3>
        <p><?php echo esc_html($__c['d']); ?></p>
      </div>
      <?php endforeach; ?>
    </div>
  </section>
  <?php endif; ?>

  <?php if ($key === 'hostess-eventi'):
    /* FIX 2026-11-25 (#1083) - foto vere degli eventi. Solo didascalie senza nome cliente. Il primo scatto non e' lazy. */
    $__evph = [
      ['f'=>'evento-gruppo-stand','w'=>960,'h'=>540,'w2'=>480,'h2'=>270,
       'cap'=>['it'=>'Evento beauty, Milano 2026','en'=>'Beauty event, Milan 2026','fr'=>'Événement beauté, Milan 2026','es'=>'Evento de belleza, Milán 2026'],
       'alt'=>['it'=>'Quattro hostess in divisa davanti a uno stand all\'aperto a Milano','en'=>'Four hostesses in uniform in front of an outdoor stand in Milan','fr'=>'Quatre hôtesses en uniforme devant un stand en plein air à Milan','es'=>'Cuatro azafatas de uniforme delante de un stand al aire libre en Milán']],
      ['f'=>'evento-di-spalle','w'=>720,'h'=>960,'w2'=>360,'h2'=>480,
       'cap'=>['it'=>'Il team allo stand','en'=>'The team at the stand','fr'=>'L\'équipe sur le stand','es'=>'El equipo en el stand'],
       'alt'=>['it'=>'Quattro hostess di spalle al bancone di uno stand','en'=>'Four hostesses seen from behind at a stand counter','fr'=>'Quatre hôtesses de dos au comptoir d\'un stand','es'=>'Cuatro azafatas de espaldas en el mostrador de un stand']],
      ['f'=>'evento-ritratto','w'=>731,'h'=>960,'w2'=>366,'h2'=>480,
       'cap'=>['it'=>'Accoglienza al banco','en'=>'Welcome at the counter','fr'=>'Accueil au comptoir','es'=>'Recepción en el mostrador'],
       'alt'=>['it'=>'Hostess sorridente dietro il bancone di uno stand','en'=>'Smiling hostess behind a stand counter','fr'=>'Hôtesse souriante derrière le comptoir d\'un stand','es'=>'Azafata sonriente detrás del mostrador de un stand']],
      ['f'=>'evento-stand','w'=>678,'h'=>960,'w2'=>339,'h2'=>480,
       'cap'=>['it'=>'Hostess in servizio','en'=>'Hostess on duty','fr'=>'Hôtesse en service','es'=>'Azafata en servicio'],
       'alt'=>['it'=>'Hostess seduta su uno sgabello davanti al bancone dello stand','en'=>'Hostess sitting on a stool in front of the stand counter','fr'=>'Hôtesse assise sur un tabouret devant le comptoir du stand','es'=>'Azafata sentada en un taburete delante del mostrador del stand']],
      ['f'=>'evento-briefing','w'=>720,'h'=>960,'w2'=>360,'h2'=>480,
       'cap'=>['it'=>'Briefing prima dell\'evento','en'=>'Briefing before the event','fr'=>'Briefing avant l\'événement','es'=>'Briefing antes del evento'],
       'alt'=>['it'=>'Quattro hostess in divisa si preparano in una sala prima dell\'evento','en'=>'Four hostesses in uniform getting ready in a room before the event','fr'=>'Quatre hôtesses en uniforme se préparent dans une salle avant l\'événement','es'=>'Cuatro azafatas de uniforme se preparan en una sala antes del evento']],
      ['f'=>'evento-fiera','w'=>720,'h'=>960,'w2'=>360,'h2'=>480,
       'cap'=>['it'=>'Hostess in fiera','en'=>'Hostesses at a trade fair','fr'=>'Hôtesses en salon','es'=>'Azafatas en feria'],
       'alt'=>['it'=>'Tre hostess sorridenti allo stand di una fiera','en'=>'Three smiling hostesses at a trade fair stand','fr'=>'Trois hôtesses souriantes sur un stand de salon','es'=>'Tres azafatas sonrientes en un stand de feria']],
      ['f'=>'evento-insegna','w'=>540,'h'=>960,'w2'=>270,'h2'=>480,
       'cap'=>['it'=>'Dietro le quinte','en'=>'Behind the scenes','fr'=>'Dans les coulisses','es'=>'Entre bastidores'],
       'alt'=>['it'=>'Quattro hostess in divisa si fanno un selfie nella vetrina di uno stand','en'=>'Four hostesses in uniform taking a selfie in a stand window','fr'=>'Quatre hôtesses en uniforme prennent un selfie dans la vitrine d\'un stand','es'=>'Cuatro azafatas de uniforme se hacen un selfie en el escaparate de un stand']],
    ];
    $__evph_u = function($f, $sz, $ext){ return esc_url(get_theme_file_uri('assets/lp-eventi/'.$f.'-'.$sz.'.'.$ext)); };
  ?>
  <section class="toa-ads-evph">
    <div class="toa-ads-evph-lab"><?php echo _ht(['it'=>'Eventi veri, staff vero','en'=>'Real events, real staff','fr'=>'De vrais événements, un vrai staff','es'=>'Eventos reales, personal real']); ?></div>
    <?php foreach ($__evph as $__k => $__p):
      $__alt = $__p['alt'][$lang] ?? $__p['alt']['it'];
      $__cap = $__p['cap'][$lang] ?? $__p['cap']['it'];
      $__sz  = ($__k === 0) ? '(max-width: 768px) 100vw, 960px' : '(max-width: 768px) 50vw, 310px';
      $__ld  = ($__k === 0) ? 'eager' : 'lazy';
      if ($__k === 1) echo '<div class="toa-ads-evph-grid">';
    ?>
    <figure<?php echo $__k === 0 ? ' class="toa-ads-evph-hero"' : ''; ?>>
      <picture>
        <source type="image/webp" srcset="<?php echo $__evph_u($__p['f'],480,'webp'); ?> <?php echo (int)$__p['w2']; ?>w, <?php echo $__evph_u($__p['f'],960,'webp'); ?> <?php echo (int)$__p['w']; ?>w" sizes="<?php echo esc_attr($__sz); ?>">
        <img src="<?php echo $__evph_u($__p['f'],960,'jpg'); ?>" srcset="<?php echo $__evph_u($__p['f'],480,'jpg'); ?> <?php echo (int)$__p['w2']; ?>w, <?php echo $__evph_u($__p['f'],960,'jpg'); ?> <?php echo (int)$__p['w']; ?>w" sizes="<?php echo esc_attr($__sz); ?>" alt="<?php echo esc_attr($__alt); ?>" width="<?php echo (int)$__p['w']; ?>" height="<?php echo (int)$__p['h']; ?>" loading="<?php echo $__ld; ?>" decoding="async">
      </picture>
      <figcaption><?php echo esc_html($__cap); ?></figcaption>
    </figure>
    <?php endforeach; ?>
    </div>
  </section>
  <?php endif; ?>

  <?php toa_component('brand-ticker', array('lang' => $lang)); ?>
  <?php toa_component('google-reviews'); ?>
  <?php if ($lang === 'fr'): /* FIX 2026-10-03 (TEMA LP-FRANCIA) — recensioni mostrate tradotte */ ?><p style="text-align:center;font-size:12px;color:#6b7280;margin:8px 16px 0">Avis traduits de l'italien.</p><?php endif; ?>

  <?php if ($__gallery): ?>
  <section class="toa-ads-gallery">
    <div class="toa-ads-gallery-lab"><?php echo _ht(['it'=>'Alcuni dei nostri eventi','en'=>'Some of our events','fr'=>'Quelques-uns de nos événements','es'=>'Algunos de nuestros eventos']); ?></div>
    <div class="toa-ads-gallery-grid">
      <?php foreach ($__gallery as $__g): ?>
      <?php /* FIX 2026-11-24 (#1083) — miniatura 240px WebP (era il JPG 500px mostrato a 120px) */ ?>
      <picture><source type="image/webp" srcset="<?php echo esc_url(get_theme_file_uri('assets/gallery/t/'.$__g.'.webp')); ?>"><img src="<?php echo esc_url(get_theme_file_uri('assets/gallery/'.$__g.'.jpg')); ?>" alt="TOAgency staff evento" loading="lazy" decoding="async" width="120" height="120"></picture>
      <?php endforeach; ?>
    </div>
  </section>
  <?php endif; ?>

  <?php if ($__roles): ?>
  <section class="toa-ads-roles">
    <div class="toa-ads-roles-lab"><?php echo _ht(['it'=>'Le figure che forniamo','en'=>'The staff we provide','fr'=>'Le personnel que nous fournissons','es'=>'El personal que proporcionamos']); ?></div>
    <div class="toa-ads-roles-grid">
      <?php foreach ($__roles as $__r): ?>
      <?php if (!empty($__r['img'])): ?>
      <div class="toa-ads-role-card">
        <?php /* FIX 2026-11-24 (#1083) — miniatura 180x240 WebP (era il JPG 600x800 mostrato a 90x120) */ ?>
        <picture><source type="image/webp" srcset="<?php echo esc_url(get_theme_file_uri('assets/staff/t/'.preg_replace('/\.jpg$/', '.webp', $__r['img']))); ?>"><img src="<?php echo esc_url(get_theme_file_uri('assets/staff/'.$__r['img'])); ?>" alt="<?php echo esc_attr(_ht($__r['label'])); ?>" loading="lazy" decoding="async" width="90" height="120"></picture>
        <span><?php echo _ht($__r['label']); ?></span>
      </div>
      <?php else: ?>
      <span class="toa-ads-role-pill"><?php echo _ht($__r['label']); ?></span>
      <?php endif; ?>
      <?php endforeach; ?>
    </div>
  </section>
  <?php endif; ?>

  <?php if ($__faq): ?>
  <section class="toa-ads-faq">
    <div class="toa-ads-faq-lab"><?php echo _ht(['it'=>'Domande frequenti','en'=>'FAQ','fr'=>'Questions fréquentes','es'=>'Preguntas frecuentes']); ?></div>
    <?php foreach ($__faq as $__f): $__c = $__f[$lang] ?? $__f['it']; ?>
    <details class="toa-ads-faq-item">
      <summary><?php echo esc_html($__c['q']); ?></summary>
      <p><?php echo esc_html($__c['a']); ?></p>
    </details>
    <?php endforeach; ?>
  </section>
  <?php endif; ?>

  <?php endif; ?>

  <footer class="toa-ads-footer">
    <a href="<?php echo esc_url($DB_URL); ?>" target="_blank" rel="noopener" onclick="toaLpTrack('database')"><?php echo _ht($db_l); ?> &rarr;</a>
  </footer>

</div>

<script>
/* tracciamento click contatti (GTM/Ads possono creare conversioni da questi eventi) */
window.dataLayer = window.dataLayer || [];
function toaLpTrack(ch){
  try { var ev={event:'lp_contact_click', lp_channel:ch, lp_key:<?php echo json_encode($key); ?>}; if ((ch==='whatsapp' || ch==='email') && window.toaLastRif) { ev.lp_rif=window.toaLastRif; } window.dataLayer.push(ev); } catch(e){} /* #625/#1124: lp_rif = codice TOA-xxxxx del click WhatsApp o email */
}
/* pre-seleziona il servizio in base alla landing */
(function(){
  var sel = document.getElementById('hq_event_type');
  if (sel) { var v = <?php echo json_encode($default_service); ?>; if (v) { try { sel.value = v; } catch(e){} } }
})();
</script>

<?php wp_footer(); ?>
<script>
/* FIX 2026-11-24 (TEMA Ticket #1083) — widget chat (Amelia) caricato alla prima interazione o dopo 4 s: non pesa sul primo caricamento */
(function(){
  var done=0;
  function go(){
    if(done)return; done=1;
    var n=document.querySelectorAll('script[data-toa-late]');
    for(var i=0;i<n.length;i++){
      var s=document.createElement('script'); s.src=n[i].getAttribute('data-src'); s.defer=true;
      var c=n[i].getAttribute('data-context'); if(c){s.setAttribute('data-context',c);}
      document.body.appendChild(s);
    }
  }
  ['pointerdown','keydown','scroll','touchstart'].forEach(function(e){window.addEventListener(e,go,{once:true,passive:true});});
  setTimeout(function(){ if(window.requestIdleCallback){requestIdleCallback(go,{timeout:1500});}else{go();} },4000);
})();
</script>
</body>
</html>
<?php if (ob_get_level() > 0) { ob_end_flush(); } ?>
