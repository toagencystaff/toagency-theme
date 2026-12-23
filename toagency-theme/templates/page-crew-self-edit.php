<?php
/**
 * Template Name: Crew Self-Edit
 * v1.0 — 2026-05-19 (S6)
 *
 * Pagina pubblica per il self-edit del crew.
 * URL: /crew-self-edit/?uuid={uuid}&t={token_profilo}
 *
 * Carica dati live da /crm_toagency/actions/crew-self-edit-load.php
 * Submit a /crm_toagency/actions/crew-self-edit-save.php
 *
 * Whitelist (S6 minimo): telefono, email, bio, instagram, tiktok, sito_web.
 * (Foto profilo: NON modificabile da self-edit in S6.)
 */

toa_component('header');

$__l = function_exists('toa_current_lang') ? toa_current_lang() : 'it';
if (!in_array($__l, ['it','en','fr','es'], true)) $__l = 'it';
$_t = function ($a) use ($__l) { return $a[$__l] ?? $a['it']; };

$T = [
    'hero_eyebrow'   => ['it'=>'TOAGENCY/CREW','en'=>'TOAGENCY/CREW','fr'=>'TOAGENCY/CREW','es'=>'TOAGENCY/CREW'],
    'hero_title'     => ['it'=>'Aggiorna i tuoi dati','en'=>'Update your info','fr'=>'Mets à jour tes infos','es'=>'Actualiza tus datos'],
    'hero_subtitle'  => [
        'it'=>'Le modifiche saranno revisionate dal nostro staff prima di andare live.',
        'en'=>'Changes will be reviewed by our staff before going live.',
        'fr'=>'Les modifications seront revues avant publication.',
        'es'=>'Los cambios serán revisados antes de publicarse.',
    ],
    'loading'        => ['it'=>'Caricamento…','en'=>'Loading…','fr'=>'Chargement…','es'=>'Cargando…'],
    'invalid_link'   => ['it'=>'Link non valido o scaduto.','en'=>'Invalid or expired link.','fr'=>'Lien invalide.','es'=>'Enlace inválido.'],
    'pending_msg'    => [
        'it'=>'⏳ Hai già inviato modifiche in attesa di revisione. Ulteriori modifiche le sostituiranno.',
        'en'=>'⏳ You have pending changes waiting for review. New changes will replace them.',
        'fr'=>'⏳ Modifications en attente.',
        'es'=>'⏳ Modificaciones pendientes.',
    ],
    'field_telefono' => ['it'=>'Telefono','en'=>'Phone','fr'=>'Téléphone','es'=>'Teléfono'],
    'field_email'    => ['it'=>'Email','en'=>'Email','fr'=>'Email','es'=>'Email'],
    'field_bio'      => ['it'=>'Bio','en'=>'Bio','fr'=>'Bio','es'=>'Bio'],
    'field_instagram'=> ['it'=>'Instagram','en'=>'Instagram','fr'=>'Instagram','es'=>'Instagram'],
    'field_tiktok'   => ['it'=>'TikTok','en'=>'TikTok','fr'=>'TikTok','es'=>'TikTok'],
    'field_sito_web' => ['it'=>'Sito web','en'=>'Website','fr'=>'Site web','es'=>'Sitio web'],
    'btn_save'       => ['it'=>'Invia modifiche','en'=>'Submit changes','fr'=>'Envoyer','es'=>'Enviar'],
    'btn_saving'     => ['it'=>'Invio in corso…','en'=>'Sending…','fr'=>'Envoi…','es'=>'Enviando…'],
    'success_msg'    => [
        'it'=>'✓ Modifiche inviate. Lo staff le revisiona entro 24h.',
        'en'=>'✓ Changes submitted. Staff will review within 24h.',
        'fr'=>'✓ Modifications envoyées.',
        'es'=>'✓ Cambios enviados.',
    ],
    'no_changes'     => ['it'=>'Nessuna modifica rilevata.','en'=>'No changes detected.','fr'=>'Aucune modification.','es'=>'Sin cambios.'],
    'error_generic'  => ['it'=>'Errore: ','en'=>'Error: ','fr'=>'Erreur: ','es'=>'Error: '],
    'bio_hint'       => ['it'=>'Max 2000 caratteri.','en'=>'Max 2000 characters.','fr'=>'Max 2000.','es'=>'Máx 2000.'],
    'field_livello'  => ['it'=>'Livello','en'=>'Level','fr'=>'Niveau','es'=>'Nivel'],
    'field_anno'     => ['it'=>'Anno inizio attività','en'=>'Year you started','fr'=>'Année de début','es'=>'Año de inicio'],
    'liv_studente'      => ['it'=>'Studente','en'=>'Student','fr'=>'Étudiant','es'=>'Estudiante'],
    'liv_amatoriale'    => ['it'=>'Amatoriale','en'=>'Amateur','fr'=>'Amateur','es'=>'Aficionado'],
    'liv_semipro'       => ['it'=>'Semi-pro','en'=>'Semi-pro','fr'=>'Semi-pro','es'=>'Semi-pro'],
    'liv_professionista'=> ['it'=>'Professionista','en'=>'Professional','fr'=>'Professionnel','es'=>'Profesional'],
    'bio_ph'         => ['it'=>'Racconta chi sei e i 2-3 lavori più importanti che hai fatto.','en'=>'Tell us who you are and your 2-3 most important jobs.','fr'=>'Dis-nous qui tu es et tes 2-3 missions les plus importantes.','es'=>'Cuéntanos quién eres y tus 2-3 trabajos más importantes.'],

    // S6.5-LEGAL — disclaimer foto
    'legal_summary'  => ['it'=>'📋 Leggi disclaimer legale','en'=>'📋 Read legal disclaimer','fr'=>'📋 Lire avis légal','es'=>'📋 Leer aviso legal'],
    'legal_text'     => [
        'it' => "Caricando la foto dichiari sotto la tua responsabilità che:\n\n"
              . "1. SEI IL SOGGETTO RITRATTO o sei autorizzato da chi è ritratto a usarne l'immagine.\n\n"
              . "2. SEI L'AUTORE DELLA FOTO o hai una licenza/autorizzazione valida per usarla. La foto non viola diritti d'autore di terzi.\n\n"
              . "3. NON SONO PRESENTI WATERMARK, firme, loghi, contatti, marchi di altre agenzie o riferimenti che identifichino te o l'autore, in conformità con le linee guida del database TOAgency.\n\n"
              . "4. AUTORIZZI TOAgency a pubblicare la foto sui propri canali ufficiali (sito web, presentazioni a clienti business, materiale promozionale) per finalità di promozione professionale del tuo profilo crew, ai sensi della Legge 633/1941 artt. 96-97 e del GDPR Reg. UE 2016/679 artt. 6-7.\n\n"
              . "5. TRATTAMENTO DATI: i dati e l'immagine saranno trattati esclusivamente per la gestione del profilo crew e la presentazione a clienti aziendali. Maggiori info nella Privacy Policy.\n\n"
              . "6. PUOI REVOCARE questo consenso in qualsiasi momento scrivendo a info@toagency.it (art. 17 GDPR — diritto all'oblio). La rimozione avverrà entro 30 giorni dalla richiesta.",
        'en' => "By uploading the photo you declare under your responsibility that:\n\n"
              . "1. YOU ARE THE SUBJECT shown or you are authorized by the person depicted to use the image.\n\n"
              . "2. YOU ARE THE AUTHOR of the photo or hold a valid license/authorization. The photo does not infringe third-party copyrights.\n\n"
              . "3. NO WATERMARKS, signatures, logos, contacts, other agency marks or identifying references are present, per TOAgency database guidelines.\n\n"
              . "4. YOU AUTHORIZE TOAgency to publish the photo on its official channels (website, business client presentations, promotional materials) for professional crew profile promotion, under Italian Law 633/1941 art. 96-97 and GDPR Reg. EU 2016/679 art. 6-7.\n\n"
              . "5. DATA PROCESSING: data and image will be used only for crew profile management and presentation to corporate clients. See the Privacy Policy.\n\n"
              . "6. YOU MAY REVOKE this consent any time by writing to info@toagency.it (GDPR Art. 17 — right to erasure). Removal within 30 days of request.",
        'fr' => "En téléchargeant la photo, tu déclares sous ta responsabilité que :\n\n"
              . "1. TU ES LE SUJET représenté ou tu es autorisé par la personne représentée à utiliser l'image.\n\n"
              . "2. TU ES L'AUTEUR de la photo ou tu disposes d'une licence/autorisation valide. La photo ne viole aucun droit d'auteur tiers.\n\n"
              . "3. AUCUN FILIGRANE, signature, logo, contact, marque d'autre agence ou référence identifiante n'est présent (lignes directrices du database TOAgency).\n\n"
              . "4. TU AUTORISES TOAgency à publier la photo sur ses canaux officiels (site web, présentations aux clients business, matériel promotionnel) pour la promotion professionnelle du profil crew, conformément à la Loi italienne 633/1941 art. 96-97 et au RGPD UE 2016/679 art. 6-7.\n\n"
              . "5. TRAITEMENT DES DONNÉES : usage exclusif pour la gestion du profil crew et la présentation aux clients corporate. Voir la Politique de confidentialité.\n\n"
              . "6. TU PEUX RÉVOQUER ce consentement à tout moment via info@toagency.it (Art. 17 RGPD — droit à l'oubli). Retrait dans 30 jours.",
        'es' => "Al subir la foto declaras bajo tu responsabilidad que:\n\n"
              . "1. ERES EL SUJETO retratado o estás autorizado por la persona retratada a usar la imagen.\n\n"
              . "2. ERES EL AUTOR de la foto o tienes licencia/autorización válida. La foto no viola derechos de autor de terceros.\n\n"
              . "3. NO HAY MARCAS DE AGUA, firmas, logotipos, contactos, marcas de otras agencias ni referencias identificativas (directrices del database TOAgency).\n\n"
              . "4. AUTORIZAS a TOAgency a publicar la foto en sus canales oficiales (sitio web, presentaciones a clientes corporativos, material promocional) para la promoción profesional del perfil crew, según la Ley italiana 633/1941 art. 96-97 y RGPD UE 2016/679 art. 6-7.\n\n"
              . "5. TRATAMIENTO DE DATOS: uso exclusivo para gestión del perfil crew y presentación a clientes corporativos. Consulta la Política de Privacidad.\n\n"
              . "6. PUEDES REVOCAR este consentimiento escribiendo a info@toagency.it (Art. 17 RGPD — derecho al olvido). Retirada en 30 días.",
    ],
    'legal_consent'  => ['it'=>'Accetto il disclaimer legale qui sopra','en'=>'I accept the legal disclaimer above','fr'=>'J\'accepte l\'avis légal ci-dessus','es'=>'Acepto el aviso legal anterior'],
    'verita_consent' => ['it'=>'Confermo che questa foto rappresenta il mio aspetto attuale','en'=>'I confirm this photo represents my current appearance','fr'=>'Je confirme que cette photo représente mon apparence actuelle','es'=>'Confirmo que esta foto representa mi apariencia actual'],
    'pending_foto'   => [
        'it'=>'⏳ Hai una foto in attesa di approvazione (caricata il %s). Una nuova foto sostituirà quella in attesa.',
        'en'=>'⏳ A photo is pending approval (uploaded %s). A new upload will replace it.',
        'fr'=>'⏳ Une photo est en attente d\'approbation (%s).',
        'es'=>'⏳ Foto pendiente de aprobación (%s).',
    ],
    // 2026-07-26 — Specializzazioni per ruolo (album_temi)
    'temi_label' => ['it'=>'Specializzazioni','en'=>'Specialties','fr'=>'Spécialités','es'=>'Especialidades'],
    'temi_hint'  => [
        'it'=>'Per ogni tuo ruolo, scegli le specializzazioni da mostrare sul tuo profilo pubblico.',
        'en'=>'For each of your roles, choose the specialties to show on your public profile.',
        'fr'=>'Pour chaque rôle, choisis les spécialités à afficher sur ton profil public.',
        'es'=>'Para cada rol, elige las especialidades a mostrar en tu perfil público.',
    ],

    // 2026-08-02 — Livello/esperienza per ruolo (task #18, solo crew con 2+ ruoli)
    'ruoli_label' => ['it'=>'Livello ed esperienza per ruolo','en'=>'Level & experience per role','fr'=>'Niveau et expérience par rôle','es'=>'Nivel y experiencia por rol'],
    'ruoli_hint'  => [
        'it'=>'Hai più ruoli: indica livello e anni di esperienza separatamente per ciascuno.',
        'en'=>'You have multiple roles: set level and years of experience separately for each.',
        'fr'=>'Tu as plusieurs rôles : indique niveau et années d\'expérience pour chacun.',
        'es'=>'Tienes varios roles: indica nivel y años de experiencia por separado para cada uno.',
    ],
    'ruoli_anni_ph' => ['it'=>'Anni','en'=>'Years','fr'=>'Années','es'=>'Años'],
];

$theme_uri = get_stylesheet_directory_uri();
$uuid_get  = $_GET['uuid'] ?? '';
$token_get = $_GET['t']    ?? '';
?>

<style>
.crew-edit-wrap { background:#0a0a0a; color:#fff; min-height:100vh; font-family:'DM Sans','Inter',sans-serif; padding-bottom:80px; }
.crew-edit-hero { padding:48px 24px 24px; text-align:center; border-bottom:1px solid #2a2a2e; }
.crew-edit-hero-eyebrow { color:#c8ff00; font-size:12px; letter-spacing:2px; font-weight:600; margin-bottom:8px; }
.crew-edit-hero-title { font-size:38px; font-weight:800; color:#fff; margin:0; letter-spacing:-0.5px; }
.crew-edit-hero-subtitle { color:#9ca3af; margin-top:10px; max-width:560px; margin-left:auto; margin-right:auto; line-height:1.5; font-size:14px; }
.crew-edit-uuid { font-family:monospace; font-size:12px; color:#6b7280; margin-top:6px; }

.crew-edit-container { max-width:560px; margin:32px auto; padding:0 20px; }
.crew-edit-status { text-align:center; padding:60px 20px; color:#9ca3af; }
.crew-edit-status.error { color:#ef4444; }

.crew-edit-pending-notice { background:rgba(200,255,0,.10); border:1px solid #c8ff00; color:#c8ff00; padding:12px 16px; border-radius:8px; font-size:13px; margin-bottom:24px; }

.crew-edit-form { display:none; }
.crew-edit-form.visible { display:block; }
.crew-edit-field { margin-bottom:18px; }
.crew-edit-label { display:block; font-size:11px; color:#9ca3af; margin-bottom:6px; text-transform:uppercase; letter-spacing:.5px; font-weight:600; }
.crew-edit-input, .crew-edit-textarea { width:100%; background:#1a1a1e; border:1px solid #2a2a2e; color:#fff; padding:11px 13px; border-radius:6px; font-size:14px; font-family:inherit; box-sizing:border-box; transition:border-color .15s; }
.crew-edit-input:focus, .crew-edit-textarea:focus { outline:none; border-color:#c8ff00; }
.crew-edit-textarea { resize:vertical; min-height:90px; }
.crew-edit-hint { font-size:11px; color:#6b7280; margin-top:4px; }
.crew-edit-audio-dj { border:1px solid #c8ff00; border-radius:10px; padding:12px; }  /* 2026-10-09 #586: audio in evidenza per i DJ */
.crew-edit-readonly-name { background:#1a1a1e; border:1px solid #2a2a2e; padding:10px 13px; border-radius:6px; color:#9ca3af; font-size:13px; margin-bottom:12px; }
.crew-edit-readonly-name strong { color:#fff; }

/* S6.5-LEGAL — Disclaimer foto */
.crew-edit-legal-disclaimer { margin:12px 0; background:#1a1a1e; border:1px solid #2a2a2e; border-radius:6px; padding:12px; text-align:left; }
.crew-edit-legal-disclaimer summary { cursor:pointer; color:#c8ff00; font-weight:600; font-size:13px; outline:none; user-select:none; }
.crew-edit-legal-disclaimer summary:hover { color:#dfff66; }
.crew-edit-legal-text { margin-top:12px; font-size:12px; line-height:1.6; color:#d1d5db; max-height:220px; overflow-y:auto; padding:6px 4px; }
.crew-edit-legal-checkbox { display:flex; gap:10px; align-items:flex-start; margin:10px 0; font-size:13px; color:#d1d5db; cursor:pointer; text-align:left; line-height:1.45; }
.crew-edit-legal-checkbox input[type="checkbox"] { margin-top:3px; flex-shrink:0; transform:scale(1.2); cursor:pointer; }
.crew-edit-foto-pending-notice { margin-bottom:10px; padding:8px 10px; background:rgba(200,255,0,.08); border:1px solid rgba(200,255,0,.3); color:#c8ff00; border-radius:6px; font-size:12px; text-align:left; line-height:1.4; }
@media (max-width:520px) { .crew-edit-legal-text { max-height:160px; } }

/* S6.5 — Foto profilo */
.crew-edit-foto-field { margin-bottom:24px; text-align:center; padding:16px; background:#1a1a1e; border:1px solid #2a2a2e; border-radius:8px; }
.crew-edit-foto-label { display:block; font-size:11px; color:#9ca3af; margin-bottom:12px; text-transform:uppercase; letter-spacing:.5px; font-weight:600; }
.crew-edit-foto-preview-wrap { width:160px; height:160px; border-radius:50%; overflow:hidden; background:#0a0a0a; margin:0 auto 12px; position:relative; border:2px solid #2a2a2e; }
.crew-edit-foto-preview-wrap img { width:100%; height:100%; object-fit:cover; }
.crew-edit-foto-placeholder { display:flex; align-items:center; justify-content:center; height:100%; width:100%; font-size:60px; color:#3a3a3e; }
.crew-edit-foto-btn { background:#c8ff00; color:#0a0a0a; padding:10px 20px; border-radius:6px; border:none; cursor:pointer; font-weight:700; font-size:13px; transition:opacity .15s; }
.crew-edit-foto-btn:hover { opacity:.9; }
.crew-edit-foto-btn:disabled { opacity:.5; cursor:not-allowed; }
.crew-edit-foto-hint { font-size:11px; color:#6b7280; margin-top:8px; line-height:1.4; }
.crew-edit-foto-status { font-size:13px; margin-top:10px; min-height:20px; }
.crew-edit-foto-status.ok { color:#c8ff00; }
.crew-edit-foto-status.err { color:#ef4444; }
.crew-edit-foto-status.loading { color:#9ca3af; }
@media (max-width:520px) {
    .crew-edit-foto-preview-wrap { width:130px; height:130px; }
    .crew-edit-foto-placeholder { font-size:48px; }
}

/* 2026-07-26 — Copertina profilo (cover picker) */
.crew-edit-cover-grid { display:grid; grid-template-columns:repeat(4,1fr); gap:8px; margin-top:10px; }
.crew-edit-cover-thumb { position:relative; aspect-ratio:1; border-radius:6px; overflow:hidden; cursor:pointer; border:2px solid transparent; background:#0a0a0a; }
.crew-edit-cover-thumb img { width:100%; height:100%; object-fit:cover; display:block; }
.crew-edit-cover-thumb.selected { border-color:#c8ff00; }
.crew-edit-cover-thumb.selected::after { content:"✓"; position:absolute; top:4px; right:4px; background:#c8ff00; color:#0a0a0a; width:18px; height:18px; border-radius:50%; font-size:12px; font-weight:700; display:flex; align-items:center; justify-content:center; }
.crew-edit-cover-focal { display:flex; gap:8px; margin-top:8px; }
.crew-edit-cover-focal-btn { flex:1; background:#1a1a1e; color:#d1d5db; border:1px solid #2a2a2e; border-radius:6px; padding:8px; font-size:12px; cursor:pointer; font-weight:600; }
.crew-edit-cover-focal-btn.selected { background:#c8ff00; color:#0a0a0a; border-color:#c8ff00; }
@media (max-width:520px) { .crew-edit-cover-grid { grid-template-columns:repeat(3,1fr); } }
/* 2026-10-09 #427 — Foto per ruolo */
.crew-edit-album-grid { display:grid; grid-template-columns:repeat(2,1fr); gap:14px; margin-top:12px; text-align:left; }
.crew-edit-album-item { background:#0f0f12; border:1px solid #2a2a2e; border-radius:8px; padding:8px; }
.crew-edit-album-thumb { position:relative; aspect-ratio:4/3; border-radius:6px; overflow:hidden; background:#0a0a0a; margin-bottom:8px; }
.crew-edit-album-thumb img { width:100%; height:100%; object-fit:cover; display:block; }
.crew-edit-album-pend { position:absolute; left:6px; top:6px; background:rgba(0,0,0,.7); color:#c8ff00; font-size:11px; padding:2px 8px; border-radius:999px; }
.crew-edit-album-item .crew-edit-temi-chip { padding:5px 10px; font-size:12px; }
@media (max-width:520px) { .crew-edit-album-grid { grid-template-columns:1fr; } }
/* 2026-07-26 — Specializzazioni per ruolo (temi) */
.crew-edit-temi-group { margin-top:14px; }
.crew-edit-temi-role { font-size:12px; font-weight:700; color:#c8ff00; text-transform:uppercase; letter-spacing:.04em; margin-bottom:8px; }
.crew-edit-temi-chips { display:flex; flex-wrap:wrap; gap:8px; }
.crew-edit-temi-chip { display:inline-flex; align-items:center; gap:6px; background:#1a1a1e; border:1px solid #2a2a2e; border-radius:999px; padding:7px 14px; font-size:12.5px; color:#d1d5db; cursor:pointer; }
.crew-edit-temi-chip input { width:auto; margin:0; }
.crew-edit-temi-chip.checked { background:rgba(200,255,0,.12); border-color:#c8ff00; color:#c8ff00; font-weight:600; }
/* 2026-08-02 — Livello/esperienza per ruolo (task #18) */
.crew-edit-ruoli-group { margin-bottom:14px; }
.crew-edit-ruoli-row { display:flex; gap:8px; }
.crew-edit-ruoli-row select { flex:2; }
.crew-edit-ruoli-row input[type="number"] { flex:1; }

.crew-edit-actions { margin-top:28px; }
.crew-edit-btn-save { width:100%; background:#c8ff00; color:#0a0a0a; border:none; padding:14px; border-radius:8px; font-size:15px; font-weight:700; cursor:pointer; transition:opacity .15s; }
.crew-edit-btn-save:hover { opacity:.9; }
.crew-edit-btn-save:disabled { opacity:.5; cursor:not-allowed; }

.crew-edit-result { margin-top:18px; padding:14px; border-radius:8px; font-size:14px; text-align:center; }
.crew-edit-result.ok  { background:rgba(200,255,0,.15); color:#c8ff00; border:1px solid rgba(200,255,0,.3); }
.crew-edit-result.err { background:rgba(239,68,68,.15); color:#ef4444; border:1px solid rgba(239,68,68,.3); }

@media (max-width:520px) {
    .crew-edit-hero-title { font-size:28px; }
    .crew-edit-container { padding:0 16px; margin-top:20px; }
}
</style>

<section class="crew-edit-wrap">
    <header class="crew-edit-hero">
        <div class="crew-edit-hero-eyebrow"><?= esc_html($_t($T['hero_eyebrow'])) ?></div>
        <h1 class="crew-edit-hero-title"><?= esc_html($_t($T['hero_title'])) ?></h1>
        <p class="crew-edit-hero-subtitle"><?= esc_html($_t($T['hero_subtitle'])) ?></p>
        <div class="crew-edit-uuid" id="crew-uuid-display"></div>
    </header>

    <div class="crew-edit-container">
        <div id="crew-edit-status" class="crew-edit-status"><?= esc_html($_t($T['loading'])) ?></div>

        <div id="crew-edit-pending" class="crew-edit-pending-notice" style="display:none;"></div>

        <form id="crew-edit-form" class="crew-edit-form" autocomplete="on">
            <div class="crew-edit-readonly-name" id="crew-edit-name-display"></div>

            <!-- S6.5 — Foto profilo upload + S6.5-LEGAL disclaimer -->
            <div class="crew-edit-foto-field">
                <label class="crew-edit-foto-label">📷 Foto profilo</label>
                <div class="crew-edit-foto-preview-wrap">
                    <img id="f-foto-preview" src="" alt="Foto profilo" style="display:none;">
                    <div id="f-foto-placeholder" class="crew-edit-foto-placeholder">👤</div>
                </div>
                <div id="f-foto-pending-notice" class="crew-edit-foto-pending-notice" style="display:none;"></div>

                <details class="crew-edit-legal-disclaimer">
                    <summary><?= esc_html($_t($T['legal_summary'])) ?></summary>
                    <div class="crew-edit-legal-text"><?= nl2br(esc_html($_t($T['legal_text']))) ?></div>
                </details>
                <label class="crew-edit-legal-checkbox">
                    <input type="checkbox" id="f-legal" data-toa-dich="<?= esc_attr($__l) ?>" required>
                    <span><?= esc_html($_t($T['legal_consent'])) ?></span>
                </label>
                <label class="crew-edit-legal-checkbox">
                    <input type="checkbox" id="f-verita" required>
                    <span><?= esc_html($_t($T['verita_consent'])) ?></span>
                </label>

                <input type="file" id="f-foto-input" accept="image/jpeg,image/png,image/webp" style="display:none;">
                <button type="button" id="f-foto-btn" class="crew-edit-foto-btn">📤 Carica/Cambia foto</button>
                <div class="crew-edit-foto-hint">Max 20MB. JPG, PNG o WebP.<br>Ridimensionata automaticamente (max 1600px lato lungo). Approvazione staff entro 24h.</div>
                <div class="crew-edit-foto-status" id="f-foto-status"></div>
            </div>

            <!-- 2026-07-23 — Galleria portfolio (foto + video) self-service -->
            <div class="crew-edit-foto-field">
                <!-- FIX 2026-10-14 marco (ticket #622): arrivo da «Carica la prova» (&album=CODICE): quale ruolo si sta dimostrando -->
                <div id="f-prova-ruolo" class="toa-lav-card manca" style="margin:0 0 12px;" hidden></div>
                <label class="crew-edit-foto-label">🖼️ <?= esc_html($_t(['it'=>'Galleria (foto e video dei tuoi lavori)','en'=>'Gallery (your work photos & videos)','fr'=>'Galerie (photos et vidéos)','es'=>'Galería (fotos y vídeos)'])) ?></label>
                <div class="crew-edit-foto-hint"><?= esc_html($_t(['it'=>'Spunta i due consensi legali qui sopra prima di caricare. Approvazione staff entro 24h.','en'=>'Tick the two legal consents above before uploading. Staff approval within 24h.','fr'=>'Coche les deux consentements ci-dessus avant de charger.','es'=>'Marca los dos consentimientos antes de subir.'])) ?></div>
                <div style="margin-top:10px;">
                    <div class="crew-edit-foto-hint" id="f-portfolio-foto-counter">📷 — / 15</div>
                    <input type="file" id="f-portfolio-foto-input" accept="image/*" multiple style="display:none;">
                    <button type="button" id="f-portfolio-foto-btn" class="crew-edit-foto-btn">📷 <?= esc_html($_t(['it'=>'Aggiungi foto','en'=>'Add photos','fr'=>'Ajouter des photos','es'=>'Añadir fotos'])) ?></button>
                    <div class="crew-edit-foto-status" id="f-portfolio-foto-status"></div>
                </div>
                <div style="margin-top:14px;">
                    <div class="crew-edit-foto-hint" id="f-portfolio-video-counter">🎬 — / 6</div>
                    <input type="file" id="f-portfolio-video-input" accept="video/*" multiple style="display:none;">
                    <button type="button" id="f-portfolio-video-btn" class="crew-edit-foto-btn">🎬 <?= esc_html($_t(['it'=>'Aggiungi video','en'=>'Add videos','fr'=>'Ajouter des vidéos','es'=>'Añadir vídeos'])) ?></button>
                    <div class="crew-edit-foto-status" id="f-portfolio-video-status"></div>
                    <div class="crew-edit-hint" style="margin-top:6px;">🎬 <?= esc_html($_t(['it'=>'Troppo pesante? Esportalo a 720p o mandalo su WhatsApp.','en'=>'Too big? Export at 720p or send it on WhatsApp.','fr'=>'Trop lourd ? Exporte en 720p ou envoie sur WhatsApp.','es'=>'¿Muy pesado? Expórtalo a 720p o mándalo por WhatsApp.'])) ?> <a href="https://wa.me/393518468516?text=<?= rawurlencode($_t(['it'=>'Ciao, vi invio il mio video per la mia scheda crew TOAgency','en'=>'Hi, I am sending my video for my TOAgency crew profile','fr'=>'Bonjour, je vous envoie ma vidéo pour ma fiche crew TOAgency','es'=>'Hola, os envío mi vídeo para mi ficha crew TOAgency'])) ?>" target="_blank" rel="noopener" style="color:#25D366;font-weight:700;text-decoration:none;white-space:nowrap;">📲 WhatsApp</a></div>
                </div>
            </div>

            <!-- ticket #771: ritaglio foto / taglio video dei file della galleria -->
            <div class="crew-edit-foto-field" id="f-ritocco-field" style="display:none;"
                 data-ritaglia="<?= esc_attr($_t(['it'=>'Ritaglia','en'=>'Crop','fr'=>'Recadrer','es'=>'Recortar'])) ?>"
                 data-taglia="<?= esc_attr($_t(['it'=>'Taglia','en'=>'Trim','fr'=>'Couper','es'=>'Cortar'])) ?>">
                <label class="crew-edit-foto-label">✂ <?= esc_html($_t(['it'=>'Sistema foto e video','en'=>'Fix up your photos and videos','fr'=>'Retouche tes photos et vidéos','es'=>'Ajusta tus fotos y vídeos'])) ?></label>
                <div class="crew-edit-foto-hint"><?= esc_html($_t(['it'=>'Ritaglia le foto o accorcia i video già caricati.','en'=>'Crop photos or shorten videos you have already uploaded.','fr'=>'Recadre les photos ou raccourcis les vidéos déjà en ligne.','es'=>'Recorta las fotos o acorta los vídeos que ya has subido.'])) ?></div>
                <div id="f-ritocco-grid" style="display:grid;grid-template-columns:repeat(auto-fill,minmax(110px,1fr));gap:10px;margin-top:10px;"></div>
                <style>.crew-edit-ritocco-item img,.crew-edit-ritocco-item video{width:100%;aspect-ratio:3/4;object-fit:cover;border-radius:8px;background:#000;display:block}.crew-edit-ritocco-item button{width:100%;margin-top:6px;padding:8px 4px;background:#1a1a1e;border:1px solid #2a2a2e;color:#fff;border-radius:8px;font-weight:600;font-size:12px;cursor:pointer}</style>
            </div>

            <!-- 2026-07-26 — Copertina profilo (cover + focal point), popolata via JS da galleria_foto -->
            <div class="crew-edit-foto-field" id="f-cover-field" style="display:none;">
                <label class="crew-edit-foto-label">🎯 <?= esc_html($_t(['it'=>'Copertina profilo','en'=>'Profile cover','fr'=>'Photo de couverture','es'=>'Foto de portada'])) ?></label>
                <div class="crew-edit-foto-hint"><?= esc_html($_t(['it'=>'Scegli quale foto della galleria mostrare come copertina in alto nella tua scheda.','en'=>'Pick which gallery photo to show as the cover at the top of your profile.','fr'=>'Choisis la photo de couverture de ta fiche.','es'=>'Elige la foto de portada de tu ficha.'])) ?></div>
                <div class="crew-edit-cover-grid" id="f-cover-grid"></div>
                <div class="crew-edit-foto-hint" style="margin-top:12px;"><?= esc_html($_t(['it'=>'Inquadratura (se la foto taglia testa o piedi)','en'=>'Framing (if the photo crops head or feet)','fr'=>'Cadrage (si la photo coupe la tête ou les pieds)','es'=>'Encuadre (si la foto corta la cabeza o los pies)'])) ?></div>
                <div class="crew-edit-cover-focal" id="f-cover-focal">
                    <button type="button" class="crew-edit-cover-focal-btn" data-focal="50% 0%"><?= esc_html($_t(['it'=>'Alto','en'=>'Top','fr'=>'Haut','es'=>'Arriba'])) ?></button>
                    <button type="button" class="crew-edit-cover-focal-btn" data-focal="50% 50%"><?= esc_html($_t(['it'=>'Centro','en'=>'Center','fr'=>'Centre','es'=>'Centro'])) ?></button>
                    <button type="button" class="crew-edit-cover-focal-btn" data-focal="50% 100%"><?= esc_html($_t(['it'=>'Basso','en'=>'Bottom','fr'=>'Bas','es'=>'Abajo'])) ?></button>
                </div>
                <div class="crew-edit-foto-status" id="f-cover-status"></div>
            </div>

            <!-- 2026-10-09 #427 — Foto per ruolo (smistamento negli album dei ruoli), popolata via JS da portfolio_album -->
            <div class="crew-edit-foto-field" id="f-album-field" style="display:none;">
                <label class="crew-edit-foto-label">🗂️ <?= esc_html($_t(['it'=>'Foto per ruolo','en'=>'Photos by role','fr'=>'Photos par rôle','es'=>'Fotos por rol'])) ?></label>
                <div class="crew-edit-foto-hint"><?= esc_html($_t(['it'=>'Per ogni foto scegli in quale dei tuoi ruoli mostrarla. Puoi sceglierne più di uno. Se non ne scegli nessuno, la foto resta nella galleria generale.','en'=>'For each photo, choose which of your roles it should appear under. You can pick more than one. If you pick none, the photo stays in your general gallery.','fr'=>'Pour chaque photo, choisis dans quel(s) rôle(s) l’afficher. Tu peux en choisir plusieurs. Si tu n’en choisis aucun, la photo reste dans la galerie générale.','es'=>'Para cada foto, elige en qué rol (o roles) mostrarla. Puedes elegir más de uno. Si no eliges ninguno, la foto queda en la galería general.'])) ?></div>
                <div class="crew-edit-album-grid" id="f-album-grid"></div>
                <div class="crew-edit-foto-status" id="f-album-status"></div>
            </div>

            <!-- 2026-07-26 — Specializzazioni per ruolo (album_temi), popolata via JS da crew-temi.php + ruoli del crew -->
            <div class="crew-edit-foto-field" id="f-temi-field" style="display:none;">
                <label class="crew-edit-foto-label">🏷️ <?= esc_html($_t($T['temi_label'])) ?></label>
                <div class="crew-edit-foto-hint"><?= esc_html($_t($T['temi_hint'])) ?></div>
                <div id="f-temi-groups"></div>
                <div class="crew-edit-foto-status" id="f-temi-status"></div>
            </div>

            <!-- 2026-07-24 — toggle consenso pubblicazione (immediato) -->
            <div class="crew-edit-field" style="background:rgba(200,255,0,0.05); border:1px solid rgba(200,255,0,0.25); border-radius:12px; padding:14px;">
                <label style="display:flex; align-items:center; gap:10px; cursor:pointer;">
                    <input type="checkbox" id="f-consenso" style="width:auto; transform:scale(1.3);">
                    <span style="font-weight:700; color:#c8ff00;"><?= esc_html($_t(['it'=>'Rendi pubblico il mio profilo','en'=>'Make my profile public','fr'=>'Rendre mon profil public','es'=>'Hacer público mi perfil'])) ?></span>
                </label>
                <div class="crew-edit-hint" id="f-consenso-status" style="margin-top:6px;"><?= esc_html($_t(['it'=>'Consenso alla pubblicazione di foto/video sui canali TOAgency: necessario per comparire ai clienti (poi lo staff valida il profilo).','en'=>'Consent to publish your photos/videos on TOAgency channels: required to appear to clients (staff then validates the profile).','fr'=>'Consentement à la publication : nécessaire pour apparaître aux clients (validation staff ensuite).','es'=>'Consentimiento de publicación: necesario para aparecer ante los clientes (luego el staff valida).'])) ?></div>
            </div>
            <div class="crew-edit-field">
                <label class="crew-edit-label"><?= esc_html($_t($T['field_telefono'])) ?></label>
                <input type="tel" id="f-telefono" class="crew-edit-input" autocomplete="tel">
            </div>
            <div class="crew-edit-field">
                <label class="crew-edit-label"><?= esc_html($_t($T['field_email'])) ?></label>
                <input type="email" id="f-email" class="crew-edit-input" autocomplete="email">
            </div>
            <div class="crew-edit-field">
                <label class="crew-edit-label"><?= esc_html($_t($T['field_bio'])) ?></label>
                <textarea id="f-bio" class="crew-edit-textarea" rows="4" maxlength="800" placeholder="<?= esc_attr($_t($T['bio_ph'])) ?>"></textarea>
                <div class="crew-edit-hint"><?= esc_html($_t($T['bio_hint'])) ?></div>
                <div class="crew-edit-hint" id="f-bio-counter">0 / 800</div>
                <?php /* ticket #710: CV allegabile, solo per bartender/cameriere/autista (lo mostra crew-cv.js) */ require_once get_template_directory() . '/inc/crew-cv.php'; toa_crew_cv_render('se', $__l); ?>
            </div>
            <div id="f-livello-singolo-wrap">
                <div class="crew-edit-field">
                    <label class="crew-edit-label"><?= esc_html($_t($T['field_livello'])) ?></label>
                    <select id="f-livello" class="crew-edit-input">
                        <option value="studente"><?= esc_html($_t($T['liv_studente'])) ?></option>
                        <option value="amatoriale"><?= esc_html($_t($T['liv_amatoriale'])) ?></option>
                        <option value="semi-pro"><?= esc_html($_t($T['liv_semipro'])) ?></option>
                        <option value="professionista"><?= esc_html($_t($T['liv_professionista'])) ?></option>
                    </select>
                </div>
                <div class="crew-edit-field">
                    <label class="crew-edit-label"><?= esc_html($_t($T['field_anno'])) ?></label>
                    <input type="number" id="f-anno_inizio_attivita" class="crew-edit-input" min="1950" max="<?= (int)date('Y') ?>" step="1" inputmode="numeric" placeholder="es. 2019">
                </div>
            </div>
            <!-- 2026-08-02 — Livello/esperienza per ruolo (task #18): sostituisce il blocco sopra se il crew ha 2+ ruoli -->
            <div class="crew-edit-field" id="f-ruoli-field" style="display:none;">
                <label class="crew-edit-label"><?= esc_html($_t($T['ruoli_label'])) ?></label>
                <div class="crew-edit-hint" style="margin-bottom:10px;"><?= esc_html($_t($T['ruoli_hint'])) ?></div>
                <div id="f-ruoli-groups"></div>
            </div>
            <!-- 2026-07-23 — età + P.IVA (per scheda pubblica: età + "professionista da N anni") -->
            <div class="crew-edit-field">
                <label class="crew-edit-label"><?= esc_html($_t(['it'=>'Data di nascita','en'=>'Date of birth','fr'=>'Date de naissance','es'=>'Fecha de nacimiento'])) ?></label>
                <input type="date" id="f-data_nascita" class="crew-edit-input" max="<?= esc_attr(date('Y-m-d')) ?>">
            </div>
            <div class="crew-edit-field">
                <label class="crew-edit-label" style="display:flex;align-items:center;gap:8px;cursor:pointer;">
                    <input type="checkbox" id="f-ha_partita_iva" style="width:auto;">
                    <span><?= esc_html($_t(['it'=>'Ho la Partita IVA','en'=>'I have a VAT number','fr'=>'J’ai un numéro de TVA','es'=>'Tengo IVA'])) ?></span>
                </label>
            </div>
            <div class="crew-edit-field" id="f-anno_piva-wrap" style="display:none;">
                <label class="crew-edit-label"><?= esc_html($_t(['it'=>'Anno di apertura P.IVA','en'=>'Year VAT registered','fr'=>'Année d’ouverture TVA','es'=>'Año de alta de IVA'])) ?></label>
                <input type="number" id="f-anno_partita_iva" class="crew-edit-input" min="1950" max="<?= (int)date('Y') ?>" step="1" inputmode="numeric" placeholder="es. 2021">
            </div>
            <div class="crew-edit-field">
                <label class="crew-edit-label"><?= esc_html($_t($T['field_instagram'])) ?></label>
                <input type="text" id="f-instagram" class="crew-edit-input" placeholder="@username" maxlength="100">
            </div>
            <div class="crew-edit-field">
                <label class="crew-edit-label"><?= esc_html($_t($T['field_tiktok'])) ?></label>
                <input type="text" id="f-tiktok" class="crew-edit-input" placeholder="@username" maxlength="100">
            </div>
            <div class="crew-edit-field">
                <label class="crew-edit-label"><?= esc_html($_t($T['field_sito_web'])) ?></label>
                <input type="url" id="f-sito_web" class="crew-edit-input" placeholder="https://..." maxlength="500">
            </div>

            <!-- 2026-10-09 marco (#586/#498) — tariffa giornaliera, nota sulla tariffa, link audio (backend: crew-self-edit-save/load) -->
            <div class="crew-edit-field">
                <label class="crew-edit-label"><?= esc_html($_t(['it'=>'Tariffa giornaliera (€)','en'=>'Day rate (€)','fr'=>'Cachet journalier (€)','es'=>'Tarifa diaria (€)'])) ?></label>
                <input type="text" id="f-tariffa_giornaliera" class="crew-edit-input" inputmode="decimal" maxlength="12" placeholder="<?= esc_attr($_t(['it'=>'es. 300','en'=>'e.g. 300','fr'=>'ex. 300','es'=>'p. ej. 300'])) ?>">
            </div>
            <div class="crew-edit-field">
                <label class="crew-edit-label"><?= esc_html($_t(['it'=>'Nota sulla tariffa','en'=>'Rate note','fr'=>'Précisions sur le tarif','es'=>'Nota sobre la tarifa'])) ?></label>
                <input type="text" id="f-tariffa_note" class="crew-edit-input" maxlength="150" placeholder="<?= esc_attr($_t(['it'=>'es. + spese, trasferta esclusa','en'=>'e.g. + expenses, travel not included','fr'=>'ex. + frais, déplacement non inclus','es'=>'p. ej. + gastos, desplazamiento no incluido'])) ?>">
            </div>
            <div class="crew-edit-field" id="f-link_audio-wrap">
                <label class="crew-edit-label"><?= esc_html($_t(['it'=>'Link alle tue tracce audio','en'=>'Links to your audio tracks','fr'=>'Liens vers tes morceaux','es'=>'Enlaces a tus pistas de audio'])) ?><span id="f-link_audio-opt" style="display:none;font-weight:400;color:#6b7280;"> (<?= esc_html($_t(['it'=>'facoltativo','en'=>'optional','fr'=>'facultatif','es'=>'opcional'])) ?>)</span></label>
                <div class="crew-edit-hint" id="f-link_audio-invite" style="display:none;margin:0 0 8px;color:#c8ff00;"><?= esc_html($_t(['it'=>'🎧 Aggiungi qualche traccia o mix: ci aiuta a proporti ai clienti.','en'=>'🎧 Add a few tracks or mixes: it helps us present you to clients.','fr'=>'🎧 Ajoute quelques morceaux ou mixes : ça nous aide à te présenter aux clients.','es'=>'🎧 Añade algunas pistas o mezclas: nos ayuda a presentarte a los clientes.'])) ?></div>
                <textarea id="f-link_audio" class="crew-edit-textarea" rows="3" maxlength="1500" placeholder="https://soundcloud.com/..."></textarea>
                <div class="crew-edit-hint"><?= esc_html($_t(['it'=>'Un link per riga, massimo 5 (SoundCloud, Mixcloud, Spotify, YouTube).','en'=>'One link per line, up to 5 (SoundCloud, Mixcloud, Spotify, YouTube).','fr'=>'Un lien par ligne, 5 maximum (SoundCloud, Mixcloud, Spotify, YouTube).','es'=>'Un enlace por línea, máximo 5 (SoundCloud, Mixcloud, Spotify, YouTube).'])) ?></div>
            </div>

            <!-- FIX 2026-07-01 marco — geo crew self-edit: comune (ricerca) + provincia (tendina), no testo libero -->
            <div class="crew-edit-field" style="position:relative;">
                <label class="crew-edit-label"><?= esc_html($_t(['it'=>'Comune / Città','en'=>'City','fr'=>'Ville','es'=>'Ciudad'])) ?></label>
                <input type="text" id="f-comune_search" class="crew-edit-input" placeholder="<?= esc_attr($_t(['it'=>'Scrivi e scegli dalla lista…','en'=>'Type and pick from the list…','fr'=>'Écrivez et choisissez…','es'=>'Escribe y elige…'])) ?>" maxlength="100" autocomplete="off">
                <input type="hidden" id="f-comune_residenza">
                <div id="f-comune_dropdown" style="display:none;position:absolute;left:0;right:0;top:100%;z-index:60;background:#141418;border:1px solid #333;border-radius:8px;margin-top:4px;max-height:240px;overflow:auto;box-shadow:0 8px 24px rgba(0,0,0,.4);"></div>
            </div>
            <div class="crew-edit-field">
                <label class="crew-edit-label"><?= esc_html($_t(['it'=>'Provincia','en'=>'Province / County','fr'=>'Province','es'=>'Provincia'])) ?></label>
                <select id="f-provincia_domicilio" class="crew-edit-input">
                    <option value=""><?= esc_html($_t(['it'=>'Seleziona provincia','en'=>'Select province','fr'=>'Choisir la province','es'=>'Seleccionar provincia'])) ?></option>
                </select>
            </div>

            <!-- Honeypot anti-spam -->
            <div style="position:absolute;left:-9999px;opacity:0;" aria-hidden="true">
                <label>Non compilare<input type="text" id="f-honeypot" tabindex="-1" autocomplete="off"></label>
            </div>

            <div class="crew-edit-actions">
                <button type="button" id="btn-save" class="crew-edit-btn-save" onclick="crewEditSubmit()"><?= esc_html($_t($T['btn_save'])) ?></button>
            </div>

            <div id="crew-edit-result"></div>
            <?php // FIX 2026-10-14 marco (ticket #622): Crew → Talent, compare dopo un salvataggio riuscito
            $__reg_talent = array('it'=>'/registrati-talent/','en'=>'/en/register-talent/','fr'=>'/fr/inscription-talent/','es'=>'/es/registrate-como-talent/'); // stessi URL di page-landing-ads.php ?>
            <div class="toa-rt-invito" id="crew-invito-talent" hidden>
                <p><?= esc_html($_t([
                    'it'=>'Ti interessa anche lavorare come hostess o steward, comparsa, modello o attore?',
                    'en'=>'Would you also like to work as a host or hostess, extra, model or actor?',
                    'fr'=>'Tu aimerais aussi travailler comme hôte ou hôtesse, figurant, mannequin ou acteur ?',
                    'es'=>'¿Te interesa también trabajar como azafata o azafato, extra, modelo o actor?'])) ?></p>
                <a href="<?= esc_url($__reg_talent[$__l] ?? $__reg_talent['it']) ?>"><?= esc_html($_t(['it'=>'Iscriviti anche come talent →','en'=>'Sign up as talent too →','fr'=>'Inscris-toi aussi comme talent →','es'=>'Inscríbete también como talent →'])) ?></a>
            </div>
        </form>
        <?php if (preg_match('/^[0-9a-f-]{32,36}$/i', $uuid_get) && preg_match('/^[a-z0-9]{32,128}$/i', $token_get)): /* #1041: stesso percorso guidato dei talent */ ?>
        <p style="text-align:center;margin:32px 0 0;font-size:13px;"><a style="color:#9ca3af;text-decoration:underline;display:inline-block;padding:10px;" href="<?= esc_url('https://toagency.it/crm_toagency/elimina-profilo.php?crew=' . rawurlencode($uuid_get) . '&t=' . rawurlencode($token_get) . '&lang=' . $__l) ?>"><?= esc_html($_t(['it'=>'Elimina il mio profilo','en'=>'Delete my profile','fr'=>'Supprimer mon profil','es'=>'Eliminar mi perfil'])) ?></a></p>
        <?php endif; ?>
    </div>
</section>

<script>
window.crewEditConfig = {
    lang:           <?= json_encode($__l) ?>, /* ticket #771 */
    apiLoad:        '/crm_toagency/actions/crew-self-edit-load.php',
    apiSave:        '/crm_toagency/actions/crew-self-edit-save.php',
    apiUploadFoto:  '/crm_toagency/actions/crew-upload-foto-profilo.php',
    apiUploadPortfolio: '/crm_toagency/actions/crew-self-edit-upload-portfolio.php',
    apiConsenso: '/crm_toagency/actions/crew-self-edit-consenso.php',
    apiCover: '/crm_toagency/actions/crew-self-edit-cover.php', /* 2026-07-26 — cover picker */
    apiAlbum: '/crm_toagency/actions/crew-self-edit-album.php', /* 2026-10-09 #427 — foto per ruolo */
    apiTemiTaxonomy: '/crm_toagency/actions/crew-temi.php', /* 2026-07-26 — tassonomia temi per ruolo */
    apiTemiSave: '/crm_toagency/actions/crew-self-edit-temi.php', /* 2026-07-26 — salvataggio temi */
    provinceJsonUrl: <?= json_encode($theme_uri . '/assets/data/province-italia.json') ?>, /* FIX 2026-07-01 marco — tendina provincia crew */
    comuneApiUrl:   '/crm_toagency/actions/cerca-comune.php', /* FIX 2026-07-01 marco — ricerca comune crew */
    pendingFotoTpl: <?= json_encode($_t($T['pending_foto'])) ?>,
    uuid:    <?= json_encode($uuid_get) ?>,
    token:   <?= json_encode($token_get) ?>,
    livelloOptions: <?= json_encode([
        ['value' => 'studente', 'label' => $_t($T['liv_studente'])],
        ['value' => 'amatoriale', 'label' => $_t($T['liv_amatoriale'])],
        ['value' => 'semi-pro', 'label' => $_t($T['liv_semipro'])],
        ['value' => 'professionista', 'label' => $_t($T['liv_professionista'])],
    ]) ?>,
    strings: {
        invalidLink:  <?= json_encode($_t($T['invalid_link'])) ?>,
        pending:      <?= json_encode($_t($T['pending_msg'])) ?>,
        saving:       <?= json_encode($_t($T['btn_saving'])) ?>,
        save:         <?= json_encode($_t($T['btn_save'])) ?>,
        successMsg:   <?= json_encode($_t($T['success_msg'])) ?>,
        noChanges:    <?= json_encode($_t($T['no_changes'])) ?>,
        errorPrefix:  <?= json_encode($_t($T['error_generic'])) ?>,
        fotoOk:       <?= json_encode($_t(['it'=>'Foto caricata, in attesa di approvazione','en'=>'Photo uploaded, awaiting staff approval','fr'=>'Photo envoyée, en attente de validation','es'=>'Foto subida, pendiente de aprobación'])) ?>,
        fotoErr:      <?= json_encode($_t(['it'=>'Errore nel caricamento della foto','en'=>'Photo upload error','fr'=>'Erreur lors de l’envoi de la photo','es'=>'Error al subir la foto'])) ?>,
        albumSaved:   <?= json_encode($_t(['it'=>'Salvato','en'=>'Saved','fr'=>'Enregistré','es'=>'Guardado'])) ?>,
        albumErr:     <?= json_encode($_t(['it'=>'Non salvato, riprova.','en'=>'Not saved, please try again.','fr'=>'Non enregistré, réessaie.','es'=>'No guardado, inténtalo de nuevo.'])) ?>,
        albumPending: <?= json_encode($_t(['it'=>'In attesa','en'=>'Pending','fr'=>'En attente','es'=>'Pendiente'])) ?>,
        temiLabel:    <?= json_encode($_t($T['temi_label'])) ?>,
        temiHint:     <?= json_encode($_t($T['temi_hint'])) ?>,
        ruoliAnniPh:  <?= json_encode($_t($T['ruoli_anni_ph'])) ?>,
        errMap: {
            invalid_tariffa:     <?= json_encode($_t(['it'=>'La tariffa non è valida: scrivi solo un numero, per esempio 300.','en'=>'The rate isn’t valid: enter a number only, for example 300.','fr'=>'Le tarif n’est pas valide : écris uniquement un nombre, par exemple 300.','es'=>'La tarifa no es válida: escribe solo un número, por ejemplo 300.'])) ?>,
            invalid_link_audio:  <?= json_encode($_t(['it'=>'Uno dei link audio non è valido: scrivi indirizzi completi che iniziano con https://, uno per riga.','en'=>'One of the audio links isn’t valid: enter full addresses starting with https://, one per line.','fr'=>'Un des liens audio n’est pas valide : écris des adresses complètes commençant par https://, une par ligne.','es'=>'Uno de los enlaces de audio no es válido: escribe direcciones completas que empiecen por https://, una por línea.'])) ?>,
            too_many_link_audio: <?= json_encode($_t(['it'=>'Puoi inserire al massimo 5 link audio.','en'=>'You can add up to 5 audio links.','fr'=>'Tu peux ajouter 5 liens audio au maximum.','es'=>'Puedes añadir como máximo 5 enlaces de audio.'])) ?>,
        },
    }
};
</script>
<link rel="stylesheet" href="<?= esc_url($theme_uri . '/assets/toa-ruoli.css') ?>?v=20261014r1"><!-- ticket #622 -->
<script src="<?= esc_url($theme_uri . '/assets/toa-ruoli.js') ?>?v=20261014r1" defer></script>
<script src="<?= esc_url($theme_uri . '/assets/crew-cv.js') ?>?v=20261028a1" defer></script><!-- ticket #710 -->
<script src="<?php echo esc_url($theme_uri . '/assets/toa-dichiarazione.js'); ?>?v=20261222a" defer></script><!-- ticket #771 -->
<script src="/crm_toagency/assets/media-ritocco.js?v=20261029a" defer></script><!-- ticket #771 -->
<script src="<?= esc_url($theme_uri . '/assets/crew-self-edit.js') ?>?v=20261222a" defer></script>

<?php toa_component('footer'); ?>
