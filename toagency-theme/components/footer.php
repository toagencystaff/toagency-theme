<?php
/**
 * Component: Footer + Sticky CTA Mobile
 * GDPR patch: 5 aprile 2026 — link privacy multilingua + CTA tradotta
 */
?>
<!-- Footer -->
<?php // 2026-11-05 ticket #789 (TEMA Ticket 789): in anteprima il footer unico (inc/menu-globale.php), con tutti i link di questo
if (function_exists('toa_mg_attivo') && toa_mg_attivo()) : toa_mg_footer(); $toa_lang = defined('ICL_LANGUAGE_CODE') ? ICL_LANGUAGE_CODE : 'it'; else : ?>
<footer class="footer">
  <?php /* FIX 2026-08-22 marco — denominazione titolare corretta: ditta individuale TOA di Leonardi Marco (la vecchia dicitura indicava una società inesistente) */ ?>
  <p><?php echo _ht(array('it'=>'TOAGENCY è un marchio di TOA di Leonardi Marco — Via Cavour 21, 10123 Torino (Italy) — P.IVA 11800210012','en'=>'TOAGENCY is a trademark of TOA di Leonardi Marco — Via Cavour 21, 10123 Torino (Italy) — VAT IT11800210012','fr'=>'TOAGENCY est une marque de TOA di Leonardi Marco — Via Cavour 21, 10123 Torino (Italie) — TVA IT11800210012','es'=>'TOAGENCY es una marca de TOA di Leonardi Marco — Via Cavour 21, 10123 Torino (Italia) — IVA IT11800210012')); ?></p>
  <?php
  // FIX 2026-09-15 marco — footer: link "hai gia' una scheda" (Opzione 3, sito-wide — stessa richiesta del box su Collabora/talent-database)
  $toa_footer_recover_lang = defined('ICL_LANGUAGE_CODE') ? ICL_LANGUAGE_CODE : 'it';
  ?>
  <p class="toa-footer-recover">
    <?php echo _ht(['it'=>'Hai già una scheda con noi?','en'=>'Already have a profile with us?','fr'=>'Tu as déjà une fiche chez nous ?','es'=>'¿Ya tienes una ficha con nosotros?']); ?>
    <a href="https://toagency.it/crm_toagency/recupera-link.php?lang=<?php echo esc_attr($toa_footer_recover_lang); ?>" style="color:#c8ff00;text-decoration:underline;">
        <?php echo _ht(['it'=>'Recuperala qui','en'=>'Recover it here','fr'=>'Récupère-la ici','es'=>'Recúperala aquí']); ?>
    </a>
  </p>
  <div class="footer-links">
    <?php
    $toa_lang = defined('ICL_LANGUAGE_CODE') ? ICL_LANGUAGE_CODE : 'it';
    $toa_privacy = array(
        // FIX 2026-08-22 marco — era /privacy-policy-english/: pagina diversa da quella dello switcher WPML, due informative EN in circolazione
        'en' => 'https://toagency.it/en/gdpr-privacy-policy/',
        'fr' => 'https://toagency.it/fr/gdpr-privacy-policy/',
        'es' => 'https://toagency.it/es/gdpr-politica-de-privacidad/'
    );
    $toa_privacy_url = isset($toa_privacy[$toa_lang]) ? $toa_privacy[$toa_lang] : 'https://toagency.it/privacy-policy-3/';
    $toa_terms_labels = array(
        'en' => 'Terms and Conditions',
        'fr' => 'Conditions Générales',
        'es' => 'Términos y Condiciones'
    );
    $toa_terms_label = isset($toa_terms_labels[$toa_lang]) ? html_entity_decode($toa_terms_labels[$toa_lang]) : 'Termini e Condizioni';
    ?>
    <a href="<?php echo esc_url($toa_privacy_url); ?>" target="_blank">Privacy Policy</a>
    <a href="<?php echo esc_url( apply_filters('wpml_permalink', 'https://toagency.it/cookie-policy-ue/', $toa_lang) ); ?>" target="_blank">Cookie Policy</a>
    <a href="<?php echo home_url('/terms-and-conditions/'); ?>"><?php echo esc_html($toa_terms_label); ?></a>
    <a href="<?php echo esc_url(home_url('/blog/')); ?>">Blog</a>
    <a href="#" onclick="toaOpenReportModal(); return false;"><?php echo _ht(['it'=>'Segnala un problema','en'=>'Report a problem','fr'=>'Signaler un problème','es'=>'Informar un problema']); ?></a>
  </div>

  <!-- BEGIN FIX 2026-05-31 marco — landing-links footer -->
  <div class="toa-footer-landing-links">
    <div class="toa-footer-landing-links__inner">

      <div class="toa-fll-col">
        <h4><?php echo _ht(['it'=>'Casting per città','en'=>'Casting by city','fr'=>'Casting par ville','es'=>'Casting por ciudad']); ?></h4>
        <ul>
          <li><a href="<?php echo home_url('/casting-torino/'); ?>"><?php echo _ht(['it'=>'Torino','en'=>'Turin','fr'=>'Turin','es'=>'Turín']); ?></a></li>
          <li><a href="<?php echo home_url('/casting-milano/'); ?>"><?php echo _ht(['it'=>'Milano','en'=>'Milan','fr'=>'Milan','es'=>'Milán']); ?></a></li>
          <li><a href="<?php echo home_url('/casting-roma/'); ?>"><?php echo _ht(['it'=>'Roma','en'=>'Rome','fr'=>'Rome','es'=>'Roma']); ?></a></li>
          <li><a href="<?php echo home_url('/casting-napoli/'); ?>">Napoli</a></li>
          <li><a href="<?php echo home_url('/casting-firenze/'); ?>"><?php echo _ht(['it'=>'Firenze','en'=>'Florence','fr'=>'Florence','es'=>'Florencia']); ?></a></li>
          <li><a href="<?php echo _ht(['it'=>home_url('/casting-italia/'),'en'=>home_url('/en/services-by-city/'),'fr'=>home_url('/fr/services-par-ville/'),'es'=>home_url('/es/servicios-por-ciudad/')]); ?>" class="toa-fll-more"><?php echo _ht(['it'=>'Tutte le città →','en'=>'All cities →','fr'=>'Toutes les villes →','es'=>'Todas las ciudades →']); ?></a></li>
        </ul>
      </div>

      <div class="toa-fll-col">
        <h4><?php echo _ht(['it'=>'Hostess & servizi','en'=>'Hostess & services','fr'=>'Hôtesses & services','es'=>'Azafatas & servicios']); ?></h4>
        <ul>
          <li><a href="<?php echo _ht(['it'=>home_url('/events/'),'en'=>home_url('/en/events/'),'fr'=>home_url('/fr/events/'),'es'=>home_url('/es/events/')]); ?>">TOA Events</a></li>
          <li><a href="<?php echo esc_url(apply_filters('wpml_permalink', home_url('/events/personale-fiere/'), function_exists('toa_current_lang') ? toa_current_lang() : 'it')); ?>"><?php echo _ht(['it'=>'Hostess Fiere','en'=>'Trade Show Hostess','fr'=>'Hôtesses Foires','es'=>'Azafatas Ferias']); ?></a></li>
          <li><a href="<?php echo home_url('/casting-modelle-over-50/'); ?>"><?php echo _ht(['it'=>'Modelle Over 50','en'=>'Mature Models','fr'=>'Mannequins 50+','es'=>'Modelos 50+']); ?></a></li>
          <li><a href="<?php echo home_url('/agenzia-comparse-milano/'); ?>"><?php echo _ht(['it'=>'Comparse Milano','en'=>'Extras Milan','fr'=>'Figurants Milan','es'=>'Extras Milán']); ?></a></li>
          <li><a href="<?php echo home_url('/agenzia-modelle-marche/'); ?>"><?php echo _ht(['it'=>'Modelle Marche','en'=>'Marche Models','fr'=>'Mannequins Marches','es'=>'Modelos Marche']); ?></a></li>
          <li><a href="<?php echo home_url('/hostess-eicma/'); ?>">Hostess EICMA</a></li>
          <li><a href="<?php echo _ht(['it'=>home_url('/casting-italia/'),'en'=>home_url('/en/services-by-city/'),'fr'=>home_url('/fr/services-par-ville/'),'es'=>home_url('/es/servicios-por-ciudad/')]); ?>" class="toa-fll-more"><?php echo _ht(['it'=>'Tutti i servizi →','en'=>'All services →','fr'=>'Tous les services →','es'=>'Todos los servicios →']); ?></a></li>
        </ul>
      </div>

      <!-- BEGIN FIX 2026-06-19 marco — colonna hostess-città -->
      <div class="toa-fll-col">
        <h4><?php echo _ht(['it'=>'Hostess per città','en'=>'Hostess by city','fr'=>'Hôtesses par ville','es'=>'Azafatas por ciudad']); ?></h4>
        <ul>
          <li><a href="<?php echo home_url('/agenzia-hostess-torino/'); ?>"><?php echo _ht(['it'=>'Hostess Torino','en'=>'Hostess in Turin','fr'=>'Hôtesses Turin','es'=>'Azafatas Turín']); ?></a></li>
          <li><a href="<?php echo home_url('/agenzia-hostess-milano/'); ?>"><?php echo _ht(['it'=>'Hostess Milano','en'=>'Hostess in Milan','fr'=>'Hôtesses Milan','es'=>'Azafatas Milán']); ?></a></li>
          <li><a href="<?php echo home_url('/agenzia-hostess-roma/'); ?>"><?php echo _ht(['it'=>'Hostess Roma','en'=>'Hostess in Rome','fr'=>'Hôtesses Rome','es'=>'Azafatas Roma']); ?></a></li>
        </ul>
      </div>
      <!-- END FIX 2026-06-19 marco — colonna hostess-città -->

    </div>
  </div>
  <!-- END FIX 2026-05-31 marco — landing-links footer -->
</footer>
<?php endif; // ticket #789 ?>

<!-- Sticky CTA Mobile -->
<?php if (is_page() && !(function_exists('toa_is_talent_page') && toa_is_talent_page())): // ticket 1096: sulle pagine talent niente barra Preventivo ?>
<div class="sticky-cta-mobile">
  <?php
  $toa_cta_labels = array('en' => 'Get a Quote', 'fr' => 'Devis', 'es' => 'Presupuesto');
  $toa_cta_label = isset($toa_cta_labels[$toa_lang]) ? $toa_cta_labels[$toa_lang] : 'Preventivo';
  ?>
  <a href="<?php echo home_url('/form-b2b/'); ?>" class="btn-cta-mobile"><?php echo esc_html($toa_cta_label); ?></a>
</div>
<?php endif; ?>

<?php wp_footer(); ?>
<?php toa_component('whatsapp-button'); ?>
<?php toa_component('report-problem-modal'); ?>
</body>
</html>