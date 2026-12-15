<?php
/**
 * TOAgency Theme Functions
 * Tema custom PHP standalone - NO Elementor
 */

// ═══════════════════════════════════════════
// THEME SETUP
// ═══════════════════════════════════════════
function toagency_setup() {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('html5', array('search-form', 'comment-form', 'gallery', 'caption'));

    register_nav_menus(array(
        'primary' => 'Menu Principale',
        'footer'  => 'Menu Footer',
    ));
}

// === Ensure CRM directories exist ===
if (!is_dir(ABSPATH . 'crm_toagency/pending')) {
    @mkdir(ABSPATH . 'crm_toagency/pending', 0755, true);
}

add_action('after_setup_theme', 'toagency_setup');

// ═══════════════════════════════════════════
// ENQUEUE ASSETS
// ═══════════════════════════════════════════
function toagency_assets() {
    $css_path = get_theme_file_path('assets/css/main.css');
    $ver = file_exists($css_path) ? filemtime($css_path) : '1.0.0';
    wp_enqueue_style('toagency-fonts', 'https://fonts.googleapis.com/css2?family=Anton&family=EB+Garamond:ital,wght@0,400;0,600;1,500&family=Instrument+Sans:wght@400;500;600;700&family=Montserrat:ital,wght@0,300;0,500;0,600;0,700;0,800;0,900;1,700;1,800;1,900&family=Oswald:wght@400;600;700&family=Playfair+Display:ital,wght@0,600;0,700;0,900;1,400;1,600&display=swap', array(), null);
    wp_enqueue_style('toagency-main', get_theme_file_uri('assets/css/main.css'), array(), $ver);

    $js_path = get_theme_file_path('assets/js/main.js');
    $js_ver = file_exists($js_path) ? filemtime($js_path) : '1.0.0';
    wp_enqueue_script('toagency-main', get_theme_file_uri('assets/js/main.js'), array(), $js_ver, true);

    // Pass data to JS
    wp_localize_script('toagency-main', 'toaData', array(
        'ajaxUrl' => admin_url('admin-ajax.php'),
        'homeUrl' => home_url('/'),
    ));
}
add_action('wp_enqueue_scripts', 'toagency_assets');

// ═══════════════════════════════════════════
// PAGE TEMPLATES
// ═══════════════════════════════════════════
function toagency_page_templates($templates) {
    $templates['templates/page-home.php']          = 'Homepage';
    $templates['templates/page-form-b2b.php']      = 'Form B2B';
    $templates['templates/page-hostess-live.php']   = 'Hostess Live Form';
    $templates['templates/page-models3.php']         = 'Models';
    $templates['templates/page-hostess-eventi20.php']        = 'Hostess & Steward';
    $templates['templates/page-actors3.php']         = 'Actors';
    $templates['templates/page-visuals.php']        = 'Visuals / Production';
    $templates['templates/page-services.php']       = 'Services B2B';
    $templates['templates/page-about.php']          = 'About';
    $templates['templates/page-contact.php']        = 'Contact';
    $templates['templates/page-collabora.php']      = 'Collabora (B2C)';
    $templates['templates/page-casting.php']        = 'Casting';
    $templates['templates/page-events.php']         = 'TOA Events'; // 2026-10-14 #637 divisione TOA Events
    $templates['templates/page-events-service.php'] = 'TOA Events - Servizio'; // 2026-10-15 #637 sottopagine servizi
    return $templates;
}
add_filter('theme_page_templates', 'toagency_page_templates');

// ═══════════════════════════════════════════
// GOOGLE ADS TRACKING (HEAD)
// ═══════════════════════════════════════════
function toagency_head_tracking() {
    ?>
    <!-- FIX 2026-11-24 (TEMA Ticket #1083) — gtag.js AW-624589019 caricato due volte (tema + GTM): tolto quello del tema (~185 KB).
         Verificato in GTM GTM-K75MWH8L: «Tag Google - Google Ads» (Initialization - All Pages) + «Linker conversioni Google ADS» (All Pages).
         Resta solo la funzione gtag() che mette gli eventi in dataLayer (la usano whatsapp-button e quick-contacts). -->
    <script>
    window.dataLayer = window.dataLayer || [];
    function gtag(){dataLayer.push(arguments);}
    </script>
    <!-- Facebook Pixel -->
    <script>
    !function(f,b,e,v,n,t,s){if(f.fbq)return;n=f.fbq=function(){n.callMethod?
    n.callMethod.apply(n,arguments):n.queue.push(arguments)};if(!f._fbq)f._fbq=n;
    n.push=n;n.loaded=!0;n.version='2.0';n.queue=[];t=b.createElement(e);t.async=!0;
    t.src=v;s=b.getElementsByTagName(e)[0];s.parentNode.insertBefore(t,s)}(window,
    document,'script','https://connect.facebook.net/en_US/fbevents.js');
    fbq('init','307174830463659');
    fbq('track','PageView');
    </script>
    <noscript><img height="1" width="1" style="display:none" src="https://www.facebook.com/tr?id=307174830463659&ev=PageView&noscript=1"/></noscript>
    <?php
}
add_action('wp_head', 'toagency_head_tracking', 1);

// ═══════════════════════════════════════════
// HELPER FUNCTIONS
// ═══════════════════════════════════════════

/**
 * Get component file
 */
function toa_component($name, $args = array()) {
    if (!empty($args)) {
        extract($args);
    }
    include get_theme_file_path('components/' . $name . '.php');
}

/**
 * Get current language (WPML compatible)
 */
function toa_current_lang() {
    // 2026-07-11 marco — override esplicito via ?lang= (whitelist) PRIMA di WPML.
    // Serve per i link nelle email (es. /crew-self-edit/?uuid=&t=&lang=fr) su pagine-template
    // custom che WPML non traduce (altrimenti rimbalzano al default IT).
    if (isset($_GET['lang'])) {
        $forced = strtolower(substr((string) $_GET['lang'], 0, 2));
        if (in_array($forced, array('it','en','fr','es'), true)) {
            return $forced;
        }
    }
    if (defined('ICL_LANGUAGE_CODE')) {
        return ICL_LANGUAGE_CODE;
    }
    return 'it';
}

/**
 * i18n helper globale — ritorna la stringa per la lingua corrente, esc_html'd.
 * FIX 2026-05-31 marco — promosso a globale (era locale a page-home.php) per uso in componenti globali (footer).
 * Guardato: page-home.php / page-landing-geo.php definiscono _ht solo se non già presente.
 */
if (!function_exists('_ht')) {
    function _ht($strings) {
        global $__l;
        $l = (!empty($__l) && in_array($__l, array('it','en','fr','es'), true))
            ? $__l
            : (function_exists('toa_current_lang') ? toa_current_lang() : 'it');
        if (!in_array($l, array('it','en','fr','es'), true)) $l = 'it';
        return esc_html(isset($strings[$l]) ? $strings[$l] : (isset($strings['it']) ? $strings['it'] : ''));
    }
}

/**
 * Check if current page uses a specific template
 */
function toa_is_template($template_name) {
    return is_page_template('templates/' . $template_name);
}


// === FIX: Hostess Live Form submit handler ===
add_action('wp_footer', function() {
    if (!is_page('hostess-live-form')) return;
    echo '<script>
(function(){
  var form = document.getElementById("hlfForm");
  if(!form) return;
  var CRM = "/crm_toagency/actions/lead-from-website.php";
  var TNX = window.location.origin + "/tnx/";
  var TIMEOUT = 8000;
  function goThankYou(){ window.location.href = TNX; }
  function getHlfData(){
    var d = {};
    d.city = (document.getElementById("hlf-city")||{}).value || "";
    var pEl = document.getElementById("hlf-people");
    d.people = pEl ? (parseInt(pEl.textContent||pEl.value)||1) : 1;
    var dEl = document.getElementById("hlf-days");
    d.days = dEl ? (parseInt(dEl.textContent||dEl.value)||1) : 1;
    d.hours = (document.getElementById("hlf-hours")||{}).value || "6h";
    d.date_start = (document.getElementById("hlf-date-start")||{}).value || "";
    d.date_end = (document.getElementById("hlf-date-end")||{}).value || "";
    d.description = (document.getElementById("hlf-description")||{}).value || "";
    d.name = (document.getElementById("hlf-name")||{}).value || "";
    d.company = (document.getElementById("hlf-company")||{}).value || "";
    d.email = (document.getElementById("hlf-email")||{}).value || "";
    d.phone = (document.getElementById("hlf-phone")||{}).value || "";
    d.form_type = "hostess-live";
    d.page_url = window.location.href;
    d.timestamp = new Date().toISOString();
    return d;
  }
  form.addEventListener("submit", function(e){
    e.preventDefault();
    e.stopImmediatePropagation();
    var consent = document.getElementById("hlf-consent");
    if(consent && !consent.checked){
      alert("Per favore accetta la privacy policy per continuare.");
      return;
    }
    var btn = form.querySelector("button[type=submit]");
    if(btn) btn.disabled = true;
    var payload = getHlfData();
    try{ sessionStorage.setItem("toa_lead", JSON.stringify(payload)); }catch(ex){}
    var safetyTimer = setTimeout(function(){ goThankYou(); }, TIMEOUT);
    var ctrl = typeof AbortController!=="undefined" ? new AbortController() : null;
    var fetchTimer = setTimeout(function(){ if(ctrl) ctrl.abort(); }, TIMEOUT-1000);
    fetch(CRM, {
      method: "POST",
      headers: {"Content-Type":"application/json"},
      body: JSON.stringify(payload),
      signal: ctrl ? ctrl.signal : undefined
    })
    .then(function(r){ return r.json(); })
    .then(function(data){
      clearTimeout(fetchTimer);
      clearTimeout(safetyTimer);
      goThankYou();
    })
    .catch(function(err){
      clearTimeout(fetchTimer);
      clearTimeout(safetyTimer);
      goThankYou();
    });
  }, true);
})();
</script>';
}, 999);


// === FIX: Form B2B submit handler ===
add_action('wp_footer', function() {
    $uri = $_SERVER['REQUEST_URI'] ?? '/';
    if (strpos($uri, '/form-b2b') === false) return;
    $tnx_lang = (function_exists('toa_current_lang') && toa_current_lang() !== 'it') ? '/' . toa_current_lang() : '';
    echo '<script>
(function(){
  var form = document.getElementById("leadForm");
  if(!form) return;
  var CRM = "/crm_toagency/actions/lead-from-website.php";
  var TNX = window.location.origin + "' . $tnx_lang . '/tnx/";
  var TIMEOUT = 8000;
  function goThankYou(){ window.location.href = TNX; }
  function getB2BData(){
    var d = {};
    var fields = ["company","contact","email","phone","event_type","period","location","budget","message"];
    for(var i=0;i<fields.length;i++){
      var el = document.getElementById(fields[i]);
      d[fields[i]] = el ? el.value : "";
    }
    var checks = form.querySelectorAll("input[type=checkbox][name]:checked");
    var roles = [];
    for(var j=0;j<checks.length;j++){
      if(checks[j].id !== "consent") roles.push(checks[j].value || checks[j].name);
    }
    d.roles = roles;
    var ca = document.getElementById("consent_ads");
    d.consenso_ads = (ca && ca.checked) ? "1" : "0";
    d.lang = "' . toa_ads_consent_lang() . '";
    d.form_type = "b2b";
    d.page_url = window.location.href;
    d.timestamp = new Date().toISOString();
    return d;
  }
  form.addEventListener("submit", function(e){
    e.preventDefault();
    e.stopImmediatePropagation();
    var consent = document.getElementById("consent");
    if(consent && !consent.checked){
      alert("Per favore accetta la privacy policy per continuare.");
      return;
    }
    var btn = form.querySelector("button[type=submit]");
    if(btn) btn.disabled = true;
    var payload = getB2BData();
    try{ sessionStorage.setItem("toa_lead", JSON.stringify(payload)); }catch(ex){}
    var safetyTimer = setTimeout(function(){ goThankYou(); }, TIMEOUT);
    var ctrl = typeof AbortController!=="undefined" ? new AbortController() : null;
    var fetchTimer = setTimeout(function(){ if(ctrl) ctrl.abort(); }, TIMEOUT-1000);
    fetch(CRM, {
      method: "POST",
      headers: {"Content-Type":"application/json"},
      body: JSON.stringify(payload),
      signal: ctrl ? ctrl.signal : undefined
    })
    .then(function(r){ return r.json(); })
    .then(function(data){
      clearTimeout(fetchTimer);
      clearTimeout(safetyTimer);
      goThankYou();
    })
    .catch(function(err){
      clearTimeout(fetchTimer);
      clearTimeout(safetyTimer);
      goThankYou();
    });
  }, true);
})();
</script>';
}, 999);


// === TALENT PREVIEW su /tnx/ post-form B2B — 2026-05-30 marco ===
add_action('wp_footer', function() {
    $uri = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
    if (strpos($uri, '/tnx') === false) return;
    ?>
    <style>
    #toa-talent-preview{background:#0a0a0a;padding:48px 20px;margin-top:0}
    .toa-preview-hd{text-align:center;margin-bottom:32px}
    .toa-preview-hd h3{font-size:clamp(18px,3vw,26px);font-weight:700;color:#fff;margin:0 0 8px}
    .toa-preview-hd p{color:rgba(255,255,255,.5);font-size:14px;margin:0}
    .toa-preview-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(140px,1fr));gap:12px;max-width:960px;margin:0 auto 28px}
    .toa-card{position:relative;border-radius:10px;overflow:hidden;aspect-ratio:3/4;background:#1a1a1a}
    .toa-card img{width:100%;height:100%;object-fit:cover;display:block;transition:transform .4s ease}
    .toa-card:hover img{transform:scale(1.04)}
    .toa-card-info{position:absolute;bottom:0;left:0;right:0;padding:10px 8px 8px;background:linear-gradient(transparent,rgba(0,0,0,.85));color:#fff;font-size:12px;line-height:1.3}
    .toa-card-info strong{display:block;font-weight:600}
    .toa-card-info span{color:rgba(255,255,255,.55)}
    .toa-preview-cta{text-align:center;margin-top:8px}
    .toa-preview-cta a{display:inline-block;padding:12px 28px;background:#c8ff00;color:#000;border-radius:6px;font-weight:700;font-size:14px;letter-spacing:.05em;text-decoration:none;transition:opacity .2s}
    .toa-preview-cta a:hover{opacity:.85}
    .toa-preview-loading{text-align:center;padding:32px;color:rgba(255,255,255,.3);font-size:13px;grid-column:1/-1}
    @media(max-width:480px){.toa-preview-grid{grid-template-columns:repeat(2,1fr);gap:8px}}
    </style>
    <script>
    (function(){
      var KEY = 'toa_lead';
      var ENDPOINT = '/crm_toagency/actions/api-talent-preview-b2b.php';
      var DB_URL   = '/talent-database/';
      function escH(s){return String(s).replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;');}
      function hideSec(){var s=document.getElementById('toa-talent-preview');if(s)s.remove();}
      function renderGrid(data){
        var grid=document.getElementById('toa-preview-grid');
        if(!grid)return;
        if(!data||!data.ok||!data.results||data.results.length===0){hideSec();return;}
        var html='';
        data.results.forEach(function(t){
          var age=t.eta?t.eta+' anni':'';
          var loc=t.citta?escH(t.citta):'';
          var sub=[age,loc].filter(Boolean).join(' · ');
          html+='<div class="toa-card"><img src="'+escH(t.foto_url)+'" alt="'+escH(t.nome||'talent')+'" loading="lazy" decoding="async" onerror="this.closest(\'.toa-card\').style.display=\'none\'"><div class="toa-card-info"><strong>'+escH(t.nome||'')+'</strong>'+(sub?'<span>'+sub+'</span>':'')+'</div></div>';
        });
        grid.innerHTML=html;
        try{sessionStorage.removeItem(KEY);}catch(e){}
      }
      function init(){
        var raw;try{raw=sessionStorage.getItem(KEY);}catch(e){return;}
        if(!raw)return;
        var lead;try{lead=JSON.parse(raw);}catch(e){return;}
        if(!lead||lead.form_type!=='b2b')return;
        var footer=document.querySelector('.tnx-footer');
        var wrap=document.querySelector('.tnx-wrap');
        if(!footer&&!wrap)return;
        var sec=document.createElement('section');
        sec.id='toa-talent-preview';
        var lang=(document.documentElement.lang||'it').substring(0,2);
        var _i18n={it:{h:'Alcuni profili che potrebbero fare al caso tuo',p:'In attesa della nostra risposta — aggiornati ogni giorno',loading:'Caricamento profili…',cta:'Vedi tutti i profili →'},en:{h:'Some profiles that might be right for you',p:'While we review your request — updated daily',loading:'Loading profiles…',cta:'View all profiles →'},fr:{h:'Des profils qui pourraient vous correspondre',p:'En attendant notre réponse — mis à jour chaque jour',loading:'Chargement des profils…',cta:'Voir tous les profils →'},es:{h:'Algunos perfiles que podrían interesarte',p:'Mientras revisamos tu solicitud — actualizados cada día',loading:'Cargando perfiles…',cta:'Ver todos los perfiles →'}};
        var _t=_i18n[lang]||_i18n.it;
        sec.innerHTML='<div class="toa-preview-hd"><h3>'+_t.h+'</h3><p>'+_t.p+'</p></div><div id="toa-preview-grid" class="toa-preview-grid"><div class="toa-preview-loading">'+_t.loading+'</div></div><div class="toa-preview-cta"><a href="'+DB_URL+'">'+_t.cta+'</a></div>';
        if(footer){footer.parentNode.insertBefore(sec,footer);}else{wrap.appendChild(sec);}
        setTimeout(function(){
          fetch(ENDPOINT,{method:'POST',headers:{'Content-Type':'application/json'},body:JSON.stringify({location:lead.location||'',event_type:lead.event_type||'',roles:Array.isArray(lead.roles)?lead.roles:[],budget:lead.budget||''})})
          .then(function(r){return r.json();})
          .then(function(d){renderGrid(d);})
          .catch(function(){hideSec();});
        },800);
      }
      if(document.readyState==='loading'){document.addEventListener('DOMContentLoaded',init);}else{init();}
    })();
    </script>
    <?php
}, 999);
// === END TALENT PREVIEW su /tnx/ — 2026-05-30 ===

// === LOGO SIZE OVERRIDE (bypass SG cache) ===
add_action('wp_head', function() {
    echo '<style>
    .nav-logo img { height: 48px !important; width: auto !important; }
    </style>';
}, 999);

// === LOGO SRC OVERRIDE (bypass SG cache) ===
add_action('wp_footer', function() {
    ?>
    <script>
    (function(){
        var w = document.querySelector('.logo-white');
        var b = document.querySelector('.logo-black');
        if(w) w.src = '/wp-content/uploads/2026/04/cropped-LOGO-TOA-WHITE.png';
        if(b) b.src = '/wp-content/uploads/2026/04/TOA-LOGO-BLACK.png';
    })();
    </script>
    <?php
}, 9999);

// === FIX: hlfSelect function + sticky price padding + WPML ===
add_action('wp_footer', function() {
    ?>
    <style>
    /* Fix: sticky price bar above CTA buttons */
    .hlf-sticky-price {
        bottom: 80px !important;
        z-index: 9998 !important;
    }
    /* Fix: page bottom padding so CTA doesn't cover content */
    body { padding-bottom: 80px !important; }
    .footer { margin-bottom: 0 !important; padding-bottom: 80px !important; }
    /* WPML language switcher styling */
    .wpml-ls { z-index: 9999 !important; }
    </style>
    <script>
    // Fix: define missing hlfSelect function
    function hlfSelect(el, group, value) {
        // Find parent step container
        var step = el.closest('.hlf-step');
        if (!step) return;
        // Remove active from all cards/btns in this step
        var siblings = step.querySelectorAll('.hlf-card, .hlf-btn');
        siblings.forEach(function(s) { s.classList.remove('active'); });
        // Add active to clicked element
        el.classList.add('active');
        // Store selection for form data
        if (!window.hlfSelections) window.hlfSelections = {};
        window.hlfSelections[group] = value;
        // Trigger price recalculation if function exists
        if (typeof hlfCalcPrice === 'function') hlfCalcPrice();
        if (typeof hlfUpdatePrice === 'function') hlfUpdatePrice();
    }
    </script>
    <?php
}, 998);

// === NAV COLLABORA LINK (bypass SG cache) ===
add_action('wp_footer', function() {
    ?>
    <script>
    (function(){
        // Clean up any b-t-l spurious links
        document.querySelectorAll('a[href*="b-t-l"]').forEach(function(a){a.remove();});
        // Desktop nav
        var nl = document.querySelector('.nav-links');
        if(nl && !nl.querySelector('a[href*="collabora"]')){
            var contatti = null;
            nl.querySelectorAll('a').forEach(function(a){if(a.textContent.trim()==='Contatti')contatti=a;});
            if(contatti){
                var a=document.createElement('a');a.href='/collabora/';a.textContent='Collabora';
                contatti.parentNode.insertBefore(a,contatti);
            }
        }
        // Mobile menu
        var mm = document.querySelector('.mobile-menu-inner');
        if(mm && !mm.querySelector('a[href*="collabora"]')){
            var mc = null;
            mm.querySelectorAll('a').forEach(function(a){if(a.textContent.trim()==='Contatti')mc=a;});
            if(mc){
                var a2=document.createElement('a');a2.href='/collabora/';a2.textContent='Collabora';
                mc.parentNode.insertBefore(a2,mc);
            }
        }
    })();
    </script>
    <?php
}, 9997);

// --- LANGUAGE SWITCHER CSS ---
add_action('wp_footer', function() { ?>
<style>
/* Nav Language Switcher (header) */
.nav .nav-lang {
    display: flex !important;
    align-items: center !important;
    gap: 2px !important;
    margin-left: 14px !important;
    border-left: 1px solid rgba(255,255,255,0.15) !important;
    padding-left: 14px !important;
}
.nav .nav-lang .nav-lang-item {
    font-size: 11px !important;
    font-weight: 700 !important;
    letter-spacing: 0.06em !important;
    color: rgba(255,255,255,0.35) !important;
    text-decoration: none !important;
    padding: 4px 7px !important;
    border-radius: 4px !important;
    transition: color .2s, background .2s !important;
}
.nav .nav-lang a.nav-lang-item:hover {
    color: #c8ff00 !important;
    background: rgba(200,255,0,0.1) !important;
}
.nav .nav-lang .nav-lang-item.active {
    color: #c8ff00 !important;
    background: rgba(200,255,0,0.13) !important;
}
/* Footer Language Switcher */
.footer-lang {
    display: flex;
    justify-content: center;
    gap: 12px;
    margin-top: 18px;
    padding-top: 14px;
    border-top: 1px solid rgba(255,255,255,0.1);
}
.footer-lang-item {
    font-size: 13px;
    font-weight: 600;
    letter-spacing: 0.05em;
    color: rgba(255,255,255,0.45);
    text-decoration: none;
    padding: 4px 10px;
    border-radius: 6px;
    transition: color .2s, background .2s;
}
a.footer-lang-item:hover {
    color: #c8ff00;
    background: rgba(200,255,0,0.08);
}
.footer-lang-item.active {
    color: #c8ff00;
    background: rgba(200,255,0,0.12);
}
/* Social Box - Casting page */
.social-box {
    background: rgba(255,255,255,0.03) !important;
    border: 1px solid rgba(255,255,255,0.08) !important;
    border-radius: 16px !important;
    padding: 32px 24px !important;
    margin: 28px 8px !important;
}
.social-box-title {
    font-size: 13px !important;
    font-weight: 700 !important;
    letter-spacing: 0.18em !important;
    text-transform: uppercase !important;
    color: #c8ff00 !important;
    margin-bottom: 8px !important;
}
.social-box-sub {
    font-size: 14px !important;
    color: rgba(255,255,255,0.45) !important;
    margin-bottom: 24px !important;
    max-width: 480px !important;
    margin-left: auto !important;
    margin-right: auto !important;
    line-height: 1.55 !important;
    text-transform: none !important;
    letter-spacing: 0 !important;
}
.social-buttons {
    display: flex !important;
    gap: 12px !important;
    justify-content: center !important;
}
.social-btn {
    display: inline-flex !important;
    flex-direction: column !important;
    align-items: center !important;
    gap: 6px !important;
    background: transparent !important;
    border: 1px solid rgba(255,255,255,0.12) !important;
    border-radius: 12px !important;
    padding: 16px 20px !important;
    min-width: 130px !important;
    max-width: 160px !important;
    color: #fff !important;
    text-decoration: none !important;
    transition: all 0.25s ease !important;
}
.social-btn:hover {
    background: rgba(200,255,0,0.06) !important;
    border-color: rgba(200,255,0,0.4) !important;
    box-shadow: 0 0 20px rgba(200,255,0,0.08) !important;
    transform: translateY(-2px) !important;
}
.social-btn-name {
    font-size: 13px !important;
    font-weight: 700 !important;
    letter-spacing: 0.1em !important;
    color: #fff !important;
    text-transform: uppercase !important;
}
.social-btn-desc {
    font-size: 11px !important;
    font-weight: 400 !important;
    color: rgba(255,255,255,0.4) !important;
    letter-spacing: 0.02em !important;
    text-transform: none !important;
    opacity: 1 !important;
    line-height: 1.3 !important;
}
/* Hide WPML default flag switcher */
.wpml-ls-statics-footer,
.wpml-ls-statics-post_translations,
#lang_sel_footer,
.wpml-ls-legacy-list-horizontal {
    display: none !important;
}
/* Hide nav-lang on mobile */
@media (max-width: 1080px) {
    .nav-lang { display: none !important; }
}
</style>
<?php
}, 9998);


// ════════════════════════════════════════════════════════════════════
// GDPR ADMIN PANEL — Registro Consensi + Data Retention + art. 17
// TOAgency — installato aprile 2026
// ════════════════════════════════════════════════════════════════════

// 1. Menu admin WP
add_action('admin_menu', function () {
    add_menu_page(
        'GDPR Consensi',
        'GDPR Consensi',
        'manage_options',
        'toa-gdpr-consensi',
        'toa_gdpr_admin_page',
        'dashicons-shield',
        30
    );
});

// 2. Pagina admin principale
function toa_gdpr_admin_page() {
    if (!current_user_can('manage_options')) {
        wp_die('Accesso negato');
    }
    global $wpdb;
    $msg = '';

    // Anonimizza per email (Diritto alla Cancellazione - art. 17 GDPR)
    if (isset($_POST['toa_anonymize_email']) && wp_verify_nonce($_POST['_wpnonce'] ?? '', 'toa_gdpr_action')) {
        $email = sanitize_email($_POST['target_email'] ?? '');
        if ($email) {
            $stamp = date('Y-m-d');
            $n = $wpdb->query($wpdb->prepare(
                "UPDATE consent_log SET email='[gdpr_cancellato]@toagency.it', ip_address='0.0.0.0', user_agent=CONCAT('ANONIMIZZATO art.17 GDPR - ',%s) WHERE email=%s",
                $stamp, $email
            ));
            $msg = '<div class=\'notice notice-success\'><p><strong>' . $n . '</strong> record anonimizzati per: <strong>' . esc_html($email) . '</strong></p></div>';
        }
    }

    // Anonimizza singolo record
    if (isset($_POST['toa_anonymize_id']) && wp_verify_nonce($_POST['_wpnonce'] ?? '', 'toa_gdpr_action')) {
        $id = intval($_POST['record_id'] ?? 0);
        if ($id > 0) {
            $stamp = date('Y-m-d');
            $wpdb->query($wpdb->prepare(
                "UPDATE consent_log SET email='[gdpr_cancellato]@toagency.it', ip_address='0.0.0.0', user_agent=CONCAT('ANONIMIZZATO art.17 GDPR - ',%s) WHERE id=%d",
                $stamp, $id
            ));
            $msg = '<div class=\'notice notice-success\'><p>Record #' . $id . ' anonimizzato.</p></div>';
        }
    }

    $search = sanitize_text_field($_GET['s'] ?? '');
    $paged  = max(1, intval($_GET['paged'] ?? 1));
    $limit  = 25;
    $offset = ($paged - 1) * $limit;
    $where_q = $search ? $wpdb->prepare("WHERE (email LIKE %s OR codice_lavoro LIKE %s)", '%'.$wpdb->esc_like($search).'%', '%'.$wpdb->esc_like($search).'%') : '';

    $total = (int) $wpdb->get_var("SELECT COUNT(*) FROM consent_log $where_q");
    $rows  = $wpdb->get_results("SELECT * FROM consent_log $where_q ORDER BY consent_timestamp DESC LIMIT $limit OFFSET $offset");
    $pages = max(1, ceil($total / $limit));

    echo $msg;
    ?>
    <div class="wrap">
    <h1>&#128274; GDPR &mdash; Registro Consensi (art. 7 RGPD)</h1>
    <p style="color:#555">Prova legale dei consensi. <strong>Non eliminare.</strong> Conservazione: 10 anni. Tabella: <code>consent_log</code>.</p>
    <div style="margin:12px 0">
    <a href="<?php echo esc_url(admin_url('admin-ajax.php?action=toa_gdpr_csv&_wpnonce='.wp_create_nonce('toa_gdpr_csv'))); ?>" class="button">&#11015; Esporta CSV</a>
    </div>
    <div style="background:#fff8e1;border:1px solid #f9a825;padding:15px;border-radius:4px;margin-bottom:18px">
    <strong>Diritto alla Cancellazione (art. 17 GDPR)</strong><br>
    <small>Inserisci email per anonimizzare tutti i record di quel talent.</small>
    <form method="post" style="margin-top:8px" onsubmit="return confirm('Anonimizzare TUTTI i record per questa email?')">
    <?php wp_nonce_field('toa_gdpr_action'); ?>
    <input type="email" name="target_email" required placeholder="talent@esempio.it" style="width:280px">
    <input type="submit" name="toa_anonymize_email" value="Anonimizza" class="button button-primary">
    </form>
    </div>
    <form method="get" style="margin-bottom:10px">
    <input type="hidden" name="page" value="toa-gdpr-consensi">
    <input type="search" name="s" value="<?php echo esc_attr($search); ?>" placeholder="Cerca email o codice lavoro" style="width:260px">
    <input type="submit" value="Cerca" class="button">
    <?php if ($search) echo '<a href="?page=toa-gdpr-consensi" class="button">Cancella</a>'; ?>
    </form>
    <p>Totale: <strong><?php echo $total; ?></strong> record.<?php if($search) echo ' Filtro: <em>'.esc_html($search).'</em>'; ?></p>
    <table class="wp-list-table widefat fixed striped">
    <thead><tr>
    <th style="width:45px">ID</th><th>Email</th><th style="width:90px">Codice</th>
    <th style="width:32px" title="Consenso A">A</th><th style="width:32px" title="Consenso B">B</th><th style="width:32px" title="Consenso C">C</th>
    <th style="width:55px">Policy</th><th style="width:95px">IP</th><th style="width:145px">Data</th><th style="width:85px">Azione</th>
    </tr></thead>
    <tbody>
    <?php foreach ($rows as $r):
    $ia = strpos($r->email,'[gdpr_') !== false; ?>
    <tr<?php echo $ia?' style="opacity:.5"':''; ?>>
    <td><?php echo intval($r->id); ?></td>
    <td><?php echo esc_html($r->email); ?></td>
    <td><?php echo esc_html($r->codice_lavoro); ?></td>
    <td><?php echo $r->consenso_a?'&#10003;':'&mdash;'; ?></td>
    <td><?php echo $r->consenso_b?'&#10003;':'&mdash;'; ?></td>
    <td><?php echo $r->consenso_c?'&#10003;':'&mdash;'; ?></td>
    <td><?php echo esc_html($r->policy_version); ?></td>
    <td style="font-size:11px"><?php echo esc_html($r->ip_address); ?></td>
    <td style="font-size:12px"><?php echo esc_html($r->consent_timestamp); ?></td>
    <td><?php if(!$ia): ?>
    <form method="post" style="display:inline" onsubmit="return confirm('Anonimizzare #<?php echo intval($r->id); ?>?')">
    <?php wp_nonce_field('toa_gdpr_action'); ?>
    <input type="hidden" name="record_id" value="<?php echo intval($r->id); ?>">
    <input type="submit" name="toa_anonymize_id" value="Anon." class="button button-small">
    </form>
    <?php else: echo '<em>Anon.</em>'; endif; ?></td>
    </tr>
    <?php endforeach; ?>
    <?php if(empty($rows)) echo '<tr><td colspan="10" style="text-align:center;padding:25px">Nessun record.</td></tr>'; ?>
    </tbody></table>
    <?php if($pages>1): ?>
    <div style="margin-top:12px">
    <?php for($i=1;$i<=$pages;$i++): $u=add_query_arg(['page'=>'toa-gdpr-consensi','paged'=>$i]+($search?['s'=>$search]:[]),admin_url('admin.php')); ?>
    <a href="<?php echo esc_url($u); ?>" class="button <?php echo $i===$paged?'button-primary':''; ?>"><?php echo $i; ?></a>
    <?php endfor; ?></div>
    <?php endif; ?>
    <hr style="margin-top:25px">
    <h3>Info tecniche</h3>
    <table class="widefat" style="max-width:480px">
    <tr><td><strong>Database</strong></td><td><?php echo DB_NAME; ?></td></tr>
    <tr><td><strong>Tabella</strong></td><td>consent_log</td></tr>
    <tr><td><strong>Retention</strong></td><td>10 anni (anonimizzazione automatica settimanale)</td></tr>
    <tr><td><strong>Prossima</strong></td><td><?php $nx=wp_next_scheduled('toa_gdpr_retention'); echo $nx?date('d/m/Y H:i',$nx):'Non schedulata'; ?></td></tr>
    </table>
    </div>
    <?php
}

// 3. Export CSV
add_action('wp_ajax_toa_gdpr_csv', function () {
    if (!current_user_can('manage_options')) wp_die('Unauthorized');
    if (!wp_verify_nonce($_GET['_wpnonce'] ?? '', 'toa_gdpr_csv')) wp_die('Nonce invalid');
    global $wpdb;
    $rows = $wpdb->get_results("SELECT id,form_id,email,codice_lavoro,ip_address,policy_version,consenso_a,consenso_b,consenso_c,dichiarazione_dati,consent_timestamp,client_timestamp,step_completed FROM consent_log ORDER BY consent_timestamp DESC", ARRAY_A);
    $fn = 'gdpr_consensi_' . date('Ymd_His') . '.csv';
    header('Content-Type: text/csv; charset=UTF-8');
    header('Content-Disposition: attachment; filename="'.$fn.'"');
    header('Pragma: no-cache');
    $out = fopen('php://output','w');
    fprintf($out, chr(0xEF).chr(0xBB).chr(0xBF));
    if (!empty($rows)) { fputcsv($out,array_keys($rows[0])); foreach($rows as $r) fputcsv($out,$r); }
    fclose($out); exit;
});

// 4. Data Retention: anonimizza record > 10 anni (WP-Cron settimanale)
add_action('toa_gdpr_retention', function () {
    global $wpdb;
    $cutoff = date('Y-m-d H:i:s', strtotime('-10 years'));
    $stamp  = date('Y-m-d');
    $n = $wpdb->query($wpdb->prepare(
        "UPDATE consent_log SET email='[gdpr_scaduto_10a]@toagency.it', ip_address='0.0.0.0', user_agent=CONCAT('RETENTION_10ANNI - ',%s) WHERE consent_timestamp < %s AND email NOT LIKE '[gdpr_%'",
        $stamp, $cutoff
    ));
    if ($n > 0) error_log("[GDPR] Data retention: $n record anonimizzati (ante $cutoff)");
});
if (!wp_next_scheduled('toa_gdpr_retention')) {
    wp_schedule_event(time(), 'weekly', 'toa_gdpr_retention');
}

// === BEGIN FIX 2026-05-22 marco — REDIRECT IT SLUG ===
// Reindirizza con 301 chi digita slug italiani intuitivi verso pagine esistenti.
// Hook init priority 1 per girare PRIMA del redirect_canonical di WP
// (che cattura slug parziali, es. /modelli → /cerchiamo-modelli-a-rimini/modelli).
add_action('init', function() {
    if (is_admin() || (defined('DOING_AJAX') && DOING_AJAX) || (defined('DOING_CRON') && DOING_CRON)) return;
    $req = rtrim(parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH), '/');
    $req = strtolower($req);
    $map = [
        '/modelli'    => '/models/',
        '/attori'     => '/actors/',
        '/contatti'   => '/contact-us/',
        '/hostess'    => '/hostess-steward/',
        '/preventivo' => '/form-b2b/',
        '/servizi'    => '/b2bservices/',
        '/talenti'    => '/talent-database/',
        // === ADDED 2026-05-24 marco — typo terms + crew-database disabled ===
        '/therms-and-conditions'    => '/terms-and-conditions/',
        '/en/therms-and-conditions' => '/en/terms-and-conditions/',
        '/es/therms-and-conditions' => '/es/terms-and-conditions/',
        // 2026-06-05 marco — crew-database RIABILITATO (chip "Crew" del redesign /talent-database/ punta qui).
        // '/crew-database'            => '/talent-database/',
    ];
    if (isset($map[$req])) {
        wp_safe_redirect(home_url($map[$req]), 301);
        exit;
    }
}, 1);
// === END FIX 2026-05-22 marco — REDIRECT IT SLUG ===

// === BEGIN FIX 2026-05-23 marco — PERF QUICK WINS ===
// 1) Lazy load + async decoding su tutte le img frontend (no admin)
add_filter('wp_get_attachment_image_attributes', function($attr) {
    if (is_admin()) return $attr;
    if (empty($attr['loading'])) $attr['loading'] = 'lazy';
    if (empty($attr['decoding'])) $attr['decoding'] = 'async';
    return $attr;
}, 99);

// Anche per immagini inline (the_content)
add_filter('wp_lazy_loading_enabled', '__return_true');

// 2) Defer JS non critici (NO jquery che serve sync per molti plugin)
add_filter('script_loader_tag', function($tag, $handle) {
    if (is_admin()) return $tag;
    $defer_handles = ['lazysizes', 'toagency-main', 'main', 'wp-embed'];
    foreach ($defer_handles as $h) {
        if (strpos($handle, $h) !== false && strpos($tag, 'defer') === false && strpos($tag, 'async') === false) {
            return str_replace(' src=', ' defer src=', $tag);
        }
    }
    return $tag;
}, 10, 2);

// 3) Preconnect ai domini esterni critici
add_action('wp_head', function() {
    if (is_admin()) return;
    echo '<link rel="preconnect" href="https://fonts.googleapis.com" crossorigin>' . "\n";
    echo '<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>' . "\n";
    echo '<link rel="preconnect" href="https://www.googletagmanager.com">' . "\n";
    echo '<link rel="dns-prefetch" href="https://www.google-analytics.com">' . "\n";
}, 1);
// === END FIX 2026-05-23 marco — PERF QUICK WINS ===

// === BEGIN FIX 2026-05-23 marco — _t_raw helper for page-hero title (i18n) ===
// Ritorna stringa RAW (no esc_html) — chi la usa è responsabile dell'escape.
// Usato per passare titoli i18n a toa_component('page-hero', ['title' => _t_raw([...])])
// che internamente fa esc_html. Evita double-escape vs _ht() di page-home.php.
function _t_raw($strings) {
    $lang = function_exists('toa_current_lang') ? toa_current_lang() : 'it';
    if (!in_array($lang, array('it','en','fr','es'))) $lang = 'it';
    return isset($strings[$lang]) ? $strings[$lang] : (isset($strings['it']) ? $strings['it'] : '');
}
// === END FIX 2026-05-23 marco — _t_raw helper ===

// === FIX 2026-05-30 marco — schema markup #33 ===
require_once get_template_directory() . '/inc/schema.php';
// 2026-08-25 marco — short-link dei filtri talent/crew database (chat TEMA LINK-FILTRI-CORTI)
require_once get_template_directory() . '/inc/toa-shortlink.php';
// 2026-09-08 marco — landing Ads dedicate a fiere ed eventi (TEMA LP-FIERE-QUALITY-SCORE)
require_once get_template_directory() . '/inc/lp-fiere.php';
// 2026-09-16 marco -- llms.txt virtuale per crawler AI (chat TEMA SEO-AI)
require_once get_template_directory() . '/inc/llms-txt.php';
// 2026-11-08 -- IndexNow: avvisa Bing (quindi ChatGPT) delle pagine nuove (chat TEMA GEO AI)
require_once get_template_directory() . '/inc/indexnow.php';
// 2026-11-05 ticket #789 (TEMA Ticket 789) — menu globale fase 1, SOLO in anteprima (?anteprima=menu o admin loggato)
require_once get_template_directory() . '/inc/menu-globale.php';
// 2026-11-26 TEMA SEO AI EVENTI -- 301 doppioni, noindex pagine di prova, niente cache su llms.txt e sitemap
require_once get_template_directory() . '/inc/seo-struttura.php';
// 2026-12-04 ticket #1185 (TEMA Ticket #1185) — Free Test Student Program: riconoscimento, pagina /free-test/ e categoria creati da soli
require_once get_template_directory() . '/inc/free-test.php';
// 2026-12-15 ticket #1247 (TEMA 1247) — contatore clic Meta senza cookie (solo numeri aggregati), lettura in Strumenti > Clic Meta
require_once get_template_directory() . '/inc/meta-click-counter.php';

// === FIX 2026-05-30 marco — google-reviews CSS ===
add_action('wp_enqueue_scripts', function() {
    $toa_gr_css = get_template_directory() . '/assets/css/google-reviews.css';
    wp_enqueue_style(
        'toa-google-reviews',
        get_template_directory_uri() . '/assets/css/google-reviews.css',
        [],
        file_exists($toa_gr_css) ? filemtime($toa_gr_css) : '2026-05-30'
    );
});

// === FIX 2026-05-30 marco — landing-geo CSS ===
add_action('wp_enqueue_scripts', function() {
    if (is_page_template('templates/page-landing-geo.php') || is_page_template('templates/page-landing-hub.php')) {
        $f = get_template_directory() . '/assets/css/landing-geo.css';
        wp_enqueue_style('toa-landing-geo', get_template_directory_uri().'/assets/css/landing-geo.css', [], file_exists($f) ? filemtime($f) : '1');
    }
});

// === FIX 2026-05-31 marco — nascondi CTA "Preventivo" sulle pagine form registrati-* (talent/crew) ===
// Sul form di registrazione il CTA preventivo (nav desktop, mobile menu, sticky mobile) è fuori contesto.
function toa_is_registrati_page() {
    if (!is_page()) return false;
    $slug = get_post_field('post_name', get_queried_object_id());
    return $slug && strpos($slug, 'registrati') === 0; // registrati-talent, registrati-crew, ...
}
// FIX 2026-11-20 marco (ticket 1033) — sui casting arrivano i TALENT, non i clienti: niente «Richiedi preventivo» e niente WhatsApp «vorrei un preventivo»
// (togliavano clic a «Candidati ora»; ticket 840: 14 lavori finti in 24 ore dal bottone). Vale per l'annuncio singolo (categoria casting, stesso test di single.php,
// quindi anche sulle traduzioni WPML) e per la lista /casting/ (template page-casting.php).
function toa_is_casting_ctx() {
    if (is_singular('post')) {
        foreach ((array) get_the_category(get_queried_object_id()) as $c) {
            if (stripos($c->slug, 'casting') !== false || stripos($c->name, 'casting') !== false) return true;
        }
        return false;
    }
    return is_page_template('templates/page-casting.php');
}
// FIX 2026-11-26 marco (ticket 1096) — stessa regola del 1033 su TUTTE le pagine dove arrivano solo talent/crew (collabora, iscrizioni, area personale):
// niente «Richiedi preventivo» ne WhatsApp «vorrei un preventivo» (6 talent su ~17 invii del form clienti dal 16 al 24/11).
// Si riconoscono dal TEMPLATE (uguale in IT/EN/FR/ES, gli slug WPML cambiano); in piu' un controllo sul percorso per le pagine senza template dedicato (become-model...).
function toa_is_talent_page() {
    static $v = null;
    if ($v !== null) return $v;
    if (!is_page()) return $v = false;
    if (is_page_template(array('templates/page-collabora.php', 'templates/page-registrati-talent.php', 'templates/page-registrati-crew.php',
        'templates/page-talent-self-edit.php', 'templates/page-crew-self-edit.php', 'templates/page-completa-profilo.php', 'templates/page-mia-agenda.php'))) return $v = true;
    $path = isset($_SERVER['REQUEST_URI']) ? (string) parse_url(wp_unslash($_SERVER['REQUEST_URI']), PHP_URL_PATH) : '';
    return $v = (bool) preg_match('#^/(?:(?:en|fr|es)/)?(?:collabora|registrati-talent|registrati-crew|become-model|registrazione-talenti|candidati[^/]*)(?:/|$)#i', $path);
}
// Su queste pagine la barra mobile ha UN solo bottone «Iscriviti gratis»; sulle pagine di iscrizione e area personale non serve (si e' gia' dentro).
function toa_talent_barra_iscriviti() {
    if (!toa_is_talent_page()) return false;
    return !is_page_template(array('templates/page-registrati-talent.php', 'templates/page-registrati-crew.php', 'templates/page-talent-self-edit.php',
        'templates/page-crew-self-edit.php', 'templates/page-completa-profilo.php', 'templates/page-mia-agenda.php'));
}
add_filter('body_class', function($classes) {
    if (toa_is_registrati_page() || toa_is_casting_ctx() || toa_is_talent_page()) $classes[] = 'toa-hide-quote-cta';
    if (toa_is_casting_ctx()) $classes[] = 'toa-casting-ctx';
    if (toa_is_talent_page()) $classes[] = 'toa-talent-ctx';
    return $classes;
});
add_action('wp_head', function() {
    if (!toa_is_registrati_page() && !toa_is_casting_ctx() && !toa_is_talent_page()) return;
    echo '<style id="toa-hide-quote-cta-css">body.toa-hide-quote-cta .nav-cta-btn,body.toa-hide-quote-cta .sticky-cta-mobile,body.toa-hide-quote-cta .mobile-menu-cta{display:none!important}body.toa-casting-ctx .tmg-mbar,body.toa-casting-ctx .tmg-head__cta{display:none!important}body.toa-talent-ctx .tmg-head__cta{display:none!important}.tmg-azienda{font-size:13px;line-height:1;white-space:nowrap;color:inherit;opacity:.75;text-decoration:underline;text-underline-offset:3px}.tmg-azienda:hover{opacity:1}@media(max-width:768px){.tmg-azienda{display:none}}</style>' . "\n";
});

// === BEGIN 2026-06-03 marco — LOGHI + GRIGLIA TALENT su landing casting (CRO) ===
// Inietta su /casting-torino/ e /casting-roma/ + traduzioni WPML EN/FR/ES (template page-landing-geo):
//  A) striscia loghi clienti (replica brand-ticker di /form-b2b/, CSS globale gia caricato)
//  B) griglia 12 talent anonimi della provincia, fetch 30 + shuffle, fallback silenzioso
// Testi localizzati via get_locale(); PROV resta il nome IT (match provincia_residenza nel DB).
// Pattern: stesso del blocco "TALENT PREVIEW su /tnx/" (iniezione wp_footer, no template edit).
add_action('wp_footer', function() {
    $prov_map = array(
        // Torino (it + traduzioni WPML)
        'casting-torino'       => 'Torino',
        'casting-turin-italy'  => 'Torino', // en
        'casting-turin-italie' => 'Torino', // fr
        'casting-turin-italia' => 'Torino', // es
        // Roma (it + traduzioni WPML)
        'casting-roma'         => 'Roma',
        'casting-rome-italy'   => 'Roma',   // en
        'casting-rome-italie'  => 'Roma',   // fr
        'casting-roma-italia'  => 'Roma',   // es
    );
    $provincia = null;
    foreach ($prov_map as $slug => $prov) {
        if (is_page($slug)) { $provincia = $prov; break; }
    }
    if ($provincia === null) return;

    // FIX 2026-06-03 — pool province circostanti (Piemonte+VdA / Lazio). Conteggi verificati >0
    // (Verbano-Cusio-Ossola = 0, escluso). La griglia unisce tutte queste province.
    $prov_groups = array(
        'Torino' => array('Torino','Cuneo','Asti','Alessandria','Novara','Vercelli','Biella','Verbania','Aosta'),
        'Roma'   => array('Roma','Frosinone','Latina','Rieti','Viterbo'),
    );
    $prov_list = isset($prov_groups[$provincia]) ? $prov_groups[$provincia] : array($provincia);
    $tdb_url   = home_url('/talent-database/') . '?provincia=' . rawurlencode($provincia);
    ?>
    <style>
    #toa-cast-talent{padding:8px 16px 4px;max-width:1080px;margin:0 auto}
    .toa-cast-hd{text-align:center;margin:0 0 22px}
    .toa-cast-hd h2{font-family:var(--font-display,Georgia,serif);font-size:clamp(20px,3vw,28px);font-weight:900;color:var(--white,#fff);margin:0 0 6px;text-transform:uppercase;letter-spacing:.5px}
    .toa-cast-hd p{font-size:12px;color:var(--gray-4,rgba(255,255,255,.45));margin:0;text-transform:uppercase;letter-spacing:1px}
    .toa-cast-hd .desc{text-transform:none;font-size:13px;font-weight:400;color:rgba(255,255,255,.6);max-width:620px;margin:12px auto 0;line-height:1.5;letter-spacing:0}
    .toa-cast-grid{display:grid;grid-template-columns:repeat(6,1fr);gap:14px}
    .toa-cast-card{position:relative;border-radius:14px;overflow:hidden;aspect-ratio:3/4;background:#141414;border:1px solid rgba(255,255,255,.06)}
    .toa-cast-card img{width:100%;height:100%;object-fit:cover;display:block;transition:transform .45s cubic-bezier(.2,.8,.3,1)}
    .toa-cast-card:hover img{transform:scale(1.05)}
    .toa-cast-card .ov{position:absolute;left:0;right:0;bottom:0;padding:14px 12px 11px;background:linear-gradient(transparent,rgba(0,0,0,.88));color:#fff}
    .toa-cast-card .ov b{display:block;font-size:13px;font-weight:700;letter-spacing:.4px}
    .toa-cast-card .ov .code{display:block;font-size:11px;font-weight:600;color:#c8ff00;letter-spacing:.5px;margin-top:1px}
    .toa-cast-card .ov span{display:block;font-size:12px;color:rgba(255,255,255,.6);margin-top:2px}
    .toa-cast-cta{text-align:center;margin:26px 0 6px}
    .toa-cast-cta a{display:inline-block;margin:6px 5px;padding:14px 30px;background:#c8ff00;color:#000;border:1px solid #c8ff00;border-radius:8px;font-weight:700;font-size:14px;letter-spacing:.04em;text-decoration:none;transition:opacity .2s,background .2s}
    .toa-cast-cta a:hover{opacity:.85}
    .toa-cast-cta a.alt{background:transparent;color:#c8ff00}
    .toa-cast-cta a.alt:hover{background:rgba(200,255,0,.12);opacity:1}
    @media(max-width:768px){.toa-cast-grid{grid-template-columns:repeat(3,1fr);gap:12px}}
    @media(max-width:480px){.toa-cast-grid{grid-template-columns:repeat(3,1fr);gap:8px}}
    </style>
    <script>
    (function(){
      if (document.getElementById('toa-cast-talent')) return; // anti doppia iniezione
      var hero = document.querySelector('.toa-landing-hero');
      if (!hero) return;

      var PROV = <?php echo json_encode($provincia, JSON_UNESCAPED_UNICODE); ?>;
      var API  = '/actions/api-talent-database.php?action=search';
      var FOTO = '/actions/foto-talent-public.php?id=';
      var FETCH = 30;
      // 2026-06-04 marco — SHOW responsive: 6 (mobile ≤480) / 9 (tablet ≤768) / 12 (desktop)
      var SHOW = window.innerWidth <= 480 ? 6 : (window.innerWidth <= 768 ? 9 : 12);
      var PROVS = <?php echo json_encode($prov_list, JSON_UNESCAPED_UNICODE); ?>;
      var TDB_URL = <?php echo json_encode($tdb_url); ?>;

      // i18n: testi localizzati via get_locale() (fallback prefisso lingua, poi it_IT)
      var I18N = {
        'it_IT':{title:'ALCUNI PROFILI DISPONIBILI A',sub:'Selezione aggiornata ogni giorno · <strong>20.000+ profili</strong>',note:'Questi sono solo alcuni profili. Ti prepariamo una selezione su misura.',cta:'Richiedi una selezione personalizzata →',browse:'Guarda tutti i profili →',desc:'Per aziende, brand e produzioni. Oltre 20.000 profili attivi in Italia. Da 6 a 80 anni, per ogni tipo di campagna. Disponibili entro 48 ore.'},
        'fr_FR':{title:'QUELQUES PROFILS DISPONIBLES À',sub:'Sélection mise à jour chaque jour · <strong>20 000+ profils</strong>',note:'Ce ne sont que quelques profils. Nous préparons une sélection sur mesure.',cta:'Demander une sélection personnalisée →',browse:'Voir tous les profils →',desc:'Pour entreprises, marques et productions. Plus de 20 000 profils actifs en Italie. De 6 à 80 ans, pour tout type de campagne. Disponibles sous 48 heures.'},
        'es_ES':{title:'ALGUNOS PERFILES DISPONIBLES EN',sub:'Selección actualizada cada día · <strong>20.000+ perfiles</strong>',note:'Estos son solo algunos perfiles. Te preparamos una selección a medida.',cta:'Solicitar una selección personalizada →',browse:'Ver todos los perfiles →',desc:'Para empresas, marcas y producciones. Más de 20.000 perfiles activos en Italia. De 6 a 80 años, para todo tipo de campaña. Disponibles en 48 horas.'},
        'en_US':{title:'SOME PROFILES AVAILABLE IN',sub:'Selection updated daily · <strong>20,000+ profiles</strong>',note:'These are just some profiles. We prepare a tailored selection.',cta:'Request a personalised selection →',browse:'Browse all profiles →',desc:'For companies, brands and productions. Over 20,000 active profiles in Italy. From 6 to 80 years old, for every type of campaign. Available within 48 hours.'}
      };
      var lang = <?php echo json_encode(get_locale()); ?>;
      var byShort = {it:'it_IT',fr:'fr_FR',es:'es_ES',en:'en_US'};
      var TX = I18N[lang] || I18N[byShort[(lang||'').slice(0,2)]] || I18N['it_IT'];

      function esc(s){return String(s==null?'':s).replace(/[&<>"]/g,function(c){return {'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;'}[c];});}

      // --- A) STRISCIA LOGHI (replica esatta brand-ticker /form-b2b/) ---
      var b1=[{t:'BURBERRY',c:'b-burberry'},{t:'La Romana <small>DAL 1947</small>',c:'b-laromana'},{t:'CRAZY PIZZA',c:'b-crazypizza'},{t:'IMPERIAL',c:'b-imperial'},{t:'PATAGONIA',c:'b-patagonia'},{t:'REAL MADRID',c:'b-realmadrid'},{t:'MANCHESTER UNITED',c:'b-manutd'},{t:'AS ROMA',c:'b-roma'},{t:'NOVOTEL',c:'b-novotel'},{t:'JUVENTUS',c:'b-juventus'},{t:'FERRARI',c:'b-ferrari'},{t:'BMW',c:'b-bmw'},{t:'SAMSUNG',c:'b-samsung'},{t:'RED BULL',c:'b-redbull'},{t:'MERCEDES-BENZ',c:'b-mercedes'},{t:'VOGUE SPOSA',c:'b-vogue'},{t:'KAPPA',c:'b-kappa'},{t:'SKY',c:'b-sky'},{t:'MASERATI',c:'b-maserati'},{t:'FIAT',c:'b-fiat'},{t:'VODAFONE',c:'b-vodafone'},{t:'AUDI',c:'b-audi'},{t:'JEEP',c:'b-jeep'},{t:'MICHELIN',c:'b-michelin'},{t:'KINDER',c:'b-kinder'},{t:"L'ORÉAL",c:'b-loreal'},{t:'GQ ITALIA',c:'b-gq'},{t:'ALFA ROMEO',c:'b-alfaromeo'},{t:'EATALY',c:'b-eataly'},{t:'K-WAY',c:'b-kway'},{t:'FORMULA 1',c:'b-formula1'},{t:'MOTOGP',c:'b-motogp'},{t:'LUXOTTICA',c:'b-luxottica'},{t:'SANREMO',c:'b-sanremo'},{t:'MISS UNIVERSE',c:'b-missuniverse'},{t:'EDISON',c:'b-edison'},{t:'QC TERME',c:'b-qcterme'},{t:'POLICE',c:'b-police'}];
      var b2=[{t:'CISALFA',c:'b-cisalfa'},{t:'JOMA',c:'b-joma'},{t:'ARENA',c:'b-arena'},{t:'FC BARCELONA',c:'b-barcelona'},{t:'VALENCIA CF',c:'b-valencia'},{t:'SSC NAPOLI',c:'b-napoli'},{t:'BORUSSIA DORTMUND',c:'b-dortmund'},{t:'COOLTRA',c:'b-cooltra'},{t:'GRITTI',c:'b-gritti'},{t:'FC INTERNAZIONALE',c:'b-inter'},{t:'WOLT',c:'b-wolt'},{t:'AXA',c:'b-axa'},{t:'SERIE A',c:'b-seriea'},{t:'LOACKER',c:'b-loacker'},{t:'MEDIASET',c:'b-mediaset'},{t:'PARIS FASHION WEEK',c:'b-pfw'},{t:'SALONE DEL MOBILE',c:'b-salone'},{t:'LA RINASCENTE',c:'b-rinascente'},{t:'EXPO 2015',c:'b-expo'},{t:'FIERA MILANO',c:'b-fieramilano'},{t:'RIMINI FIERA',c:'b-rimini'},{t:'BOLOGNA FIERE',c:'b-bologna'},{t:'TEATRO REGIO',c:'b-teatro'},{t:'VIRGIN ACTIVE',c:'b-virgin'},{t:'WRANGLER',c:'b-wrangler'},{t:'FIORUCCI',c:'b-fiorucci'},{t:'TORINO FC',c:'b-torino'},{t:'ALGIDA',c:'b-algida'},{t:'MIZUNO',c:'b-mizuno'},{t:'KINGS LEAGUE',c:'b-kingsleague'},{t:'AIA',c:'b-aia'},{t:'REVLON',c:'b-revlon'},{t:'COIN',c:'b-coin'},{t:'NM LAB',c:'b-nmlab'},{t:'DAN JOHN',c:'b-danjohn'},{t:'GARNIER',c:'b-garnier'},{t:'SEPHORA',c:'b-sephora'},{t:'VILLA CRESPI',c:'b-villacrespi'}];
      function row(arr){return arr.concat(arr).map(function(b){return '<span class="'+b.c+'">'+b.t+'</span>';}).join('');}
      var brandSec=document.createElement('section');
      brandSec.className='brand-section';
      brandSec.innerHTML='<div class="brand-label">Abbiamo lavorato per</div><div class="ticker-row">'+row(b1)+'</div><div class="ticker-row reverse">'+row(b2)+'</div>';

      // --- B) SEZIONE GRIGLIA (nascosta finche non ci sono risultati) ---
      var sec=document.createElement('section');
      sec.id='toa-cast-talent';
      sec.style.display='none';
      sec.innerHTML='<div class="toa-cast-hd"><h2>'+TX.title+' '+esc(PROV)+'</h2><p>'+TX.sub+'</p><p class="desc">'+TX.desc+'</p></div><div class="toa-cast-grid" id="toaCastGrid"></div><div class="toa-cast-cta"><a href="#toa-form-anchor">'+TX.cta+'</a><a href="'+TDB_URL+'" class="alt">'+TX.browse+'</a><p style="font-size:11px;color:rgba(255,255,255,.4);margin:10px 0 0;text-align:center">'+TX.note+'</p></div>';

      // inserisci subito dopo l'hero: loghi, poi griglia
      hero.parentNode.insertBefore(brandSec, hero.nextSibling);
      brandSec.parentNode.insertBefore(sec, brandSec.nextSibling);

      // CTA smooth-scroll al form
      sec.querySelector('.toa-cast-cta a').addEventListener('click',function(e){
        var tgt=document.querySelector('#toa-form-anchor')||document.querySelector('#leadForm');
        if(tgt){e.preventDefault();tgt.scrollIntoView({behavior:'smooth',block:'start'});}
      });

      // fetch talent: una fetch per ogni provincia del pool (PROVS), unione + dedup per id,
      // poi shuffle e prendi SHOW. Fallback: nascondi solo la griglia, i loghi restano.
      function fetchProv(p){
        return fetch(API,{method:'POST',headers:{'Content-Type':'application/json'},body:JSON.stringify({provincia:p,per_page:FETCH,page:1})})
          .then(function(r){return r.json();})
          .then(function(d){ return (d&&d.ok&&Array.isArray(d.results))?d.results:[]; })
          .catch(function(){ return []; });
      }
      Promise.all(PROVS.map(fetchProv)).then(function(arrs){
        var pool=[], seen={};
        arrs.forEach(function(a){ a.forEach(function(t){ if(t&&t.id&&!seen[t.id]){ seen[t.id]=1; pool.push(t); } }); });
        if(!pool.length){ sec.remove(); return; }
        var list=pool.slice(0,SHOW); // 2026-06-04 marco — no shuffle: primi SHOW dal pool (ordine API = valutazione estetica DESC; provincia principale prima)
        document.getElementById('toaCastGrid').innerHTML=list.map(function(t){
          var m=[]; if(t.eta)m.push(t.eta+' anni'); if(t.altezza)m.push(t.altezza+' cm'); if(t.citta)m.push(t.citta);
          var nm=(t.nome?String(t.nome).trim().split(/\s+/)[0]:'')||'Profilo'; // solo PRIMO nome (mai cognome)
          var code=t.talent_id?('#'+t.talent_id):''; // codice pubblico #NNNN sotto al nome
          // foto_rotazione/foto_position — stessa tecnica di talent-database (rotate + scale 1.35 su 90/270)
          var rot=parseInt(t.foto_rotazione,10)||0;
          var pos=(typeof t.foto_position==='string'&&/^\d{1,3}%\s+\d{1,3}%$/.test(t.foto_position.trim()))?t.foto_position.trim():'';
          var ist=''; if(rot)ist+='transform:rotate('+rot+'deg) scale('+((rot===90||rot===270)?1.35:1)+');'; if(pos)ist+='object-position:'+pos+';';
          return '<div class="toa-cast-card"><img src="'+FOTO+encodeURIComponent(t.id)+'" alt="'+esc(nm)+'"'+(ist?' style="'+ist+'"':'')+' loading="lazy" decoding="async" onerror="this.closest(\'.toa-cast-card\').remove()" onload="if(!this.naturalWidth||this.naturalWidth<10)this.closest(\'.toa-cast-card\').remove()"><div class="ov"><b>'+esc(nm)+'</b>'+(code?'<span class="code">'+esc(code)+'</span>':'')+(m.length?'<span>'+esc(m.join(' · '))+'</span>':'')+'</div></div>';
        }).join('');
        sec.style.display='';
      }).catch(function(){ try{sec.remove();}catch(e){} });
    })();
    </script>
    <?php
}, 999);
// === END 2026-06-03 marco — LOGHI + GRIGLIA TALENT casting ===

// === BEGIN 2026-06-03 marco — HELPER striscia loghi CRO (riuso brand-ticker /form-b2b/) ===
// Echo di uno <script> che inietta una <section.brand-section.toa-cro-loghi> subito dopo
// l'elemento .page-hero. Idempotente. $label = etichetta localizzata. CSS .brand-section /
// .ticker-row e classi b-* sono globali in main.css (stessa resa di /form-b2b/).
if (!function_exists('toa_cro_loghi_block')) {
function toa_cro_loghi_block($label) {
    ?>
    <script>
    (function(){
      if (document.querySelector('.toa-cro-loghi')) return;
      var hero = document.querySelector('.page-hero');
      if (!hero) return;
      var b1=[{t:'BURBERRY',c:'b-burberry'},{t:'La Romana <small>DAL 1947</small>',c:'b-laromana'},{t:'CRAZY PIZZA',c:'b-crazypizza'},{t:'IMPERIAL',c:'b-imperial'},{t:'PATAGONIA',c:'b-patagonia'},{t:'REAL MADRID',c:'b-realmadrid'},{t:'MANCHESTER UNITED',c:'b-manutd'},{t:'AS ROMA',c:'b-roma'},{t:'NOVOTEL',c:'b-novotel'},{t:'JUVENTUS',c:'b-juventus'},{t:'FERRARI',c:'b-ferrari'},{t:'BMW',c:'b-bmw'},{t:'SAMSUNG',c:'b-samsung'},{t:'RED BULL',c:'b-redbull'},{t:'MERCEDES-BENZ',c:'b-mercedes'},{t:'VOGUE SPOSA',c:'b-vogue'},{t:'KAPPA',c:'b-kappa'},{t:'SKY',c:'b-sky'},{t:'MASERATI',c:'b-maserati'},{t:'FIAT',c:'b-fiat'},{t:'VODAFONE',c:'b-vodafone'},{t:'AUDI',c:'b-audi'},{t:'JEEP',c:'b-jeep'},{t:'MICHELIN',c:'b-michelin'},{t:'KINDER',c:'b-kinder'},{t:"L'ORÉAL",c:'b-loreal'},{t:'GQ ITALIA',c:'b-gq'},{t:'ALFA ROMEO',c:'b-alfaromeo'},{t:'EATALY',c:'b-eataly'},{t:'K-WAY',c:'b-kway'},{t:'FORMULA 1',c:'b-formula1'},{t:'MOTOGP',c:'b-motogp'},{t:'LUXOTTICA',c:'b-luxottica'},{t:'SANREMO',c:'b-sanremo'},{t:'MISS UNIVERSE',c:'b-missuniverse'},{t:'EDISON',c:'b-edison'},{t:'QC TERME',c:'b-qcterme'},{t:'POLICE',c:'b-police'}];
      var b2=[{t:'CISALFA',c:'b-cisalfa'},{t:'JOMA',c:'b-joma'},{t:'ARENA',c:'b-arena'},{t:'FC BARCELONA',c:'b-barcelona'},{t:'VALENCIA CF',c:'b-valencia'},{t:'SSC NAPOLI',c:'b-napoli'},{t:'BORUSSIA DORTMUND',c:'b-dortmund'},{t:'COOLTRA',c:'b-cooltra'},{t:'GRITTI',c:'b-gritti'},{t:'FC INTERNAZIONALE',c:'b-inter'},{t:'WOLT',c:'b-wolt'},{t:'AXA',c:'b-axa'},{t:'SERIE A',c:'b-seriea'},{t:'LOACKER',c:'b-loacker'},{t:'MEDIASET',c:'b-mediaset'},{t:'PARIS FASHION WEEK',c:'b-pfw'},{t:'SALONE DEL MOBILE',c:'b-salone'},{t:'LA RINASCENTE',c:'b-rinascente'},{t:'EXPO 2015',c:'b-expo'},{t:'FIERA MILANO',c:'b-fieramilano'},{t:'RIMINI FIERA',c:'b-rimini'},{t:'BOLOGNA FIERE',c:'b-bologna'},{t:'TEATRO REGIO',c:'b-teatro'},{t:'VIRGIN ACTIVE',c:'b-virgin'},{t:'WRANGLER',c:'b-wrangler'},{t:'FIORUCCI',c:'b-fiorucci'},{t:'TORINO FC',c:'b-torino'},{t:'ALGIDA',c:'b-algida'},{t:'MIZUNO',c:'b-mizuno'},{t:'KINGS LEAGUE',c:'b-kingsleague'},{t:'AIA',c:'b-aia'},{t:'REVLON',c:'b-revlon'},{t:'COIN',c:'b-coin'},{t:'NM LAB',c:'b-nmlab'},{t:'DAN JOHN',c:'b-danjohn'},{t:'GARNIER',c:'b-garnier'},{t:'SEPHORA',c:'b-sephora'},{t:'VILLA CRESPI',c:'b-villacrespi'}];
      function row(a){return a.concat(a).map(function(b){return '<span class="'+b.c+'">'+b.t+'</span>';}).join('');}
      var s=document.createElement('section');
      s.className='brand-section toa-cro-loghi';
      s.innerHTML='<div class="brand-label">'+<?php echo json_encode($label, JSON_UNESCAPED_UNICODE); ?>+'</div><div class="ticker-row">'+row(b1)+'</div><div class="ticker-row reverse">'+row(b2)+'</div>';
      hero.parentNode.insertBefore(s, hero.nextSibling);
    })();
    </script>
    <?php
}
}

// Etichetta loghi localizzata via get_locale()
if (!function_exists('toa_cro_loghi_label')) {
function toa_cro_loghi_label() {
    $loc = substr(get_locale(), 0, 2);
    $m = array('it'=>'Abbiamo lavorato per','en'=>"We've worked with",'fr'=>'Nous avons collaboré avec','es'=>'Hemos colaborado con');
    return isset($m[$loc]) ? $m[$loc] : $m['it'];
}
}
// === END 2026-06-03 marco — HELPER striscia loghi CRO ===

// === BEGIN 2026-06-03 marco — STRISCIA LOGHI su /hostess-steward/ (CRO) ===
// Solo loghi clienti dopo l'hero (no form: la pagina ha gia il calcolatore live).
// Slug unico su tutte le lingue (WPML) -> is_page basta per it/en/fr/es.
add_action('wp_footer', function() {
    if (!is_page('hostess-steward')) return;
    toa_cro_loghi_block(toa_cro_loghi_label());
}, 999);
// === END 2026-06-03 marco — STRISCIA LOGHI hostess-steward ===

// === BEGIN 2026-06-03 marco — LOGHI + GRIGLIA MODELLI + FORM su /models/ (CRO) ===
// /models/ (slug unico WPML it/en/fr/es): A) loghi  B) griglia 12 modelli (ruolo=model, nazionale)
// C) form preventivo inline dopo "COME FUNZIONA" (.how-it-works). Form = port di form-b2b-inline
// con consent FIX (id corretto) e id prefissati tm_ (no collisioni). i18n via array PHP -> json_encode.
add_action('wp_footer', function() {
    if (!is_page('models')) return;

    // A) loghi (helper condiviso)
    toa_cro_loghi_block(toa_cro_loghi_label());

    $grid_i18n = array(
      'it'=>array('title'=>'ALCUNI DEI NOSTRI MODELLI E MODELLE','sub'=>'Selezione aggiornata ogni giorno · <strong>20.000+ profili</strong>','note'=>'Questi sono solo alcuni profili. Ti prepariamo una selezione su misura.','cta'=>'Richiedi una selezione personalizzata →','browse'=>'Guarda tutti i modelli →','desc'=>'Per aziende, brand e produzioni. Oltre 20.000 profili attivi in Italia. Da 6 a 80 anni, per ogni tipo di campagna. Disponibili entro 48 ore.'),
      'en'=>array('title'=>'SOME OF OUR MODELS','sub'=>'Selection updated daily · <strong>20,000+ profiles</strong>','note'=>'These are just some profiles. We prepare a tailored selection.','cta'=>'Request a personalised selection →','browse'=>'Browse all models →','desc'=>'For companies, brands and productions. Over 20,000 active profiles in Italy. From 6 to 80 years old, for every type of campaign. Available within 48 hours.'),
      'fr'=>array('title'=>'QUELQUES-UNS DE NOS MANNEQUINS','sub'=>'Sélection mise à jour chaque jour · <strong>20 000+ profils</strong>','note'=>'Ce ne sont que quelques profils. Nous préparons une sélection sur mesure.','cta'=>'Demander une sélection personnalisée →','browse'=>'Voir tous les mannequins →','desc'=>'Pour entreprises, marques et productions. Plus de 20 000 profils actifs en Italie. De 6 à 80 ans, pour tout type de campagne. Disponibles sous 48 heures.'),
      'es'=>array('title'=>'ALGUNOS DE NUESTROS MODELOS','sub'=>'Selección actualizada cada día · <strong>20.000+ perfiles</strong>','note'=>'Estos son solo algunos perfiles. Te preparamos una selección a medida.','cta'=>'Solicitar una selección personalizada →','browse'=>'Ver todos los modelos →','desc'=>'Para empresas, marcas y producciones. Más de 20.000 perfiles activos en Italia. De 6 a 80 años, para todo tipo de campaña. Disponibles en 48 horas.'),
    );
    $tdb_url = home_url('/talent-database/'); // 2026-06-04 marco — "guarda tutti i modelli" (nazionale)
    $form_i18n = array(
      'it'=>array('eyebrow'=>'Inizia ora','heading'=>'Richiedi una selezione personalizzata','sub'=>'Se è urgente, rispondiamo subito','company'=>'Azienda','contact'=>'Nome e cognome','email'=>'Email','phone'=>'Telefono','service'=>'Servizio','select'=>'Seleziona...','message'=>'Messaggio','msgph'=>'Raccontaci brevemente il tuo progetto...','consent'=>'Accetto il trattamento dei dati secondo la','privacy'=>'Privacy Policy','submit'=>'Invia la tua richiesta','microcopy'=>'Ti ricontattiamo subito','sending'=>'Invio...','alert'=>'Devi accettare la privacy policy per continuare.','error'=>'Invio non riuscito. Vuoi scriverci su WhatsApp?','wa'=>'Ciao TOAgency, richiesta preventivo da: '),
      'en'=>array('eyebrow'=>'Start now','heading'=>'Request a personalised selection','sub'=>'If it’s urgent, we reply right away','company'=>'Company','contact'=>'Full name','email'=>'Email','phone'=>'Phone','service'=>'Service','select'=>'Select...','message'=>'Message','msgph'=>'Tell us briefly about your project...','consent'=>'I accept the processing of my data according to the','privacy'=>'Privacy Policy','submit'=>'Send your request','microcopy'=>'We\'ll get back to you right away','sending'=>'Sending...','alert'=>'You must accept the privacy policy to continue.','error'=>'Sending failed. Do you want to message us on WhatsApp?','wa'=>'Hi TOAgency, quote request from: '),
      'fr'=>array('eyebrow'=>'Commencez maintenant','heading'=>'Demandez une sélection personnalisée','sub'=>'Si c’est urgent, nous répondons tout de suite','company'=>'Entreprise','contact'=>'Nom et prénom','email'=>'Email','phone'=>'Téléphone','service'=>'Service','select'=>'Sélectionnez...','message'=>'Message','msgph'=>'Décrivez brièvement votre projet...','consent'=>"J'accepte le traitement de mes données selon la",'privacy'=>'Politique de confidentialité','submit'=>'Envoyez votre demande','microcopy'=>'On vous recontacte tout de suite','sending'=>'Envoi...','alert'=>'Vous devez accepter la politique de confidentialité pour continuer.','error'=>"Échec de l'envoi. Voulez-vous nous écrire sur WhatsApp ?",'wa'=>'Bonjour TOAgency, demande de devis de : '),
      'es'=>array('eyebrow'=>'Empieza ahora','heading'=>'Solicita una selección personalizada','sub'=>'Si es urgente, respondemos enseguida','company'=>'Empresa','contact'=>'Nombre y apellidos','email'=>'Email','phone'=>'Teléfono','service'=>'Servicio','select'=>'Selecciona...','message'=>'Mensaje','msgph'=>'Cuéntanos brevemente tu proyecto...','consent'=>'Acepto el tratamiento de mis datos según la','privacy'=>'Política de privacidad','submit'=>'Envía tu solicitud','microcopy'=>'Te contactamos enseguida','sending'=>'Enviando...','alert'=>'Debes aceptar la política de privacidad para continuar.','error'=>'Error en el envío. ¿Quieres escribirnos por WhatsApp?','wa'=>'Hola TOAgency, solicitud de presupuesto de: '),
    );
    $svc = array(
      'shooting'=>array('it'=>'Shooting / Servizio foto','en'=>'Photo shoot','fr'=>'Shooting photo','es'=>'Sesión de fotos'),
      'social-content'=>array('it'=>'Contenuti social','en'=>'Social content','fr'=>'Contenu social','es'=>'Contenido social'),
      'showroom-fitting'=>array('it'=>'Showroom / Fitting','en'=>'Showroom / Fitting','fr'=>'Showroom / Fitting','es'=>'Showroom / Fitting'),
      'fiera-salone'=>array('it'=>'Fiera / Salone','en'=>'Trade fair','fr'=>'Salon','es'=>'Feria'),
      'evento'=>array('it'=>'Evento','en'=>'Event','fr'=>'Événement','es'=>'Evento'),
      'attivita-promozionale'=>array('it'=>'Attività promozionale','en'=>'Promotional activity','fr'=>'Activité promotionnelle','es'=>'Actividad promocional'),
      'pubblicita'=>array('it'=>'Pubblicità','en'=>'Advertising','fr'=>'Publicité','es'=>'Publicidad'),
      'film'=>array('it'=>'Film / Serie TV','en'=>'Film / TV series','fr'=>'Film / Série TV','es'=>'Película / Serie TV'),
      'sfilata'=>array('it'=>'Sfilata','en'=>'Fashion show','fr'=>'Défilé','es'=>'Desfile'),
      'altro'=>array('it'=>'Altro','en'=>'Other','fr'=>'Autre','es'=>'Otro'),
    );
    ?>
    <style>
    #toa-models-talent{padding:8px 16px 4px;max-width:1080px;margin:0 auto}
    .toa-cast-hd{text-align:center;margin:0 0 22px}
    .toa-cast-hd h2{font-family:var(--font-display,Georgia,serif);font-size:clamp(20px,3vw,28px);font-weight:900;color:var(--white,#fff);margin:0 0 6px;text-transform:uppercase;letter-spacing:.5px}
    .toa-cast-hd p{font-size:12px;color:var(--gray-4,rgba(255,255,255,.45));margin:0;text-transform:uppercase;letter-spacing:1px}
    .toa-cast-hd .desc{text-transform:none;font-size:13px;font-weight:400;color:rgba(255,255,255,.6);max-width:620px;margin:12px auto 0;line-height:1.5;letter-spacing:0}
    .toa-cast-grid{display:grid;grid-template-columns:repeat(6,1fr);gap:14px}
    .toa-cast-card{position:relative;border-radius:14px;overflow:hidden;aspect-ratio:3/4;background:#141414;border:1px solid rgba(255,255,255,.06)}
    .toa-cast-card img{width:100%;height:100%;object-fit:cover;display:block;transition:transform .45s cubic-bezier(.2,.8,.3,1)}
    .toa-cast-card:hover img{transform:scale(1.05)}
    .toa-cast-card .ov{position:absolute;left:0;right:0;bottom:0;padding:14px 12px 11px;background:linear-gradient(transparent,rgba(0,0,0,.88));color:#fff}
    .toa-cast-card .ov b{display:block;font-size:13px;font-weight:700;letter-spacing:.4px}
    .toa-cast-card .ov .code{display:block;font-size:11px;font-weight:600;color:#c8ff00;letter-spacing:.5px;margin-top:1px}
    .toa-cast-card .ov span{display:block;font-size:12px;color:rgba(255,255,255,.6);margin-top:2px}
    .toa-cast-cta{text-align:center;margin:26px 0 6px}
    .toa-cast-cta a{display:inline-block;margin:6px 5px;padding:14px 30px;background:#c8ff00;color:#000;border:1px solid #c8ff00;border-radius:8px;font-weight:700;font-size:14px;letter-spacing:.04em;text-decoration:none;transition:opacity .2s,background .2s}
    .toa-cast-cta a:hover{opacity:.85}
    .toa-cast-cta a.alt{background:transparent;color:#c8ff00}
    .toa-cast-cta a.alt:hover{background:rgba(200,255,0,.12);opacity:1}
    @media(max-width:768px){.toa-cast-grid{grid-template-columns:repeat(3,1fr);gap:12px}}
    @media(max-width:480px){.toa-cast-grid{grid-template-columns:repeat(3,1fr);gap:8px}}
    </style>
    <script>
    (function(){
      var L = <?php echo json_encode(substr(get_locale(),0,2)); ?>;
      var GI = <?php echo json_encode($grid_i18n, JSON_UNESCAPED_UNICODE); ?>;
      var FT_ALL = <?php echo json_encode($form_i18n, JSON_UNESCAPED_UNICODE); ?>;
      var SVC = <?php echo json_encode($svc, JSON_UNESCAPED_UNICODE); ?>;
      var GX = GI[L] || GI['it'];
      var ft = FT_ALL[L] || FT_ALL['it'];
      var API='/actions/api-talent-database.php?action=search', FOTO='/actions/foto-talent-public.php?id=', FETCH=30;
      var TDB_URL = <?php echo json_encode($tdb_url); ?>;
      // 2026-06-04 marco — SHOW responsive 6/9/12
      var SHOW = window.matchMedia('(max-width:480px)').matches ? 6 : (window.matchMedia('(max-width:768px)').matches ? 9 : 12);
      var ENDPOINT='https://toagency.it/crm_toagency/actions/lead-from-website.php', TOKEN='toa_lead_2026_x7k9m2p4q8w1', THANKYOU=<?php echo json_encode(home_url('/tnx/')); ?>;
      function esc(s){return String(s==null?'':s).replace(/[&<>"]/g,function(c){return {'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;'}[c];});}

      // --- B) GRIGLIA MODELLI (nazionale, ruolo=model) ---
      if (!document.getElementById('toa-models-talent')) {
        var anchor = document.querySelector('.toa-cro-loghi') || document.querySelector('.page-hero');
        if (anchor) {
          var sec=document.createElement('section');
          sec.id='toa-models-talent'; sec.style.display='none';
          sec.innerHTML='<div class="toa-cast-hd"><h2>'+GX.title+'</h2><p>'+GX.sub+'</p><p class="desc">'+GX.desc+'</p></div><div class="toa-cast-grid" id="toaModelsGrid"></div><div class="toa-cast-cta"><a href="#tm-form-anchor">'+GX.cta+'</a><a href="'+TDB_URL+'" class="alt">'+GX.browse+'</a><p style="font-size:11px;color:rgba(255,255,255,.4);margin:10px 0 0;text-align:center">'+GX.note+'</p></div>';
          anchor.parentNode.insertBefore(sec, anchor.nextSibling);
          sec.querySelector('.toa-cast-cta a').addEventListener('click',function(e){var tgt=document.querySelector('#tm-form-anchor');if(tgt){e.preventDefault();tgt.scrollIntoView({behavior:'smooth',block:'start'});}});
          fetch(API,{method:'POST',headers:{'Content-Type':'application/json'},body:JSON.stringify({ruolo:'model',per_page:FETCH,page:1})})
            .then(function(r){return r.json();})
            .then(function(d){
              if(!d||!d.ok||!d.results||!d.results.length){ sec.remove(); return; }
              var list=d.results.slice(0,SHOW); // 2026-06-04 marco — no shuffle (ordine API = valutazione estetica DESC)
              document.getElementById('toaModelsGrid').innerHTML=list.map(function(t){
                var m=[]; if(t.eta)m.push(t.eta+' anni'); if(t.altezza)m.push(t.altezza+' cm'); if(t.citta)m.push(t.citta);
                var nm=(t.nome?String(t.nome).trim().split(/\s+/)[0]:'')||'Profilo'; // solo PRIMO nome (mai cognome)
                var code=t.talent_id?('#'+t.talent_id):''; // codice pubblico #NNNN sotto al nome
                var rot=parseInt(t.foto_rotazione,10)||0;
                var pos=(typeof t.foto_position==='string'&&/^\d{1,3}%\s+\d{1,3}%$/.test(t.foto_position.trim()))?t.foto_position.trim():'';
                var ist=''; if(rot)ist+='transform:rotate('+rot+'deg) scale('+((rot===90||rot===270)?1.35:1)+');'; if(pos)ist+='object-position:'+pos+';';
                return '<div class="toa-cast-card"><img src="'+FOTO+encodeURIComponent(t.id)+'" alt="'+esc(nm)+'"'+(ist?' style="'+ist+'"':'')+' loading="lazy" decoding="async" onerror="this.closest(\'.toa-cast-card\').remove()" onload="if(!this.naturalWidth||this.naturalWidth<10)this.closest(\'.toa-cast-card\').remove()"><div class="ov"><b>'+esc(nm)+'</b>'+(code?'<span class="code">'+esc(code)+'</span>':'')+(m.length?'<span>'+esc(m.join(' · '))+'</span>':'')+'</div></div>';
              }).join('');
              sec.style.display='';
            })
            .catch(function(){ try{sec.remove();}catch(e){} });
        }
      }

      // --- C) FORM PREVENTIVO inline (dopo COME FUNZIONA) ---
      if (!document.getElementById('tmForm')) {
        var hiw = document.querySelector('.how-it-works');
        var svcOpts=''; Object.keys(SVC).forEach(function(k){ svcOpts+='<option value="'+esc(k)+'">'+esc(SVC[k][L]||SVC[k]['it'])+'</option>'; });
        var fsec=document.createElement('section');
        fsec.className='cta-section inline-quote-section'; fsec.id='tm-form-anchor';
        fsec.innerHTML='<div class="container"><div class="inline-quote-card">'+
          '<div class="section-eyebrow">'+esc(ft.eyebrow)+'</div>'+
          '<h2 class="section-heading">'+esc(ft.heading)+'</h2>'+
          '<p class="inline-quote-sub">'+esc(ft.sub)+'</p>'+
          '<form id="tmForm" method="post" novalidate>'+
            '<div class="iq-grid"><div class="iq-field"><label class="iq-label" for="tm_company">'+esc(ft.company)+'</label><input type="text" id="tm_company" name="company" required class="iq-input"></div>'+
            '<div class="iq-field"><label class="iq-label" for="tm_contact">'+esc(ft.contact)+'</label><input type="text" id="tm_contact" name="contact" required class="iq-input"></div></div>'+
            '<div class="iq-grid"><div class="iq-field"><label class="iq-label" for="tm_email">'+esc(ft.email)+'</label><input type="email" id="tm_email" name="email" required placeholder="email@azienda.it" class="iq-input"></div>'+
            '<div class="iq-field"><label class="iq-label" for="tm_phone">'+esc(ft.phone)+'</label><input type="tel" id="tm_phone" name="phone" class="iq-input"></div></div>'+
            '<div class="iq-field"><label class="iq-label" for="tm_event_type">'+esc(ft.service)+'</label><select id="tm_event_type" name="event_type" required class="iq-input"><option value="">'+esc(ft.select)+'</option>'+svcOpts+'</select></div>'+
            '<div class="iq-field"><label class="iq-label" for="tm_message">'+esc(ft.message)+'</label><textarea id="tm_message" name="message" class="iq-input" placeholder="'+esc(ft.msgph)+'"></textarea></div>'+
            '<label class="inline-quote-consent" for="tm_consent"><input type="checkbox" id="tm_consent" required> <span>'+esc(ft.consent)+' <a href="<?php echo esc_url(toa_privacy_url()); ?>" target="_blank" rel="noopener">'+esc(ft.privacy)+'</a></span></label>'+<?php echo json_encode(toa_ads_consent_html('tm_ads'), JSON_UNESCAPED_UNICODE); ?>+
            '<button type="submit" class="btn-hero btn-hero-primary iq-submit" id="tmSubmit"><span class="iq-spinner" id="tmSpinner" style="display:none"></span><span id="tmSubmitText">'+esc(ft.submit)+'</span></button>'+
          '<p style="text-align:center;font-size:12px;color:rgba(255,255,255,.5);margin:10px 0 0">'+esc(ft.microcopy)+'</p>'+
          '</form></div></div>';
        // 2026-06-04 marco — form subito dopo la griglia talent, PRIMA di how-it-works
        var gridSec = document.getElementById('toa-models-talent');
        if (gridSec) { gridSec.parentNode.insertBefore(fsec, gridSec.nextSibling); }
        else if (hiw) { hiw.parentNode.insertBefore(fsec, hiw); }
        else { document.body.appendChild(fsec); }

        document.getElementById('tmForm').addEventListener('submit', async function(e){
          e.preventDefault();
          if(!document.getElementById('tm_consent').checked){ alert(ft.alert); return; }
          var btn=document.getElementById('tmSubmit'),txt=document.getElementById('tmSubmitText'),sp=document.getElementById('tmSpinner');
          btn.disabled=true; if(sp)sp.style.display='inline-block'; txt.textContent=ft.sending;
          function v(id){var el=document.getElementById(id);return el?el.value.trim():'';}
          var isMobile=/iPhone|iPad|iPod|Android/i.test(navigator.userAgent);
          var payload={source:isMobile?'Form Models Mobile':'Form Models Desktop',company:v('tm_company'),contact:v('tm_contact'),email:v('tm_email'),phone:v('tm_phone'),event_type:v('tm_event_type'),message:v('tm_message'),consenso_ads:(document.getElementById('tm_ads')&&document.getElementById('tm_ads').checked)?'1':'0',lang:<?php echo json_encode(toa_ads_consent_lang()); ?>};
          var ok=false;
          for(var i=0;i<3 && !ok;i++){
            try{ var r=await fetch(ENDPOINT,{method:'POST',headers:{'Content-Type':'application/json','X-Lead-Token':TOKEN},body:JSON.stringify(payload)}); var d=await r.json(); if(d&&d.success)ok=true; }
            catch(ex){ await new Promise(function(rs){setTimeout(rs,1000*(i+1));}); }
          }
          if(ok){ window.location.href=THANKYOU; }
          else{ if(confirm(ft.error)){ window.open((window.toaWaUrl||String)('https://wa.me/393517899225?text='+encodeURIComponent(ft.wa+payload.company+' — '+payload.event_type)),'_blank'); } btn.disabled=false; if(sp)sp.style.display='none'; txt.textContent=ft.submit; }
        });
      }
    })();
    </script>
    <?php
}, 999);
// === END 2026-06-03 marco — LOGHI + GRIGLIA MODELLI + FORM models ===

// === BEGIN 2026-08-16 marco — CTA HERO uniforme su /models/ (allineata a /actors/ + /hostess-steward/) [chat TEMA PULSANTI HOME] ===
// Il pulsante deve comparire SUBITO dopo l'hero, ma il blocco sopra (loghi/griglia/form) usa lo
// stesso punto di aggancio (.page-hero.nextSibling) con priority 999 -> qui uso 1000 (eseguito
// dopo) cosi il pulsante "vince" e resta il primo elemento subito sotto il sottotitolo.
add_action('wp_footer', function() {
    if (!is_page('models')) return;
    $loc = substr(get_locale(), 0, 2);
    $cta = array('it'=>'Richiedi un preventivo','en'=>'Request a quote','fr'=>'Demandez un devis','es'=>'Solicita un presupuesto');
    $trust = array('it'=>'4,7&#9733; su Google &middot; 346 recensioni &middot; dal 2009 &middot; 20.000+ profili verificati','en'=>'4.7&#9733; on Google &middot; 346 reviews &middot; since 2009 &middot; 20,000+ verified profiles','fr'=>'4,7&#9733; sur Google &middot; 346 avis &middot; depuis 2009 &middot; 20 000+ profils v&eacute;rifi&eacute;s','es'=>'4,7&#9733; en Google &middot; 346 rese&ntilde;as &middot; desde 2009 &middot; 20.000+ perfiles verificados');
    $pdfLabel = array('it'=>'Scarica la presentazione (PDF)','en'=>'Download the presentation (PDF)','fr'=>'T&eacute;l&eacute;charger la pr&eacute;sentation (PDF)','es'=>'Descarga la presentaci&oacute;n (PDF)');
    $ctaText = isset($cta[$loc]) ? $cta[$loc] : $cta['it'];
    $trustText = isset($trust[$loc]) ? $trust[$loc] : $trust['it'];
    $pdfLabelText = isset($pdfLabel[$loc]) ? $pdfLabel[$loc] : $pdfLabel['it'];
    $formUrl = home_url('/form-b2b/');
    $pdfUrl = home_url('/wp-content/themes/toagency-theme/assets/pdf/presentazione-' . $loc . '.pdf');
    ?>
    <script>
    (function(){
      if (document.querySelector('.toa-hero-cta')) return;
      var hero = document.querySelector('.page-hero');
      if (!hero) return;
      var FORM_URL = <?php echo json_encode($formUrl); ?>;
      var PDF_URL = <?php echo json_encode($pdfUrl); ?>;
      var CTA_TXT = <?php echo json_encode($ctaText, JSON_UNESCAPED_UNICODE); ?>;
      var TRUST_HTML = <?php echo json_encode($trustText, JSON_UNESCAPED_UNICODE); ?>;
      var PDF_TXT = <?php echo json_encode($pdfLabelText, JSON_UNESCAPED_UNICODE); ?>;
      var wrap = document.createElement('div');
      wrap.className = 'container hero-cta-wrap';
      wrap.innerHTML = '<a href="'+FORM_URL+'" class="toa-hero-cta"><span>'+CTA_TXT+'</span><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M12 5l7 7-7 7"/></svg></a><p style="font-size:0.85rem;color:var(--gray-4);margin-top:16px;font-weight:600">'+TRUST_HTML+'</p><div><a href="'+PDF_URL+'" download class="toa-pdf-link">&darr; '+PDF_TXT+'</a></div>';
      hero.parentNode.insertBefore(wrap, hero.nextSibling);
    })();
    </script>
    <?php
}, 1000);
// === END 2026-08-16 marco — CTA HERO uniforme /models/ ===

// === BEGIN 2026-06-04 marco — FIX overlap widget fixed bottom-right ===
// I 3 elementi fixed in basso a destra si calpestano (mobile soprattutto):
//  PREVENTIVO (.sticky-cta-mobile, 16px) · WhatsApp (.toa-whatsapp-btn, mobile 88px) · Amelia FAB
//  (#toa-fab-wrap, iniettato da crm_toagency/amelia-loader-v2.js a bottom:24px right:24px z:10010).
// WhatsApp+PREVENTIVO erano gia impilati: alzo SOLO Amelia sopra WhatsApp (no overlap). !important per
// vincere lo <style> inline del loader. Globale (i widget sono su tutte le pagine).
add_action('wp_head', function() {
    echo '<style id="toa-fix-fab-overlap">'
       . '#toa-fab-wrap,#toa-widget{bottom:88px !important;right:20px !important;}'
       . '@media(max-width:768px){#toa-fab-wrap,#toa-widget{bottom:160px !important;right:16px !important;}}'
       . '</style>' . "\n";
}, 9999);
// === END 2026-06-04 marco — FIX overlap widget ===

// === FIX 2026-07-22 marco — LP Ads: dequeue asset inutili (velocità/QS) [chat TEMA VELOCITÀ LP] ===
// Solo sul template page-landing-ads.php. TENGO: gtag/GTM (conversioni), jQuery, Complianz
// (consenso GDPR), toagency-main, font (già display=swap), SG lazyload.
add_action('wp_enqueue_scripts', function() {
    if (!is_page_template('templates/page-landing-ads.php')) return;
    // e2pdf: il form LP è form-b2b-inline (POST CRM), e2pdf non serve
    wp_dequeue_style('css/e2pdf.frontend.global');
    wp_dequeue_script('js/e2pdf.frontend');
    // WPML: LP senza menu/switcher lingua a video
    wp_dequeue_style('wpml-legacy-horizontal-list-0');
    wp_dequeue_style('wpml-menu-item-0');
    // Google Reviews: trust ★ è hardcoded, widget assente — TRANNE le landing con recensioni vere (FIX 2026-09-02 marco, era solo hostess-eventi: bug, G/stelle giganti senza CSS su models-aziende/attori-produzioni)
    // 2026-09-08 marco (TEMA LP-FIERE-QUALITY-SCORE) — la lista scritta a mano si dimenticava
    // le landing nuove: senza questo CSS il logo Google e le stelle escono GIGANTI (bug gia'
    // visto il 02/09). Ora le fiere si riconoscono da sole da inc/lp-fiere.php, quindi ogni
    // fiera aggiunta in futuro e' coperta senza toccare questa riga.
    // Si legge la chiave come fa il template: meta _toa_ads_key prima, slug solo come ripiego.
    $__lp_id  = get_queried_object_id();
    $__lp_key = get_post_meta($__lp_id, '_toa_ads_key', true);
    if (!$__lp_key) { $__lp_key = get_post_field('post_name', $__lp_id); }
    $__lp_con_recensioni = ['hostess-eventi', 'models-aziende', 'attori-produzioni', 'casting-produzioni'];
    $__lp_e_fiera = false;
    if (function_exists('toa_lp_fiere_data')) {
        $__fiere_tutte = toa_lp_fiere_data();
        $__lp_e_fiera  = isset($__fiere_tutte[$__lp_key]);
    }
    if (!in_array($__lp_key, $__lp_con_recensioni, true) && !$__lp_e_fiera) {
        wp_dequeue_style('toa-google-reviews');
    }
    // jquery-migrate: nessun codice legacy sulla LP
    wp_dequeue_script('jquery-migrate');
    // FIX 2026-11-24 (TEMA Ticket #1083) — menu globale: la LP non ha menu, via CSS (25 KB bloccante) e JS
    wp_dequeue_style('toa-menu-globale');
    wp_dequeue_script('toa-menu-globale');
}, 100); // prio 100 = dopo che i plugin hanno accodato
// === END 2026-07-22 marco — LP Ads dequeue ===

// === BEGIN 2026-09-08 marco — LP Ads: font Google non bloccanti (TEMA LP-FIERE-QUALITY-SCORE) ===
// PageSpeed mobile 08/09/2026 su /lp/hostess-eventi/: Performance 62, LCP 6,6s (a luglio 89 / 3,0s).
// Audit dominante: "Render-blocking requests, risparmio stimato 3.250 ms". Verificato nel DOM live:
// dei 5 CSS bloccanti in <head> l'unico su dominio esterno e' 'toagency-fonts' (fonts.googleapis.com,
// 6 famiglie: Anton, EB Garamond, Instrument Sans, Montserrat 11 pesi, Oswald, Playfair Display).
// Di quelle 6 servono al TESTO solo Instrument Sans (--font-body) e Playfair Display (--font-display):
// Anton/EB Garamond/Montserrat/Oswald servono SOLO alle classi .b-* del brand-ticker (main.css 406-428),
// che sulla LP sta a riga 510 del template, sotto la piega.
// FIX: sulla sola LP il foglio si carica con media="print" (il browser non lo considera bloccante) e
// passa a "all" all'onload. L'URL ha gia' display=swap, quindi il testo era gia' disegnato col fallback
// e sostituito dopo: cambia QUANDO arriva il CSS, non COME appare la pagina. Il preconnect a
// googleapis/gstatic c'e' gia' (riga ~818). <noscript> = fallback senza JS.
// ROLLBACK: cancellare questo blocco, nient'altro.
add_filter('style_loader_tag', function ($tag, $handle, $href) {
    if ($handle !== 'toagency-fonts') return $tag;
    if (!is_page_template('templates/page-landing-ads.php')) return $tag;
    $u = esc_url($href);
    return '<link rel="stylesheet" id="toagency-fonts-css" href="' . $u . '" media="print" onload="this.media=\'all\';this.onload=null;">' . "\n"
         . '<noscript><link rel="stylesheet" href="' . $u . '" media="all"></noscript>' . "\n";
}, 10, 3);
// === END 2026-09-08 marco — LP Ads font non bloccanti ===

// FIX 2026-11-24 (TEMA Ticket #1083) — LP Ads: CSS delle recensioni Google non bloccante. Le recensioni stanno sotto la piega,
// quindi il foglio si carica con media="print" e passa a "all" all'onload (noscript = fallback). Solo sulla LP.
add_filter('style_loader_tag', function ($tag, $handle, $href) {
    if ($handle !== 'toa-google-reviews') return $tag;
    if (!is_page_template('templates/page-landing-ads.php')) return $tag;
    $u = esc_url($href);
    return '<link rel="stylesheet" id="toa-google-reviews-css" href="' . $u . '" media="print" onload="this.media=\'all\';this.onload=null;">' . "\n"
         . '<noscript><link rel="stylesheet" href="' . $u . '" media="all"></noscript>' . "\n";
}, 10, 3);

// === BEGIN 2026-08-22 marco — informativa privacy interna nei form ===
// I form del sito linkavano https://www.iubenda.com/privacy-policy/58462877,
// che iubenda ha DISATTIVATO ("questa Privacy Policy non è più attiva"):
// il consenso raccolto rimandava a un'informativa inesistente.
// Fonte unica dell'URL corretto, per lingua. Usata da tutti i form del sito.
function toa_privacy_url() {
    // FIX 2026-10-03 (TEMA LP-FRANCIA) — toa_current_lang() rispetta anche ?lang= (landing /lp/ non tradotte in WPML)
    $lang = function_exists('toa_current_lang') ? toa_current_lang() : (defined('ICL_LANGUAGE_CODE') ? ICL_LANGUAGE_CODE : 'it');
    $map = array(
        'en' => 'https://toagency.it/en/gdpr-privacy-policy/',
        'fr' => 'https://toagency.it/fr/gdpr-privacy-policy/',
        'es' => 'https://toagency.it/es/gdpr-politica-de-privacidad/',
    );
    return isset($map[$lang]) ? $map[$lang] : 'https://toagency.it/privacy-policy-3/';
}
// === END 2026-08-22 marco — informativa privacy interna nei form ===

// === BEGIN 2026-11-26 — casella consenso Google Ads nei moduli clienti (ticket #1104) ===
// Testi ESATTI = quelli che il CRM salva come prova (lib/consenso_ads.php cads_testi). Casella separata, NON pre-spuntata, facoltativa.
function toa_ads_consent_lang() {
    global $__l;
    $l = (!empty($__l) && in_array($__l, array('it','en','fr','es'), true)) ? $__l : (function_exists('toa_current_lang') ? toa_current_lang() : 'it');
    return in_array($l, array('it','en','fr','es'), true) ? $l : 'it';
}
function toa_ads_consent_html($id, $variant = 'inline') {
    $t = array(
        'it' => array("Acconsento che TOAgency condivida con Google Ads la mia email e il mio numero di telefono, in forma non leggibile (hash SHA-256), per misurare quanto funzionano i suoi annunci. È facoltativo e posso revocarlo quando voglio.", 'Informativa privacy', 'https://toagency.it/privacy-policy-3/'),
        'en' => array("I agree that TOAgency may share my email address and phone number with Google Ads in unreadable form (SHA-256 hash), to measure how well its ads perform. This is optional and I can withdraw it at any time.", 'Privacy policy', 'https://toagency.it/en/gdpr-privacy-policy/'),
        'fr' => array("J'accepte que TOAgency partage mon adresse e-mail et mon numéro de téléphone avec Google Ads sous une forme illisible (hachage SHA-256), afin de mesurer l'efficacité de ses annonces. C'est facultatif et je peux le retirer à tout moment.", 'Politique de confidentialité', 'https://toagency.it/fr/gdpr-privacy-policy/'),
        'es' => array("Acepto que TOAgency comparta mi correo electrónico y mi número de teléfono con Google Ads de forma ilegible (hash SHA-256), para medir la eficacia de sus anuncios. Es opcional y puedo retirarlo cuando quiera.", 'Política de privacidad', 'https://toagency.it/es/gdpr-politica-de-privacidad/'),
    );
    $c = $t[toa_ads_consent_lang()];
    $id = esc_attr($id);
    $link = '<a href="' . esc_url($c[2]) . '" target="_blank" rel="noopener">' . esc_html($c[1]) . '</a>';
    if ($variant === 'b2bpage') {
        return '<div style="margin:16px 0;padding:12px;border:1px solid var(--gray-2)"><label style="display:flex;align-items:flex-start;gap:8px;font-size:0.75rem;opacity:0.5;cursor:pointer" for="' . $id . '"><input type="checkbox" id="' . $id . '" style="width:16px;height:16px;margin-top:1px;accent-color:var(--white)"><span>' . esc_html($c[0]) . ' ' . str_replace('<a ', '<a style="color:var(--white);text-decoration:underline" ', $link) . '</span></label></div>';
    }
    return '<label class="inline-quote-consent" for="' . $id . '"><input type="checkbox" id="' . $id . '"><span>' . esc_html($c[0]) . ' ' . $link . '</span></label>';
}
// === END 2026-11-26 — consenso Google Ads (#1104) ===

// === BEGIN 2026-08-25 marco — /agenzia-area/ fuori dall'indice (chat TEMA LINK-FILTRI-CORTI) ===
// L'area riservata delle agenzie partner rispondeva a Google con "index, follow".
// NOTA per il futuro: stampare <meta name="robots"> dentro il template NON basta —
// in questo tema l'header è già chiuso quando parte il template, quindi il tag finisce
// nel <body>, dove Google lo ignora. Yoast SEO scrive il robots attraverso il filtro
// wp_robots di WordPress core: si interviene lì, con priorità alta per avere l'ultima parola.
// 2026-08-25 — aggiunte anche le landing /lp/ (template page-landing-ads.php): quelle
// pagine hanno un <head> proprio e stampano già noindex, ma su 2 delle 4 Yoast diceva
// "index, follow" nello stesso head. Google in caso di conflitto applica la direttiva più
// restrittiva (quindi erano comunque escluse), ma un segnale contraddittorio è fragile.
function toa_noindex_aree_riservate($robots) {
    if (is_page_template('templates/page-agenzia-area.php') || is_page(273355)
        || is_page_template('templates/page-landing-ads.php')) {
        $robots = array('noindex' => true, 'nofollow' => true);
    }
    return $robots;
}
add_filter('wp_robots', 'toa_noindex_aree_riservate', 999);
// === END 2026-08-25 marco — /agenzia-area/ fuori dall'indice ===

// === BEGIN FIX 2026-08-30 marco — REST META LANDING GEO (chat TEMA SEO-STRUTTURE-RICETTIVE) ===
// Espone via REST i meta custom del template "Landing Geo/Servizio" + i campi SEO Yoast.
// Senza questo, sono meta "protetti" (prefisso _) e il box "Campi personalizzati" di WP
// li nasconde/blocca di default: bisognava impostarli a mano via phpMyAdmin ad ogni pagina.
// Con show_in_rest=true si possono scrivere via block editor (wp.data / REST API), quindi
// una nuova landing si crea e si compila da script, senza intervento manuale.
add_action('init', function() {
    $auth = function () { return current_user_can('edit_posts'); };
    $fields = [
        '_toa_subtitle'         => 'string', // sottotitolo hero
        '_toa_service_type'     => 'string', // tag interno servizio
        '_toa_local_events'     => 'string', // fiere/eventi collegati, CSV
        '_yoast_wpseo_title'    => 'string', // SEO title (Yoast)
        '_yoast_wpseo_metadesc' => 'string', // meta description (Yoast)
    ];
    foreach ($fields as $key => $type) {
        register_post_meta('page', $key, [
            'type'          => $type,
            'single'        => true,
            'show_in_rest'  => true,
            'auth_callback' => $auth,
        ]);
    }
});
// === END FIX 2026-08-30 marco — REST META LANDING GEO ===

// === BEGIN FIX 2026-09-10 marco (chat COWORK OG-LOCALE-WPML) — og:locale sempre it_IT su pagine EN/FR/ES ===
// Bug: Yoast genera il meta og:locale dalla lingua "di sistema" di WordPress, che WPML
// non aggiorna per-pagina come fa per canonical/hreflang. Risultato: le pagine EN/FR/ES
// mostrano og:locale=it_IT (sbagliato solo per l'anteprima social/WhatsApp/Facebook/LinkedIn,
// NON influenza indicizzazione Google né canonical, che restano corretti).
// Fix: agganciamo il filtro nativo Yoast 'wpseo_locale' alla lingua corrente WPML.
add_filter('wpseo_locale', function ($locale) {
    if (!function_exists('apply_filters')) {
        return $locale;
    }
    $current_lang = apply_filters('wpml_current_language', null);
    $map = [
        'it' => 'it_IT',
        'en' => 'en_US',
        'fr' => 'fr_FR',
        'es' => 'es_ES',
    ];
    if ($current_lang && isset($map[$current_lang])) {
        return $map[$current_lang];
    }
    return $locale;
}, 20);
// === END FIX 2026-09-10 marco — og:locale WPML ===

// === BEGIN 2026-10-14 ticket #625 [TEMA WA-TRACCIAMENTO] — bottoni WhatsApp: codice rif. TOA-xxxxx + invio dati click (gclid/UTM) al CRM ===
// Script globale (tutte le pagine, anche landing Ads che chiamano wp_footer): intercetta ogni link wa.me verso i nostri 2 numeri,
// aggiunge ' (rif. TOA-XXXXX)' in coda al testo gia' precompilato e manda i dati del click a actions/wa-click.php (CRM).
// Espone window.toaWaUrl(url) per i window.open dei form e window.toaAttr globale (cookie first-touch toa_ft sin dall'atterraggio).
add_action('wp_footer', function() { ?>
<script>
/* #625 — tracciamento WhatsApp: codice rif. TOA-xxxxx + invio dati click (gclid/UTM) al CRM.
   Globale su tutte le pagine (anche landing Ads): crea il cookie first-touch toa_ft all'atterraggio. */
(function(){
  var WA_CLICK_URL = 'https://toagency.it/crm_toagency/actions/wa-click.php';
  var NUM = {'393518468516':'casting','393517899225':'aziende'};
  var AL = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';
  // FIX 2026-10-29 marco (ticket 756): pagine dove scrivono i talent/crew (anche con prefisso lingua /en/ /fr/ /es/)
  var TALENT_PAGE = /^\/(?:(?:en|fr|es)\/)?(?:registrati-talent|registrati-crew|talent-self-edit|crew-self-edit|collabora|become-model|registrazione-talenti|candidat[^\/]*|casting[^\/]*|category\/casting)(?:\/|$)/i;
  var GREET = {it:'Ciao, vengo dal sito TOAgency',en:"Hi, I'm visiting from the TOAgency website",fr:'Bonjour, je viens du site TOAgency',es:'Hola, vengo del sitio web de TOAgency'};

  // Attribuzione: stessa logica di /form-b2b/ (gclid/UTM last-touch, landing/referrer first-touch, cookie 90gg)
  window.toaAttr = window.toaAttr || function() {
    try {
      var qs = new URLSearchParams(location.search);
      var keys = ['gclid','gbraid','wbraid','utm_source','utm_medium','utm_campaign','utm_term','utm_content'];
      var now = {};
      keys.forEach(function(k){ var val = qs.get(k); if (val) now[k] = val.slice(0,255); });
      var ck = (document.cookie.split('; ').filter(function(c){ return c.indexOf('toa_ft=') === 0; })[0] || '');
      var ft = null;
      if (ck) { try { ft = JSON.parse(decodeURIComponent(ck.split('=')[1])); } catch(e) {} }
      if (!ft) {
        ft = Object.assign({}, now);
        ft.landing_page = location.href.slice(0,500);
        ft.referrer = (document.referrer || '').slice(0,500);
        ft.first_touch_at = new Date().toISOString().slice(0,19).replace('T',' ');
        var d = new Date(); d.setDate(d.getDate() + 90);
        document.cookie = 'toa_ft=' + encodeURIComponent(JSON.stringify(ft)) + '; expires=' + d.toUTCString() + '; path=/; SameSite=Lax';
      }
      Object.keys(now).forEach(function(k){ ft[k] = now[k]; });
      return ft;
    } catch(e) { return {}; }
  };
  try { window.toaAttr(); } catch(e) {}

  // FIX 2026-12-15 (#1244) — nuovo clic su un annuncio: il click id va anche nel cookie toa_ft. Prima il cookie si scriveva solo
  // alla prima visita: chi conosceva già il sito e cambiava pagina dopo l'annuncio perdeva il gclid (fonte «SEO» o «Diretto»).
  // landing_page, referrer e first_touch_at restano quelli della prima visita. Un clic nuovo sostituisce quello vecchio.
  try {
    var qs = new URLSearchParams(location.search);
    if (qs.get('gclid') || qs.get('gbraid') || qs.get('wbraid')) {
      var ft = window.toaAttr(), exp = new Date();
      ['gclid','gbraid','wbraid','utm_source','utm_medium','utm_campaign','utm_term','utm_content'].forEach(function(k){
        var val = qs.get(k);
        if (val) { ft[k] = val.slice(0,255); } else { delete ft[k]; }
      });
      exp.setDate(exp.getDate() + 90);
      var cv = encodeURIComponent(JSON.stringify(ft));
      if (cv.length > 3800) { ft.landing_page = (ft.landing_page || '').split('?')[0]; ft.referrer = (ft.referrer || '').split('?')[0]; cv = encodeURIComponent(JSON.stringify(ft)); }
      document.cookie = 'toa_ft=' + cv + '; expires=' + exp.toUTCString() + '; path=/; SameSite=Lax';
    }
  } catch(e) {}

  function newRif() {
    var b = [], i, s = 'TOA-';
    try { var u = new Uint8Array(5); (window.crypto || window.msCrypto).getRandomValues(u); for (i = 0; i < 5; i++) b.push(u[i]); }
    catch(e) { b = []; for (i = 0; i < 5; i++) b.push(Math.floor(Math.random() * 256)); }
    for (i = 0; i < 5; i++) s += AL.charAt(b[i] & 31);
    return s;
  }

  function send(o) {
    try {
      var s = JSON.stringify(o);
      if (navigator.sendBeacon) { navigator.sendBeacon(WA_CLICK_URL, s); }
      else if (window.fetch) { fetch(WA_CLICK_URL, {method:'POST', body:s, keepalive:true, headers:{'Content-Type':'text/plain'}}).catch(function(){}); }
    } catch(e) {}
  }

  // Riceve un link wa.me verso i nostri numeri e restituisce lo stesso link col codice in coda al testo
  // (+ beacon al CRM). Link verso altri numeri o non-WhatsApp: restituiti identici.
  window.toaWaUrl = function(url) {
    try {
      var m = /^https?:\/\/wa\.me\/(393518468516|393517899225)(?:[\/?#]|$)/i.exec(url || '');
      if (!m) return url;
      var hi = url.indexOf('#'), hash = hi > -1 ? url.slice(hi) : '', rest = hi > -1 ? url.slice(0, hi) : url;
      var qi = rest.indexOf('?'), base = qi > -1 ? rest.slice(0, qi) : rest, query = qi > -1 ? rest.slice(qi + 1) : '';
      var num = m[1];
      // FIX 2026-10-29 marco (ticket 756): sulle pagine dei talent/crew ogni link WhatsApp va al numero casting (Amelia), mai al numero di Marco
      if (num === '393517899225' && TALENT_PAGE.test(location.pathname)) { num = '393518468516'; base = base.replace('393517899225', '393518468516'); }
      var text = new URLSearchParams(query).get('text') || '';
      text = text.replace(/\s*\(rif\. TOA-[A-Z0-9]{5}\)\s*$/, '');
      if (!text) { var l = (document.documentElement.lang || 'it').slice(0,2).toLowerCase(); text = GREET[l] || GREET.it; }
      var rif = newRif();
      var o = {};
      var at = (typeof window.toaAttr === 'function') ? window.toaAttr() : {};
      Object.keys(at).forEach(function(k){ o[k] = at[k]; });
      var fb = new URLSearchParams(location.search).get('fbclid');
      if (fb) o.fbclid = fb.slice(0,255);
      o.rif = rif; o.numero = NUM[num]; o.pagina = location.href.slice(0,500);
      send(o);
      window.toaLastRif = rif;
      return base + '?text=' + encodeURIComponent(text + ' (rif. ' + rif + ')') + hash;
    } catch(e) { return url; }
  };

  // #1124 — landing Ads (/lp/): i link mailto: ricevono l'oggetto precompilato «Richiesta preventivo – rif. TOA-xxxxx»
  // con lo stesso tipo di codice dei pulsanti WhatsApp; il click (gclid/UTM) va al CRM con lo stesso beacon.
  // Il CRM collega l'email in arrivo leggendo il codice TOA-xxxxx dall'oggetto. Fuori da /lp/ i mailto restano identici.
  var SUBJ = {it:'Richiesta preventivo \u2013 rif. ',en:'Quote request \u2013 ref. ',fr:'Demande de devis \u2013 r\u00e9f. ',es:'Solicitud de presupuesto \u2013 ref. '};
  window.toaMailUrl = function(url) {
    try {
      if (!/^mailto:/i.test(url || '') || !/\/lp\//.test(location.pathname)) return url;
      var hi = url.indexOf('#'), hash = hi > -1 ? url.slice(hi) : '', rest = hi > -1 ? url.slice(0, hi) : url;
      var qi = rest.indexOf('?'), base = qi > -1 ? rest.slice(0, qi) : rest, query = qi > -1 ? rest.slice(qi + 1) : '';
      var qp = new URLSearchParams(query);
      qp.delete('subject');
      var l = (document.documentElement.lang || 'it').slice(0,2).toLowerCase();
      var rif = newRif();
      var o = {};
      var at = (typeof window.toaAttr === 'function') ? window.toaAttr() : {};
      Object.keys(at).forEach(function(k){ o[k] = at[k]; });
      var fb = new URLSearchParams(location.search).get('fbclid');
      if (fb) o.fbclid = fb.slice(0,255);
      o.rif = rif; o.numero = 'aziende'; o.canale = 'email'; o.pagina = location.href.slice(0,500);
      send(o);
      window.toaLastRif = rif;
      var rest2 = qp.toString().replace(/\+/g, '%20');
      return base + '?subject=' + encodeURIComponent((SUBJ[l] || SUBJ.it) + rif) + (rest2 ? '&' + rest2 : '') + hash;
    } catch(e) { return url; }
  };

  function onClick(e) {
    try {
      var a = e.target && e.target.closest ? e.target.closest('a[href]') : null;
      if (!a) return;
      var h = a.getAttribute('href');
      if (!h) return;
      if (h.indexOf('wa.me/') > -1) {
        var n = window.toaWaUrl(h);
        if (n !== h) a.setAttribute('href', n);
      } else if (h.slice(0,7).toLowerCase() === 'mailto:') {
        var m = window.toaMailUrl(h);
        if (m !== h) a.setAttribute('href', m);
      }
    } catch(x) {}
  }
  document.addEventListener('click', onClick, true);
  document.addEventListener('auxclick', onClick, true);
})();
</script>
<?php }, 1);
// === END 2026-10-14 ticket #625 ===
