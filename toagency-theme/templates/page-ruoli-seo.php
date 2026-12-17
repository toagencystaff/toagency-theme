<?php
/**
 * Template Name: TOA - Pagine ruolo SEO
 * Pagine ruolo per Google e per le AI (17/12/2026, chat TEMA SEO AI MODELLI EVENTI) — IT/EN/FR/ES.
 * Campi personalizzati: toa_rs_fam (promoter | sala-bar | modelli) e toa_rs_code (vuoto = pagina indice della famiglia).
 * Testi: components/ruoli-seo-data.php. ID pagine: opzione toa_ruoli_seo[fam]['index'|'acts'][...][lingua], scritta da _crea_ruoli_seo.php.
 * Famiglie 'events' = mini sito TOA Events (testata e piede propri); famiglia 'main' = sito principale (header/footer del tema).
 * Modulo: components/form-eventi-inline.php (leadsrc della pagina, campi extra, tipo richiesta preimpostato).
 * Dati strutturati: Service (collegato all'Organization di Yoast) + FAQPage. Niente foto di persone reali.
 * 17/12/2026 TEMA TOA STUDIO: famiglia 'studio' (solo indice /studio/; servizi = schede, 'link' porta a una pagina di un'altra famiglia),
 * chiavi facoltative di famiglia 'form_services', 'schema', 'world', 'also' (servizi vicini del sito), 'portfolio'; dell'indice 'steps';
 * del servizio 'hub' (famiglia madre: briciole e chip, es. volto AI dentro TOA Studio).
 */
$lang = function_exists('toa_current_lang') ? toa_current_lang() : 'it';
$lang = in_array($lang, array('it','en','fr','es'), true) ? $lang : 'it';
$_t = function($a) use ($lang) { return is_array($a) ? (isset($a[$lang]) ? $a[$lang] : $a['it']) : (string) $a; };
$tdir = get_template_directory();
wp_enqueue_style('toa-events-site', get_template_directory_uri() . '/assets/css/events-site.css', array(), (string) @filemtime($tdir . '/assets/css/events-site.css'));

$RS   = include $tdir . '/components/ruoli-seo-data.php';
$REQ  = isset($RS['_req']) ? $RS['_req'] : array(); unset($RS['_req']); // etichette certificati, non una famiglia
$fam  = (string) get_post_meta(get_the_ID(), 'toa_rs_fam', true);
if (!isset($RS[$fam])) $fam = 'promoter';
$F    = $RS[$fam];
$code = (string) get_post_meta(get_the_ID(), 'toa_rs_code', true);
$act  = ($code !== '' && isset($F['acts'][$code])) ? $F['acts'][$code] : null;
if (!$act) { $code = ''; if (empty($F['index'])) { $code = key($F['acts']); $act = reset($F['acts']); } }
$P    = $act ? $act : $F['index'];
$is_events = ($F['site'] === 'events');

// URL di una pagina della famiglia nella lingua corrente ('' se non pubblicata; bozza visibile solo a chi puo' modificarla)
$opt = get_option('toa_ruoli_seo', array());
$rs_url = function($id) use ($lang) {
    $id = (int) $id; if (!$id) return '';
    $st = get_post_status($id);
    if ($st === 'publish') return get_permalink($id);
    if ($st && current_user_can('edit_post', $id)) return add_query_arg('lang', $lang, get_permalink($id));
    return '';
};
$idx_url = $rs_url(isset($opt[$fam]['index'][$lang]) ? $opt[$fam]['index'][$lang] : 0);
$act_url = function($c) use ($opt, $fam, $lang, $rs_url, $F) {
    if (!empty($F['acts'][$c]['link'])) { $lk = $F['acts'][$c]['link']; return $rs_url(isset($opt[$lk[0]]['acts'][$lk[1]][$lang]) ? $opt[$lk[0]]['acts'][$lk[1]][$lang] : 0); }
    return $rs_url(isset($opt[$fam]['acts'][$c][$lang]) ? $opt[$fam]['acts'][$c][$lang] : 0);
};
// Famiglia madre del servizio (es. volto AI -> TOA Studio): briciole e chip
$hub_fam = ($act && !empty($act['hub']) && isset($RS[$act['hub']]['index'])) ? $act['hub'] : '';
$hub_url = $hub_fam ? $rs_url(isset($opt[$hub_fam]['index'][$lang]) ? $opt[$hub_fam]['index'][$lang] : 0) : '';
$hub_n   = $hub_url ? $_t($RS[$hub_fam]['index']['n']) : '';

// Testata (definisce anche toa_events_site_url, usata sotto per iscrizione, servizi collegati e briciole)
$cta_lbl = array('it'=>"Richiedi preventivo",'en'=>"Get a quote",'fr'=>"Demander un devis",'es'=>"Pide presupuesto");
if ($is_events) {
    toa_component('events-site-head', array('tev_active' => '', 'tev_cta_url' => '#preventivo', 'tev_cta_label' => $cta_lbl));
} else {
    toa_component('header');
}

// Iscrizione: 'lavora' = pagina Lavora con noi di TOA Events (ripiego: registrazione talent); 'talent' = registrazione talent
$reg = array('it'=>'/registrati-talent/','en'=>'/en/register-talent/','fr'=>'/fr/inscription-talent/','es'=>'/es/registrate-como-talent/');
$reg_url = untrailingslashit(get_option('home')) . $reg[$lang];
if ($F['reg'] === 'lavora' && function_exists('toa_events_site_url')) { $u = toa_events_site_url('lavora', $lang); if ($u) $reg_url = $u; }
$reg_url = add_query_arg(array('utm_source' => 'toagency', 'utm_medium' => 'ruoli-seo', 'utm_campaign' => $fam . ($code !== '' ? '-' . $code : '')), $reg_url);

$t = array(
    'cta'    => array('it'=>"Richiedi preventivo",'en'=>"Get a quote",'fr'=>"Demander un devis",'es'=>"Pide presupuesto"),
    'list_h' => array('it'=>"Servizi",'en'=>"Services",'fr'=>"Services",'es'=>"Servicios"),
    'more'   => array('it'=>"Scopri",'en'=>"Find out more",'fr'=>"Découvrir",'es'=>"Descubre"),
    'other_h'=> array('it'=>"Altri servizi",'en'=>"More services",'fr'=>"Autres services",'es'=>"Otros servicios"),
    'all'    => array('it'=>"Panoramica",'en'=>"Overview",'fr'=>"Vue d’ensemble",'es'=>"Vista general"),
    'city_h' => array('it'=>"Città",'en'=>"Cities",'fr'=>"Villes",'es'=>"Ciudades"),
    'city_p' => array('it'=>"Le città più richieste. Lavoriamo anche altrove in Europa, con persone del posto o disponibili a spostarsi.",'en'=>"The most requested cities. We also work elsewhere in Europe, with local people or people happy to travel.",'fr'=>"Les villes les plus demandées. Nous intervenons aussi ailleurs en Europe, avec des personnes locales ou prêtes à se déplacer.",'es'=>"Las ciudades más solicitadas. También trabajamos en otros lugares de Europa, con personal local o dispuesto a desplazarse."),
    'rel_h'  => array('it'=>"Anche",'en'=>"Also",'fr'=>"Aussi",'es'=>"También"),
    'db_h'   => array('it'=>"Sfoglia i profili",'en'=>"Browse profiles",'fr'=>"Parcourir les profils",'es'=>"Ver perfiles"),
    'db_b'   => array('it'=>"Talent Database",'en'=>"Talent Database",'fr'=>"Talent Database",'es'=>"Talent Database"),
    'req_h'  => array('it'=>"Certificati e requisiti",'en'=>"Certificates and requirements",'fr'=>"Certificats et prérequis",'es'=>"Certificados y requisitos"),
    'req_p'  => array('it'=>"Indica nel modulo cosa serve: proponiamo solo chi l'ha dichiarato e, se richiesto, chiediamo l'attestato prima della conferma.",'en'=>"Tell us in the form what you need: we only put forward people who have declared it and, if required, we ask for the certificate before confirming.",'fr'=>"Indiquez dans le formulaire ce qu’il vous faut : nous ne proposons que des personnes qui l’ont déclaré et, si besoin, nous demandons l’attestation avant de confirmer.",'es'=>"Indica en el formulario lo que necesitas: solo proponemos a quien lo ha declarado y, si hace falta, pedimos el certificado antes de confirmar."),
    'cases_h'=> array('it'=>"Lavori realizzati",'en'=>"Recent work",'fr'=>"Missions réalisées",'es'=>"Trabajos realizados"),
    'cases_p'=> array('it'=>"Alcuni lavori recenti. Senza nomi dei clienti, per riservatezza.",'en'=>"A few recent jobs. Client names left out for confidentiality.",'fr'=>"Quelques missions récentes. Sans le nom des clients, par confidentialité.",'es'=>"Algunos trabajos recientes. Sin nombres de clientes, por confidencialidad."),
    'ex_h'   => array('it'=>"Esempi di richieste",'en'=>"Typical requests",'fr'=>"Exemples de demandes",'es'=>"Ejemplos de solicitudes"),
    'ex_p'   => array('it'=>"Molti nostri lavori sono coperti da accordi di riservatezza: questi sono esempi tipici di cosa realizziamo.",'en'=>"Many of our projects are covered by confidentiality agreements: these are typical examples of what we deliver.",'fr'=>"Beaucoup de nos missions sont couvertes par des accords de confidentialité : voici des exemples typiques de ce que nous réalisons.",'es'=>"Muchos de nuestros trabajos están cubiertos por acuerdos de confidencialidad: estos son ejemplos típicos de lo que realizamos."),
    'faq_h'  => array('it'=>"Domande frequenti",'en'=>"FAQ",'fr'=>"Questions fréquentes",'es'=>"Preguntas frecuentes"),
    'art_h'  => array('it'=>"Cerchi lavoro?",'en'=>"Looking for work?",'fr'=>"Vous cherchez du travail ?",'es'=>"¿Buscas trabajo?"),
    'art_p'  => array('it'=>"Crea il tuo profilo gratis: ti contattiamo quando arriva un lavoro adatto a te.",'en'=>"Create your free profile: we’ll contact you when a suitable job comes up.",'fr'=>"Créez votre profil gratuit : nous vous contactons quand un projet vous correspond.",'es'=>"Crea tu perfil gratis: te contactamos cuando haya un trabajo adecuado para ti."),
    'art_b'  => array('it'=>"Crea profilo gratis",'en'=>"Create free profile",'fr'=>"Créer mon profil gratuit",'es'=>"Crear perfil gratis"),
    'how_h'  => array('it'=>"Come funziona",'en'=>"How it works",'fr'=>"Comment ça marche",'es'=>"Cómo funciona"),
    'pf_h'   => array('it'=>"Progetti dimostrativi",'en'=>"Demo projects",'fr'=>"Projets de démonstration",'es'=>"Proyectos de demostración"),
    'pf_b'   => array('it'=>"Esempio",'en'=>"Example",'fr'=>"Exemple",'es'=>"Ejemplo"),
);
// Tipo di richiesta nel modulo: valori gia' noti al CRM, preselezionato quello della famiglia
$form_services = null; $form_type_label = null;
if (!empty($F['form_services'])) {
    $form_services = $F['form_services'];
    $form_type_label = array('it'=>'Tipo di richiesta','en'=>'Request type','fr'=>'Type de demande','es'=>'Tipo de solicitud');
} elseif (!$is_events) {
    $form_services = array(
        'showroom-fitting' => array('it'=>'Fitting / Showroom','en'=>'Fitting / Showroom','fr'=>'Essayages / Showroom','es'=>'Fitting / Showroom'),
        'pubblicita'       => array('it'=>'Campagna con AI / Licenza volto','en'=>'AI campaign / Likeness licence','fr'=>'Campagne IA / Licence d’image','es'=>'Campaña con IA / Licencia de imagen'),
        'shooting'         => array('it'=>'Shooting / Servizio foto','en'=>'Photo shoot','fr'=>'Shooting photo','es'=>'Sesión de fotos'),
        'sfilata'          => array('it'=>'Sfilata','en'=>'Fashion show','fr'=>'Défilé','es'=>'Desfile'),
        'altro'            => array('it'=>'Altro','en'=>'Other','fr'=>'Autre','es'=>'Otro'),
    );
    $form_type_label = array('it'=>'Tipo di richiesta','en'=>'Request type','fr'=>'Type de demande','es'=>'Tipo de solicitud');
}
$form_sel = ($fam === 'modelli' && $code === 'volto_ai') ? 'pubblicita' : $F['service'];

$h1    = $_t($P['h1']);
$intro = $_t($P['intro']);
$faqs  = array_merge($act ? $act['faq'] : array(), $F['common']);
$lead_name = $act ? $act['n']['it'] : 'Indice';

// Dati strutturati
$self = get_permalink();
$svc_ld = array('@context' => 'https://schema.org', '@type' => 'Service', '@id' => $self . '#service',
    'name' => $h1, 'description' => $_t($P['desc']), 'url' => $self,
    'serviceType' => !empty($F['schema']) ? $F['schema'] : ($fam === 'modelli' ? ($code === 'volto_ai' ? 'Model likeness licensing for AI' : 'Fitting models') : ($fam === 'sala-bar' ? 'Event catering staff' : 'Promotional staffing')),
    'provider' => array('@id' => 'https://toagency.it/#organization'),
    'areaServed' => (!empty($F['world']) || ($fam === 'modelli' && $code === 'volto_ai')) ? array('@type' => 'Place', 'name' => 'Worldwide') : array('@type' => 'Place', 'name' => 'Europe'));
$faq_ld = array('@context' => 'https://schema.org', '@type' => 'FAQPage', 'mainEntity' => array());
foreach ($faqs as $f) $faq_ld['mainEntity'][] = array('@type' => 'Question', 'name' => $_t($f['q']), 'acceptedAnswer' => array('@type' => 'Answer', 'text' => $_t($f['a'])));

// Citta' (solo mini sito TOA Events): pagine citta' esistenti, nomi da events-cities.php
$cities = array();
if ($is_events && !empty($F['cities'])) {
    $CI = include $tdir . '/components/events-cities.php';
    $evc = get_option('toa_events_cities', array());
    foreach ($F['cities'] as $ck) {
        if (empty($CI[$ck]) || empty($evc[$ck][$lang])) continue;
        $cid = (int) $evc[$ck][$lang];
        if (get_post_status($cid) !== 'publish') continue;
        $cities[] = array('n' => $_t($CI[$ck]['name']), 'u' => get_permalink($cid));
    }
}
// Servizi collegati del mini sito
$related = array();
if ($is_events && !empty($F['related'])) {
    $evp = get_option('toa_events_pages', array());
    $ED  = include $tdir . '/components/events-data.php';
    foreach ($F['related'] as $rk) {
        if ($rk === 'performer') { $u = function_exists('toa_events_site_url') ? toa_events_site_url('performer', $lang) : ''; $n = array('it'=>'Artisti e Performer','en'=>'Artists and Performers','fr'=>'Artistes et Performeurs','es'=>'Artistas y Performers'); }
        else { $u = (isset($evp[$rk][$lang]) && get_post_status((int) $evp[$rk][$lang]) === 'publish') ? get_permalink((int) $evp[$rk][$lang]) : ''; $n = isset($ED[$rk]['title']) ? $ED[$rk]['title'] : null; }
        if ($u && $n) $related[] = array('n' => $_t($n), 'u' => $u);
    }
    // l'altra famiglia del mini sito (promoter <-> camerieri e bartender)
    foreach ($RS as $ok => $of) {
        if ($ok === $fam || $of['site'] !== 'events' || empty($of['index'])) continue;
        $u = $rs_url(isset($opt[$ok]['index'][$lang]) ? $opt[$ok]['index'][$lang] : 0);
        if ($u) $related[] = array('n' => $_t($of['index']['n']), 'u' => $u);
    }
}
// Sito principale: altri servizi vicini del sito (percorsi IT, lingua risolta dal menu globale; voce assente = pagina non pubblicata)
if (!$is_events && !empty($F['also']) && function_exists('toa_mg_url')) {
    foreach ($F['also'] as $al) { $u = toa_mg_url($al['p'], $lang); if ($u) $related[] = array('n' => $_t($al['n']), 'u' => $u); }
}
// Modelli: Talent database filtrato
$db_url = '';
if (!$is_events) {
    $dbp = array('it'=>'/talent-database/','en'=>'/en/talent-database/','fr'=>'/talent-database/?lang=fr','es'=>'/talent-database/?lang=es');
    $db_url = untrailingslashit(get_option('home')) . $dbp[$lang];
    $db_url = add_query_arg('ruolo', 'model', $db_url);
}

?>
<style>
.trs{background:#FFFFFF;color:#08080A}
.trs .tev-wrap{max-width:1280px}
.trs-main{padding-top:24px}
.trs-crumb{font-size:13px;font-weight:700;letter-spacing:.06em;text-transform:uppercase;margin:0 0 14px;color:#6B6B66}
.trs-crumb a{color:#08080A!important;text-decoration:none;border-bottom:2px solid #C8FF00}
.trs-ctas{display:flex;flex-wrap:wrap;gap:12px;margin-top:26px}
.trs-btn-out{display:inline-flex;align-items:center;justify-content:center;padding:14px 24px;border:2px solid #08080A;border-radius:999px;font-weight:800;font-size:15px;text-decoration:none;color:#08080A!important;background:#FFFFFF}
.trs-btn-out:hover{background:#08080A;color:#FFFFFF!important}
.trs-pills{display:flex;flex-wrap:wrap;gap:10px;margin-top:18px}
.trs-pill{display:inline-block;padding:10px 16px;border-radius:999px;background:#08080A;color:#FFFFFF;font-weight:800;font-size:15px;line-height:1.2}
.trs-pill--l{background:#F2F2EE;color:#08080A}
.trs-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(250px,1fr));gap:14px;margin-top:22px}
.trs-card{display:flex;flex-direction:column;gap:10px;padding:22px 20px;border:1px solid #E6E6E1;border-radius:16px;background:#FFFFFF;text-decoration:none;color:#08080A!important;min-height:150px;transition:border-color .15s,transform .15s}
a.trs-card:hover{border-color:#08080A;transform:translateY(-2px)}
.trs-card:nth-child(4n+1){border-top:4px solid #C8FF00}
.trs-card__n{font-family:Anton,Impact,sans-serif;font-weight:400;font-size:24px;line-height:1.05;text-transform:uppercase;margin:0}
.trs-card__s{margin:0;color:#3D3D39;font-size:15px;line-height:1.5;flex:1}
.trs-card__a{font-weight:800;font-size:14px}
.trs-card__a:after{content:" \2192"}
.trs-p{margin:14px 0 0;color:#3D3D39;font-size:16px;line-height:1.6;max-width:860px}
.trs-faq{max-width:860px;margin-top:18px}
.trs-faq details{border-bottom:1px solid #E6E6E1;padding:16px 0}
.trs-faq summary{cursor:pointer;font-weight:800;font-size:17px;list-style:none}
.trs-faq summary::-webkit-details-marker{display:none}
.trs-faq summary:after{content:"+";float:right;font-weight:800}
.trs-faq details[open] summary:after{content:"\2212"}
.trs-faq p{margin:10px 0 0;color:#3D3D39;font-size:16px;line-height:1.6}
.trs-join{background:#C8FF00;color:#08080A}
.trs-pf{display:grid;grid-template-columns:repeat(auto-fill,minmax(220px,1fr));gap:14px;margin-top:22px}
.trs-pf__i{position:relative;margin:0;background:#08080A;border-radius:16px;overflow:hidden}
.trs-pf__i img,.trs-pf__i video{display:block;width:100%;aspect-ratio:4/5;object-fit:cover}
.trs-pf__b{position:absolute;top:10px;left:10px;padding:5px 10px;border-radius:999px;background:#C8FF00;color:#08080A;font-weight:800;font-size:12px;text-transform:uppercase;letter-spacing:.04em}
.trs-pf__i figcaption{padding:10px 12px;color:#FFFFFF;font-size:14px;line-height:1.4}
.trs-join .tev-cta-band__in p,.trs-join .tev-h2{color:#08080A}
@media(max-width:768px){.trs-ctas a{flex:1 1 100%}.trs-card{min-height:0}.trs-card__n{font-size:21px}.trs-pill{font-size:14px;padding:9px 14px}}
</style>
<main class="trs<?php echo $is_events ? '' : ' trs-main'; ?>">
  <section class="tev-sec tev-sec--grey tev-pagehd">
    <div class="tev-wrap">
      <?php if ($is_events): $hub_u = function_exists('toa_events_site_url') ? toa_events_site_url('hub', $lang) : ''; ?>
      <p class="trs-crumb"><?php if ($hub_u): ?><a href="<?php echo esc_url($hub_u); ?>">TOA Events</a> / <?php endif; ?><?php if ($act && $idx_url): ?><a href="<?php echo esc_url($idx_url); ?>"><?php echo esc_html($_t($F['index']['n'])); ?></a><?php elseif (!$act): echo esc_html($_t($F['index']['n'])); endif; ?></p>
      <?php else: ?>
      <p class="trs-crumb"><?php if ($hub_url): ?><a href="<?php echo esc_url($hub_url); ?>"><?php echo esc_html($hub_n); ?></a><?php else: ?>TOAgency<?php endif; ?> / <?php echo esc_html($_t($P['n'])); ?></p>
      <?php endif; ?>
      <h1 class="tev-h1 tev-h1--xl"><?php echo esc_html($h1); ?></h1>
      <p class="tev-lead tev-lead--hero"><?php echo esc_html($intro); ?></p>
      <div class="trs-pills">
        <?php foreach ($P['pills'] as $pl): ?><span class="trs-pill"><?php echo esc_html($_t($pl)); ?></span><?php endforeach; ?>
      </div>
      <div class="trs-ctas">
        <a class="tev-btn tev-btn--lime tev-btn--lg" href="#preventivo"><?php echo esc_html($_t($t['cta'])); ?></a>
        <?php if ($db_url): ?><a class="trs-btn-out" href="<?php echo esc_url($db_url); ?>"><?php echo esc_html($_t($t['db_b'])); ?> &rarr;</a><?php endif; ?>
      </div>
    </div>
  </section>

  <?php if (!$act): /* pagina indice: schede dei servizi */ ?>
  <section class="tev-sec">
    <div class="tev-wrap">
      <h2 class="tev-h2"><?php echo esc_html($_t($t['list_h'])); ?></h2>
      <div class="trs-grid">
        <?php foreach ($F['acts'] as $c => $a): $u = $act_url($c); ?>
        <<?php echo $u ? 'a href="' . esc_url($u) . '"' : 'div'; ?> class="trs-card">
          <h3 class="trs-card__n"><?php echo esc_html($_t($a['n'])); ?></h3>
          <p class="trs-card__s"><?php echo esc_html($_t($a['s'])); ?></p>
          <?php if ($u): ?><span class="trs-card__a"><?php echo esc_html($_t($t['more'])); ?></span><?php endif; ?>
        </<?php echo $u ? 'a' : 'div'; ?>>
        <?php endforeach; ?>
      </div>
      <?php if (!empty($P['steps'])): ?>
      <h2 class="tev-h2" style="margin-top:40px"><?php echo esc_html($_t($t['how_h'])); ?></h2>
      <div class="trs-pills">
        <?php foreach ($P['steps'] as $si => $st): ?><span class="trs-pill"><?php echo (int) ($si + 1); ?> &middot; <?php echo esc_html($_t($st)); ?></span><?php endforeach; ?>
      </div>
      <?php endif; ?>
    </div>
  </section>
  <?php if (!empty($F['portfolio'])): /* immagini e video dimostrativi: sempre con l'etichetta «Esempio» */ ?>
  <section class="tev-sec tev-sec--grey">
    <div class="tev-wrap">
      <h2 class="tev-h2"><?php echo esc_html($_t($t['pf_h'])); ?></h2>
      <p class="trs-p"><?php echo esc_html($_t($t['ex_p'])); ?></p>
      <div class="trs-pf">
        <?php foreach ($F['portfolio'] as $pf): ?>
        <figure class="trs-pf__i">
          <?php if (isset($pf['type']) && $pf['type'] === 'video'): ?><video src="<?php echo esc_url($pf['src']); ?>" muted loop playsinline autoplay preload="metadata"></video>
          <?php else: ?><img src="<?php echo esc_url($pf['src']); ?>" alt="<?php echo esc_attr($_t($pf['c'])); ?>" loading="lazy"><?php endif; ?>
          <span class="trs-pf__b"><?php echo esc_html($_t($t['pf_b'])); ?></span>
          <figcaption><?php echo esc_html($_t($pf['c'])); ?></figcaption>
        </figure>
        <?php endforeach; ?>
      </div>
    </div>
  </section>
  <?php endif; ?>
  <?php else: /* pagina servizio: gli altri servizi della famiglia */ ?>
  <section class="tev-sec tev-sec--tight">
    <div class="tev-wrap">
      <h2 class="tev-h2"><?php echo esc_html($_t($t['other_h'])); ?></h2>
      <div class="tev-row" style="margin-top:18px">
        <?php foreach ($F['acts'] as $c => $a): if ($c === $code) continue; $u = $act_url($c); if (!$u) continue; ?>
        <a class="tev-chip tev-chip--a" href="<?php echo esc_url($u); ?>"><?php echo esc_html($_t($a['n'])); ?></a>
        <?php endforeach; ?>
        <?php if ($idx_url): ?><a class="tev-chip tev-chip--a" style="border-color:#08080A" href="<?php echo esc_url($idx_url); ?>"><?php echo esc_html($_t($t['all'])); ?> &rarr;</a><?php endif; ?>
        <?php if ($hub_url): ?><a class="tev-chip tev-chip--a" style="border-color:#08080A" href="<?php echo esc_url($hub_url); ?>"><?php echo esc_html($hub_n); ?> &rarr;</a><?php endif; ?>
      </div>
    </div>
  </section>
  <?php endif; ?>

  <?php if ($cities): ?>
  <section class="tev-sec tev-sec--grey">
    <div class="tev-wrap">
      <h2 class="tev-h2"><?php echo esc_html($_t($t['city_h'])); ?></h2>
      <p class="trs-p"><?php echo esc_html($_t($t['city_p'])); ?></p>
      <div class="tev-row" style="margin-top:18px">
        <?php foreach ($cities as $ci): ?><a class="tev-chip tev-chip--a" href="<?php echo esc_url($ci['u']); ?>"><?php echo esc_html($ci['n']); ?></a><?php endforeach; ?>
      </div>
    </div>
  </section>
  <?php elseif (!empty($P['places'])): ?>
  <section class="tev-sec tev-sec--grey">
    <div class="tev-wrap">
      <h2 class="tev-h2"><?php echo esc_html($_t($P['places_h'])); ?></h2>
      <div class="trs-pills">
        <?php foreach ($P['places'] as $pl): ?><span class="trs-pill trs-pill--l"><?php echo esc_html($_t($pl)); ?></span><?php endforeach; ?>
      </div>
      <p class="trs-p"><?php echo esc_html($_t($P['places_p'])); ?></p>
    </div>
  </section>
  <?php endif; ?>

  <?php $cases = array(); if (!empty($F['cases'])) { foreach ($F['cases'] as $cs) { if (!$act || in_array($code, $cs['a'], true)) $cases[] = $cs; } } ?>
  <?php if ($cases): ?>
  <section class="tev-sec">
    <div class="tev-wrap">
      <h2 class="tev-h2"><?php echo esc_html($_t(!empty($F['cases_h']) ? $F['cases_h'] : $t['cases_h'])); ?></h2>
      <p class="trs-p"><?php echo esc_html($_t($t['cases_p'])); ?></p>
      <div class="trs-grid">
        <?php foreach ($cases as $cs): ?>
        <div class="trs-card"><p class="trs-crumb" style="margin:0"><?php echo esc_html($_t($cs['c'])); ?></p><p class="trs-card__s"><?php echo esc_html($_t($cs['t'])); ?></p></div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>
  <?php endif; ?>

  <?php $exs = array(); if (!empty($F['examples'])) { foreach ($F['examples'] as $ex) { if (isset($ex['t'])) { if (!$act || empty($ex['a']) || in_array($code, $ex['a'], true)) $exs[] = $ex['t']; } else { $exs[] = $ex; } } } ?>
  <?php if ($exs): ?>
  <section class="tev-sec tev-sec--grey">
    <div class="tev-wrap">
      <h2 class="tev-h2"><?php echo esc_html($_t($t['ex_h'])); ?></h2>
      <p class="trs-p"><?php echo esc_html($_t($t['ex_p'])); ?></p>
      <div class="trs-grid">
        <?php foreach ($exs as $ex): ?><div class="trs-card"><p class="trs-card__s"><?php echo esc_html($_t($ex)); ?></p></div><?php endforeach; ?>
      </div>
    </div>
  </section>
  <?php endif; ?>

  <?php if (!empty($F['req']) && $REQ): ?>
  <section class="tev-sec tev-sec--tight">
    <div class="tev-wrap">
      <h2 class="tev-h2"><?php echo esc_html($_t($t['req_h'])); ?></h2>
      <div class="trs-pills">
        <?php foreach ($F['req'] as $rq): if (empty($REQ[$rq])) continue; ?><span class="trs-pill"><?php echo esc_html($_t($REQ[$rq])); ?></span><?php endforeach; ?>
      </div>
      <p class="trs-p"><?php echo esc_html($_t($t['req_p'])); ?></p>
    </div>
  </section>
  <?php endif; ?>

  <?php if ($related): ?>
  <section class="tev-sec tev-sec--tight">
    <div class="tev-wrap">
      <div class="tev-row" style="align-items:center">
        <strong style="margin-right:6px"><?php echo esc_html($_t($t['rel_h'])); ?>:</strong>
        <?php foreach ($related as $r): ?><a class="tev-chip tev-chip--a" href="<?php echo esc_url($r['u']); ?>"><?php echo esc_html($r['n']); ?> &rarr;</a><?php endforeach; ?>
      </div>
    </div>
  </section>
  <?php endif; ?>

  <?php if ($faqs): ?>
  <section class="tev-sec">
    <div class="tev-wrap">
      <h2 class="tev-h2"><?php echo esc_html($_t($t['faq_h'])); ?></h2>
      <div class="trs-faq">
        <?php foreach ($faqs as $f): ?>
        <details><summary><?php echo esc_html($_t($f['q'])); ?></summary><p><?php echo esc_html($_t($f['a'])); ?></p></details>
        <?php endforeach; ?>
      </div>
    </div>
  </section>
  <?php endif; ?>

  <section class="tev-cta-band trs-join">
    <div class="tev-wrap tev-cta-band__in">
      <div><h2 class="tev-h2"><?php echo esc_html($_t($t['art_h'])); ?></h2><p><?php echo esc_html($_t($t['art_p'])); ?></p></div>
      <a class="tev-btn tev-btn--dark tev-btn--lg trs-reg" href="<?php echo esc_url($reg_url); ?>"><?php echo esc_html($_t($t['art_b'])); ?></a>
    </div>
  </section>
  <?php if (!empty($F['legal'])): ?>
  <section class="tev-cta-band">
    <div class="tev-wrap tev-cta-band__legal" style="padding-top:22px"><?php echo esc_html($_t($F['legal'])); ?></div>
  </section>
  <?php endif; ?>
</main>
<script type="application/ld+json"><?php echo wp_json_encode($svc_ld, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES); ?></script>
<?php if ($faqs): ?><script type="application/ld+json"><?php echo wp_json_encode($faq_ld, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES); ?></script><?php endif; ?>

<?php
// Sito principale (modelli, TOA Studio): sottotitolo senza «evento»; 'no_extra' (TOA Studio) = niente campi citta', data, orari, persone, lingue
$form_sub = $is_events ? null : array('it'=>"Raccontaci il progetto: ti mandiamo un preventivo su misura.",'en'=>"Tell us about your project: we’ll send you a tailored quote.",'fr'=>"Parlez-nous de votre projet : nous vous envoyons un devis sur mesure.",'es'=>"Cuéntanos tu proyecto: te enviamos un presupuesto a medida.");
toa_component('form-eventi-inline', array('lang' => $lang, 'leadsrc' => $F['lead'] . ' - ' . $lead_name, 'extra' => empty($F['no_extra']), 'sub' => $form_sub,
    'services' => $form_services, 'service_sel' => $form_sel, 'type_label' => $form_type_label,
    'msg_ph' => !empty($P['msg_ph']) ? $P['msg_ph'] : null)); ?>

<div class="tev-bar tev-bar--cta" id="trsBar"><a class="tev-btn tev-btn--lime" href="#preventivo"><?php echo esc_html($_t($t['cta'])); ?></a></div>
<script>
(function(){
  // utm_* arrivati con l'annuncio: passano al link di iscrizione (sostituiscono quelli di default)
  try {
    var q = new URLSearchParams(location.search), keep = [];
    q.forEach(function(v, k){ if (/^utm_[a-z]+$/.test(k) && v) keep.push([k, v.slice(0, 100)]); });
    if (keep.length) document.querySelectorAll('a.trs-reg').forEach(function(a){
      var u = new URL(a.href); keep.forEach(function(p){ u.searchParams.set(p[0], p[1]); }); a.href = u.toString();
    });
  } catch(e) {}
  var bar=document.getElementById('trsBar'), form=document.getElementById('preventivo');
  if (bar && form && 'IntersectionObserver' in window) new IntersectionObserver(function(en){ en.forEach(function(x){ bar.classList.toggle('hide', x.isIntersecting); }); }, { threshold: 0 }).observe(form);
})();
</script>
<?php if ($is_events) { toa_component('events-site-foot'); } else { toa_component('footer'); } ?>
