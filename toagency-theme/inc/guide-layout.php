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
.toa-sl-side__toc{border:1px solid #2a2a2a;background:#0d0d0d;padding:20px 22px}
.toa-sl-side__toch{display:block;font-size:11px;font-weight:800;letter-spacing:.12em;text-transform:uppercase;color:#C8FF00;margin-bottom:10px}
.toa-sl-side__toc ol{margin:0;padding:0 0 0 20px;color:#777;font-size:14px;line-height:1.45}
.toa-sl-side__toc li{margin:0 0 8px}
.toa-sl-side__toc a{color:#ddd;text-decoration:none}
.toa-sl-side__toc a:hover{color:#C8FF00}
@media (max-width:1100px){
  .toa-sl-grid{grid-template-columns:1fr;gap:32px}
  .toa-sl-side{position:static}
  .toa-sl-side__toc{display:none}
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
