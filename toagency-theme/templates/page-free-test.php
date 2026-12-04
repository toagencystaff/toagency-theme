<?php
/**
 * Template Name: Free Test
 * Sezione Free Test (Student Program) — ticket #1185, 04/12/2026, TEMA Ticket #1185.
 * Elenco dei casting Free Test aperti (categoria WP «free-test», messa dal CRM in publish_casting).
 * I Free Test NON compaiono in /casting/ (esclusi in page-casting.php). Lingua via WPML o ?lang=.
 */
require_once get_theme_file_path('inc/free-test.php');
$lang = function_exists('toa_current_lang') ? toa_current_lang() : 'it';
$lang = in_array($lang, array('it','en','fr','es'), true) ? $lang : 'it';
$_t = function ($a) use ($lang) { return isset($a[$lang]) ? $a[$lang] : $a['it']; };

$t = array(
    'eyebrow'  => array('it' => 'Student Program', 'en' => 'Student Program', 'fr' => 'Student Program', 'es' => 'Student Program'),
    'title'    => array('it' => 'Free Test', 'en' => 'Free Test', 'fr' => 'Free Test', 'es' => 'Free Test'),
    'sub'      => array(
        'it' => 'Shooting di Studenti · Tesi · Portfolio',
        'en' => 'Student Shoots · Thesis · Portfolio',
        'fr' => 'Shootings Étudiants · Mémoire · Portfolio',
        'es' => 'Shootings de Estudiantes · Tesis · Portfolio',
    ),
    'how'      => array(
        'it' => 'Progetti di studenti di moda, foto e design. Ti candidi dall\'annuncio: indirizzo e orari del set te li manda TOAgency.',
        'en' => 'Projects by fashion, photography and design students. Apply from the listing: TOAgency sends you the set address and times.',
        'fr' => 'Projets d\'étudiants en mode, photo et design. Postule depuis l\'annonce : TOAgency t\'envoie l\'adresse et les horaires du shooting.',
        'es' => 'Proyectos de estudiantes de moda, fotografía y diseño. Te presentas desde el anuncio: TOAgency te envía la dirección y los horarios.',
    ),
    'scopri'   => array('it' => 'Scopri', 'en' => 'Discover', 'fr' => 'Découvrir', 'es' => 'Descubrir'),
    'empty'    => array('it' => 'Nessun Free Test aperto al momento.', 'en' => 'No open Free Tests right now.', 'fr' => 'Aucun Free Test ouvert pour le moment.', 'es' => 'No hay Free Tests abiertos en este momento.'),
    'casting'  => array('it' => 'Casting Retribuiti', 'en' => 'Paid Castings', 'fr' => 'Castings Rémunérés', 'es' => 'Castings Remunerados'),
    'student'  => array('it' => 'Proponi Progetto Studente', 'en' => 'Submit Student Project', 'fr' => 'Proposer un Projet Étudiant', 'es' => 'Proponer Proyecto de Estudiante'),
    'badge'    => array('it' => 'Free Test', 'en' => 'Free Test', 'fr' => 'Free Test', 'es' => 'Free Test'),
);

$toa_ft_url = function ($path) use ($lang) {
    // pagina WPML tradotta se esiste, altrimenti originale IT con ?lang=
    $p = get_page_by_path(trim($path, '/'));
    if (!$p) return home_url($path);
    $tid = (int) apply_filters('wpml_object_id', $p->ID, 'page', false, $lang);
    if ($tid && get_post_status($tid) === 'publish') return get_permalink($tid);
    $u = get_permalink($p->ID);
    return $lang === 'it' ? $u : add_query_arg('lang', $lang, $u);
};

toa_component('header');
$posts_ft = toa_ft_list($lang);
?>
<style>
.ft-wrap{max-width:1200px;margin:0 auto;padding:140px 8px 60px;font-family:var(--font-body)}
.ft-hero{text-align:center;padding:20px 8px;border-bottom:1px solid var(--gray-2);margin-bottom:20px}
.ft-eyebrow{font-size:11px;letter-spacing:2px;text-transform:uppercase;color:var(--gray-4);margin-bottom:8px}
.ft-hero h1{font-family:var(--font-display);font-size:24px;font-weight:900;text-transform:uppercase;letter-spacing:1px;margin-bottom:8px;color:var(--white)}
.ft-hero p{font-size:11px;color:var(--gray-4);text-transform:uppercase;letter-spacing:.5px}
.ft-how{max-width:700px;margin:0 auto 16px;font-size:14px;line-height:1.6;text-align:center;opacity:.85}
.ft-banner-wrap{max-width:700px;margin:0 auto}
.ft-pills{display:flex;flex-wrap:wrap;gap:8px;justify-content:center;margin:0 0 24px}
.ft-pill{display:inline-block;padding:8px 14px;border:1px solid var(--gray-3);font-size:12px;font-weight:600;text-transform:uppercase;letter-spacing:.4px;color:var(--white);text-decoration:none}
.ft-pill:hover{background:var(--white);color:var(--black)}
.ft-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(260px,1fr));gap:16px;padding:0 8px}
.ft-item{display:block;background:var(--gray-1);border:1px solid var(--gray-2);text-decoration:none;color:var(--white);transition:border-color .2s}
.ft-item:hover{border-color:var(--gray-5)}
.ft-thumb{position:relative;aspect-ratio:4/5;overflow:hidden;background:var(--gray-2)}
.ft-thumb img{width:100%;height:100%;object-fit:cover;object-position:center 15%;display:block}
.ft-thumb-ph{display:flex;align-items:center;justify-content:center;height:100%;font-weight:900;letter-spacing:2px;color:var(--gray-4)}
.ft-badge{position:absolute;top:10px;left:10px;background:#c8ff00;color:#000;font-size:10px;font-weight:800;letter-spacing:1px;text-transform:uppercase;padding:4px 8px}
.ft-info{padding:16px}
.ft-title{font-size:15px;font-weight:700;margin:0 0 8px;text-transform:uppercase;line-height:1.3}
.ft-foot{display:flex;justify-content:space-between;font-size:11px;color:var(--gray-4);text-transform:uppercase;letter-spacing:.4px}
.ft-empty{text-align:center;padding:40px 16px;color:var(--gray-4)}
@media(max-width:768px){.ft-wrap{padding-top:110px}.ft-grid{grid-template-columns:1fr 1fr;gap:10px}.ft-title{font-size:13px}}
</style>

<div class="ft-wrap">
    <div class="ft-hero">
        <div class="ft-eyebrow"><?php echo esc_html($_t($t['eyebrow'])); ?></div>
        <h1><?php echo esc_html($_t($t['title'])); ?></h1>
        <p><?php echo esc_html($_t($t['sub'])); ?></p>
    </div>

    <p class="ft-how"><?php echo esc_html($_t($t['how'])); ?></p>
    <div class="ft-banner-wrap"><?php echo toa_ft_banner($lang); ?></div>

    <div class="ft-pills">
        <a class="ft-pill" href="<?php echo esc_url($toa_ft_url('/casting/')); ?>"><?php echo esc_html($_t($t['casting'])); ?> &rarr;</a>
        <a class="ft-pill" href="<?php echo esc_url($toa_ft_url('/student-program/')); ?>"><?php echo esc_html($_t($t['student'])); ?> &rarr;</a>
    </div>

    <?php if (!empty($posts_ft)) : ?>
    <div class="ft-grid">
        <?php foreach ($posts_ft as $p) :
            $tit = get_the_title($p);
            $tit = trim(preg_replace('/^[A-Z]{2,3}-[A-Z]{2}-\d{3}\s*[-\x{2013}\x{2014}]?\s*/iu', '', $tit)) ?: get_the_title($p); ?>
        <a class="ft-item" href="<?php echo esc_url(get_permalink($p)); ?>">
            <div class="ft-thumb">
                <?php if (has_post_thumbnail($p)) :
                    echo get_the_post_thumbnail($p, 'medium_large', array('alt' => esc_attr($tit), 'loading' => 'lazy'));
                else : ?>
                    <div class="ft-thumb-ph">TOAGENCY</div>
                <?php endif; ?>
                <span class="ft-badge"><?php echo esc_html($_t($t['badge'])); ?></span>
            </div>
            <div class="ft-info">
                <h3 class="ft-title"><?php echo esc_html($tit); ?></h3>
                <div class="ft-foot">
                    <span><?php echo esc_html(get_the_date('j M Y', $p)); ?></span>
                    <span><?php echo esc_html($_t($t['scopri'])); ?> &rarr;</span>
                </div>
            </div>
        </a>
        <?php endforeach; ?>
    </div>
    <?php else : ?>
    <div class="ft-empty"><?php echo esc_html($_t($t['empty'])); ?></div>
    <?php endif; ?>
</div>

<?php toa_component('footer'); ?>
