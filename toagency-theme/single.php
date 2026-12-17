<?php
/**
 * single.php — Articolo singolo blog TOAgency — design editoriale premium dark
 * Aggiornato: 2026-05-21
 */

toa_component('header');
?>

<style>
    html, body { background: #000 !important; }

    /* ── READING PROGRESS BAR ── */
    #toa-sl-progress {
        position: fixed;
        top: 0;
        left: 0;
        width: 0%;
        height: 3px;
        background: #C5FF00;
        z-index: 9998;
        transition: width 0.08s linear;
        pointer-events: none;
    }

    /* ── PAGE WRAPPER ── */
    .toa-sl-page {
        background: #000;
        font-family: 'Helvetica Neue', Arial, sans-serif;
    }

    /* ── HERO (con immagine) ── */
    .toa-sl-hero {
        position: relative;
        width: 100%;
        overflow: hidden;
        max-height: calc(560px + var(--toa-nav-h, 88px)); /* FIX 2026-09-25 marco */
        padding-top: var(--toa-nav-h, 88px); /* FIX 2026-09-25 marco: l'immagine parte SOTTO il menu fisso (88px), cosi non copre la testa */
        background: #000;
    }

    .toa-sl-hero__img {
        width: 100%;
        height: 560px;
        object-fit: cover;
        object-position: center 15%; /* FIX 2026-09-25 marco: teste tagliate, si privilegia la parte alta */
        display: block;
    }

    .toa-sl-hero__overlay {
        position: absolute;
        bottom: 0;
        left: 0;
        right: 0;
        height: 50%;
        background: linear-gradient(to top, rgba(0,0,0,0.92) 0%, transparent 100%);
        pointer-events: none;
    }

    /* Meta sovrapposta all'immagine */
    .toa-sl-hero__meta {
        position: absolute;
        bottom: 0;
        left: 0;
        right: 0;
        padding: 36px 60px 40px;
    }

    /* ── HERO (senza immagine) ── */
    .toa-sl-hero--noimg {
        max-height: none;
        padding: 72px 60px 0;
        overflow: visible;
    }

    .toa-sl-hero--noimg .toa-sl-hero__meta {
        position: relative;
        padding: 0;
        bottom: auto;
        left: auto;
        right: auto;
    }

    /* ── CATEGORIA CHIP ── */
    .toa-sl-cat {
        display: inline-block;
        background: #C5FF00;
        color: #000;
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.1em;
        padding: 4px 12px;
        border-radius: 4px;
        text-decoration: none;
        margin-bottom: 14px;
    }

    /* ── H1 ── */
    .toa-sl-title {
        font-size: 48px;
        font-weight: 900;
        color: #fff;
        line-height: 1.1;
        letter-spacing: -1px;
        margin: 0 0 16px;
    }

    /* ── META (autore + data) ── */
    .toa-sl-meta {
        font-size: 14px;
        color: #888;
        display: flex;
        gap: 10px;
        align-items: center;
        flex-wrap: wrap;
    }

    .toa-sl-meta__sep { color: #333; }

    /* ── CONTENT AREA ── */
    .toa-sl-content-area {
        max-width: 760px;
        margin: 0 auto;
        padding: 52px 20px 0;
    }

    /* ── CONTENUTO ARTICOLO ── */
    .toa-sl-content {
        font-size: 18px;
        line-height: 1.85;
        color: #e0e0e0;
    }

    .toa-sl-content p { margin-bottom: 1.5em; }

    .toa-sl-content h2 {
        font-size: 28px;
        font-weight: 800;
        color: #fff;
        border-left: 3px solid #C5FF00;
        padding-left: 16px;
        margin: 1.8em 0 0.7em;
        line-height: 1.25;
    }

    .toa-sl-content h3 {
        font-size: 22px;
        font-weight: 700;
        color: #fff;
        margin: 1.5em 0 0.6em;
    }

    .toa-sl-content img {
        max-width: 100%;
        border-radius: 12px;
        height: auto;
        display: block;
        margin: 1.5em 0;
    }

    .toa-sl-content blockquote {
        border-left: 3px solid #C5FF00;
        background: #111;
        padding: 20px 24px;
        border-radius: 0 10px 10px 0;
        margin: 1.5em 0;
        font-style: italic;
        color: #bbb;
    }
    .toa-sl-content blockquote p { margin-bottom: 0; }

    .toa-sl-content a {
        color: #C5FF00;
        text-decoration: underline;
        text-underline-offset: 3px;
    }

    .toa-sl-content iframe,
    .toa-sl-content .wp-block-embed__wrapper,
    .toa-sl-content .wp-block-embed__wrapper iframe {
        max-width: 100%;
        width: 100%;
        border-radius: 12px;
        aspect-ratio: 16 / 9;
        height: auto;
    }

    /* ── SHARE ── */
    .toa-sl-share {
        display: flex;
        align-items: center;
        gap: 12px;
        flex-wrap: wrap;
        padding: 32px 0;
        border-top: 1px solid #1a1a1a;
        margin-top: 52px;
    }

    .toa-sl-share__label {
        font-size: 12px;
        font-weight: 700;
        color: #555;
        text-transform: uppercase;
        letter-spacing: 0.1em;
    }

    .toa-sl-share-btn {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 10px 20px;
        border-radius: 8px;
        font-size: 14px;
        font-weight: 700;
        font-family: inherit;
        text-decoration: none;
        cursor: pointer;
        border: none;
        transition: opacity 0.2s, background 0.25s;
        letter-spacing: 0.01em;
    }

    .toa-sl-share-btn:hover { opacity: 0.85; }

    .toa-sl-share-btn svg {
        width: 16px;
        height: 16px;
        fill: currentColor;
        flex-shrink: 0;
    }

    .toa-sl-share-btn--wa   { background: #25D366; color: #fff; }
    .toa-sl-share-btn--copy { background: #222; color: #fff; }
    .toa-sl-share-btn--copy.toa-copied { background: #25D366; }

    /* ── LEGGI ANCHE ── */
    .toa-sl-related {
        background: #111;
        padding: 52px 60px 60px;
        margin-top: 60px;
    }

    .toa-sl-related__inner {
        max-width: 1100px;
        margin: 0 auto;
    }

    .toa-sl-related__title {
        font-size: 24px;
        font-weight: 900;
        color: #fff;
        margin-bottom: 32px;
        letter-spacing: -0.3px;
    }

    .toa-sl-related__grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 16px;
    }

    .toa-sl-related__card {
        display: flex;
        gap: 14px;
        align-items: flex-start;
        text-decoration: none;
        padding: 14px;
        border-radius: 10px;
        border: 1px solid transparent;
        transition: border-color 0.2s, background 0.2s;
    }

    .toa-sl-related__card:hover {
        border-color: #C5FF00;
        background: #1a1a1a;
    }

    .toa-sl-related__card img {
        width: 80px;
        height: 60px;
        object-fit: cover;
        object-position: center 15%; /* FIX 2026-09-25 marco */
        border-radius: 6px;
        flex-shrink: 0;
        display: block;
        background: #222;
    }

    .toa-sl-related__thumb-ph {
        width: 80px;
        height: 60px;
        border-radius: 6px;
        background: #222;
        flex-shrink: 0;
    }

    .toa-sl-related__body { flex: 1; min-width: 0; }

    .toa-sl-related__cat {
        display: inline-block;
        background: #C5FF00;
        color: #000;
        font-size: 10px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.07em;
        padding: 2px 7px;
        border-radius: 3px;
        margin-bottom: 5px;
    }

    .toa-sl-related__post-title {
        font-size: 14px;
        font-weight: 700;
        color: #fff;
        line-height: 1.3;
    }

    /* ── RESPONSIVE ── */
    @media (max-width: 900px) {
        .toa-sl-related { padding: 40px 20px 48px; }
        .toa-sl-related__grid { grid-template-columns: 1fr; }
        .toa-sl-title { font-size: 36px; letter-spacing: -0.5px; }
    }

    @media (max-width: 600px) {
        .toa-sl-hero__img { height: 460px; }
        .toa-sl-hero__meta { padding: 24px 20px 28px; }
        .toa-sl-hero--noimg { padding: 48px 20px 0; }
        .toa-sl-title { font-size: 28px; letter-spacing: -0.3px; }
        .toa-sl-content-area { padding: 36px 16px 0; }
        .toa-sl-content { font-size: 16px; }
    }

    /* FIX 2026-07-09 marco — CTA "Candidati ora": il bottone nel post ha background:#000 (invisibile su pagina nera).
       Override → bottone lime grande, centrato. Colpisce SOLO i link a candidatura.php (= solo pagine casting). */
    .toa-sl-content a[href*="candidatura.php"] {
        display: block !important;
        background: #C5FF00 !important;
        color: #000 !important;
        padding: 20px 32px !important;
        border-radius: 12px !important;
        font-weight: 900 !important;
        font-size: 20px !important;
        text-align: center !important;
        text-decoration: none !important;
        letter-spacing: 0.3px !important;
        max-width: 440px !important;
        margin: 10px auto 6px !important;
        box-shadow: 0 8px 30px rgba(197,255,0,0.28) !important;
        transition: transform 0.15s ease, box-shadow 0.15s ease !important;
    }
    .toa-sl-content a[href*="candidatura.php"]:hover {
        transform: translateY(-2px) !important;
        box-shadow: 0 12px 40px rgba(197,255,0,0.45) !important;
        opacity: 1 !important;
    }
</style>

<!-- BARRA DI LETTURA -->
<div id="toa-sl-progress" aria-hidden="true"></div>

<?php require_once get_theme_file_path( 'inc/guide-layout.php' ); // 17/12/2026 layout guide ?>
<div class="toa-sl-page<?php echo ( is_singular( 'post' ) && ( toa_sl_is_guide( get_queried_object_id() ) || toa_sl_is_casting( get_queried_object_id() ) ) ) ? ' toa-sl-page--guide' : ''; ?>">

<?php require_once get_theme_file_path( 'inc/free-test.php' ); // 04/12/2026 ticket #1185 ?>
<?php while ( have_posts() ) : the_post(); ?>

    <?php
    $sl_cats   = get_the_category();
    $sl_cat    = ! empty( $sl_cats ) ? $sl_cats[0] : null;
    $has_thumb = has_post_thumbnail();
    // FIX 2026-07-09 marco — rileva pagina casting (slug/nome contiene "casting")
    $sl_is_casting = false;
    foreach ( (array) $sl_cats as $__c ) { if ( stripos( $__c->slug, 'casting' ) !== false || stripos( $__c->name, 'casting' ) !== false ) { $sl_is_casting = true; break; } }
    $sl_is_guide = ! $sl_is_casting && toa_sl_is_guide( get_the_ID() ); // 17/12/2026 layout guide
    $toa_b2b = null;
    $toa_b2b_txt = strtolower( remove_accents( get_the_title() . ' ' . get_post_field( 'post_name', get_the_ID() ) ) );
    $toa_b2b_lang = in_array( toa_current_lang(), array( 'it', 'en', 'fr', 'es' ), true ) ? toa_current_lang() : 'it';
    $toa_b2b_map = array(
        // [regex, famiglia, codice ('' = indice), nome del servizio per lingua]
        array( '/fitting|campionario|showroom|mannequin|cabine/', 'modelli', 'fitting', array( 'it' => 'Modelli per fitting', 'en' => 'Fitting models', 'fr' => 'Mannequins cabine', 'es' => 'Modelos de fitting' ) ),
        // 17/12/2026 TEMA TOA STUDIO: foto/video prodotto e immagini con l'AI -> /studio/
        array( '/foto prodotto|foto e-?commerce|still life|packshot|product photo|shooting prodotto|video prodotto|immagini ai|immagini con l.ai|foto con l.ai|ai photo|ai video|photo ia|video ia|fotos con ia/', 'studio', '', array( 'it' => 'TOA Studio: foto e video con AI', 'en' => 'TOA Studio: AI photo & video', 'fr' => 'TOA Studio : photo et vidéo avec l’IA', 'es' => 'TOA Studio: foto y vídeo con IA' ) ),
        array( '/intelligenza artificiale|artificial intelligence|digital[ -]twin|gemello digitale|avatar|pubblicita ai|campagna ai|campagna ia|integrazione ai|con l.ai\b|ai[ -]generat|ai campaign|ai model/', 'modelli', 'volto_ai', array( 'it' => 'Volto per AI e digital twin', 'en' => 'AI likeness and digital twins', 'fr' => 'Visage pour l’IA', 'es' => 'Rostro para IA' ) ),
        array( '/volantin|flyer|tractage/', 'promoter', 'volantinaggio', array( 'it' => 'Volantinaggio', 'en' => 'Flyering', 'fr' => 'Tractage', 'es' => 'Reparto de flyers' ) ),
        array( '/supermercat|\bgdo\b|ipermercat|in-store|grande distribuzione/', 'promoter', 'promoter_gdo', array( 'it' => 'Promoter GDO e supermercati', 'en' => 'In-store promoters', 'fr' => 'Animation commerciale en GMS', 'es' => 'Promotores en supermercados' ) ),
        array( '/degustaz|sampling|tasting|degustac/', 'promoter', 'degustazioni', array( 'it' => 'Degustazioni e sampling', 'en' => 'Tastings and sampling', 'fr' => 'Dégustation et sampling', 'es' => 'Degustaciones y sampling' ) ),
        array( '/street marketing|guerrilla|roadshow|tour promozional/', 'promoter', 'street_marketing', array( 'it' => 'Street marketing', 'en' => 'Street marketing', 'fr' => 'Street marketing', 'es' => 'Street marketing' ) ),
        array( '/promoter|promotor|promoteur/', 'promoter', '', array( 'it' => 'Promoter', 'en' => 'Promoters', 'fr' => 'Promoteurs', 'es' => 'Promotores' ) ),
        array( '/camerier|waiter|serveur|camarer/', 'sala-bar', 'camerieri', array( 'it' => 'Camerieri per eventi', 'en' => 'Event waiters', 'fr' => 'Serveurs événementiels', 'es' => 'Camareros para eventos' ) ),
        array( '/bartender|barman|barist/', 'sala-bar', 'bartender', array( 'it' => 'Bartender e barman', 'en' => 'Bartenders', 'fr' => 'Barmans', 'es' => 'Bartenders' ) ),
        array( '/ballerin|dancer|danseu|bailarin|bassa statura|short[ -]stature|short performer|performer|mangiafuoco|trampolier|giocolier|acrobat|statua vivente|statue viventi/', 'performer', '', array( 'it' => 'Artisti e performer', 'en' => 'Artists and performers', 'fr' => 'Artistes et performeurs', 'es' => 'Artistas y performers' ) ),
    );
    foreach ( $toa_b2b_map as $__m ) {
        if ( ! preg_match( $__m[0], $toa_b2b_txt ) ) continue;
        $__id = 0;
        if ( $__m[1] === 'performer' ) {
            $__s = get_option( 'toa_events_site', array() );
            $__id = isset( $__s['performer'][ $toa_b2b_lang ] ) ? (int) $__s['performer'][ $toa_b2b_lang ] : 0;
        } else {
            $__o = get_option( 'toa_ruoli_seo', array() );
            $__id = $__m[2] !== '' ? ( $__o[ $__m[1] ]['acts'][ $__m[2] ][ $toa_b2b_lang ] ?? 0 ) : ( $__o[ $__m[1] ]['index'][ $toa_b2b_lang ] ?? 0 );
        }
        if ( $__id && get_post_status( (int) $__id ) === 'publish' ) { $toa_b2b = array( 'u' => get_permalink( (int) $__id ), 'n' => $__m[3][ $toa_b2b_lang ] ); break; }
    }
    ?>

    <!-- HERO -->
    <div class="toa-sl-hero<?php echo $has_thumb ? '' : ' toa-sl-hero--noimg'; ?>">

        <?php if ( $has_thumb ) : ?>
            <?php the_post_thumbnail( 'full', array(
                'class'   => 'toa-sl-hero__img',
                'loading' => 'eager',
                'alt'     => esc_attr( get_the_title() ),
            ) ); ?>
            <div class="toa-sl-hero__overlay"></div>
        <?php endif; ?>

        <div class="toa-sl-hero__meta">
            <?php if ( $sl_cat ) : ?>
                <a href="<?php echo esc_url( get_category_link( $sl_cat->term_id ) ); ?>"
                   class="toa-sl-cat">
                    <?php echo esc_html( $sl_cat->name ); ?>
                </a><br>
            <?php endif; ?>
            <h1 class="toa-sl-title"><?php the_title(); ?></h1>
            <div class="toa-sl-meta">
                <?php // FIX 2026-08-06 marco — byline casting: nome autore reale sostituito con "TOAgency" (brand, invariato nelle 4 lingue) ?>
                <span><?php echo $sl_is_casting ? 'TOAgency' : esc_html( get_the_author() ); ?></span>
                <span class="toa-sl-meta__sep">&middot;</span>
                <span><?php echo esc_html( get_the_date('d F Y') ); ?></span>
            </div>
        </div>

    </div><!-- .toa-sl-hero -->

    <!-- CONTENUTO -->
    <div class="toa-sl-content-area">
        <?php if ( $sl_is_guide || $sl_is_casting ) : ?><div class="toa-sl-grid"><div class="toa-sl-main"><?php endif; ?>
        <div class="toa-sl-content">
            <?php
            // FIX 2026-10-01 ticket #412 — il link "Candidati" e' scritto nel testo del casting (generato dal CRM) senza lang:
            // la candidatura si apriva in italiano anche da /es/ /fr/ /en/. Qui aggiungiamo lang=<lingua pagina> a ogni link
            // a candidatura.php / candidatura-crew.php che non ce l'ha gia' (vale per tutti i casting, anche gia' pubblicati).
            $toa_content = apply_filters('the_content', get_the_content());
            $toa_lang = toa_current_lang();
            // FIX 2026-12-09 ticket #1167 — i casting sono pubblicati dal CRM nella lingua WPML di default (it) anche se scritti in en/fr/es:
            // toa_current_lang() dava sempre it e il bottone «Apply now» apriva il modulo in italiano. La lingua vera del casting la dice
            // il testo del bottone scritto dal CRM (Apply now / Candidater / Inscríbete…): se lo riconosciamo vince, altrimenti lingua pagina.
            $toa_label_lang = array(
                'it' => '#candidat[ia]\s+ora|candidati|invia la tua candidatura#iu',
                'en' => '#apply|submit your application#iu',
                'fr' => '#candidater|postuler|candidature#iu',
                'es' => '#inscr[ií]bete|apl[ií]ca|postula|inscribirse#iu',
            );
            $toa_content = preg_replace_callback(
                '#<a\b([^>]*?)href=(["\'])([^"\']*candidatura(?:-crew)?\.php[^"\']*)\2([^>]*)>(.*?)</a>#is',
                function ($m) use ($toa_lang, $toa_label_lang) {
                    $url = $m[3];
                    if (preg_match('#[?&](?:amp;)?lang=#i', $url)) { return $m[0]; }
                    $lang_link = $toa_lang;
                    $label = html_entity_decode(wp_strip_all_tags($m[5]), ENT_QUOTES, 'UTF-8');
                    foreach ($toa_label_lang as $l => $rx) {
                        if (preg_match($rx, $label)) { $lang_link = $l; break; }
                    }
                    $sep = (strpos($url, '?') === false) ? '?' : '&amp;';
                    return '<a' . $m[1] . 'href=' . $m[2] . $url . $sep . 'lang=' . $lang_link . $m[2] . $m[4] . '>' . $m[5] . '</a>';
                },
                $toa_content
            );
            // 04/12/2026 ticket #1185 — Free Test (Student Program): frase fissa sullo scopo non commerciale in cima (scheda CRM #427)
            if (function_exists('toa_ft_is') && toa_ft_is(get_the_ID())) { echo toa_ft_banner($toa_lang); }
            $sl_toc = $sl_is_guide ? toa_sl_toc( $toa_content ) : array();
            echo $toa_content;
            ?>
        </div>

        <!-- SHARE -->
        <div class="toa-sl-share">
            <span class="toa-sl-share__label"><?php echo _ht(['it'=>'Condividi','en'=>'Share','fr'=>'Partager','es'=>'Compartir']); ?>:</span>

            <?php // FIX 2026-07-09 marco — WhatsApp share NASCOSTO sui casting (porta la gente a scrivere invece di candidarsi) ?>
            <?php if ( ! $sl_is_casting ) : ?>
            <a href="https://wa.me/?text=<?php echo rawurlencode( get_the_title() . ' — ' . get_permalink() ); ?>"
               target="_blank"
               rel="noopener"
               class="toa-sl-share-btn toa-sl-share-btn--wa"
               aria-label="<?php echo _ht(['it'=>'Condividi su WhatsApp','en'=>'Share on WhatsApp','fr'=>'Partager sur WhatsApp','es'=>'Compartir en WhatsApp']); ?>">
                <svg viewBox="0 0 24 24" aria-hidden="true">
                    <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 0 1-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 0 1-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 0 1 2.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0 0 12.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 0 0 5.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 0 0-3.48-8.413z"/>
                </svg>
                WhatsApp
            </a>
            <?php endif; ?>

            <button class="toa-sl-share-btn toa-sl-share-btn--copy"
                    data-url="<?php echo esc_attr( get_permalink() ); ?>"
                    onclick="toaSlCopy(this)"
                    aria-label="<?php echo _ht(['it'=>'Copia link articolo','en'=>'Copy article link','fr'=>'Copier le lien de l\'article','es'=>'Copiar enlace del artículo']); ?>">
                <svg viewBox="0 0 24 24" aria-hidden="true">
                    <path d="M16 1H4c-1.1 0-2 .9-2 2v14h2V3h12V1zm3 4H8c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h11c1.1 0 2-.9 2-2V7c0-1.1-.9-2-2-2zm0 16H8V7h11v14z"/>
                </svg>
                <?php echo _ht(['it'=>'Copia link','en'=>'Copy link','fr'=>'Copier le lien','es'=>'Copiar enlace']); ?>
            </button>
        </div>
    <?php if ( $sl_is_guide || $sl_is_casting ) : ?></div><!-- .toa-sl-main --><?php echo $sl_is_casting ? toa_sl_side_casting( get_the_ID(), $toa_content, $toa_b2b_lang ) : toa_sl_side( $toa_b2b, $sl_toc, $toa_b2b_lang ); ?></div><!-- .toa-sl-grid --><?php toa_sl_guide_css(); endif; ?>
    </div><!-- .toa-sl-content-area -->

    <!-- BEGIN FIX 2026-10-07 marco — link contestuali hostess/steward (SEO, 4 lingue) -->
    <?php if ( ! $sl_is_casting ) :
        $toa_hl = toa_current_lang();
        $toa_hl_pages = array(
            array( 'agenzia-hostess-milano', array('it'=>'Agenzia hostess a Milano','en'=>'Hostess agency in Milan','fr'=>'Agence d\'hôtesses à Milan','es'=>'Agencia de azafatas en Milán') ),
            array( 'agenzia-hostess-roma',   array('it'=>'Agenzia hostess a Roma','en'=>'Hostess agency in Rome','fr'=>'Agence d\'hôtesses à Rome','es'=>'Agencia de azafatas en Roma') ),
            array( 'agenzia-hostess-torino', array('it'=>'Agenzia hostess a Torino','en'=>'Hostess agency in Turin','fr'=>'Agence d\'hôtesses à Turin','es'=>'Agencia de azafatas en Turín') ),
            array( 'hostess-steward',        array('it'=>'Hostess e steward per fiere ed eventi','en'=>'Hostesses and stewards for trade fairs and events','fr'=>'Hôtesses et stewards pour salons et événements','es'=>'Azafatas y stewards para ferias y eventos') ),
        );
        $toa_hl_links = array();
        foreach ( $toa_hl_pages as $__p ) {
            $__pg = get_page_by_path( $__p[0] );
            if ( ! $__pg ) { continue; }
            $__id = $__pg->ID;
            if ( has_filter( 'wpml_object_id' ) ) {
                $__tr = apply_filters( 'wpml_object_id', $__id, 'page', true, $toa_hl );
                if ( $__tr ) { $__id = $__tr; }
            }
            $toa_hl_links[] = '<a href="' . esc_url( get_permalink( $__id ) ) . '">' . esc_html( $__p[1][ $toa_hl ] ?? $__p[1]['it'] ) . '</a>';
        }
        if ( $toa_hl_links ) : ?>
        <aside class="toa-sl-hostlinks" aria-label="<?php echo esc_attr( _ht(['it'=>'Hostess e steward','en'=>'Hostesses and stewards','fr'=>'Hôtesses et stewards','es'=>'Azafatas y stewards']) ); ?>">
            <style>
                .toa-sl-hostlinks{max-width:760px;margin:40px auto 0;padding:24px 28px;border:1px solid #2a2a2a;background:#111;color:#ddd}
                .toa-sl-hostlinks strong{display:block;color:#fff;font-size:18px;margin-bottom:12px}
                .toa-sl-hostlinks a{display:inline-block;margin:0 16px 8px 0;color:#fff;text-decoration:underline}
                @media(max-width:768px){.toa-sl-hostlinks{margin:32px 16px 0;padding:20px}}
            </style>
            <strong><?php echo _ht(['it'=>'Ti servono hostess o steward?','en'=>'Need hostesses or stewards?','fr'=>'Besoin d\'hôtesses ou de stewards ?','es'=>'¿Necesitas azafatas o stewards?']); ?></strong>
            <?php echo implode( ' ', $toa_hl_links ); ?>
        </aside>
        <?php endif;
    endif; ?>
    <!-- END FIX 2026-10-07 marco — link contestuali hostess/steward -->

    <?php // 26/11/2026 TEMA SEO AI EVENTI: guide per aziende (categoria 2877 e traduzioni) collegate alla rete TOA Events
    if ( ! $sl_is_casting ) {
        $__g = (int) apply_filters( 'wpml_object_id', 2877, 'category', true );
        if ( $__g && in_category( $__g ) ) { toa_component( 'seo-rete' ); }
    } ?>

    <!-- BEGIN 2026-12-17 TEMA SEO AI MODELLI EVENTI — box «Per aziende»: dai casting e dalle guide alla pagina di servizio giusta.
         Test di ChatGPT 17/12: le AI trovano i casting (misure, ruoli concreti) ma non le pagine per aziende; il box le collega.
         Parole del titolo/slug → pagina (opzioni toa_ruoli_seo / toa_events_site, nella lingua dell'articolo). Nessuna parola = nessun box. -->
    <?php
    if ( $toa_b2b && ! $sl_is_guide ) : ?>
    <aside class="toa-sl-b2b" aria-label="<?php echo esc_attr( _ht( array( 'it' => 'Per aziende', 'en' => 'For companies', 'fr' => 'Pour les entreprises', 'es' => 'Para empresas' ) ) ); ?>">
        <style>
            .toa-sl-b2b{max-width:760px;margin:16px auto 0;padding:22px 28px;background:#C8FF00;color:#08080A;display:flex;flex-wrap:wrap;align-items:center;gap:12px 24px}
            .toa-sl-b2b p{flex:1 1 360px;margin:0;font-size:16px;line-height:1.5;color:#08080A}
            .toa-sl-b2b strong{display:block;font-size:18px}
            .toa-sl-b2b a{flex:0 0 auto;background:#08080A;color:#fff;padding:12px 22px;text-decoration:none;font-weight:700}
            @media(max-width:768px){.toa-sl-b2b{margin:16px 16px 0;padding:20px}.toa-sl-b2b a{flex:1 1 100%;text-align:center}}
        </style>
        <p><strong><?php echo _ht( array( 'it' => 'Sei un’azienda?', 'en' => 'Are you a company?', 'fr' => 'Vous êtes une entreprise ?', 'es' => '¿Eres una empresa?' ) ); ?></strong><?php echo esc_html( $toa_b2b['n'] ); ?> — <?php echo _ht( array( 'it' => 'selezione, contratti e un solo referente.', 'en' => 'selection, contracts and one point of contact.', 'fr' => 'sélection, contrats et un seul interlocuteur.', 'es' => 'selección, contratos y un único interlocutor.' ) ); ?></p>
        <a href="<?php echo esc_url( $toa_b2b['u'] ); ?>" data-toa-track="b2b_servizio"><?php echo _ht( array( 'it' => 'Scopri il servizio', 'en' => 'See the service', 'fr' => 'Voir le service', 'es' => 'Ver el servicio' ) ); ?></a>
    </aside>
    <?php endif; ?>
    <!-- END 2026-12-17 TEMA SEO AI MODELLI EVENTI — box Per aziende -->

    <!-- BEGIN 2026-11-08 TEMA GEO AI — box generico «Lavora con TOAgency» (chi cerca lavoro arriva anche sulle guide per aziende, es. ATP Finals: 143 clic in 3 mesi).
         Generico per scelta di Marco: nessuna promessa sul singolo evento. -->
    <?php if ( ! $sl_is_casting ) :
        $toa_wl = toa_current_lang();
        $toa_wl_url = home_url( '/collabora/' );
        $__c = get_page_by_path( 'collabora' );
        if ( $__c ) {
            $__cid = $__c->ID;
            if ( has_filter( 'wpml_object_id' ) ) {
                $__ct = apply_filters( 'wpml_object_id', $__cid, 'page', true, $toa_wl );
                if ( $__ct ) { $__cid = $__ct; }
            }
            $toa_wl_url = get_permalink( $__cid );
        }
        $toa_wl_ruoli = array(
            'it' => array( 'Hostess', 'Steward', 'Promoter', 'Creator', 'Modelli', 'Attori', 'Comparse', 'Crew' ),
            'en' => array( 'Hostesses', 'Stewards', 'Promoters', 'Creators', 'Models', 'Actors', 'Extras', 'Crew' ),
            'fr' => array( 'Hôtesses', 'Stewards', 'Promoteurs', 'Créateurs', 'Mannequins', 'Acteurs', 'Figurants', 'Équipes Techniques' ),
            'es' => array( 'Azafatas', 'Auxiliares', 'Promotores', 'Creadores', 'Modelos', 'Actores', 'Figurantes', 'Equipo Técnico' ),
        );
        $toa_wl_r = $toa_wl_ruoli[ $toa_wl ] ?? $toa_wl_ruoli['it'];
    ?>
    <aside class="toa-sl-worklink" aria-label="<?php echo esc_attr( _ht(['it'=>'Lavora con TOAgency','en'=>'Work with TOAgency','fr'=>'Travailler avec TOAgency','es'=>'Trabaja con TOAgency']) ); ?>">
        <style>
            .toa-sl-worklink{max-width:760px;margin:16px auto 0;padding:24px 28px;border:1px solid #2a2a2a;background:#fff;color:#111;display:flex;flex-wrap:wrap;align-items:center;gap:16px 24px}
            .toa-sl-worklink strong{flex:1 1 100%;font-size:18px;color:#111}
            .toa-sl-worklink__ruoli{flex:1 1 320px;display:flex;flex-wrap:wrap;gap:8px;margin:0;padding:0;list-style:none}
            .toa-sl-worklink__ruoli li{border:1px solid #111;padding:4px 10px;font-size:13px;line-height:1.3}
            .toa-sl-worklink a{flex:0 0 auto;background:#111;color:#fff;padding:12px 22px;text-decoration:none;font-weight:600}
            .toa-sl-worklink a:hover{background:#000}
            @media(max-width:768px){.toa-sl-worklink{margin:16px 16px 0;padding:20px}.toa-sl-worklink a{flex:1 1 100%;text-align:center}}
        </style>
        <strong><?php echo _ht(['it'=>'Lavora con TOAgency','en'=>'Work with TOAgency','fr'=>'Travailler avec TOAgency','es'=>'Trabaja con TOAgency']); ?></strong>
        <ul class="toa-sl-worklink__ruoli"><?php foreach ( $toa_wl_r as $__r ) { echo '<li>' . esc_html( $__r ) . '</li>'; } ?></ul>
        <a href="<?php echo esc_url( $toa_wl_url ); ?>" data-toa-track="worklink_iscriviti"><?php echo _ht(['it'=>'Iscriviti','en'=>'Sign Up','fr'=>'S’inscrire','es'=>'Regístrate']); ?></a>
    </aside>
    <?php endif; ?>
    <!-- END 2026-11-08 TEMA GEO AI — box Lavora con TOAgency -->

    <!-- LEGGI ANCHE -->
    <?php
    $sl_rel_args = array(
        'posts_per_page'      => 3,
        'post__not_in'        => array( get_the_ID() ),
        'post_status'         => 'publish',
        'ignore_sticky_posts' => true,
        'orderby'             => 'date',
        'order'               => 'DESC',
    );
    if ( $sl_cat ) {
        $sl_rel_args['category__in'] = array( $sl_cat->term_id );
    }
    // 04/12/2026 ticket #1185 — i Free Test non escono nei correlati dei casting retribuiti (e viceversa)
    if ( function_exists( 'toa_ft_post_ids_all' ) && ! toa_ft_is( get_the_ID() ) ) {
        $sl_rel_args['post__not_in'] = array_merge( $sl_rel_args['post__not_in'], toa_ft_post_ids_all() );
    }
    $sl_related = new WP_Query( $sl_rel_args );
    ?>

    <?php if ( $sl_related->have_posts() ) : ?>
        <section class="toa-sl-related" aria-label="Articoli correlati">
            <div class="toa-sl-related__inner">
                <h2 class="toa-sl-related__title">Leggi anche</h2>
                <div class="toa-sl-related__grid">
                    <?php while ( $sl_related->have_posts() ) : $sl_related->the_post(); ?>
                        <?php
                        $rel_cats = get_the_category();
                        $rel_cat  = ! empty( $rel_cats ) ? $rel_cats[0] : null;
                        ?>
                        <a href="<?php the_permalink(); ?>" class="toa-sl-related__card">

                            <?php if ( has_post_thumbnail() ) : ?>
                                <?php the_post_thumbnail( 'thumbnail', array(
                                    'loading' => 'lazy',
                                    'alt'     => esc_attr( get_the_title() ),
                                ) ); ?>
                            <?php else : ?>
                                <div class="toa-sl-related__thumb-ph"></div>
                            <?php endif; ?>

                            <div class="toa-sl-related__body">
                                <?php if ( $rel_cat ) : ?>
                                    <span class="toa-sl-related__cat">
                                        <?php echo esc_html( $rel_cat->name ); ?>
                                    </span>
                                <?php endif; ?>
                                <div class="toa-sl-related__post-title"><?php the_title(); ?></div>
                            </div>

                        </a>
                    <?php endwhile; ?>
                    <?php wp_reset_postdata(); ?>
                </div>
            </div>
        </section>
    <?php endif; ?>

<?php endwhile; ?>

</div><!-- .toa-sl-page -->

<script>
/* ── READING PROGRESS ── */
(function () {
    var bar = document.getElementById('toa-sl-progress');
    if ( !bar ) return;
    window.addEventListener('scroll', function () {
        var doc = document.documentElement;
        var max = doc.scrollHeight - doc.clientHeight;
        var pct = max > 0 ? (window.scrollY / max) * 100 : 0;
        bar.style.width = Math.min(pct, 100) + '%';
    }, { passive: true });
}());

/* ── COPIA LINK ── */
function toaSlCopy(btn) {
    var url  = btn.getAttribute('data-url');
    var orig = btn.innerHTML;

    function onCopied() {
        btn.innerHTML = '<svg viewBox="0 0 24 24" aria-hidden="true" style="width:16px;height:16px;fill:currentColor;flex-shrink:0"><path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg> <?php $__c=['it'=>'Copiato!','en'=>'Copied!','fr'=>'Copié !','es'=>'¡Copiado!']; echo esc_js($__c[toa_current_lang()] ?? $__c['it']); ?>';
        btn.classList.add('toa-copied');
        setTimeout(function () {
            btn.innerHTML = orig;
            btn.classList.remove('toa-copied');
        }, 2500);
    }

    if ( navigator.clipboard && window.isSecureContext ) {
        navigator.clipboard.writeText(url).then(onCopied).catch(function () {
            toaFallbackCopy(url); onCopied();
        });
    } else {
        toaFallbackCopy(url); onCopied();
    }
}

function toaFallbackCopy(text) {
    var ta = document.createElement('textarea');
    ta.value = text;
    ta.style.cssText = 'position:fixed;opacity:0;top:0;left:0;pointer-events:none';
    document.body.appendChild(ta);
    ta.focus();
    ta.select();
    try { document.execCommand('copy'); } catch(e) {}
    document.body.removeChild(ta);
}
</script>

<?php toa_component('footer'); ?>
