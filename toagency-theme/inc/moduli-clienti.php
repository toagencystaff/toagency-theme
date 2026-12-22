<?php
/**
 * Moduli clienti: «Come ci hai trovato?» (ticket #1111) e risposta del CRM «cerca lavoro» (tickets #988 / #1019).
 * Chat TEMA Coda ticket sito, 22/12/2026.
 */
if (!defined('ABSPATH')) exit;

// Domanda FACOLTATIVA, mai bloccante. Nasce nascosta: si mostra solo se la provenienza non si ricava già dai dati.
function toa_fonte_html($variant = 'inline') {
    $l = toa_ads_consent_lang();
    $t = array(
        'it' => array('Come ci hai trovato? (facoltativo)', 'google' => 'Google', 'chatgpt_ai' => 'ChatGPT o altra AI', 'social' => 'Social', 'passaparola' => 'Passaparola', 'cliente_gia_noto' => 'Già vostro cliente', 'fiera_evento' => 'Fiera o evento', 'altro' => 'Altro', 'non_dirlo' => 'Preferisco non dirlo'),
        'en' => array('How did you find us? (optional)', 'google' => 'Google', 'chatgpt_ai' => 'ChatGPT or another AI', 'social' => 'Social media', 'passaparola' => 'Word of mouth', 'cliente_gia_noto' => 'Already a client', 'fiera_evento' => 'Trade show or event', 'altro' => 'Other', 'non_dirlo' => 'I\'d rather not say'),
        'fr' => array('Comment nous avez-vous connus ? (facultatif)', 'google' => 'Google', 'chatgpt_ai' => 'ChatGPT ou une autre IA', 'social' => 'Réseaux sociaux', 'passaparola' => 'Bouche-à-oreille', 'cliente_gia_noto' => 'Déjà client', 'fiera_evento' => 'Salon ou événement', 'altro' => 'Autre', 'non_dirlo' => 'Je préfère ne pas le dire'),
        'es' => array('¿Cómo nos has conocido? (opcional)', 'google' => 'Google', 'chatgpt_ai' => 'ChatGPT u otra IA', 'social' => 'Redes sociales', 'passaparola' => 'Recomendación', 'cliente_gia_noto' => 'Ya soy cliente', 'fiera_evento' => 'Feria o evento', 'altro' => 'Otro', 'non_dirlo' => 'Prefiero no decirlo'),
    );
    $c = $t[$l];
    $label = $c[0];
    unset($c[0]);
    $cls = $variant === 'b2bpage' ? 'form-input' : 'iq-input';
    $h = '<div class="toa-fonte" hidden><select class="toa-fonte-sel ' . $cls . '" aria-label="' . esc_attr($label) . '"><option value="">' . esc_html($label) . '</option>';
    foreach ($c as $v => $txt) $h .= '<option value="' . esc_attr($v) . '">' . esc_html($txt) . '</option>';
    return $h . '</select></div>';
}

// Funzioni JS comuni a tutti i moduli clienti.
add_action('wp_head', function () {
    $l = toa_ads_consent_lang();
    $t = array(
        'it' => array('h' => 'Vuoi lavorare con noi come talent?', 'p' => 'Registrati qui, è gratis. Questo modulo è per le aziende.', 'cta' => 'Registrati come talent', 'alt' => 'Cerchi personale? Scrivi a', 'url' => '/registrati-talent/'),
        'en' => array('h' => 'Looking to work with us as talent?', 'p' => 'Sign up here, it\'s free. This form is for companies.', 'cta' => 'Sign up as a talent', 'alt' => 'Looking to hire? Email', 'url' => '/en/register-talent/'),
        'fr' => array('h' => 'Envie de travailler avec nous ?', 'p' => 'Inscrivez-vous ici, c\'est gratuit. Ce formulaire est réservé aux entreprises.', 'cta' => 'M\'inscrire comme talent', 'alt' => 'Vous cherchez du personnel ? Écrivez à', 'url' => '/fr/inscription-talent/'),
        'es' => array('h' => '¿Quieres trabajar con nosotros?', 'p' => 'Apúntate aquí, es gratis. Este formulario es para empresas.', 'cta' => 'Registrarme como talent', 'alt' => '¿Buscas personal? Escribe a', 'url' => '/es/registrate-como-talent/'),
    );
    ?>
<style>.toa-fonte{margin:0 0 12px}.toa-fonte[hidden]{display:none}.toa-fonte select{width:100%}.toa-lavoro{margin:18px 0;padding:22px 16px;border:1px solid rgba(128,128,128,.55);text-align:center}.toa-lavoro p{margin:0 0 10px}.toa-lavoro a.btn-hero{display:inline-block;text-decoration:none;padding:14px 22px}.toa-lavoro small{display:block;margin-top:14px;opacity:.7}.toa-lavoro small a{color:inherit;text-decoration:underline}</style>
<script>
(function(){
  var T = <?php echo wp_json_encode($t[$l], JSON_UNESCAPED_UNICODE); ?>;
  function el(tag, cls, text){ var e = document.createElement(tag); if (cls) e.className = cls; if (text) e.textContent = text; return e; }
  window.toaModulo = {
    // #1111: la risposta facoltativa entra nel JSON solo se scelta
    fonte: function(form, payload){
      var s = form && form.querySelector('.toa-fonte-sel');
      if (s && s.value) payload.fonte_dichiarata = s.value;
    },
    // #988: il CRM risponde cerca_lavoro=true -> niente /tnx/ (niente conversione), invito alla registrazione talent
    lavoro: function(form, data){
      if (!form || !data || data.cerca_lavoro !== true) return false;
      window.toaIntent = 'lavoro';
      try { localStorage.removeItem('toa_form_b2b'); sessionStorage.removeItem('toa_lead'); } catch(e) {}
      var box = el('div', 'toa-lavoro');
      box.setAttribute('role', 'status');
      var h = el('p'); h.appendChild(el('strong', '', T.h)); box.appendChild(h);
      box.appendChild(el('p', '', T.p));
      var a = el('a', 'btn-hero btn-hero-primary', T.cta); a.href = T.url; box.appendChild(a);
      var s = el('small', '', T.alt + ' ');
      var m = el('a', '', 'business@toagency.it'); m.href = 'mailto:business@toagency.it'; s.appendChild(m); box.appendChild(s);
      form.parentNode.insertBefore(box, form);
      form.style.display = 'none';
      box.scrollIntoView({block: 'center'});
      return true;
    }
  };
  // #1111: la domanda compare solo se non ci sono già gclid / utm / fbclid (ora o alla prima visita)
  window.addEventListener('load', function(){
    try {
      var a = (typeof window.toaAttr === 'function') ? window.toaAttr() : {};
      var q = new URLSearchParams(location.search);
      var nota = ['gclid','gbraid','wbraid','fbclid','utm_source'].some(function(k){ return a[k] || q.get(k); });
      if (nota) return;
      Array.prototype.forEach.call(document.querySelectorAll('.toa-fonte'), function(w){ w.hidden = false; });
    } catch(e) {}
  });
})();
</script>
    <?php
}, 20);
