<?php
/**
 * inc/guide-layout.php — 17/12/2026 TEMA SEO AI MODELLI EVENTI
 * Layout delle GUIDE (categorie guida aziende + magazine) in single.php: contenitore largo, testo a sinistra,
 * colonna destra fissa con servizio collegato + «Richiedi Preventivo» + indice dei capitoli (H2).
 * Marco 17/12: «esteticamente ste pagine sono inguardabili» (colonna di 760px in mezzo al nero).
 * Casting e schede talent NON cambiano: tutto si attiva solo se toa_sl_is_guide() è vero.
 */
if ( ! function_exists( 'toa_sl_is_guide' ) ) {
    function toa_sl_is_guide( $post_id ) {
        $slugs = array( 'guide-per-aziende', 'guides-for-businesses', 'guides-pour-entreprises', 'guias-para-empresas', 'magazine' );
        foreach ( (array) get_the_category( $post_id ) as $c ) {
            if ( in_array( $c->slug, $slugs, true ) ) return true;
        }
        return false;
    }
}

if ( ! function_exists( 'toa_sl_toc' ) ) {
    // Aggiunge un id ai <h2> del testo (se non ce l'hanno) e restituisce l'indice [id, titolo]
    function toa_sl_toc( &$html ) {
        $toc  = array();
        $used = array();
        $html = preg_replace_callback( '#<h2\b([^>]*)>(.*?)</h2>#is', function ( $m ) use ( &$toc, &$used ) {
            $txt = trim( html_entity_decode( wp_strip_all_tags( $m[2] ), ENT_QUOTES, 'UTF-8' ) );
            if ( $txt === '' ) return $m[0];
            if ( preg_match( '#\bid=(["\'])([^"\']+)\1#i', $m[1], $idm ) ) {
                $id = $idm[2];
                $attrs = $m[1];
            } else {
                $base = sanitize_title( $txt );
                if ( $base === '' ) $base = 'sezione';
                $id = $base; $n = 2;
                while ( isset( $used[ $id ] ) ) { $id = $base . '-' . $n++; }
                $attrs = $m[1] . ' id="' . esc_attr( $id ) . '"';
            }
            $used[ $id ] = true;
            $toc[] = array( 'id' => $id, 't' => $txt );
            return '<h2' . $attrs . '>' . $m[2] . '</h2>';
        }, $html );
        return $toc;
    }
}

if ( ! function_exists( 'toa_sl_side' ) ) {
    // Colonna destra. $b2b = array('u' => url pagina servizio, 'n' => nome servizio) oppure null.
    function toa_sl_side( $b2b, $toc, $lang ) {
        if ( ! in_array( $lang, array( 'it', 'en', 'fr', 'es' ), true ) ) $lang = 'it';
        $T = function ( $a ) use ( $lang ) { return isset( $a[ $lang ] ) ? $a[ $lang ] : $a['it']; };
        $form = array( 'it' => '/form-b2b/', 'en' => '/en/form-b2b/', 'fr' => '/fr/form-b2b/', 'es' => '/es/form-b2b/' );
        $cta_u = $b2b ? $b2b['u'] . '#preventivo' : home_url( $form[ $lang ] );
        ob_start(); ?>
        <aside class="toa-sl-side" aria-label="<?php echo esc_attr( $T( array( 'it' => 'Per aziende', 'en' => 'For companies', 'fr' => 'Pour les entreprises', 'es' => 'Para empresas' ) ) ); ?>">
            <div class="toa-sl-side__box">
                <span class="toa-sl-side__eye"><?php echo esc_html( $T( array( 'it' => 'Per Aziende', 'en' => 'For Companies', 'fr' => 'Pour Les Entreprises', 'es' => 'Para Empresas' ) ) ); ?></span>
                <strong class="toa-sl-side__t"><?php echo esc_html( $b2b ? $b2b['n'] : $T( array( 'it' => 'Staff, Modelli, Creator', 'en' => 'Staff, Models, Creators', 'fr' => 'Staff, Mannequins, Créateurs', 'es' => 'Staff, Modelos, Creadores' ) ) ); ?></strong>
                <span class="toa-sl-side__pills">
                    <span><?php echo esc_html( $T( array( 'it' => 'Selezione', 'en' => 'Selection', 'fr' => 'Sélection', 'es' => 'Selección' ) ) ); ?></span>
                    <span><?php echo esc_html( $T( array( 'it' => 'Contratti', 'en' => 'Contracts', 'fr' => 'Contrats', 'es' => 'Contratos' ) ) ); ?></span>
                    <span><?php echo esc_html( $T( array( 'it' => 'Un Referente', 'en' => 'One Contact', 'fr' => 'Un Interlocuteur', 'es' => 'Un Interlocutor' ) ) ); ?></span>
                </span>
                <a class="toa-sl-side__cta" href="<?php echo esc_url( $cta_u ); ?>" data-toa-track="guida_preventivo"><?php echo esc_html( $T( array( 'it' => 'Richiedi Preventivo', 'en' => 'Get A Quote', 'fr' => 'Demander Un Devis', 'es' => 'Pide Presupuesto' ) ) ); ?></a>
                <?php if ( $b2b ) : ?>
                <a class="toa-sl-side__more" href="<?php echo esc_url( $b2b['u'] ); ?>" data-toa-track="b2b_servizio"><?php echo esc_html( $T( array( 'it' => 'Scopri il servizio', 'en' => 'See the service', 'fr' => 'Voir le service', 'es' => 'Ver el servicio' ) ) ); ?> &rarr;</a>
                <?php endif; ?>
            </div>
            <?php if ( count( $toc ) >= 2 ) : ?>
            <nav class="toa-sl-side__toc" aria-label="<?php echo esc_attr( $T( array( 'it' => 'In questa guida', 'en' => 'In this guide', 'fr' => 'Dans ce guide', 'es' => 'En esta guía' ) ) ); ?>">
                <span class="toa-sl-side__toch"><?php echo esc_html( $T( array( 'it' => 'In Questa Guida', 'en' => 'In This Guide', 'fr' => 'Dans Ce Guide', 'es' => 'En Esta Guía' ) ) ); ?></span>
                <ol>
                    <?php foreach ( $toc as $i ) : ?>
                    <li><a href="#<?php echo esc_attr( $i['id'] ); ?>"><?php echo esc_html( $i['t'] ); ?></a></li>
                    <?php endforeach; ?>
                </ol>
            </nav>
            <?php endif; ?>
        </aside>
        <?php
        return ob_get_clean();
    }
}

if ( ! function_exists( 'toa_sl_is_casting' ) ) {
    // Annuncio di casting: categoria con "casting" nello slug o nel nome (stessa regola di single.php)
    function toa_sl_is_casting( $post_id ) {
        foreach ( (array) get_the_category( $post_id ) as $c ) {
            if ( stripos( $c->slug, 'casting' ) !== false || stripos( $c->name, 'casting' ) !== false ) return true;
        }
        return false;
    }
}

if ( ! function_exists( 'toa_sl_casting_open' ) ) {
    // Ultimi casting aperti (senza banner «CASTING CHIUSO»), nella stessa lingua dell'annuncio. [id => titolo]
    function toa_sl_casting_open( $post_id, $n = 5 ) {
        global $wpdb;
        $lingue = array( 'lingua-it', 'lingua-en', 'lingua-fr', 'lingua-es', 'lingua-de', 'lingua-multi' );
        $mia = '';
        foreach ( (array) get_the_category( $post_id ) as $c ) {
            if ( in_array( $c->slug, $lingue, true ) ) { $mia = $c->slug; break; }
        }
        $key  = 'toa_sl_copen_v1_' . ( $mia === '' ? 'it' : $mia );
        $list = get_transient( $key );
        if ( ! is_array( $list ) ) {
            $ex = "EXISTS (SELECT 1 FROM {$wpdb->term_relationships} r2 INNER JOIN {$wpdb->term_taxonomy} x2 ON x2.term_taxonomy_id=r2.term_taxonomy_id AND x2.taxonomy='category' INNER JOIN {$wpdb->terms} t2 ON t2.term_id=x2.term_id WHERE r2.object_id=p.ID AND t2.slug IN (%s))";
            if ( $mia === '' || $mia === 'lingua-it' ) {
                $in_all = "'" . implode( "','", $lingue ) . "'";
                $lg = "( EXISTS (SELECT 1 FROM {$wpdb->term_relationships} r2 INNER JOIN {$wpdb->term_taxonomy} x2 ON x2.term_taxonomy_id=r2.term_taxonomy_id AND x2.taxonomy='category' INNER JOIN {$wpdb->terms} t2 ON t2.term_id=x2.term_id WHERE r2.object_id=p.ID AND t2.slug='lingua-it')"
                    . " OR NOT EXISTS (SELECT 1 FROM {$wpdb->term_relationships} r3 INNER JOIN {$wpdb->term_taxonomy} x3 ON x3.term_taxonomy_id=r3.term_taxonomy_id AND x3.taxonomy='category' INNER JOIN {$wpdb->terms} t3 ON t3.term_id=x3.term_id WHERE r3.object_id=p.ID AND t3.slug IN ($in_all)) )";
            } else {
                $lg = $wpdb->prepare( "EXISTS (SELECT 1 FROM {$wpdb->term_relationships} r2 INNER JOIN {$wpdb->term_taxonomy} x2 ON x2.term_taxonomy_id=r2.term_taxonomy_id AND x2.taxonomy='category' INNER JOIN {$wpdb->terms} t2 ON t2.term_id=x2.term_id WHERE r2.object_id=p.ID AND t2.slug=%s)", $mia );
            }
            $sql = $wpdb->prepare(
                "SELECT DISTINCT p.ID, p.post_title, p.post_date FROM {$wpdb->posts} p
                 INNER JOIN {$wpdb->term_relationships} tr ON tr.object_id=p.ID
                 INNER JOIN {$wpdb->term_taxonomy} tt ON tt.term_taxonomy_id=tr.term_taxonomy_id AND tt.taxonomy='category'
                 INNER JOIN {$wpdb->terms} t ON t.term_id=tt.term_id AND t.slug='casting'
                 WHERE p.post_type='post' AND p.post_status='publish' AND p.post_content NOT LIKE %s
                 AND p.post_title <> ''",
                '%CASTING_CHIUSO_BANNER_START%'
            );
            $rows = $wpdb->get_results( $sql . ' AND ' . $lg . ' ORDER BY p.post_date DESC LIMIT 12' );
            $list = array();
            foreach ( (array) $rows as $r ) {
                if ( function_exists( 'toa_ft_is' ) && toa_ft_is( (int) $r->ID ) ) continue; // Free Test fuori
                $list[ (int) $r->ID ] = $r->post_title;
            }
            set_transient( $key, $list, 20 * MINUTE_IN_SECONDS );
        }
        unset( $list[ (int) $post_id ] );
        return array_slice( $list, 0, $n, true );
    }
}

if ( ! function_exists( 'toa_sl_side_casting' ) ) {
    // Colonna destra dei casting: pulsante «Candidati» (stesso link del testo) + altri casting aperti.
    function toa_sl_side_casting( $post_id, $content_html, $lang ) {
        if ( ! in_array( $lang, array( 'it', 'en', 'fr', 'es' ), true ) ) $lang = 'it';
        // la lingua vera del casting la dice la categoria lingua-xx (i casting sono pubblicati nella lingua WPML di default)
        foreach ( (array) get_the_category( $post_id ) as $c ) {
            if ( preg_match( '#^lingua-(it|en|fr|es)$#', $c->slug, $lm ) ) { $lang = $lm[1]; break; }
        }
        $T = function ( $a ) use ( $lang ) { return isset( $a[ $lang ] ) ? $a[ $lang ] : $a['it']; };
        $closed = ( strpos( $content_html, 'CASTING_CHIUSO_BANNER_START' ) !== false );
        $url = ''; $label = '';
        if ( preg_match( '#<a\b[^>]*?href=(["\'])([^"\']*candidatura(?:-crew)?\.php[^"\']*)\1[^>]*>(.*?)</a>#is', $content_html, $m ) ) {
            $url   = html_entity_decode( $m[2], ENT_QUOTES, 'UTF-8' );
            $label = trim( preg_replace( '/^[^\p{L}]+/u', '', html_entity_decode( wp_strip_all_tags( $m[3] ), ENT_QUOTES, 'UTF-8' ) ) );
        }
        if ( $label === '' ) $label = $T( array( 'it' => 'Candidati Ora', 'en' => 'Apply Now', 'fr' => 'Candidater', 'es' => 'Inscríbete' ) );
        $tutti = function_exists( 'toa_mg_url' ) ? toa_mg_url( '/casting/' ) : '';
        $open  = toa_sl_casting_open( $post_id, 5 );
        ob_start(); ?>
        <aside class="toa-sl-side toa-sl-side--cast" aria-label="Casting">
            <div class="toa-sl-side__box<?php echo ( $closed || $url === '' ) ? '' : ' toa-sl-side__box--open'; ?>">
                <span class="toa-sl-side__eye"><?php echo esc_html( $closed
                    ? $T( array( 'it' => 'Casting Chiuso', 'en' => 'Casting Closed', 'fr' => 'Casting Clos', 'es' => 'Casting Cerrado' ) )
                    : $T( array( 'it' => 'Casting Aperto', 'en' => 'Casting Open', 'fr' => 'Casting Ouvert', 'es' => 'Casting Abierto' ) ) ); ?></span>
                <?php if ( $closed || $url === '' ) : ?>
                <strong class="toa-sl-side__t"><?php echo esc_html( $T( array( 'it' => 'Candidature Chiuse', 'en' => 'Applications Closed', 'fr' => 'Candidatures Closes', 'es' => 'Candidaturas Cerradas' ) ) ); ?></strong>
                <?php else : ?>
                <a class="toa-sl-side__cta" href="<?php echo esc_url( $url ); ?>" data-toa-track="casting_candidati"><?php echo esc_html( $label ); ?></a>
                <?php endif; ?>
                <?php if ( $tutti && ( $closed || $url === '' ) ) : ?>
                <a class="toa-sl-side__more" href="<?php echo esc_url( $tutti ); ?>"><?php echo esc_html( $T( array( 'it' => 'Tutti i Casting', 'en' => 'All Castings', 'fr' => 'Tous Les Castings', 'es' => 'Todos Los Castings' ) ) ); ?> &rarr;</a>
                <?php endif; ?>
            </div>
            <?php // #607: canali Telegram del paese del casting (categorie dell'originale italiano)
            $iso = 'IT'; $map = array( 'francia' => 'FR', 'spagna' => 'ES', 'regno-unito' => 'GB', 'uk' => 'GB', 'svizzera' => 'INT', 'germania' => 'INT', 'germany' => 'INT', 'internazionale' => 'INT', 'estero' => 'INT' );
            $it_id = apply_filters( 'wpml_object_id', $post_id, 'post', true, 'it' );
            foreach ( (array) wp_get_post_categories( $it_id ? $it_id : $post_id, array( 'fields' => 'slugs' ) ) as $slug ) { if ( isset( $map[ $slug ] ) ) { $iso = $map[ $slug ]; break; } } ?>
            <a class="toa-sl-side__tg" href="<?php echo esc_url( 'https://toagency.it/crm_toagency/onboarding-community.php?paese=' . $iso . '&lang=' . $lang ); ?>" target="_blank" rel="noopener" data-toa-track="casting_telegram"><?php echo esc_html( $T( array( 'it' => 'Casting Della Tua Zona Su Telegram', 'en' => 'Local Castings On Telegram', 'fr' => 'Castings Près De Chez Toi Sur Telegram', 'es' => 'Castings De Tu Zona En Telegram' ) ) ); ?> &rarr;</a>
            <?php if ( ! $closed && $url !== '' ) : ?>
            <a class="toa-sl-sticky" href="<?php echo esc_url( $url ); ?>" data-toa-track="casting_candidati_mobile"><?php echo esc_html( $label ); ?></a>
            <?php endif; ?>
            <?php if ( $open || $tutti ) : ?>
            <nav class="toa-sl-side__toc toa-sl-side__open" aria-label="<?php echo esc_attr( $T( array( 'it' => 'Altri casting aperti', 'en' => 'Other open castings', 'fr' => 'Autres castings ouverts', 'es' => 'Otros castings abiertos' ) ) ); ?>">
                <span class="toa-sl-side__toch"><?php echo esc_html( $T( array( 'it' => 'Altri Casting Aperti', 'en' => 'Other Open Castings', 'fr' => 'Autres Castings Ouverts', 'es' => 'Otros Castings Abiertos' ) ) ); ?></span>
                <?php if ( $open ) : ?><ul>
                    <?php foreach ( $open as $id => $t ) : ?>
                    <li><a href="<?php echo esc_url( get_permalink( $id ) ); ?>"><?php echo esc_html( wp_strip_all_tags( $t ) ); ?></a></li>
                    <?php endforeach; ?>
                </ul><?php endif; ?>
                <?php if ( $tutti ) : ?><a class="toa-sl-side__all" href="<?php echo esc_url( $tutti ); ?>"><?php echo esc_html( $T( array( 'it' => 'Tutti i Casting', 'en' => 'All Castings', 'fr' => 'Tous Les Castings', 'es' => 'Todos Los Castings' ) ) ); ?> &rarr;</a><?php endif; ?>
            </nav>
            <?php endif; ?>
        </aside>
        <?php
        return ob_get_clean();
    }
}

if ( ! function_exists( 'toa_sl_guide_css' ) ) {
    function toa_sl_guide_css() { ?>
<style id="toa-sl-guide-css">
.toa-sl-page--guide .toa-sl-hero--noimg{max-width:1280px;margin:0 auto;padding:calc(var(--toa-nav-h,88px) + 36px) 40px 0} /* prima il chip finiva sotto il menu fisso */
.toa-sl-page--guide .toa-sl-hero:not(.toa-sl-hero--noimg) .toa-sl-hero__meta{max-width:1280px;margin:0 auto;padding-left:40px;padding-right:40px}
.toa-sl-page--guide .toa-sl-title{font-size:52px;max-width:1100px}
.toa-sl-page--guide .toa-sl-content-area{max-width:1280px;padding:44px 40px 0}
.toa-sl-grid{display:grid;grid-template-columns:minmax(0,1fr) 360px;gap:64px;align-items:start}
.toa-sl-grid .toa-sl-main{min-width:0;max-width:820px}
.toa-sl-page--guide .toa-sl-content h2{scroll-margin-top:calc(var(--toa-nav-h,88px) + 20px)}
.toa-sl-side{position:sticky;top:calc(var(--toa-nav-h,88px) + 24px);display:flex;flex-direction:column;gap:16px}
.toa-sl-side__box{background:#C8FF00;color:#08080A;padding:26px;display:flex;flex-direction:column;gap:12px}
.toa-sl-side__eye{font-size:11px;font-weight:800;letter-spacing:.12em;text-transform:uppercase}
.toa-sl-side__t{font-size:26px;line-height:1.15;font-weight:900}
.toa-sl-side__pills{display:flex;flex-wrap:wrap;gap:6px}
.toa-sl-side__pills span{border:1.5px solid #08080A;padding:4px 10px;font-size:13px;font-weight:700}
.toa-sl-side__cta{display:block;background:#08080A;color:#fff !important;text-align:center;padding:15px 18px;font-weight:800;font-size:17px;text-decoration:none !important;margin-top:4px}
.toa-sl-side__cta:hover{background:#222}
.toa-sl-side__more{color:#08080A !important;font-weight:700;text-decoration:underline !important;font-size:15px}
.toa-sl-side__tg{display:block;border:1px solid #C8FF00;padding:16px 20px;margin:12px 0;color:#C8FF00 !important;font-weight:800;font-size:15px;text-decoration:none !important}
.toa-sl-side__toc{border:1px solid #2a2a2a;background:#0d0d0d;padding:20px 22px}
.toa-sl-side__toch{display:block;font-size:11px;font-weight:800;letter-spacing:.12em;text-transform:uppercase;color:#C8FF00;margin-bottom:10px}
.toa-sl-side__toc ol{margin:0;padding:0 0 0 20px;color:#777;font-size:14px;line-height:1.45}
.toa-sl-side__toc li{margin:0 0 8px}
.toa-sl-side__toc a{color:#ddd;text-decoration:none}
.toa-sl-side__toc a:hover{color:#C8FF00}
.toa-sl-side__open ul{margin:0;padding:0;list-style:none}
.toa-sl-side__open li{margin:0 0 10px;padding:0 0 10px;border-bottom:1px solid #1d1d1d;font-size:14px;line-height:1.4}
.toa-sl-side__open li:last-child{border-bottom:0;margin:0;padding:0}
.toa-sl-side__open a{color:#ddd;text-decoration:none}
.toa-sl-side__open a:hover{color:#C8FF00}
.toa-sl-sticky{display:none}
.toa-sl-side__all{display:block;margin-top:14px;color:#C8FF00 !important;font-weight:700;font-size:14px;text-decoration:none !important}
@media (max-width:1100px){
  .toa-sl-grid{grid-template-columns:1fr;gap:32px}
  .toa-sl-side{position:static}
  .toa-sl-side__toc{display:none}
  .toa-sl-side__toc.toa-sl-side__open{display:block}
  .toa-sl-side--cast .toa-sl-side__box--open{display:none} /* su mobile il pulsante Candidati e' gia' nel testo */
  .toa-sl-side__open li{font-size:15px}
  .toa-sl-sticky{display:block;position:fixed;left:0;right:0;bottom:0;z-index:900;background:#C8FF00;color:#08080A !important;text-align:center;font-weight:900;font-size:17px;padding:16px 20px calc(16px + env(safe-area-inset-bottom,0px));text-decoration:none !important;box-shadow:0 -4px 18px rgba(0,0,0,.5)}
  .toa-sl-side--cast{margin-bottom:64px}
  .toa-sl-page--guide .toa-sl-title{font-size:38px}
}
@media (max-width:600px){
  .toa-sl-page--guide .toa-sl-hero--noimg{padding:calc(var(--toa-nav-h,64px) + 24px) 20px 0}
  .toa-sl-page--guide .toa-sl-content-area{padding:32px 16px 0}
  .toa-sl-page--guide .toa-sl-title{font-size:28px}
}
</style>
<?php }
}
