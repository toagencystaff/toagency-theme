<?php
/**
 * Template Name: Actors
 * Rifatta 14/07/2026 sullo STAMPO /hostess-steward/ (coerenza estetica): hero + CTA centrato,
 * fascia cast stile Modelli, servizi a pillole, garanzie, how-it-works, google-reviews,
 * "In tutta Italia e in Europa", CTA casting, invito registrazione attori. IT/EN/FR/ES.
 */
$lang = function_exists('toa_current_lang') ? toa_current_lang() : 'it';
$_t = function($a) use ($lang) { return isset($a[$lang]) ? $a[$lang] : $a['it']; };

$t = array(
    'hero_subtitle' => array(
        'it' => 'Per produzioni, registi e case di produzione. Oltre 3.000 attori professionisti con showreel aggiornati.<br>Protagonisti, character, comparse, figurazioni speciali.',
        'en' => 'For productions, directors and production companies. Over 3,000 professional actors with updated showreels.<br>Lead roles, character actors, extras, special appearances.',
        'fr' => 'Pour productions, r&eacute;alisateurs et soci&eacute;t&eacute;s de production. Plus de 3 000 acteurs professionnels avec showreels &agrave; jour.<br>R&ocirc;les principaux, seconds r&ocirc;les, figurants.',
        'es' => 'Para producciones, directores y productoras. M&aacute;s de 3.000 actores profesionales con showreels actualizados.<br>Protagonistas, actores de car&aacute;cter, figurantes.',
    ),
    'hero_cta' => array('it'=>'Richiedi un casting','en'=>'Request a casting','fr'=>'Demander un casting','es'=>'Solicita un casting'),
    'trust_line' => array(
        'it'=>'{voto}&#9733; su Google &middot; {recensioni} recensioni &middot; dal 2009 &middot; 20.000+ profili verificati',
        'en'=>'{voto_en}&#9733; on Google &middot; {recensioni} reviews &middot; since 2009 &middot; 20,000+ verified profiles',
        'fr'=>'{voto}&#9733; sur Google &middot; {recensioni} avis &middot; depuis 2009 &middot; 20 000+ profils v&eacute;rifi&eacute;s',
        'es'=>'{voto}&#9733; en Google &middot; {recensioni} rese&ntilde;as &middot; desde 2009 &middot; 20.000+ perfiles verificados',
    ),
    'serv_eyebrow' => array('it'=>'Produzioni','en'=>'Productions','fr'=>'Productions','es'=>'Producciones'),
    'serv_heading' => array('it'=>'Per ogni tipo di produzione','en'=>'For every type of production','fr'=>'Pour chaque type de production','es'=>'Para cada tipo de producci&oacute;n'),
    'feat_eyebrow' => array('it'=>'Il nostro cast','en'=>'Our cast','fr'=>'Notre casting','es'=>'Nuestro casting'),
    'feat_heading' => array('it'=>'Ogni ruolo, ogni produzione','en'=>'Every role, every production','fr'=>'Chaque r&ocirc;le, chaque production','es'=>'Cada papel, cada producci&oacute;n'),
    'feat1_title'=>array('it'=>'Database completo','en'=>'Complete database','fr'=>'Base compl&egrave;te','es'=>'Base completa'),
    'feat1_text' =>array('it'=>'3.000+ attori con showreel aggiornati e formazione teatrale e cinematografica.','en'=>'3,000+ actors with updated showreels and theatre and film training.','fr'=>'3 000+ acteurs avec showreels &agrave; jour.','es'=>'3.000+ actores con showreels actualizados.'),
    'feat2_title'=>array('it'=>'Tutti i ruoli','en'=>'All roles','fr'=>'Tous les r&ocirc;les','es'=>'Todos los papeles'),
    'feat2_text' =>array('it'=>'Protagonisti, character, comparse e figurazioni. Tutte le et&agrave; ed etnie.','en'=>'Leads, character actors, extras and appearances. All ages and ethnicities.','fr'=>'R&ocirc;les principaux, personnages, figurants. Tous &acirc;ges.','es'=>'Protagonistas, car&aacute;cter, figurantes. Todas las edades.'),
    'feat3_title'=>array('it'=>'Self-tape rapidi','en'=>'Fast self-tapes','fr'=>'Self-tapes rapides','es'=>'Self-tapes r&aacute;pidos'),
    'feat3_text' =>array('it'=>'Provini video professionali in 24-48 ore. Callback organizzati.','en'=>'Professional video auditions in 24-48 hours. Callbacks organized.','fr'=>'Auditions vid&eacute;o en 24-48 heures.','es'=>'Audiciones en v&iacute;deo en 24-48 horas.'),
    'feat4_title'=>array('it'=>'Gestione completa','en'=>'Full management','fr'=>'Gestion compl&egrave;te','es'=>'Gesti&oacute;n completa'),
    'feat4_text' =>array('it'=>'Contratti ENPALS, diritti immagine, assicurazioni e logistica.','en'=>'ENPALS contracts, image rights, insurance and logistics.','fr'=>'Contrats ENPALS, droits image, logistique.','es'=>'Contratos ENPALS, derechos de imagen, log&iacute;stica.'),
    'how_step1'=>array('it'=>'DESCRIVI IL RUOLO','en'=>'DESCRIBE THE ROLE','fr'=>'D&Eacute;CRIVEZ LE R&Ocirc;LE','es'=>'DESCRIBE EL PAPEL'),
    'how_step2'=>array('it'=>'TI RISPONDIAMO','en'=>'WE REPLY','fr'=>'NOUS R&Eacute;PONDONS','es'=>'TE RESPONDEMOS'),
    'how_step3'=>array('it'=>'HAI I SELF-TAPE','en'=>'GET THE SELF-TAPES','fr'=>'RECEVEZ LES SELF-TAPES','es'=>'RECIBE LOS SELF-TAPES'),
    'how_step4'=>array('it'=>'SUPPORTO CONTINUO','en'=>'ONGOING SUPPORT','fr'=>'SUPPORT CONTINU','es'=>'SOPORTE CONTINUO'),
    'how_tagline'=>array('it'=>'Self-tape rapidi &bull; Showreel professionali &bull; Contratti ENPALS','en'=>'Fast self-tapes &bull; Professional showreels &bull; ENPALS contracts','fr'=>'Self-tapes rapides &bull; Showreels pro &bull; Contrats ENPALS','es'=>'Self-tapes r&aacute;pidos &bull; Showreels pro &bull; Contratos ENPALS'),
    'cov_eyebrow'=>array('it'=>'Dove operiamo','en'=>'Where we operate','fr'=>'O&ugrave; nous intervenons','es'=>'D&oacute;nde operamos'),
    'cov_heading'=>array('it'=>'Casting in tutta Europa','en'=>'Casting across Europe','fr'=>'Casting partout en Europe','es'=>'Casting en toda Europa'),
    'cov_sub'=>array('it'=>'Cinema, TV, pubblicit&agrave; e produzioni digitali nelle principali citt&agrave; europee &mdash; Italia, Spagna, Francia, UK, Germania e tutta Europa.','en'=>'Film, TV, advertising and digital productions in every major European city &mdash; Italy, Spain, France, UK, Germany and all of Europe.','fr'=>'Cin&eacute;ma, TV, publicit&eacute; et productions num&eacute;riques dans toutes les grandes villes europ&eacute;ennes &mdash; Italie, Espagne, France, UK, Allemagne et toute l\'Europe.','es'=>'Cine, TV, publicidad y producciones digitales en las principales ciudades europeas &mdash; Italia, Espa&ntilde;a, Francia, UK, Alemania y toda Europa.'),
    'cta_browse' => array('it'=>'Sfoglia il database attori','en'=>'Browse the actors database','fr'=>'Parcourir la base d\'acteurs','es'=>'Explorar la base de actores'),
    'reg_line' => array('it'=>'Sei un attore o una comparsa? Entra nel nostro database','en'=>'Are you an actor or extra? Join our database','fr'=>'Vous &ecirc;tes acteur ou figurant ? Rejoignez notre base','es'=>'&iquest;Eres actor o figurante? &Uacute;nete a nuestra base'),
);

// Servizi attori a pillole
$servchips = array(
  array('it'=>'Cinema','en'=>'Cinema','fr'=>'Cin&eacute;ma','es'=>'Cine'),
  array('it'=>'Serie TV & Fiction','en'=>'TV series & Fiction','fr'=>'S&eacute;ries TV & Fiction','es'=>'Series TV & Ficci&oacute;n'),
  array('it'=>'Spot pubblicitari','en'=>'TV & web commercials','fr'=>'Spots publicitaires','es'=>'Spots publicitarios'),
  array('it'=>'Web series & streaming','en'=>'Web series & streaming','fr'=>'Web s&eacute;ries & streaming','es'=>'Web series & streaming'),
  array('it'=>'Teatro & musical','en'=>'Theatre & musicals','fr'=>'Th&eacute;&acirc;tre & com&eacute;dies musicales','es'=>'Teatro & musicales'),
  array('it'=>'Videoclip','en'=>'Music videos','fr'=>'Clips musicaux','es'=>'Videoclips'),
  array('it'=>'Documentari','en'=>'Documentaries','fr'=>'Documentaires','es'=>'Documentales'),
  array('it'=>'Video aziendali','en'=>'Corporate videos','fr'=>'Vid&eacute;os d\'entreprise','es'=>'V&iacute;deos corporativos'),
);

// Fascia cast di ESEMPIO (nomi fittizi + tipo ruolo, illustrativi)
$cast = array(
  array('img'=>'/wp-content/uploads/2025/09/22-yo.jpeg','name'=>'Sofia','role'=>array('it'=>'Attrice','en'=>'Actress','fr'=>'Actrice','es'=>'Actriz')),
  array('img'=>'/wp-content/uploads/2025/09/35-yo-african.jpeg','name'=>'David','role'=>array('it'=>'Protagonista','en'=>'Lead','fr'=>'Premier r&ocirc;le','es'=>'Protagonista')),
  array('img'=>'/wp-content/uploads/2025/09/30-yo-punk.jpeg','name'=>'Marco','role'=>array('it'=>'Caratterista','en'=>'Character actor','fr'=>'Second r&ocirc;le','es'=>'Car&aacute;cter')),
  array('img'=>'/wp-content/uploads/2025/09/9-yo-asian.jpeg','name'=>'Mei','role'=>array('it'=>'Bambina','en'=>'Child actress','fr'=>'Enfant','es'=>'Ni&ntilde;a')),
  array('img'=>'/wp-content/uploads/2025/09/40-yo-mediterranean.jpeg','name'=>'Antonio','role'=>array('it'=>'Protagonista','en'=>'Lead','fr'=>'Premier r&ocirc;le','es'=>'Protagonista')),
  array('img'=>'/wp-content/uploads/2025/09/30-yo-girl.jpeg','name'=>'Elena','role'=>array('it'=>'Attrice','en'=>'Actress','fr'=>'Actrice','es'=>'Actriz')),
  array('img'=>'/wp-content/uploads/2025/09/70-yo-asian.jpg','name'=>'Kenji','role'=>array('it'=>'Senior','en'=>'Senior','fr'=>'Senior','es'=>'Senior')),
  array('img'=>'/wp-content/uploads/2025/09/24-yo.jpeg','name'=>'Luca','role'=>array('it'=>'Attore','en'=>'Actor','fr'=>'Acteur','es'=>'Actor')),
  array('img'=>'/wp-content/uploads/2025/09/8-yo.jpeg','name'=>'Tommaso','role'=>array('it'=>'Bambino','en'=>'Child actor','fr'=>'Enfant','es'=>'Ni&ntilde;o')),
  array('img'=>'/wp-content/uploads/2025/09/58-yo.jpeg','name'=>'Giorgio','role'=>array('it'=>'Senior','en'=>'Senior','fr'=>'Senior','es'=>'Senior')),
  array('img'=>'/wp-content/uploads/2025/09/24-yosize.jpg','name'=>'Sara','role'=>array('it'=>'Attrice','en'=>'Actress','fr'=>'Actrice','es'=>'Actriz')),
  array('img'=>'/wp-content/uploads/2025/09/45-yo.jpeg','name'=>'Paolo','role'=>array('it'=>'Caratterista','en'=>'Character actor','fr'=>'Second r&ocirc;le','es'=>'Car&aacute;cter')),
);

toa_component('header');
?>

<?php toa_component('page-hero', array(
    'breadcrumb' => _t_raw(array('it'=>'ATTORI & COMPARSE','en'=>'ACTORS & EXTRAS','fr'=>'ACTEURS & FIGURANTS','es'=>'ACTORES & FIGURANTES')),
    'title'      => _t_raw(array('it'=>'Attori & Comparse.','en'=>'Actors & Extras.','fr'=>'Acteurs & Figurants.','es'=>'Actores & Figurantes.')),
    'subtitle'   => $_t($t['hero_subtitle']),
)); ?>

<!-- Hero CTA CENTRATO + trust line -->
<div class="container hero-cta-wrap">
    <a href="<?php echo home_url('/form-b2b/'); ?>" class="toa-hero-cta">
        <span><?php echo $_t($t['hero_cta']); ?></span>
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
    </a>
    <p style="font-size:0.85rem;color:var(--gray-4);margin-top:16px;font-weight:600"><?php echo toa_rating_testo($_t($t['trust_line'])); ?></p>
    <div><a href="/wp-content/themes/toagency-theme/assets/pdf/toagency-presentazione-2026-<?php echo $lang; ?>.pdf" download class="toa-pdf-link">&darr; <?php echo $_t(array('it'=>'Scarica la presentazione (PDF)','en'=>'Download the presentation (PDF)','fr'=>'T&eacute;l&eacute;charger la pr&eacute;sentation (PDF)','es'=>'Descarga la presentaci&oacute;n (PDF)')); ?></a></div>
</div>

<!-- Fascia cast di esempio — IDENTICA al blocco Modelli/Eventi -->
<style>
/* Pulsante CTA hero — pill lime elegante (allineato a /hostess-steward/) */
.toa-hero-cta{display:inline-flex;align-items:center;gap:10px;padding:16px 38px;background:var(--accent,#c8ff00);color:#0a0a0a;font-size:.95rem;font-weight:700;letter-spacing:.5px;text-transform:uppercase;border-radius:999px;box-shadow:0 8px 30px rgba(200,255,0,.35),0 2px 8px rgba(0,0,0,.15);transition:transform .25s ease,box-shadow .25s ease}
.toa-hero-cta svg{transition:transform .25s ease}
.toa-hero-cta:hover{transform:translateY(-3px);box-shadow:0 14px 42px rgba(200,255,0,.55),0 4px 12px rgba(0,0,0,.2)}
.toa-hero-cta:hover svg{transform:translateX(4px)}
@media(max-width:600px){.toa-hero-cta{padding:16px 30px;font-size:.95rem}}
.hero-cta-wrap{margin-top:16px;margin-bottom:28px;text-align:center}
@media(max-width:768px){.hero-cta-wrap{margin-top:18px;margin-bottom:20px}}
.toa-staffband{background:#0a0a0a;padding:48px 20px 40px}
.toa-staffband .inner{max-width:1080px;margin:0 auto}
.toa-staffband .toa-cast-hd{text-align:center;margin:0 0 22px}
.toa-staffband .toa-cast-hd h2{font-family:var(--font-display,Georgia,serif);font-size:clamp(20px,3vw,28px);font-weight:900;color:#fff;margin:0 0 6px;text-transform:uppercase;letter-spacing:.5px}
.toa-staffband .toa-cast-hd p{font-size:12px;color:rgba(255,255,255,.45);margin:0;text-transform:uppercase;letter-spacing:1px}
.toa-staffband .toa-cast-hd .desc{text-transform:none;font-size:13px;font-weight:400;color:rgba(255,255,255,.6);max-width:620px;margin:12px auto 0;line-height:1.5;letter-spacing:0}
.toa-staffband .toa-cast-grid{display:grid;grid-template-columns:repeat(6,1fr);gap:14px}
.toa-staffband .toa-cast-card{position:relative;border-radius:14px;overflow:hidden;aspect-ratio:3/4;background:#141414;border:1px solid rgba(255,255,255,.06)}
.toa-staffband .toa-cast-card img{width:100%;height:100%;object-fit:cover;display:block;transition:transform .45s cubic-bezier(.2,.8,.3,1)}
.toa-staffband .toa-cast-card:hover img{transform:scale(1.05)}
.toa-staffband .toa-cast-card .ov{position:absolute;left:0;right:0;bottom:0;padding:14px 12px 11px;background:linear-gradient(transparent,rgba(0,0,0,.88));color:#fff}
.toa-staffband .toa-cast-card .ov b{display:block;font-size:13px;font-weight:700;letter-spacing:.4px}
.toa-staffband .toa-cast-card .ov .code{display:block;font-size:11px;font-weight:600;color:#c8ff00;letter-spacing:.5px;margin-top:1px}
.toa-staffband .toa-cast-cta{text-align:center;margin:26px 0 6px}
.toa-staffband .toa-cast-cta a{display:inline-block;margin:6px 5px;padding:14px 32px;background:var(--accent,#c8ff00);color:#000;border:1px solid var(--accent,#c8ff00);border-radius:999px;font-weight:700;font-size:14px;letter-spacing:.04em;text-decoration:none;transition:opacity .2s,background .2s}
.toa-staffband .toa-cast-cta a:hover{opacity:.85}
.toa-staffband .toa-cast-cta a.alt{background:transparent;color:#c8ff00}
.toa-staffband .toa-cast-cta a.alt:hover{background:rgba(200,255,0,.12);opacity:1}
.toa-staffband .toa-cast-note{text-align:center;font-size:11px;color:rgba(255,255,255,.4);margin:10px 0 0}
@media(max-width:768px){.toa-staffband .toa-cast-grid{grid-template-columns:repeat(3,1fr);gap:12px}}
@media(max-width:480px){.toa-staffband .toa-cast-grid{grid-template-columns:repeat(3,1fr);gap:8px}}
.toa-serv-cat{font-family:var(--font-display);font-size:.8rem;font-weight:800;text-transform:uppercase;letter-spacing:1.5px;margin:22px 0 10px;color:var(--accent)}
.toa-serv-chips{display:flex;flex-wrap:wrap;gap:8px;margin:0 0 6px}
.toa-serv-chips a{display:inline-block;padding:9px 18px;border:1px solid rgba(150,150,150,.35);border-radius:999px;font-size:.85rem;font-weight:600;color:inherit;text-decoration:none;transition:border-color .2s,color .2s,background .2s}
.toa-serv-chips a:hover{border-color:var(--accent);color:var(--accent);background:rgba(200,255,0,.06)}
/* Garanzie compatta */
.features-grid .feature-card{padding:18px 26px!important}
.features-grid .feature-number{font-size:1.55rem!important;line-height:1!important;margin-bottom:6px!important}
.features-grid .feature-title{margin-bottom:4px!important}
.features-grid .feature-text{margin:0!important}
@media(max-width:600px){.features-grid .feature-card{padding:16px 20px!important}}
/* Coverage */
.coverage-country .cov-princ{color:#fff;font-weight:600;line-height:1.7}
.coverage-country h4 a,.coverage-country .cov-princ a{color:inherit;text-decoration:none;border-bottom:1px solid rgba(200,255,0,.35);transition:color .15s ease,border-color .15s ease}
.coverage-country h4 a:hover,.coverage-country .cov-princ a:hover{color:var(--accent);border-color:var(--accent)}
.cov-details{margin-top:10px}
.cov-details summary{cursor:pointer;color:var(--accent);font-size:.8rem;font-weight:700;letter-spacing:.3px;list-style:none;display:inline-block}
.cov-details summary::-webkit-details-marker{display:none}
.cov-details summary::after{content:' \25be';margin-left:2px}
.cov-details[open] summary::after{content:' \25b4'}
.cov-details p{color:var(--gray-4);font-size:.85rem;margin-top:8px;font-weight:400;line-height:1.7}
.cov-details p a{color:var(--gray-4);border-bottom:1px solid rgba(200,255,0,.25);text-decoration:none;transition:color .15s ease}
.cov-details p a:hover{color:var(--accent)}
.coverage-note{margin:26px auto 0;font-size:.95rem;color:var(--gray-4)}
.coverage-note strong{color:#fff}
.toa-pdf-link{display:inline-block;margin-top:12px;color:var(--gray-4);font-size:.82rem;font-weight:600;text-decoration:none;border-bottom:1px solid rgba(200,255,0,.4);padding-bottom:1px}
.toa-pdf-link:hover{color:var(--accent);border-color:var(--accent)}
</style>
<section class="toa-staffband">
    <div class="inner">
        <div class="toa-cast-hd">
            <h2><?php echo $_t(array('it'=>'Alcuni dei nostri attori','en'=>'Some of our actors','fr'=>'Quelques-uns de nos acteurs','es'=>'Algunos de nuestros actores')); ?></h2>
            <p><?php echo $_t(array('it'=>'Cast selezionato &middot; 3.000+ profili','en'=>'Selected cast &middot; 3,000+ profiles','fr'=>'Casting s&eacute;lectionn&eacute; &middot; 3 000+ profils','es'=>'Casting seleccionado &middot; 3.000+ perfiles')); ?></p>
            <p class="desc"><?php echo $_t(array('it'=>'Protagonisti, caratteristi, comparse, bambini e senior: il volto giusto per ogni ruolo, con self-tape in tempi rapidi.','en'=>'Leads, character actors, extras, children and seniors: the right face for every role, with fast self-tapes.','fr'=>'R&ocirc;les principaux, personnages, figurants, enfants et seniors : le bon visage pour chaque r&ocirc;le.','es'=>'Protagonistas, car&aacute;cter, figurantes, ni&ntilde;os y seniors: el rostro adecuado para cada papel.')); ?></p>
        </div>
        <div class="toa-cast-grid">
            <?php foreach ($cast as $p): ?>
            <div class="toa-cast-card">
                <img src="<?php echo esc_attr($p['img']); ?>" alt="<?php echo esc_attr($p['name'].' — '.$_t($p['role'])); ?>" loading="lazy">
                <div class="ov"><b><?php echo esc_html($p['name']); ?></b><span class="code"><?php echo $_t($p['role']); ?></span></div>
            </div>
            <?php endforeach; ?>
        </div>
        <div class="toa-cast-cta">
            <a href="<?php echo home_url('/form-b2b/'); ?>"><?php echo $_t($t['hero_cta']); ?> &rarr;</a>
            <a href="https://toagency.it/talent-database/" class="alt" target="_blank" rel="noopener"><?php echo $_t($t['cta_browse']); ?></a>
        </div>
        <p class="toa-cast-note"><?php echo $_t(array('it'=>'Profili illustrativi &mdash; il cast reale viene selezionato per la tua produzione.','en'=>'Illustrative profiles &mdash; the real cast is selected for your production.','fr'=>'Profils illustratifs &mdash; le casting r&eacute;el est s&eacute;lectionn&eacute; pour votre production.','es'=>'Perfiles ilustrativos &mdash; el casting real se selecciona para tu producci&oacute;n.')); ?></p>
    </div>
</section>

<!-- Servizi produzioni a pillole -->
<section class="why-section">
    <div class="container">
        <div class="section-eyebrow"><?php echo $_t($t['serv_eyebrow']); ?></div>
        <h2 class="section-heading"><?php echo $_t($t['serv_heading']); ?></h2>
        <div class="toa-serv-chips" style="margin-top:18px">
            <?php foreach ($servchips as $c): ?>
            <a href="<?php echo home_url('/form-b2b/'); ?>"><?php echo $_t($c); ?></a>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Perché TOAgency (cast) -->
<section class="why-section">
    <div class="container">
        <div class="section-eyebrow"><?php echo $_t($t['feat_eyebrow']); ?></div>
        <h2 class="section-heading"><?php echo $_t($t['feat_heading']); ?></h2>
    </div>
    <div class="features-grid">
        <div class="feature-card"><div class="feature-number">01</div><h3 class="feature-title"><?php echo $_t($t['feat1_title']); ?></h3><p class="feature-text"><?php echo $_t($t['feat1_text']); ?></p></div>
        <div class="feature-card"><div class="feature-number">02</div><h3 class="feature-title"><?php echo $_t($t['feat2_title']); ?></h3><p class="feature-text"><?php echo $_t($t['feat2_text']); ?></p></div>
        <div class="feature-card"><div class="feature-number">03</div><h3 class="feature-title"><?php echo $_t($t['feat3_title']); ?></h3><p class="feature-text"><?php echo $_t($t['feat3_text']); ?></p></div>
        <div class="feature-card"><div class="feature-number">04</div><h3 class="feature-title"><?php echo $_t($t['feat4_title']); ?></h3><p class="feature-text"><?php echo $_t($t['feat4_text']); ?></p></div>
    </div>
</section>

<?php toa_component('how-it-works', array(
    'lang'   => $lang,
    'steps'  => array(
        array('time' => "1'", 'label' => $_t($t['how_step1'])),
        array('time' => 'SUBITO', 'label' => $_t($t['how_step2'])),
        array('time' => 'PRESTO', 'label' => $_t($t['how_step3'])),
        array('time' => 'H24', 'label' => $_t($t['how_step4'])),
    ),
    'tagline' => $_t($t['how_tagline']),
)); ?>

<!-- Recensioni Google -->
<?php toa_component('google-reviews'); ?>

<!-- Dove operiamo -->
<section class="coverage-section">
    <div class="container">
        <div class="section-eyebrow"><?php echo $_t($t['cov_eyebrow']); ?></div>
        <h2 class="section-heading" style="margin-bottom:12px"><?php echo $_t($t['cov_heading']); ?></h2>
        <p style="font-size:0.95rem;color:var(--gray-4);max-width:640px;margin:0 0 36px"><?php echo $_t($t['cov_sub']); ?></p>
    </div>
    <?php
    $covCity = function($n, $u=null) use ($_t){ $l=$_t($n); return $u ? '<a href="'.$u.'">'.$l.'</a>' : $l; };
    $covList = function($arr) use ($covCity){ $o=array(); foreach($arr as $c){ $o[]=$covCity($c[0], isset($c[1])?$c[1]:null); } return implode(', ', $o); };
    $covMore = array('it'=>'Vedi altre citt&agrave;','en'=>'See more cities','fr'=>'Voir plus de villes','es'=>'Ver m&aacute;s ciudades');
    ?>
    <div class="coverage-grid container">
        <div class="coverage-country">
            <h4><a href="/casting-italia/"><?php echo $_t(array('it'=>'Italia','en'=>'Italy','fr'=>'Italie','es'=>'Italia')); ?></a></h4>
            <p class="cov-princ"><?php echo $covList(array(
                array(array('it'=>'Milano','en'=>'Milan','fr'=>'Milan','es'=>'Mil&aacute;n'),'/casting-milano/'),
                array(array('it'=>'Roma','en'=>'Rome','fr'=>'Rome','es'=>'Roma'),'/casting-roma/'),
                array(array('it'=>'Napoli','en'=>'Naples','fr'=>'Naples','es'=>'N&aacute;poles'),'/casting-napoli/'),
                array(array('it'=>'Torino','en'=>'Turin','fr'=>'Turin','es'=>'Tur&iacute;n'),'/casting-torino/'),
                array(array('it'=>'Bologna','en'=>'Bologna','fr'=>'Bologne','es'=>'Bolonia'),'/casting-bologna/'),
                array(array('it'=>'Firenze','en'=>'Florence','fr'=>'Florence','es'=>'Florencia'),'/casting-firenze/'),
                array(array('it'=>'Verona','en'=>'Verona','fr'=>'V&eacute;rone','es'=>'Verona'),'/casting-verona/'),
                array(array('it'=>'Genova','en'=>'Genoa','fr'=>'G&ecirc;nes','es'=>'G&eacute;nova'),'/casting-genova/'),
                array(array('it'=>'Rimini','en'=>'Rimini','fr'=>'Rimini','es'=>'R&iacute;mini')),
            )); ?></p>
            <details class="cov-details"><summary><?php echo $_t($covMore); ?></summary><p><?php echo $covList(array(
                array(array('it'=>'Parma','fr'=>'Parme')),
                array(array('it'=>'Ancona')),
                array(array('it'=>'Perugia','fr'=>'P&eacute;rouse')),
                array(array('it'=>'Vicenza','fr'=>'Vicence')),
                array(array('it'=>'Venezia','en'=>'Venice','fr'=>'Venise','es'=>'Venecia')),
                array(array('it'=>'Padova','en'=>'Padua','fr'=>'Padoue','es'=>'Padua')),
                array(array('it'=>'Brescia')),array(array('it'=>'Bergamo')),
                array(array('it'=>'Modena','fr'=>'Mod&egrave;ne','es'=>'M&oacute;dena')),
                array(array('it'=>'Reggio Emilia')),array(array('it'=>'Trieste')),
                array(array('it'=>'Pisa','fr'=>'Pise')),array(array('it'=>'Bari')),
                array(array('it'=>'Palermo','fr'=>'Palerme')),array(array('it'=>'Catania','fr'=>'Catane')),
                array(array('it'=>'Cagliari')),
            )); ?></p></details>
        </div>
        <div class="coverage-country">
            <h4><?php echo $_t(array('it'=>'Spagna','en'=>'Spain','fr'=>'Espagne','es'=>'Espa&ntilde;a')); ?></h4>
            <p class="cov-princ"><?php echo $covList(array(
                array(array('it'=>'Madrid')),array(array('it'=>'Barcellona','en'=>'Barcelona','fr'=>'Barcelone','es'=>'Barcelona')),
                array(array('it'=>'Valencia','fr'=>'Valence')),array(array('it'=>'Ibiza')),
            )); ?></p>
            <details class="cov-details"><summary><?php echo $_t($covMore); ?></summary><p><?php echo $covList(array(
                array(array('it'=>'Malaga','es'=>'M&aacute;laga')),
                array(array('it'=>'Siviglia','en'=>'Seville','fr'=>'S&eacute;ville','es'=>'Sevilla')),
                array(array('it'=>'Bilbao')),array(array('it'=>'Marbella')),
            )); ?></p></details>
        </div>
        <div class="coverage-country">
            <h4><?php echo $_t(array('it'=>'Francia','en'=>'France','fr'=>'France','es'=>'Francia')); ?></h4>
            <p class="cov-princ"><?php echo $covList(array(
                array(array('it'=>'Parigi','en'=>'Paris','fr'=>'Paris','es'=>'Par&iacute;s')),
                array(array('it'=>'Cannes')),array(array('it'=>'Nizza','en'=>'Nice','fr'=>'Nice','es'=>'Niza')),
                array(array('it'=>'Lione','en'=>'Lyon','fr'=>'Lyon','es'=>'Lyon')),
            )); ?></p>
            <details class="cov-details"><summary><?php echo $_t($covMore); ?></summary><p><?php echo $covList(array(
                array(array('it'=>'Marsiglia','en'=>'Marseille','fr'=>'Marseille','es'=>'Marsella')),
                array(array('it'=>'Bordeaux')),array(array('it'=>'Montecarlo','en'=>'Monte Carlo','fr'=>'Monte-Carlo','es'=>'Montecarlo')),
            )); ?></p></details>
        </div>
        <div class="coverage-country">
            <h4><?php echo $_t(array('it'=>'Regno Unito','en'=>'United Kingdom','fr'=>'Royaume-Uni','es'=>'Reino Unido')); ?></h4>
            <p class="cov-princ"><?php echo $covList(array(
                array(array('it'=>'Londra','en'=>'London','fr'=>'Londres','es'=>'Londres')),
                array(array('it'=>'Manchester')),array(array('it'=>'Birmingham')),
            )); ?></p>
        </div>
        <div class="coverage-country">
            <h4><?php echo $_t(array('it'=>'Germania &amp; Benelux','en'=>'Germany &amp; Benelux','fr'=>'Allemagne &amp; Benelux','es'=>'Alemania &amp; Benelux')); ?></h4>
            <p class="cov-princ"><?php echo $covList(array(
                array(array('it'=>'Berlino','en'=>'Berlin','fr'=>'Berlin','es'=>'Berl&iacute;n')),
                array(array('it'=>'Monaco di Baviera','en'=>'Munich','fr'=>'Munich','es'=>'M&uacute;nich')),
                array(array('it'=>'Bruxelles','en'=>'Brussels','fr'=>'Bruxelles','es'=>'Bruselas')),
                array(array('it'=>'Amsterdam')),
            )); ?></p>
            <details class="cov-details"><summary><?php echo $_t($covMore); ?></summary><p><?php echo $covList(array(
                array(array('it'=>'Francoforte','en'=>'Frankfurt','fr'=>'Francfort','es'=>'Fr&aacute;ncfort')),
                array(array('it'=>'Amburgo','en'=>'Hamburg','fr'=>'Hambourg','es'=>'Hamburgo')),
                array(array('it'=>'Colonia','en'=>'Cologne','fr'=>'Cologne','es'=>'Colonia')),
            )); ?></p></details>
        </div>
        <div class="coverage-country">
            <h4><?php echo $_t(array('it'=>'Tutta Europa','en'=>'All of Europe','fr'=>'Toute l\'Europe','es'=>'Toda Europa')); ?></h4>
            <p class="cov-princ" style="font-weight:400;color:var(--gray-4)"><?php echo $_t(array('it'=>'Altre citt&agrave; e produzioni su richiesta','en'=>'Other cities &amp; productions on request','fr'=>'Autres villes et productions sur demande','es'=>'Otras ciudades y producciones bajo petici&oacute;n')); ?></p>
        </div>
    </div>
    <p class="coverage-note container"><?php echo $_t(array('it'=>'Non vedi la tua citt&agrave;? La copriamo lo stesso &mdash; caster e produzioni ovunque in Italia e in Europa.','en'=>'Don\'t see your city? We cover it anyway &mdash; casting everywhere in Italy and Europe.','fr'=>'Votre ville n\'est pas list&eacute;e&nbsp;? Nous la couvrons tout de m&ecirc;me &mdash; casting partout en Italie et en Europe.','es'=>'&iquest;No ves tu ciudad? La cubrimos igualmente &mdash; casting en toda Italia y Europa.')); ?></p>
</section>

<!-- CTA casting finale -->
<section style="padding:60px 0;text-align:center;background:var(--accent);color:var(--black)">
    <div class="container">
        <h2 style="font-family:var(--font-display);font-size:2rem;font-weight:900;margin-bottom:8px"><?php echo $_t(array('it'=>'Hai una produzione in arrivo?','en'=>'Got a production coming up?','fr'=>'Une production &agrave; venir ?','es'=>'&iquest;Tienes una producci&oacute;n?')); ?></h2>
        <p style="font-size:1rem;margin-bottom:24px;opacity:0.8"><?php echo $_t(array('it'=>'Raccontaci il ruolo e ricevi i self-tape su misura.','en'=>'Tell us the role and get tailored self-tapes.','fr'=>'D&eacute;crivez le r&ocirc;le et recevez des self-tapes sur mesure.','es'=>'Cu&eacute;ntanos el papel y recibe self-tapes a medida.')); ?></p>
        <a href="<?php echo home_url('/form-b2b/'); ?>" style="display:inline-block;padding:14px 32px;background:var(--black);color:var(--accent);font-weight:800;text-transform:uppercase;letter-spacing:1px;font-size:0.85rem"><?php echo $_t($t['hero_cta']); ?> &rarr;</a>
    </div>
</section>

<!-- Invito registrazione attori -->
<section style="padding:40px 0;background:var(--black);color:#fff;text-align:center">
    <div class="container">
        <a href="<?php echo home_url('/registrati-talent/'); ?>" style="display:inline-block;font-weight:800;text-transform:uppercase;letter-spacing:1px;font-size:0.85rem;color:var(--accent);text-decoration:none"><?php echo $_t($t['reg_line']); ?> &rarr;</a>
    </div>
</section>

<?php toa_component('footer'); ?>
