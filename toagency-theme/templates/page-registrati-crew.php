<?php
/**
 * Template Name: Registrazione Crew
 * v3.0 — 28 Aprile 2026
 *
 * Path: /wp-content/themes/toagency-theme/templates/page-registrati-crew.php
 */

toa_component('header');
$__l = function_exists('toa_current_lang') ? toa_current_lang() : 'it';
if (!in_array($__l, array('it','en','fr','es'))) $__l = 'it';

if (!function_exists('_ht_crew')) {
    function _ht_crew($strings) {
        global $__l;
        return esc_html(isset($strings[$__l]) ? $strings[$__l] : $strings['it']);
    }
}
function _ht_crew_raw($strings) {
    global $__l;
    return isset($strings[$__l]) ? $strings[$__l] : $strings['it'];
}

// FIX 2026-10-14 marco (ticket #622): solo i ruoli REALI del CRM (lib/ruoli_prove.php, decisione Marco 13/10):
// tolti "Parrucchiere" (doppione di Hairstylist) e "Altro"; tolto anche Fashion journalist/Copywriter (Marco 14/10: non e' un ruolo TOAgency);
// aggiunti cameriere, barman, autista, interprete. Nomi e icone li mette toa-ruoli.js dal CRM: le etichette
// qui sotto si vedono solo se il CRM non risponde. min_age: staff eventi e tecnici 18+ (lib/ruoli.php).
$CREW_CATEGORIES = array(
    array('code'=>'fotografo','min_age'=>16,'label'=>array('it'=>'Fotografo','en'=>'Photographer','fr'=>'Photographe','es'=>'Fotógrafo')),
    array('code'=>'videomaker','min_age'=>16,'label'=>array('it'=>'Videomaker','en'=>'Videomaker','fr'=>'Vidéaste','es'=>'Videomaker')),
    array('code'=>'makeup_artist','min_age'=>16,'label'=>array('it'=>'Make-Up Artist','en'=>'Make-Up Artist','fr'=>'Maquilleur','es'=>'Maquillador')),
    array('code'=>'hairstylist','min_age'=>16,'label'=>array('it'=>'Parrucchiere / Hairstylist','en'=>'Hairstylist','fr'=>'Coiffeur','es'=>'Peluquero')),
    array('code'=>'stylist','min_age'=>16,'label'=>array('it'=>'Stylist','en'=>'Stylist','fr'=>'Styliste','es'=>'Estilista')),
    array('code'=>'fashion_designer','min_age'=>16,'label'=>array('it'=>'Fashion Designer','en'=>'Fashion Designer','fr'=>'Créateur de mode','es'=>'Diseñador de moda')),
    array('code'=>'content_creator','min_age'=>16,'label'=>array('it'=>'Content Creator','en'=>'Content Creator','fr'=>'Créateur de contenu','es'=>'Creador de contenido')),
    array('code'=>'art_director','min_age'=>16,'label'=>array('it'=>'Art Director','en'=>'Art Director','fr'=>'Directeur artistique','es'=>'Director de arte')),
    array('code'=>'postproduzione','min_age'=>16,'label'=>array('it'=>'Postproduzione','en'=>'Photo Post-Production','fr'=>'Post-production','es'=>'Postproducción')),
    array('code'=>'video_editing','min_age'=>16,'label'=>array('it'=>'Video Editing','en'=>'Video Editing','fr'=>'Montage vidéo','es'=>'Edición de vídeo')),
    array('code'=>'social_media','min_age'=>16,'label'=>array('it'=>'Social Media Manager','en'=>'Social Media Manager','fr'=>'Community manager','es'=>'Social Media Manager')),
    array('code'=>'cantante','min_age'=>16,'label'=>array('it'=>'Cantante','en'=>'Singer','fr'=>'Chanteur / Chanteuse','es'=>'Cantante')), // NUOVO 2026-10-14 marco
    array('code'=>'intrattenitore','min_age'=>16,'label'=>array('it'=>'Intrattenitore / Cabaret','en'=>'Entertainer / Comedian','fr'=>'Animateur / Humoriste','es'=>'Animador / Cómico')), // NUOVO 2026-10-14 marco
    array('code'=>'dj','min_age'=>16,'label'=>array('it'=>'DJ','en'=>'DJ','fr'=>'DJ','es'=>'DJ')),
    array('code'=>'tecnico_luci','min_age'=>18,'label'=>array('it'=>'Tecnico Luci','en'=>'Lighting Technician','fr'=>'Technicien lumière','es'=>'Técnico iluminación')),
    array('code'=>'tecnico_suono','min_age'=>18,'label'=>array('it'=>'Tecnico Audio','en'=>'Sound Technician','fr'=>'Technicien son','es'=>'Técnico de sonido')),
    array('code'=>'cameriere','min_age'=>18,'label'=>array('it'=>'Cameriere/a','en'=>'Waiter','fr'=>'Serveur','es'=>'Camarero')),
    array('code'=>'bartender','min_age'=>18,'label'=>array('it'=>'Barman/Barlady','en'=>'Bartender','fr'=>'Barman','es'=>'Barman')),
    array('code'=>'runner','min_age'=>18,'label'=>array('it'=>'Runner','en'=>'Runner','fr'=>'Runner','es'=>'Runner')),
    array('code'=>'autista','min_age'=>18,'label'=>array('it'=>'Autista','en'=>'Driver','fr'=>'Chauffeur','es'=>'Conductor')),
    array('code'=>'security','min_age'=>18,'label'=>array('it'=>'Steward di sicurezza','en'=>'Door & access steward','fr'=>'Agent de contrôle d\'accès','es'=>'Control de accesos')),
    array('code'=>'interprete','min_age'=>18,'label'=>array('it'=>'Interprete','en'=>'Interpreter','fr'=>'Interprète','es'=>'Intérprete')),
);

$LIVELLI = array(
    array('code'=>'amatoriale','label'=>array('it'=>'Amatoriale','en'=>'Amateur','fr'=>'Amateur','es'=>'Amateur')),
    array('code'=>'studente','label'=>array('it'=>'Studente','en'=>'Student','fr'=>'Étudiant','es'=>'Estudiante')),
    array('code'=>'semi-pro','label'=>array('it'=>'Semi-professionista','en'=>'Semi-pro','fr'=>'Semi-pro','es'=>'Semi-profesional')),
    array('code'=>'professionista','label'=>array('it'=>'Professionista','en'=>'Professional','fr'=>'Professionnel','es'=>'Profesional')),
);

$theme_uri = get_stylesheet_directory_uri();
?>
<!-- TOA-CREW-FORM-V3 -->
<link rel="stylesheet" href="<?php echo esc_url($theme_uri . '/assets/crew-form.css'); ?>?v=3.0">
<link rel="stylesheet" href="<?php echo esc_url($theme_uri . '/assets/toa-ruoli.css'); ?>?v=20261014r1"><!-- ticket #622 -->
<script>window.toaThemeUri = "<?php echo esc_js($theme_uri); ?>";</script>

<section class="toa-crew-wrap">

    <div class="toa-crew-eyebrow"><?php echo _ht_crew(array('it'=>'Lavora con TOA','en'=>'Work with TOA','fr'=>'Travailler avec TOA','es'=>'Trabaja con TOA')); ?></div>
    <h1 class="toa-crew-title"><?php echo _ht_crew(array('it'=>'Registrati come Crew','en'=>'Register as Crew','fr'=>'Inscris-toi en tant que Crew','es'=>'Regístrate como Crew')); ?></h1>
    <p class="toa-crew-subtitle"><?php echo _ht_crew(array(
        'it'=>'Fotografi, videomaker, makeup artist, stylist e tutti i professionisti dietro la fotocamera.',
        'en'=>'Photographers, videomakers, makeup artists, stylists and every pro behind the camera.',
        'fr'=>'Photographes, vidéastes, maquilleurs, stylistes et tous les pros derrière la caméra.',
        'es'=>'Fotógrafos, videomakers, maquilladores, estilistas.',
    )); ?></p>

    <!-- Banner valutazione staff -->
    <div class="toa-crew-info-banner">
        ✨ <?php echo wp_kses(_ht_crew_raw(array(
            'it'=>'Il tuo profilo verrà valutato dal nostro staff TOAgency. <strong>Una volta approvato</strong> sarà visibile alle aziende che cercano professionisti come te.',
            'en'=>'Your profile will be reviewed by our TOAgency staff. <strong>Once approved</strong> it will be visible to companies looking for professionals like you.',
            'fr'=>'Ton profil sera évalué par notre équipe TOAgency. <strong>Une fois approuvé</strong>, il sera visible aux entreprises.',
            'es'=>'Tu perfil será evaluado por nuestro equipo TOAgency. <strong>Una vez aprobado</strong> será visible a las empresas.',
        )), array('strong'=>array(),'b'=>array(),'em'=>array(),'i'=>array(),'br'=>array())); ?>
    </div>

    <form id="toaCrewForm" novalidate enctype="multipart/form-data">

        <div class="toa-crew-progress">
            <div class="toa-crew-progress-step active" data-step="1"></div>
            <div class="toa-crew-progress-step" data-step="2"></div>
            <div class="toa-crew-progress-step" data-step="3"></div>
            <div class="toa-crew-progress-step" data-step="4"></div>
        </div>

        <!-- ═════ STEP 1 — Chi sei ═════ -->
        <div class="toa-crew-step active" data-step="1">
            <h3><?php echo _ht_crew(array('it'=>'Chi sei','en'=>'Who you are','fr'=>'Qui es-tu','es'=>'Quién eres')); ?></h3>
            <p class="toa-crew-step-help"><?php echo _ht_crew(array('it'=>'Iniziamo con i tuoi dati base.','en'=>'Basic info first.','fr'=>'Infos de base.','es'=>'Datos básicos.')); ?></p>

            <div class="toa-crew-field-row">
                <div class="toa-crew-field">
                    <label class="toa-crew-label"><?php echo _ht_crew(array('it'=>'Nome','en'=>'First name','fr'=>'Prénom','es'=>'Nombre')); ?> <span class="req">*</span></label>
                    <input type="text" name="nome" class="toa-crew-input" required autocomplete="given-name">
                    <div class="toa-crew-error-msg"></div>
                </div>
                <div class="toa-crew-field">
                    <label class="toa-crew-label"><?php echo _ht_crew(array('it'=>'Cognome','en'=>'Last name','fr'=>'Nom','es'=>'Apellido')); ?> <span class="req">*</span></label>
                    <input type="text" name="cognome" class="toa-crew-input" required autocomplete="family-name">
                    <div class="toa-crew-error-msg"></div>
                </div>
            </div>

            <div class="toa-crew-field">
                <label class="toa-crew-label">Email <span class="req">*</span></label>
                <input type="email" name="email" class="toa-crew-input" required autocomplete="email">
                <div class="toa-crew-error-msg"></div>
            </div>

            <!-- Telefono con prefisso -->
            <div class="toa-crew-field">
                <label class="toa-crew-label"><?php echo _ht_crew(array('it'=>'Telefono','en'=>'Phone','fr'=>'Téléphone','es'=>'Teléfono')); ?> <span class="req">*</span></label>
                <div class="toa-crew-phone-group">
                    <div class="toa-crew-customselect toa-crew-customselect-compact searchable" id="toaCrewPhonePrefix">
                        <input type="hidden" name="tel_paese_code" value="IT">
                        <div class="toa-crew-customselect-trigger">
                            <span class="toa-crew-customselect-label">🇮🇹 +39</span>
                        </div>
                        <div class="toa-crew-customselect-search"><input type="text" placeholder="<?php echo _ht_crew(array('it'=>'Cerca paese...','en'=>'Search country...','fr'=>'Rechercher un pays...','es'=>'Buscar país...')); ?>"></div>
                        <div class="toa-crew-customselect-options"></div>
                    </div>
                    <input type="tel" name="telefono" class="toa-crew-input" required autocomplete="tel" placeholder="333 1234567">
                </div>
                <div class="toa-crew-error-msg"></div>
            </div>

            <div class="toa-crew-field">
                <label class="toa-crew-label"><?php echo _ht_crew(array('it'=>'Data di nascita','en'=>'Date of birth','fr'=>'Date de naissance','es'=>'Fecha de nacimiento')); ?> <span class="req">*</span></label>
                <input type="date" name="data_nascita" class="toa-crew-input" required>
                <div class="toa-crew-error-msg"></div>
            </div>

            <div class="toa-crew-age-block" id="toaCrewAgeBlock">
                <strong><?php echo _ht_crew(array('it'=>'Età non sufficiente','en'=>'Age not sufficient','fr'=>'Âge insuffisant','es'=>'Edad insuficiente')); ?></strong>
                <?php echo _ht_crew(array(
                    'it'=>'Per registrarti come crew devi avere almeno 16 anni.',
                    'en'=>'You must be at least 16.',
                    'fr'=>'Tu dois avoir au moins 16 ans.',
                    'es'=>'Debes tener al menos 16 años.',
                )); ?>
            </div>

            <!-- Sezione genitore -->
            <div class="toa-crew-genitore" id="toaCrewGenitore">
                <h4>👨‍👩‍👧 <?php echo _ht_crew(array('it'=>'Sei minorenne','en'=>'Underage','fr'=>'Mineur','es'=>'Menor')); ?></h4>
                <p><?php echo _ht_crew(array(
                    'it'=>'Avendo meno di 18 anni, abbiamo bisogno di un genitore o tutore legale che confermi via email.',
                    'en'=>'Under 18: we need a parent\'s confirmation by email.',
                    'fr'=>'Mineur : un parent doit confirmer.',
                    'es'=>'Menor: un padre/madre debe confirmar.',
                )); ?></p>
                <div class="toa-crew-field-row">
                    <div class="toa-crew-field">
                        <label class="toa-crew-label"><?php echo _ht_crew(array('it'=>'Nome genitore','en'=>'Parent first name','fr'=>'Prénom parent','es'=>'Nombre padre')); ?> <span class="req">*</span></label>
                        <input type="text" name="genitore_nome" class="toa-crew-input">
                    </div>
                    <div class="toa-crew-field">
                        <label class="toa-crew-label"><?php echo _ht_crew(array('it'=>'Cognome genitore','en'=>'Parent last name','fr'=>'Nom parent','es'=>'Apellido padre')); ?> <span class="req">*</span></label>
                        <input type="text" name="genitore_cognome" class="toa-crew-input">
                    </div>
                </div>
                <div class="toa-crew-field-row">
                    <div class="toa-crew-field">
                        <label class="toa-crew-label">Email <span class="req">*</span></label>
                        <input type="email" name="genitore_email" class="toa-crew-input">
                    </div>
                    <div class="toa-crew-field">
                        <label class="toa-crew-label"><?php echo _ht_crew(array('it'=>'Telefono','en'=>'Phone','fr'=>'Téléphone','es'=>'Teléfono')); ?> <span class="req">*</span></label>
                        <input type="tel" name="genitore_telefono" class="toa-crew-input">
                    </div>
                </div>
            </div>

            <div class="toa-crew-actions">
                <span></span>
                <button type="button" class="toa-crew-btn toa-crew-btn-primary" data-go="2"><?php echo _ht_crew(array('it'=>'Continua','en'=>'Continue','fr'=>'Continuer','es'=>'Continuar')); ?> →</button>
            </div>
        </div>

        <!-- ═════ STEP 2 — Dove vivi ═════ -->
        <div class="toa-crew-step" data-step="2">
            <h3><?php echo _ht_crew(array('it'=>'Dove vivi','en'=>'Where you live','fr'=>'Où tu vis','es'=>'Dónde vives')); ?></h3>
            <p class="toa-crew-step-help"><?php echo _ht_crew(array('it'=>'Indicaci la tua residenza. Se hai un domicilio diverso ti chiederemo anche quello.','en'=>'Tell us your residence.','fr'=>'Indique ta résidence.','es'=>'Indícanos tu residencia.')); ?></p>

            <!-- RESIDENZA -->
            <div class="toa-crew-field">
                <label class="toa-crew-label"><?php echo _ht_crew(array('it'=>'Nazione di residenza','en'=>'Country of residence','fr'=>'Pays de résidence','es'=>'País de residencia')); ?> <span class="req">*</span></label>
                <div class="toa-crew-customselect searchable" id="toaCrewNation">
                    <input type="hidden" name="res_nation" value="">
                    <div class="toa-crew-customselect-trigger"><span class="toa-crew-customselect-label">—</span></div>
                    <div class="toa-crew-customselect-search"><input type="text" placeholder="<?php echo _ht_crew(array('it'=>'Cerca paese...','en'=>'Search country...','fr'=>'Rechercher un pays...','es'=>'Buscar país...')); ?>"></div>
                    <div class="toa-crew-customselect-options"></div>
                </div>
                <div class="toa-crew-error-msg"></div>
            </div>

            <div class="toa-crew-field-row">
                <div class="toa-crew-field" id="toaCrewProvinceWrap">
                    <label class="toa-crew-label"><?php echo _ht_crew(array('it'=>'Provincia','en'=>'Province','fr'=>'Région','es'=>'Provincia')); ?> <span class="req">*</span></label>
                    <div class="toa-crew-customselect searchable" id="toaCrewProvince">
                        <input type="hidden" name="res_provincia" value="">
                        <div class="toa-crew-customselect-trigger"><span class="toa-crew-customselect-label"><?php echo _ht_crew(array('it'=>'Seleziona provincia...','en'=>'Select province...','fr'=>'Sélectionne...','es'=>'Selecciona...')); ?></span></div>
                        <div class="toa-crew-customselect-search"><input type="text" placeholder="<?php echo _ht_crew(array('it'=>'Cerca...','en'=>'Search...','fr'=>'Rechercher...','es'=>'Buscar...')); ?>"></div>
                        <div class="toa-crew-customselect-options"></div>
                    </div>
                    <div class="toa-crew-error-msg"></div>
                </div>
                <div class="toa-crew-field" id="toaCrewCityWrap">
                    <!-- Container 1: Typeahead per Italia (visibile di default) -->
                    <div class="city-typeahead">
                        <label class="toa-crew-label"><?php echo _ht_crew(array('it'=>'Città / Comune','en'=>'City','fr'=>'Ville','es'=>'Ciudad')); ?> <span class="req">*</span></label>
                        <input type="text" name="res_city_name" class="toa-crew-input" autocomplete="off" placeholder="<?php echo _ht_crew(array('it'=>'Inizia a digitare...','en'=>'Type...','fr'=>'Tape...','es'=>'Empieza...')); ?>">
                        <input type="hidden" name="res_city_code">
                        <div class="toa-crew-error-msg"></div>
                    </div>
                    <!-- Container 2: Select per FR/ES/CH/GB (nascosto di default) -->
                    <div class="city-select" style="display:none;">
                        <label class="toa-crew-label"><?php echo _ht_crew(array('it'=>'Area / Città','en'=>'Area / City','fr'=>'Zone / Ville','es'=>'Área / Ciudad')); ?> <span class="req">*</span></label>
                        <div class="toa-crew-customselect">
                            <input type="hidden" name="res_city_code">
                            <input type="hidden" name="res_city_name">
                            <div class="toa-crew-customselect-trigger"><span class="toa-crew-customselect-label"><?php echo _ht_crew(array('it'=>'Seleziona...','en'=>'Select...','fr'=>'Sélectionne...','es'=>'Selecciona...')); ?></span></div>
                            <div class="toa-crew-customselect-options"></div>
                        </div>
                        <div class="toa-crew-error-msg"></div>
                    </div>
                    <!-- Container 3: Free text per resto del mondo (nascosto di default) -->
                    <div class="city-free" style="display:none;">
                        <label class="toa-crew-label"><?php echo _ht_crew(array('it'=>'Città','en'=>'City','fr'=>'Ville','es'=>'Ciudad')); ?> <span class="req">*</span></label>
                        <input type="text" name="res_city_name" class="toa-crew-input" placeholder="Es. New York, Tokyo, ...">
                        <input type="hidden" name="res_city_code">
                        <div class="toa-crew-error-msg"></div>
                    </div>
                    <?php /* 2026-08-26 (TEMA-AREE-GEOGRAFICHE) — Container 4: tutti gli altri paesi.
                             Tendina città grandi (dato PUBBLICO -> res_provincia) + posto preciso a
                             mano (PRIVATO -> res_city_name). Stesso pattern del form talent. */ ?>
                    <div class="city-area" style="display:none;">
                        <label class="toa-crew-label"><?php echo _ht_crew(array('it'=>'Città grande più vicina','en'=>'Nearest major city','fr'=>'Grande ville la plus proche','es'=>'Ciudad grande más cercana')); ?> <span class="req">*</span></label>
                        <div class="toa-crew-customselect searchable" id="toaCrewArea">
                            <input type="hidden" name="res_area_city" value="">
                            <div class="toa-crew-customselect-trigger"><span class="toa-crew-customselect-label"><?php echo _ht_crew(array('it'=>'Seleziona...','en'=>'Select...','fr'=>'Sélectionne...','es'=>'Selecciona...')); ?></span></div>
                            <div class="toa-crew-customselect-search"><input type="text" placeholder="<?php echo _ht_crew(array('it'=>'Cerca...','en'=>'Search...','fr'=>'Chercher...','es'=>'Buscar...')); ?>"></div>
                            <div class="toa-crew-customselect-options"></div>
                        </div>
                        <div class="toa-crew-error-msg"></div>
                        <label class="toa-crew-label" style="margin-top:14px;"><?php echo _ht_crew(array('it'=>'Dove vivi esattamente','en'=>'Where you actually live','fr'=>'Où tu vis exactement','es'=>'Dónde vives exactamente')); ?> <span class="req">*</span></label>
                        <input type="text" name="res_city_name" class="toa-crew-input" autocomplete="off" placeholder="<?php echo _ht_crew(array('it'=>'Es. Podolsk','en'=>'E.g. Podolsk','fr'=>'Ex. Podolsk','es'=>'Ej. Podolsk')); ?>">
                        <input type="hidden" name="res_city_code">
                        <p class="toa-crew-step-help"><?php echo _ht_crew(array(
                            'it'=>'Resta privato: sul sito pubblico mostriamo solo la città grande scelta sopra.',
                            'en'=>'This stays private: the public site only shows the major city picked above.',
                            'fr'=>'Reste privé : le site public n\'affiche que la grande ville choisie ci-dessus.',
                            'es'=>'Queda privado: en el sitio público solo mostramos la ciudad grande elegida arriba.'
                        )); ?></p>
                        <div class="toa-crew-error-msg"></div>
                    </div>
                </div>
            </div>

            <!-- Toggle domicilio -->
            <div class="toa-crew-field">
                <label class="toa-crew-label"><?php echo _ht_crew(array('it'=>'Il tuo domicilio coincide con la residenza?','en'=>'Same domicile as residence?','fr'=>'Domicile = résidence ?','es'=>'¿Domicilio = residencia?')); ?></label>
                <div class="toa-crew-toggle-group" id="toaCrewDomCoincideGroup">
                    <input type="hidden" name="dom_coincide" value="1">
                    <div class="toa-crew-toggle active" data-value="1"><?php echo _ht_crew(array('it'=>'Sì','en'=>'Yes','fr'=>'Oui','es'=>'Sí')); ?></div>
                    <div class="toa-crew-toggle" data-value="0"><?php echo _ht_crew(array('it'=>'No, diverso','en'=>'No, different','fr'=>'Non','es'=>'No')); ?></div>
                </div>
            </div>

            <!-- Box domicilio diverso -->
            <div class="toa-crew-domicilio-box" id="toaCrewDomicilioBox" style="display:none;">
                <div class="toa-crew-domicilio-info">
                    📍 <?php echo _ht_crew(array(
                        'it'=>'Sarai informato dei casting di entrambi i luoghi (residenza + domicilio).',
                        'en'=>'You will be informed of castings in both locations.',
                        'fr'=>'Tu seras informé des castings dans les deux zones.',
                        'es'=>'Serás informado de castings en ambas zonas.',
                    )); ?>
                </div>

                <div class="toa-crew-field">
                    <label class="toa-crew-label"><?php echo _ht_crew(array('it'=>'Nazione di domicilio','en'=>'Country of domicile','fr'=>'Pays domicile','es'=>'País domicilio')); ?> <span class="req">*</span></label>
                    <div class="toa-crew-customselect searchable" id="toaCrewDomNation">
                        <input type="hidden" name="dom_nation" value="">
                        <div class="toa-crew-customselect-trigger"><span class="toa-crew-customselect-label">—</span></div>
                        <div class="toa-crew-customselect-search"><input type="text" placeholder="<?php echo _ht_crew(array('it'=>'Cerca...','en'=>'Search...','fr'=>'Rechercher...','es'=>'Buscar...')); ?>"></div>
                        <div class="toa-crew-customselect-options"></div>
                    </div>
                </div>

                <div class="toa-crew-field-row">
                    <div class="toa-crew-field" id="toaCrewDomProvinceWrap">
                        <label class="toa-crew-label"><?php echo _ht_crew(array('it'=>'Provincia','en'=>'Province','fr'=>'Région','es'=>'Provincia')); ?> <span class="req">*</span></label>
                        <div class="toa-crew-customselect searchable" id="toaCrewDomProvince">
                            <input type="hidden" name="dom_provincia" value="">
                            <div class="toa-crew-customselect-trigger"><span class="toa-crew-customselect-label">—</span></div>
                            <div class="toa-crew-customselect-search"><input type="text" placeholder="<?php echo _ht_crew(array('it'=>'Cerca...','en'=>'Search...','fr'=>'Rechercher...','es'=>'Buscar...')); ?>"></div>
                            <div class="toa-crew-customselect-options"></div>
                        </div>
                    </div>
                    <div class="toa-crew-field" id="toaCrewDomCityWrap">
                        <!-- Container 1: Typeahead per Italia -->
                        <div class="city-typeahead">
                            <label class="toa-crew-label"><?php echo _ht_crew(array('it'=>'Città / Comune','en'=>'City','fr'=>'Ville','es'=>'Ciudad')); ?> <span class="req">*</span></label>
                            <input type="text" name="dom_city_name" class="toa-crew-input" autocomplete="off" placeholder="<?php echo _ht_crew(array('it'=>'Inizia a digitare...','en'=>'Type...','fr'=>'Tape...','es'=>'Empieza...')); ?>">
                            <input type="hidden" name="dom_city_code">
                            <div class="toa-crew-error-msg"></div>
                        </div>
                        <!-- Container 2: Select per FR/ES/CH/GB -->
                        <div class="city-select" style="display:none;">
                            <label class="toa-crew-label"><?php echo _ht_crew(array('it'=>'Area / Città','en'=>'Area / City','fr'=>'Zone / Ville','es'=>'Área / Ciudad')); ?> <span class="req">*</span></label>
                            <div class="toa-crew-customselect">
                                <input type="hidden" name="dom_city_code">
                                <input type="hidden" name="dom_city_name">
                                <div class="toa-crew-customselect-trigger"><span class="toa-crew-customselect-label"><?php echo _ht_crew(array('it'=>'Seleziona...','en'=>'Select...','fr'=>'Sélectionne...','es'=>'Selecciona...')); ?></span></div>
                                <div class="toa-crew-customselect-options"></div>
                            </div>
                            <div class="toa-crew-error-msg"></div>
                        </div>
                        <!-- Container 3: Free text -->
                        <div class="city-free" style="display:none;">
                            <label class="toa-crew-label"><?php echo _ht_crew(array('it'=>'Città','en'=>'City','fr'=>'Ville','es'=>'Ciudad')); ?> <span class="req">*</span></label>
                            <input type="text" name="dom_city_name" class="toa-crew-input" placeholder="Es. New York, Tokyo, ...">
                            <input type="hidden" name="dom_city_code">
                            <div class="toa-crew-error-msg"></div>
                        </div>
                        <?php /* 2026-08-26 (TEMA-AREE-GEOGRAFICHE) — stesso blocco tendina+posto preciso
                                 applicato al DOMICILIO. */ ?>
                        <div class="city-area" style="display:none;">
                            <label class="toa-crew-label"><?php echo _ht_crew(array('it'=>'Città grande più vicina','en'=>'Nearest major city','fr'=>'Grande ville la plus proche','es'=>'Ciudad grande más cercana')); ?> <span class="req">*</span></label>
                            <div class="toa-crew-customselect searchable" id="toaCrewDomArea">
                                <input type="hidden" name="dom_area_city" value="">
                                <div class="toa-crew-customselect-trigger"><span class="toa-crew-customselect-label"><?php echo _ht_crew(array('it'=>'Seleziona...','en'=>'Select...','fr'=>'Sélectionne...','es'=>'Selecciona...')); ?></span></div>
                                <div class="toa-crew-customselect-search"><input type="text" placeholder="<?php echo _ht_crew(array('it'=>'Cerca...','en'=>'Search...','fr'=>'Chercher...','es'=>'Buscar...')); ?>"></div>
                                <div class="toa-crew-customselect-options"></div>
                            </div>
                            <div class="toa-crew-error-msg"></div>
                            <label class="toa-crew-label" style="margin-top:14px;"><?php echo _ht_crew(array('it'=>'Dove vivi esattamente','en'=>'Where you actually live','fr'=>'Où tu vis exactement','es'=>'Dónde vives exactamente')); ?> <span class="req">*</span></label>
                            <input type="text" name="dom_city_name" class="toa-crew-input" autocomplete="off" placeholder="<?php echo _ht_crew(array('it'=>'Es. Podolsk','en'=>'E.g. Podolsk','fr'=>'Ex. Podolsk','es'=>'Ej. Podolsk')); ?>">
                            <input type="hidden" name="dom_city_code">
                            <div class="toa-crew-error-msg"></div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="toa-crew-actions">
                <button type="button" class="toa-crew-btn toa-crew-btn-ghost" data-go="1">← <?php echo _ht_crew(array('it'=>'Indietro','en'=>'Back','fr'=>'Retour','es'=>'Atrás')); ?></button>
                <button type="button" class="toa-crew-btn toa-crew-btn-primary" data-go="3"><?php echo _ht_crew(array('it'=>'Continua','en'=>'Continue','fr'=>'Continuer','es'=>'Continuar')); ?> →</button>
            </div>
        </div>

        <!-- ═════ STEP 3 — Cosa fai ═════ -->
        <div class="toa-crew-step" data-step="3">
            <h3><?php echo _ht_crew(array('it'=>'Cosa sai fare?','en'=>'What can you do?','fr'=>'Qu’est-ce que tu sais faire ?','es'=>'¿Qué sabes hacer?')); /* FIX 2026-10-14 marco (#622) */ ?></h3>
            <p class="toa-crew-step-help"><?php echo _ht_crew(array('it'=>'Tocca tutti i lavori che sai fare: puoi sceglierne quanti vuoi.','en'=>'Tap every job you can do: pick as many as you like.','fr'=>'Touche tous les métiers que tu sais faire : autant que tu veux.','es'=>'Toca todos los trabajos que sabes hacer: los que quieras.')); ?></p>

            <div class="toa-crew-field">
                <label class="toa-crew-label"><?php echo _ht_crew(array('it'=>'Categorie','en'=>'Categories','fr'=>'Catégories','es'=>'Categorías')); ?> <span class="req">*</span></label>
                <div class="toa-crew-categories" id="toaCrewCategories">
                    <?php foreach ($CREW_CATEGORIES as $cat): ?>
                        <label class="toa-crew-category-chip" data-min-age="<?php echo (int)$cat['min_age']; ?>">
                            <input type="checkbox" name="categorie[]" value="<?php echo esc_attr($cat['code']); ?>">
                            <?php echo esc_html(_ht_crew_raw($cat['label'])); ?>
                            <?php if ($cat['min_age'] >= 18): ?><span class="age-badge">18+</span><?php endif; ?>
                        </label>
                    <?php endforeach; ?>
                </div>
                <div class="toa-crew-error-msg"></div>
            </div>

            <div class="toa-crew-field-row">
                <div class="toa-crew-field">
                    <label class="toa-crew-label"><?php echo _ht_crew(array('it'=>'Da che anno lavori?','en'=>'Working since (year)','fr'=>'Depuis quelle année ?','es'=>'¿Desde qué año trabajas?')); ?></label>
                    <input type="number" name="anno_inizio_attivita" class="toa-crew-input" min="1950" max="<?php echo (int)date('Y'); ?>" placeholder="es. 2019">
                </div>
                <div class="toa-crew-field">
                    <label class="toa-crew-label"><?php echo _ht_crew(array('it'=>'Livello','en'=>'Level','fr'=>'Niveau','es'=>'Nivel')); ?></label>
                    <div class="toa-crew-customselect">
                        <input type="hidden" name="livello" value="amatoriale">
                        <div class="toa-crew-customselect-trigger">
                            <span class="toa-crew-customselect-label"><?php echo _ht_crew($LIVELLI[0]['label']); ?></span>
                        </div>
                        <div class="toa-crew-customselect-options">
                            <?php foreach ($LIVELLI as $i => $l): ?>
                                <div class="toa-crew-customselect-option <?php echo $i===0?'selected':''; ?>" data-value="<?php echo esc_attr($l['code']); ?>"><?php echo _ht_crew($l['label']); ?></div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            </div>

            <div class="toa-crew-field-row">
                <div class="toa-crew-field">
                    <label class="toa-crew-label" id="toaCrewPivaLabel"><?php echo _ht_crew(array('it'=>'Hai Partita IVA?','en'=>'Have a VAT number?','fr'=>'TVA ?','es'=>'¿IVA?')); ?></label>
                    <div class="toa-crew-toggle-group">
                        <input type="hidden" name="ha_piva" value="0">
                        <div class="toa-crew-toggle active" data-value="0"><?php echo _ht_crew(array('it'=>'No','en'=>'No','fr'=>'Non','es'=>'No')); ?></div>
                        <div class="toa-crew-toggle" data-value="1"><?php echo _ht_crew(array('it'=>'Sì','en'=>'Yes','fr'=>'Oui','es'=>'Sí')); ?></div>
                    </div>
                    <div class="toa-crew-conditional">
                        <input type="text" name="partita_iva" class="toa-crew-input" placeholder="Partita IVA" maxlength="20">
                        <input type="number" name="anno_partita_iva" class="toa-crew-input" min="1950" max="<?php echo (int)date('Y'); ?>" placeholder="<?php echo _ht_crew(array('it'=>'Anno apertura P.IVA','en'=>'Year VAT opened','fr'=>'Année ouverture TVA','es'=>'Año alta IVA')); ?>" style="margin-top:8px;">
                    </div>
                </div>
                <div class="toa-crew-field">
                    <label class="toa-crew-label"><?php echo _ht_crew(array('it'=>'Sei automunito?','en'=>'Have a car?','fr'=>'Voiture ?','es'=>'¿Coche?')); ?></label>
                    <div class="toa-crew-toggle-group">
                        <input type="hidden" name="automunito" value="0">
                        <div class="toa-crew-toggle active" data-value="0"><?php echo _ht_crew(array('it'=>'No','en'=>'No','fr'=>'Non','es'=>'No')); ?></div>
                        <div class="toa-crew-toggle" data-value="1"><?php echo _ht_crew(array('it'=>'Sì','en'=>'Yes','fr'=>'Oui','es'=>'Sí')); ?></div>
                    </div>
                </div>
            </div>

            <div class="toa-crew-field">
                <label class="toa-crew-label">Portfolio (link sito web, Behance, Drive)</label>
                <input type="url" name="portfolio_url" class="toa-crew-input" placeholder="https://">
            </div>

            <div class="toa-crew-field-row">
                <div class="toa-crew-field">
                    <label class="toa-crew-label">Instagram</label>
                    <input type="text" name="instagram" class="toa-crew-input" placeholder="@username">
                </div>
                <div class="toa-crew-field">
                    <label class="toa-crew-label">TikTok</label>
                    <input type="text" name="tiktok" class="toa-crew-input" placeholder="@username">
                </div>
            </div>

            <div class="toa-crew-field-row">
                <div class="toa-crew-field">
                    <label class="toa-crew-label">YouTube</label>
                    <input type="url" name="youtube" class="toa-crew-input" placeholder="https://youtube.com/@...">
                </div>
                <div class="toa-crew-field"></div>
            </div>

            <div class="toa-crew-field">
                <label class="toa-crew-label"><?php echo _ht_crew(array('it'=>'Bio / Presentazione','en'=>'Bio / About you','fr'=>'Bio / Présentation','es'=>'Bio / Presentación')); ?></label>
                <textarea name="bio" id="toaCrewBio" class="toa-crew-input" rows="4" maxlength="800" placeholder="<?php echo esc_attr(_ht_crew_raw(array('it'=>'Racconta chi sei e i 2-3 lavori più importanti che hai fatto.','en'=>'Tell us who you are and your 2-3 most important jobs.','fr'=>'Dis-nous qui tu es et tes 2-3 missions les plus importantes.','es'=>'Cuéntanos quién eres y tus 2-3 trabajos más importantes.'))); ?>"></textarea>
                <div id="toaCrewBioCounter" style="font-size:12px;color:#9ca3af;margin-top:4px;">0 / 800</div>
                <?php // #646: aiuto in più per DJ e tecnici, visibile solo se il ruolo è scelto (crew-form.js) ?>
                <p class="toa-crew-step-help" data-hint-ruoli="dj" style="display:none;margin-top:8px;"><?php echo _ht_crew(array('it'=>'DJ: carica un video mentre suoni.','en'=>'DJ? Add a video of you playing a set.','fr'=>'DJ ? Ajoute une vidéo de toi aux platines.','es'=>'¿Eres DJ? Sube un vídeo pinchando.')); ?></p>
                <p class="toa-crew-step-help" data-hint-ruoli="tecnico_luci tecnico_suono" style="display:none;margin-top:8px;"><?php echo _ht_crew(array('it'=>'Tecnici: nella bio racconta eventi, impianti e ruoli in cui hai lavorato.','en'=>'Technician? Use your bio to list the events, rigs and roles you have worked on.','fr'=>'Technicien ? Détaille dans la bio tes événements, installations et postes.','es'=>'¿Eres técnico? Cuenta en la bio en qué eventos, equipos y puestos has trabajado.')); ?></p>
                <?php /* ticket #710: bio guidata + CV solo per bartender/cameriere/autista (il blocco si mostra da solo) */ require_once get_template_directory() . '/inc/crew-cv.php'; toa_crew_cv_render('reg', $__l); ?>
                <div class="toa-crew-error-msg" id="toaCvErr"></div>
                <script>(function(){var t=document.getElementById('toaCrewBio'),c=document.getElementById('toaCrewBioCounter');if(!t||!c)return;function u(){var n=t.value.length;c.textContent=n+' / 800'+(n<150?' \u00b7 consigliati almeno 150':'');c.style.color=(n>0&&n<150)?'#f59e0b':'#9ca3af';}t.addEventListener('input',u);u();})();</script>
            </div>

            <div class="toa-crew-actions">
                <button type="button" class="toa-crew-btn toa-crew-btn-ghost" data-go="2">← <?php echo _ht_crew(array('it'=>'Indietro','en'=>'Back','fr'=>'Retour','es'=>'Atrás')); ?></button>
                <button type="button" class="toa-crew-btn toa-crew-btn-primary" data-go="4"><?php echo _ht_crew(array('it'=>'Continua','en'=>'Continue','fr'=>'Continuer','es'=>'Continuar')); ?> →</button>
            </div>
        </div>

        <!-- ═════ STEP 4 — Foto profilo + Portfolio ═════ -->
        <div class="toa-crew-step" data-step="4">
            <h3><?php echo _ht_crew(array('it'=>'Foto e portfolio','en'=>'Photo & portfolio','fr'=>'Photo et portfolio','es'=>'Foto y portfolio')); ?></h3>

            <!-- Foto profilo -->
            <div class="toa-crew-upload-section">
                <h5>👤 <?php echo _ht_crew(array('it'=>'Foto profilo','en'=>'Profile photo','fr'=>'Photo de profil','es'=>'Foto de perfil')); ?> <span class="req">*</span></h5>
                <p class="toa-crew-step-help"><?php echo _ht_crew(array('it'=>'Una foto chiara del tuo viso. Sarà la tua immagine pubblica.','en'=>'A clear photo of your face.','fr'=>'Photo claire de ton visage.','es'=>'Foto clara de tu cara.')); ?></p>
                <div class="toa-crew-dropzone toa-crew-dropzone-small" id="toaCrewProfileDrop">
                    <div class="toa-crew-dropzone-icon">👤</div>
                    <div class="toa-crew-dropzone-text"><strong><?php echo _ht_crew(array('it'=>'Clicca','en'=>'Click','fr'=>'Clique','es'=>'Clic')); ?></strong> <?php echo _ht_crew(array('it'=>'per caricare','en'=>'to upload','fr'=>'pour charger','es'=>'para subir')); ?></div>
                    <div class="toa-crew-dropzone-hint">JPG, PNG • <?php /* TASK hardening-upload-crew 2026-06-04 marco */ echo _ht_crew(array('it'=>'Carica le tue foto: le ottimizziamo noi automaticamente','en'=>'Upload your photos: we optimize them automatically','fr'=>'Charge tes photos : on les optimise automatiquement','es'=>'Sube tus fotos: las optimizamos automáticamente')); ?></div>
                    <input type="file" id="toaCrewProfileInput" accept="image/*" style="display:none;">
                </div>
                <div class="toa-crew-profile-thumb" id="toaCrewProfileThumb"></div>
            </div>

            <!-- Disclaimer -->
            <div class="toa-crew-disclaimer">
                <h4>⚠️ <?php echo _ht_crew(array('it'=>'IMPORTANTE — Cosa NON puoi caricare','en'=>'IMPORTANT — What NOT to upload','fr'=>'IMPORTANT','es'=>'IMPORTANTE')); ?></h4>
                <p><?php echo _ht_crew(array(
                    'it'=>'Il tuo portfolio sarà visibile ai clienti TOAgency in modalità anonima. Per proteggere la tua identità, le foto/video NON devono contenere:',
                    'en'=>'Your portfolio is shown anonymously. Files must NOT contain:',
                    'fr'=>'Portfolio visible anonymement. Les fichiers ne doivent PAS contenir :',
                    'es'=>'Portfolio anónimo. Los archivos NO deben contener:',
                )); ?></p>
                <ul class="toa-crew-no-list">
                    <li><?php echo _ht_crew(array('it'=>'Watermark, firme, loghi (es. "© Luca Rossi")','en'=>'Watermarks, signatures','fr'=>'Filigranes, signatures','es'=>'Marcas, firmas')); ?></li>
                    <li><?php echo _ht_crew(array('it'=>'Email, telefoni, link a social','en'=>'Emails, phones, social links','fr'=>'Emails, téléphones','es'=>'Emails, teléfonos')); ?></li>
                    <li><?php echo _ht_crew(array('it'=>'Nome o cognome visibili','en'=>'Visible name','fr'=>'Nom visible','es'=>'Nombre visible')); ?></li>
                    <li><?php echo _ht_crew(array('it'=>'URL o handle Instagram/TikTok','en'=>'URLs or handles','fr'=>'URL pseudos','es'=>'URL usuarios')); ?></li>
                    <li><?php echo _ht_crew(array('it'=>'Loghi di altri brand/agenzie','en'=>'Other brand logos','fr'=>'Logos d\'autres marques','es'=>'Logos de otras marcas')); ?></li>
                </ul>
                <p style="color:rgba(255,255,255,0.85);"><?php echo _ht_crew(array(
                    'it'=>'I clienti potranno contattarti SOLO tramite TOAgency.',
                    'en'=>'Clients reach you ONLY via TOAgency.',
                    'fr'=>'Contact UNIQUEMENT via TOAgency.',
                    'es'=>'Contacto SOLO vía TOAgency.',
                )); ?></p>
            </div>

            <!-- 2026-07-26 — Tema portfolio (album_ruolo): visibile solo se il crew ha scelto 2+ categorie in step 3 -->
            <div class="toa-crew-field" id="toaCrewTemaField" style="display:none;">
                <label class="toa-crew-label">🏷️ <?php echo _ht_crew(array('it'=>'A quale categoria appartengono queste foto/video?','en'=>'Which category do these photos/videos belong to?','fr'=>'À quelle catégorie appartiennent ces photos/vidéos ?','es'=>'¿A qué categoría pertenecen estas fotos/vídeos?')); ?></label>
                <div class="toa-crew-customselect" id="toaCrewTemaSelect">
                    <input type="hidden" id="toaCrewTemaValue" value="">
                    <div class="toa-crew-customselect-trigger">
                        <span class="toa-crew-customselect-label"><?php echo _ht_crew(array('it'=>'Generale','en'=>'General','fr'=>'Général','es'=>'General')); ?></span>
                    </div>
                    <div class="toa-crew-customselect-options" id="toaCrewTemaOptions">
                        <div class="toa-crew-customselect-option selected" data-value=""><?php echo _ht_crew(array('it'=>'Generale','en'=>'General','fr'=>'Général','es'=>'General')); ?></div>
                    </div>
                </div>
                <div class="toa-crew-step-help"><?php echo _ht_crew(array('it'=>'Hai scelto più categorie: se carichi foto/video di ambiti diversi, seleziona quella giusta prima di ogni caricamento.','en'=>'You picked several categories: if you upload photos/videos from different areas, pick the right one before each upload.','fr'=>'Tu as choisi plusieurs catégories : si tu charges des photos/vidéos de domaines différents, choisis la bonne avant chaque envoi.','es'=>'Elegiste varias categorías: si subes fotos/vídeos de áreas distintas, elige la correcta antes de cada subida.')); ?></div>
            </div>

            <!-- Foto portfolio -->
            <div class="toa-crew-upload-section">
                <h5>📷 <?php echo _ht_crew(array('it'=>'Foto del tuo lavoro','en'=>'Photos of your work','fr'=>'Photos de ton travail','es'=>'Fotos de tu trabajo')); ?></h5>
                <div class="toa-crew-upload-counter" id="toaCrewPhotosCounter"><strong>0</strong> / 15</div>
                <div class="toa-crew-dropzone" id="toaCrewPhotosDrop">
                    <div class="toa-crew-dropzone-icon">⬆️</div>
                    <div class="toa-crew-dropzone-text"><strong><?php echo _ht_crew(array('it'=>'Clicca','en'=>'Click','fr'=>'Clique','es'=>'Clic')); ?></strong> <?php echo _ht_crew(array('it'=>'o trascina qui le foto','en'=>'or drag photos','fr'=>'ou glisse','es'=>'o arrastra')); ?></div>
                    <div class="toa-crew-dropzone-hint">JPG, PNG • <?php /* TASK hardening-upload-crew 2026-06-04 marco */ echo _ht_crew(array('it'=>'Carica le tue foto: le ottimizziamo noi automaticamente','en'=>'Upload your photos: we optimize them automatically','fr'=>'Charge tes photos : on les optimise automatiquement','es'=>'Sube tus fotos: las optimizamos automáticamente')); ?></div>
                    <input type="file" id="toaCrewPhotosInput" accept="image/*" multiple style="display:none;">
                </div>
                <div class="toa-crew-thumbs" id="toaCrewPhotosThumbs"></div>
            </div>

            <!-- Video portfolio -->
            <div class="toa-crew-upload-section">
                <h5>🎬 <?php echo _ht_crew(array('it'=>'Video del tuo lavoro','en'=>'Videos','fr'=>'Vidéos','es'=>'Vídeos')); ?></h5>
                <div class="toa-crew-upload-counter" id="toaCrewVideosCounter"><strong>0</strong> / 6</div>
                <div class="toa-crew-dropzone" id="toaCrewVideosDrop">
                    <div class="toa-crew-dropzone-icon">⬆️</div>
                    <div class="toa-crew-dropzone-text"><strong><?php echo _ht_crew(array('it'=>'Clicca','en'=>'Click','fr'=>'Clique','es'=>'Clic')); ?></strong> <?php echo _ht_crew(array('it'=>'o trascina qui i video','en'=>'or drag videos','fr'=>'ou glisse','es'=>'o arrastra')); ?></div>
                    <div class="toa-crew-dropzone-hint">MP4 • <?php echo _ht_crew(array('it'=>'max 50MB per file · i file .MOV vengono rifiutati, converti prima in MP4','en'=>'max 50MB · .MOV files are rejected, convert to MP4 first','fr'=>'max 50MB · les fichiers .MOV sont refusés, convertis en MP4','es'=>'max 50MB · los archivos .MOV se rechazan, conviértelos a MP4 antes')); ?></div>
                    <input type="file" id="toaCrewVideosInput" accept="video/*" multiple style="display:none;">
                </div>
                <div class="toa-crew-thumbs" id="toaCrewVideosThumbs"></div>
                <div class="toa-crew-dropzone-hint" style="margin-top:8px;">🎬 <?php echo _ht_crew(array('it'=>'Troppo pesante? Esportalo a 720p o mandalo su WhatsApp.','en'=>'Too big? Export at 720p or send it on WhatsApp.','fr'=>'Trop lourd ? Exporte en 720p ou envoie sur WhatsApp.','es'=>'¿Muy pesado? Expórtalo a 720p o mándalo por WhatsApp.')); ?> <a href="https://wa.me/393518468516?text=<?php echo rawurlencode(_ht_crew_raw(array('it'=>'Ciao, vi invio il mio video per la mia scheda crew TOAgency','en'=>'Hi, I am sending my video for my TOAgency crew profile','fr'=>'Bonjour, je vous envoie ma vidéo pour ma fiche crew TOAgency','es'=>'Hola, os envío mi vídeo para mi ficha crew TOAgency'))); ?>" target="_blank" rel="noopener" style="color:#25D366;font-weight:700;text-decoration:none;white-space:nowrap;">📲 WhatsApp</a></div>
            </div>

            <!-- Conferma upload -->
            <div class="toa-crew-field" style="margin-top: 26px;">
                <label class="toa-crew-checkbox">
                    <input type="checkbox" name="disclaimer_consent" value="1" required>
                    <span><?php echo _ht_crew(array(
                        'it'=>'Confermo che le mie foto/video non contengono firme, watermark, contatti o riferimenti riconducibili a me.',
                        'en'=>'I confirm files don\'t contain signatures or contacts.',
                        'fr'=>'Je confirme l\'absence de signatures.',
                        'es'=>'Confirmo que no hay firmas ni contactos.',
                    )); ?></span>
                </label>
                <div class="toa-crew-error-msg"></div>
            </div>

            <div class="toa-crew-field">
                <label class="toa-crew-checkbox">
                    <input type="checkbox" name="gdpr_consent" value="1" required>
                    <span><?php echo _ht_crew(array('it'=>'Ho letto e accetto la privacy policy.','en'=>'I accept the privacy policy.','fr'=>'J\'accepte la politique.','es'=>'Acepto la política.')); ?> <a href="/privacy-policy/" target="_blank">Privacy</a></span>
                </label>
                <div class="toa-crew-error-msg"></div>
            </div>

            <!-- ═════════ CONSENSO PUBBLICAZIONE IMMAGINI (legge 633/41 + GDPR) ═════════ -->
            <div class="toa-crew-field" style="background:rgba(200,255,0,0.04);border:1px solid rgba(200,255,0,0.2);border-radius:14px;padding:18px;margin-top:20px;">
                <label class="toa-crew-checkbox" style="align-items:flex-start;">
                    <input type="checkbox" name="pubblicazione_immagini_consent" value="1" id="toaCrewPubblicazione" required style="margin-top:6px;">
                    <span style="font-size:0.88rem;line-height:1.55;">
                        <strong style="color:#c8ff00;display:block;margin-bottom:6px;">📸 <?php echo _ht_crew(array(
                            'it'=>'Consenso alla pubblicazione delle immagini',
                            'en'=>'Consent to image publication',
                            'fr'=>'Consentement à la publication des images',
                            'es'=>'Consentimiento para la publicación de imágenes',
                        )); ?></strong>
                        <?php echo _ht_crew(array(
                            'it'=>'Acconsento alla pubblicazione delle mie foto e video da parte di TOAgency sui propri canali ufficiali (sito web toagency.it, profili social, presentazioni a clienti aziendali, materiali promozionali) per finalità di promozione professionale e visibilità del mio profilo crew. Posso revocare questo consenso in qualsiasi momento scrivendo a info@toagency.it; la rimozione delle immagini dai canali gestiti da TOAgency avverrà entro 30 giorni dalla richiesta. Riferimenti: Legge 633/1941 art. 96-97, GDPR Reg. UE 2016/679 art. 6-7, art. 10 c.c.',
                            'en'=>'I consent to TOAgency publishing my photos and videos on its official channels (website, social profiles, presentations to corporate clients, promotional materials) for the purposes of professional promotion and visibility of my crew profile. I may revoke this consent at any time by writing to info@toagency.it; image removal from TOAgency-managed channels will occur within 30 days of the request. References: Italian Law 633/1941 art. 96-97, GDPR Reg. EU 2016/679 art. 6-7.',
                            'fr'=>'J\'autorise TOAgency à publier mes photos et vidéos sur ses canaux officiels pour la promotion professionnelle. Je peux révoquer ce consentement à tout moment en écrivant à info@toagency.it.',
                            'es'=>'Autorizo a TOAgency a publicar mis fotos y videos en sus canales oficiales para promoción profesional. Puedo revocar este consentimiento en cualquier momento escribiendo a info@toagency.it.',
                        )); ?>
                        <br><br>
                        <em style="color:rgba(255,255,255,0.55);font-size:0.78rem;">
                            <?php echo _ht_crew(array(
                                'it'=>'✅ Consenso OBBLIGATORIO: senza non comparirai ai clienti e il profilo non sarà pubblicato.',
                                'en'=>'✅ Required consent: without it you will not appear to clients and your profile will not be published.',
                                'fr'=>'✅ Consentement obligatoire : sans lui, tu n’apparaîtras pas aux clients.',
                                'es'=>'✅ Consentimiento obligatorio: sin él no aparecerás ante los clientes.',
                            )); ?>
                        </em>
                    </span>
                </label>
                <div class="toa-crew-error-msg"></div>
            </div>
            <!-- ═════════ FINE CONSENSO PUBBLICAZIONE ═════════ -->
            <!-- NOTIFICHE — opt-in WhatsApp/SMS (facoltativo, NON pre-spuntato) 2026-06-30 marco -->
            <div class="toa-crew-field" style="background:rgba(37,211,102,0.05);border:1px solid rgba(37,211,102,0.25);border-radius:14px;padding:18px;margin-top:20px;">
                <strong style="color:#25D366;display:block;margin-bottom:10px;">📲 <?php echo _ht_crew(array(
                    'it'=>'Ricevi le proposte di lavoro adatte a te',
                    'en'=>'Get the job offers that fit you',
                    'fr'=>'Reçois les offres qui te correspondent',
                    'es'=>'Recibe las propuestas que encajan contigo',
                )); ?></strong>
                <label class="toa-crew-checkbox" style="align-items:flex-start;">
                    <input type="checkbox" name="wa_consent" value="1" style="margin-top:6px;">
                    <span style="font-size:0.88rem;line-height:1.5;"><?php echo _ht_crew(array(
                        'it'=>'Voglio ricevere le proposte urgenti su WhatsApp (il modo più veloce per non perderle).',
                        'en'=>'I want urgent offers on WhatsApp (the fastest way not to miss them).',
                        'fr'=>'Je veux recevoir les offres urgentes sur WhatsApp.',
                        'es'=>'Quiero recibir las propuestas urgentes por WhatsApp.',
                    )); ?></span>
                </label>
                <label class="toa-crew-checkbox" style="align-items:flex-start;margin-top:8px;">
                    <input type="checkbox" name="sms_consent" value="1" style="margin-top:6px;">
                    <span style="font-size:0.88rem;line-height:1.5;"><?php echo _ht_crew(array(
                        'it'=>'Voglio ricevere le proposte anche via SMS.',
                        'en'=>'I also want offers by SMS.',
                        'fr'=>'Je veux aussi recevoir les offres par SMS.',
                        'es'=>'También quiero recibir las propuestas por SMS.',
                    )); ?></span>
                </label>
            </div>



            <div style="position:absolute; left:-9999px; opacity:0;" aria-hidden="true">
                <label>Non compilare<input type="text" name="honeypot_url" tabindex="-1" autocomplete="off"></label>
            </div>

            <div class="toa-crew-actions">
                <button type="button" class="toa-crew-btn toa-crew-btn-ghost" data-go="3">← <?php echo _ht_crew(array('it'=>'Indietro','en'=>'Back','fr'=>'Retour','es'=>'Atrás')); ?></button>
                <button type="submit" class="toa-crew-btn toa-crew-btn-primary" id="toaCrewSubmit">
                    <?php echo _ht_crew(array('it'=>'Invia candidatura','en'=>'Submit','fr'=>'Envoyer','es'=>'Enviar')); ?>
                </button>
            </div>
        </div>

    </form>
</section>

<!-- Modal successo -->
<div class="toa-crew-success" id="toaCrewSuccess" role="dialog" aria-modal="true">
    <div class="toa-crew-success-card">
        <div class="toa-crew-success-icon">✓</div>
        <h2><?php echo _ht_crew(array('it'=>'Candidatura inviata!','en'=>'Submitted!','fr'=>'Envoyé !','es'=>'¡Enviada!')); ?></h2>
        <p><?php echo _ht_crew(array(
            'it'=>'Grazie per esserti registrato come crew.',
            'en'=>'Thank you for registering as crew.',
            'fr'=>'Merci pour ton inscription en tant que crew.',
            'es'=>'Gracias por registrarte como crew.',
        )); ?></p>
        <p class="toa-crew-success-info" id="toaCrewCvNote" hidden></p>
        <div class="toa-crew-success-info">
            ✨ <?php echo _ht_crew(array(
                'it'=>'Il nostro staff valuterà il tuo profilo. Una volta approvato, sarai contattato per opportunità di lavoro.',
                'en'=>'Our staff will review your profile. Once approved, you will be contacted for job opportunities.',
                'fr'=>'Notre équipe examinera ton profil et te contactera pour des opportunités.',
                'es'=>'Nuestro equipo revisará tu perfil y te contactará para oportunidades.',
            )); ?>
        </div>
        <?php // FIX 2026-10-14 marco (ticket #622): Crew → Talent, un percorso non esclude l'altro
        $__reg_talent = array('it'=>'/registrati-talent/','en'=>'/en/register-talent/','fr'=>'/fr/inscription-talent/','es'=>'/es/registrate-como-talent/'); // stessi URL di page-landing-ads.php ?>
        <div class="toa-rt-invito">
            <p><?php echo _ht_crew(array(
                'it'=>'Ti interessa anche lavorare come hostess o steward, comparsa, modello o attore?',
                'en'=>'Would you also like to work as a host or hostess, extra, model or actor?',
                'fr'=>'Tu aimerais aussi travailler comme hôte ou hôtesse, figurant, mannequin ou acteur ?',
                'es'=>'¿Te interesa también trabajar como azafata o azafato, extra, modelo o actor?',
            )); ?></p>
            <a href="<?php echo esc_url($__reg_talent[$__l] ?? $__reg_talent['it']); ?>"><?php echo _ht_crew(array('it'=>'Iscriviti anche come talent →','en'=>'Sign up as talent too →','fr'=>'Inscris-toi aussi comme talent →','es'=>'Inscríbete también como talent →')); ?></a>
        </div>
        <button type="button" class="toa-crew-success-close" id="toaCrewSuccessClose"><?php echo _ht_crew(array('it'=>'Chiudi','en'=>'Close','fr'=>'Fermer','es'=>'Cerrar')); ?></button>
    </div>
</div>

<script src="<?php echo esc_url($theme_uri . '/assets/toa-ruoli.js'); ?>?v=20261014r1" defer></script><!-- ticket #622: ruoli a icone dal CRM -->
<script src="<?php echo esc_url($theme_uri . '/assets/contatti-conferma.js'); ?>?v=20261017r2" defer></script><!-- 2026-10-17 (ticket #665): Ripeti email/telefono + prefisso senza paese predefinito -->
<script src="<?php echo esc_url($theme_uri . '/assets/crew-cv.js'); ?>?v=20261028a1" defer></script><!-- ticket #710 -->
<script src="<?php echo esc_url($theme_uri . '/assets/crew-form.js'); ?>?v=3.8-20261222b" defer></script><!-- 2026-08-26 (TEMA-AREE-GEOGRAFICHE): tendina città grandi paesi esteri, residenza+domicilio; TASK hardening-upload-crew 2026-06-04: bump v per forzare reload JS su prod/CDN -->

<!-- ══════════════════════════════════════════════
     PREFILL — pre-compila campi se l'utente arriva da Student Program
     Sorgenti supportate: ?prefill=BASE64 (dalla pagina /student-program/grazie/)
                          + sessionStorage 'toa_crew_prefill' (fallback)
═══════════════════════════════════════════════ -->
<script>
(function(){
  function getPrefillData(){
    // 1. Da URL parameter ?prefill=BASE64
    try {
      var url = new URL(window.location.href);
      var token = url.searchParams.get('prefill');
      if (token) {
        var b64 = token.replace(/-/g,'+').replace(/_/g,'/');
        // Padding
        while (b64.length % 4) b64 += '=';
        var json = decodeURIComponent(escape(atob(b64)));
        return JSON.parse(json);
      }
    } catch(e) { /* ignora token malformato */ }
    // 2. Fallback: sessionStorage
    try {
      var raw = sessionStorage.getItem('toa_crew_prefill');
      if (raw) return JSON.parse(raw);
    } catch(e){}
    return null;
  }

  function setVal(name, value){
    if (!value) return;
    var el = document.querySelector('[name="' + name + '"]');
    if (!el) return;
    el.value = value;
    // Trigger change/input per eventuali listener del form
    el.dispatchEvent(new Event('input', { bubbles: true }));
    el.dispatchEvent(new Event('change', { bubbles: true }));
  }

  function applyPrefill(){
    var data = getPrefillData();
    if (!data) return;

    // Mappa Student → Crew
    setVal('nome',          data.first_name);
    setVal('cognome',       data.last_name);
    setVal('email',         data.email);
    setVal('telefono',      data.phone);
    setVal('data_nascita',  data.dob);
    setVal('instagram',     data.instagram);
    setVal('tiktok',        data.tiktok);
    setVal('portfolio_url', data.portfolio);

    // Pulisci sessionStorage dopo l'uso (no leak tra sessioni)
    try { sessionStorage.removeItem('toa_crew_prefill'); } catch(e){}

    // Pulisci URL (rimuovi ?prefill=... dalla barra)
    try {
      var clean = window.location.pathname + window.location.hash;
      window.history.replaceState({}, document.title, clean);
    } catch(e){}
  }

  // Aspetta che il form sia presente (lo script crew-form.js è defer)
  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', function(){ setTimeout(applyPrefill, 50); });
  } else {
    setTimeout(applyPrefill, 50);
  }
})();
</script>

<?php toa_component('footer'); ?>
