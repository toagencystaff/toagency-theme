/**
 * TOAgency — Form registrazione talent
 * v2.0 — 8 Maggio 2026
 * Path: /wp-content/themes/toagency-theme/assets/talent-form-v40.js
 *
 * v2.0 changes:
 * - Tipo talent forzato a 'immagine' (backstage → form crew)
 * - Nessun vincolo età sui ruoli (check nei casting, non in registrazione)
 * - 0-15: dati genitore obbligatori (genitore compila)
 * - 16-17: checkbox conferma genitore
 * - 18+: autonomo
 * - GDPR potenziato per minori
 * - Rimossa email genitore / token / attesa_genitore
 */

(function () {
    'use strict';

    var GEO_ENDPOINT = '/crm_toagency/actions/cerca-comune.php';
    var THEME_URI = (window.toaThemeUri || '/wp-content/themes/toagency-theme');

    var MAX_PHOTOS = 15;
    /* ═══ 2026-08-14 (TEMA REGISTRAZIONE TALENT) — UPLOAD PER ALBUM ═══
       INTERRUTTORE. Finché è false le foto vengono spedite come sempre (tutte in polaroid,
       endpoint upload-foto-talent.php): la UI a card è già attiva, il backend no.
       Mettere a true SOLO dopo una registrazione di prova completata in preview.
       Se qualcosa va storto, rimetterlo a false e ridiventa il comportamento di prima. */
    var USE_ALBUM_UPLOAD = false;
    var MIN_PER_ALBUM = 3;  // 2026-08-14 — minimo consigliato per album (consigliate 3-8)
    // 2026-08-14 — album in cui il mese/anno dello scatto è OBBLIGATORIO per ogni foto.
    // Negli altri resta facoltativo ma viene comunque chiesto e spedito se compilato.
    var DATA_OBBLIGATORIA = ['polaroid', 'dettaglio'];
    var ALBUM_ENDPOINT = '/crm_toagency/actions/talent-media-upload.php';
    /* ═══ 2026-08-21 (TEMA-AGENZIA-REGISTRAZIONE-TALENT) — BLOCCO "SEI RAPPRESENTATO DA UN'AGENZIA?" ═══
       Il blocco sta nello Step 2 e compare SOLO se la nazione di residenza (scelta allo Step 1)
       rientra nella regola qui sotto.

       ► PER AGGIUNGERE UN PAESE: metti il suo codice a 2 lettere dentro AGENZIA_PAESI_IN_PIU.
         Esempio:  var AGENZIA_PAESI_IN_PIU = ['ES','PT','IT'];   // Spagna, Portogallo, Italia
       ► PER TOGLIERLO: cancella il codice dalla lista.
       ► AGENZIA_MODO = 'extra-ue' → il blocco esce in TUTTI i paesi fuori dall'Unione Europea
                                       (Marocco, Brasile, UK, Svizzera, USA...) PIÙ quelli elencati sopra.
         AGENZIA_MODO = 'lista'    → il blocco esce SOLO nei paesi elencati in AGENZIA_PAESI_IN_PIU. */
    var AGENZIA_MODO = 'extra-ue';
    var AGENZIA_PAESI_IN_PIU = [];
    /* I 27 paesi dell'Unione Europea — non serve toccarla. */
    var UE_NATIONS = ['AT','BE','BG','HR','CY','CZ','DK','EE','FI','FR','DE','GR','HU','IE','IT','LV','LT','LU','MT','NL','PL','PT','RO','SK','SI','ES','SE'];
    function agenziaVisibileFor(nationCode) {
        var c = (nationCode || '').toUpperCase();
        if (!c) return false;
        if (AGENZIA_PAESI_IN_PIU.indexOf(c) > -1) return true;
        if (AGENZIA_MODO === 'extra-ue') return UE_NATIONS.indexOf(c) === -1;
        return false;
    }

    var MAX_PHOTO_SIZE_MB = 60; /* TASK hardening-upload STEP A 2026-06-04 marco — era 15: le foto grandi ora passano e vengono compresse client-side; resta backstop per file assurdi */

    // ─── i18n messaggi runtime (lingua WP corrente — window.toaTalentLang) ───
    var TLANG = (window.toaTalentLang || 'it');
    function tmsg(m) { return m[TLANG] || m.it; }
    var MSG = {
        required:      { it:'Campo obbligatorio', en:'Required field', es:'Campo obligatorio', fr:'Champ obligatoire' },
        reqSuffix:     { it:'è obbligatorio', en:'is required', es:'es obligatorio', fr:'est obligatoire' },
        pickGender:    { it:'Indica il sesso', en:'Please select gender', es:'Indica el género', fr:'Indique le genre' },
        reqMinor:      { it:'Campo obbligatorio per minori sotto 16 anni', en:'Required for minors under 16', es:'Obligatorio para menores de 16 años', fr:'Obligatoire pour les mineurs de moins de 16 ans' },
        parentConfirm: { it:'La conferma del genitore è obbligatoria', en:'Parent confirmation is required', es:'La confirmación del padre es obligatoria', fr:'La confirmation du parent est obligatoire' },
        pickCity:      { it:'Indica la città', en:'Please enter the city', es:'Indica la ciudad', fr:'Indique la ville' },
        /* 2026-08-14 — data dello SCATTO, non del caricamento */
        scattataIl:    { it:'Quando l\'hai scattata?', en:'When was it taken?', es:'¿Cuándo la hiciste?', fr:'Quand l\'as-tu prise ?' },
        meseSel:       { it:'Mese', en:'Month', es:'Mes', fr:'Mois' },
        annoSel:       { it:'Anno', en:'Year', es:'Año', fr:'Année' },
        mesi: {
            it:['Gennaio','Febbraio','Marzo','Aprile','Maggio','Giugno','Luglio','Agosto','Settembre','Ottobre','Novembre','Dicembre'],
            en:['January','February','March','April','May','June','July','August','September','October','November','December'],
            fr:['Janvier','Février','Mars','Avril','Mai','Juin','Juillet','Août','Septembre','Octobre','Novembre','Décembre'],
            es:['Enero','Febrero','Marzo','Abril','Mayo','Junio','Julio','Agosto','Septiembre','Octubre','Noviembre','Diciembre']
        },
        chiudiElenco: { it:'Chiudi l\'elenco ✕', en:'Close the list ✕', fr:'Fermer la liste ✕', es:'Cerrar la lista ✕' },
        tornaA: { it:'← Torna al passaggio %s', en:'← Back to step %s', es:'← Volver al paso %s', fr:'← Retour à l\'étape %s' },
        /* 2026-08-15 — la percentuale non è "profilo completo", è "possibilità di essere chiamato" */
        possibilita: {
            it:'Possibilità di essere chiamato per un lavoro: %p — %l',
            en:'Chance of being called for a job: %p — %l',
            fr:'Chances d\'être appelé pour un travail : %p — %l',
            es:'Posibilidades de que te llamen para un trabajo: %p — %l'
        },
        possibZero: {
            it:'Aggiungi i tuoi dati: senza non possiamo proporti a nessuno.',
            en:'Add your details: without them we cannot put you forward for anything.',
            fr:'Ajoute tes informations : sans elles on ne peut te proposer nulle part.',
            es:'Añade tus datos: sin ellos no podemos proponerte para nada.'
        },
        /* il momento che conta davvero: finire lo Step 1 e premere Continua */
        spingiStep1: {
            it:'Completa questi campi e premi <u>Invia i tuoi dati</u>: da lì in poi possiamo contattarti quando esce un lavoro adatto a te.',
            en:'Fill in these fields and press <u>Send your details</u>: from that moment we can contact you when a job fits you.',
            fr:'Remplis ces champs et appuie sur <u>Envoie tes informations</u> : à partir de là on peut te contacter dès qu\'un travail te correspond.',
            es:'Rellena estos campos y pulsa <u>Envía tus datos</u>: a partir de ahí podemos contactarte cuando salga un trabajo para ti.'
        },
        mancaUno: {
            it:'Ti manca <strong>1 campo</strong> e sei dentro. Poi premi <u>Invia i tuoi dati</u>.',
            en:'<strong>1 field</strong> left and you are in. Then press <u>Send your details</u>.',
            fr:'Encore <strong>1 champ</strong> et tu es dedans. Ensuite appuie sur <u>Envoie tes informations</u>.',
            es:'Te falta <strong>1 campo</strong> y estás dentro. Luego pulsa <u>Envía tus datos</u>.'
        },
        mancanoN: {
            it:'Ti mancano <strong>%n campi</strong> e sei dentro. Poi premi <u>Invia i tuoi dati</u>.',
            en:'<strong>%n fields</strong> left and you are in. Then press <u>Send your details</u>.',
            fr:'Encore <strong>%n champs</strong> et tu es dedans. Ensuite appuie sur <u>Envoie tes informations</u>.',
            es:'Te faltan <strong>%n campos</strong> y estás dentro. Luego pulsa <u>Envía tus datos</u>.'
        },
        step1Pronto: {
            it:'Ci sei: premi <u>Invia i tuoi dati</u> e sei nel database TOAgency.',
            en:'That\'s it: press <u>Send your details</u> and you are in the TOAgency database.',
            fr:'C\'est bon : appuie sur <u>Envoie tes informations</u> et tu es dans la base TOAgency.',
            es:'Ya está: pulsa <u>Envía tus datos</u> y estás en la base de datos de TOAgency.'
        },
        giaDentro: {
            it:'✅ Ci sei: sei nel nostro database. Ogni dato in più alza le tue possibilità.',
            en:'✅ You are in our database. Every extra detail raises your chances.',
            fr:'✅ Tu es dans notre base. Chaque information en plus augmente tes chances.',
            es:'✅ Ya estás en nuestra base de datos. Cada dato de más sube tus posibilidades.'
        },
        liv_bassa: { it:'BASSA', en:'LOW', fr:'FAIBLE', es:'BAJA' },
        liv_media: { it:'MEDIA', en:'MEDIUM', fr:'MOYENNE', es:'MEDIA' },
        liv_alta:  { it:'ALTA', en:'HIGH', fr:'ÉLEVÉE', es:'ALTA' },
        dataFutura: {
            it:'La foto non può essere stata scattata nel futuro.',
            en:'The photo cannot have been taken in the future.',
            es:'La foto no puede haberse hecho en el futuro.',
            fr:'La photo ne peut pas avoir été prise dans le futur.'
        },
        dataScattoMancante: {
            it:'Per le Pola e i Dettagli serve il mese e l\'anno in cui la foto è stata scattata (non caricata). Compila le date mancanti.',
            en:'For Polaroids and Details we need the month and year the photo was taken (not uploaded). Please fill in the missing dates.',
            es:'Para las Polas y los Detalles hace falta el mes y el año en que se tomó la foto (no cuando la subes). Rellena las fechas que faltan.',
            fr:'Pour les Polas et les Détails il faut le mois et l\'année de la prise de vue (pas du chargement). Complète les dates manquantes.'
        },
        pickRole:      { it:'Seleziona almeno un ruolo', en:'Select at least one role', es:'Selecciona al menos un rol', fr:'Sélectionne au moins un rôle' },
        pickEthnicity: { it:"Seleziona almeno un'etnia", en:'Select at least one ethnicity', es:'Selecciona al menos una etnia', fr:'Sélectionne au moins une origine' },
        photoReq:      { it:'Il primo piano è obbligatorio.', en:'The close-up photo is required.', es:'El primer plano es obligatorio.', fr:'Le gros plan est obligatoire.' },
        rulesReq:      { it:'Devi confermare di aver letto le regole', en:'You must confirm you have read the rules', es:'Debes confirmar que has leído las reglas', fr:'Tu dois confirmer avoir lu les règles' },
        gdprReq:       { it:'Devi accettare la privacy policy', en:'You must accept the privacy policy', es:'Debes aceptar la política de privacidad', fr:'Tu dois accepter la politique de confidentialité' },
        emailInvalid:       { it:'Email non valida', en:'Invalid email', fr:'Email invalide', es:'Email no válida' },
        parentEmailInvalid: { it:'Email genitore non valida', en:'Invalid parent email', fr:'Email du parent invalide', es:'Email del padre no válida' },
        photoMustBeImage:  { it:'La foto deve essere un\'immagine', en:'The photo must be an image', es:'La foto debe ser una imagen', fr:'La photo doit être une image' },
        photoTooBig:       { it:'Foto troppo grande', en:'Photo too large', es:'Foto demasiado grande', fr:'Photo trop grande' },
        maxPhotos:         { it:'Hai raggiunto il limite di foto', en:'You reached the photo limit', es:'Has alcanzado el límite de fotos', fr:'Limite de photos atteinte' },
        fileInvalid:       { it:'File non valido', en:'Invalid file', es:'Archivo no válido', fr:'Fichier non valide' },
        fileTooBig:        { it:'File troppo grande', en:'File too large', es:'Archivo demasiado grande', fr:'Fichier trop grand' },
        uploadPartialFail: { it:'Profilo creato, ma il caricamento di alcuni file non è riuscito: potrai aggiungerli più tardi dalla tua area personale.', en:'Profile created, but some files failed to upload — you can add them later from your area.', es:'Perfil creado, pero algunos archivos no se subieron: podrás añadirlos más tarde desde tu área.', fr:'Profil créé, mais certains fichiers n\'ont pas pu être chargés : tu pourras les ajouter plus tard depuis ton espace.' },
        networkError:      { it:'Errore di connessione. Riprova fra qualche secondo.', en:'Connection error. Please try again in a few seconds.', es:'Error de conexión. Inténtalo de nuevo en unos segundos.', fr:'Erreur de connexion. Réessaie dans quelques secondes.' },
        emailExists:       { it:'Questa email è già registrata. Recupera il tuo profilo qui sotto.', en:'This email is already registered. Recover your profile below.', es:'Este email ya está registrado. Recupera tu perfil abajo.', fr:'Cet email est déjà enregistré. Récupère ta fiche ci-dessous.' },
        // FIX 2026-06-25 marco — foto profilo non caricata: si riprova SOLO la foto (il profilo esiste già)
        photoUploadFail:   { it:'La foto profilo non è stata caricata. Premi di nuovo "Invia" per riprovare a caricarla.', en:'Your profile photo was not uploaded. Press "Submit" again to retry.', es:'La foto de perfil no se subió. Pulsa "Enviar" de nuevo para reintentar.', fr:'Ta photo de profil n\'a pas été chargée. Appuie de nouveau sur « Envoyer » pour réessayer.' }
    };
    var FLBL = {
        altezza: { it:'Altezza', en:'Height', es:'Altura', fr:'Taille' },
        scarpe:  { it:'Numero scarpe', en:'Shoe size', es:'Número de calzado', fr:'Pointure' }
    };

    var uploadState = {
        photoProfile: null,
        photos: [],
        videos: []   // 2026-08-14 — video scelti negli album (presentazione / self-tape)
    };

    // Stato globale tipo talent: sempre 'immagine' (backstage → form crew)
    var tipoTalentSelected = 'immagine';

    var form = document.getElementById('toaTalentForm');
    if (!form) return;

    var steps = form.querySelectorAll('.toa-talent-step');
    var progressDots = form.querySelectorAll('.toa-talent-progress-step');
    var genitoreBox015 = document.getElementById('toaTalentGenitore015');
    var genitoreBox1617 = document.getElementById('toaTalentGenitore1617');
    var successModal = document.getElementById('toaTalentSuccess');
    var successCloseBtn = document.getElementById('toaTalentSuccessClose');

    // Custom select containers
    var phonePrefixSelect = document.getElementById('toaTalentPhonePrefix');
    var nationSelect = document.getElementById('toaTalentNation');
    var domNationSelect = document.getElementById('toaTalentDomNation');
    var provinceSelect = document.getElementById('toaTalentProvince');
    var domProvinceSelect = document.getElementById('toaTalentDomProvince');

    // Tipo talent + sezioni condizionali
    var tipoGroup = document.getElementById('toaTalentTipoGroup');
    var ruoliImmagineBox = document.getElementById('toaTalentRuoliImmagine');
    var ruoliBackstageBox = document.getElementById('toaTalentRuoliBackstage');
    var fisicoBox = document.getElementById('toaTalentFisico');
    var misureBox = document.getElementById('toaTalentMisure');

    // ─── 1. Navigazione step ─────────────────────────────────
    function showStep(n) {
        steps.forEach(function(s) { s.classList.remove('active'); });
        progressDots.forEach(function(d) { d.classList.remove('active'); });
        var target = form.querySelector('.toa-talent-step[data-step="'+n+'"]');
        if (target) target.classList.add('active');
        progressDots.forEach(function(d) {
            if (parseInt(d.dataset.step) <= n) d.classList.add('active');
        });
        // 13/07 marco — Step 1 = form unico: barra step nascosta sullo Step 1, compare dallo Step 2
        var _pbar = form.querySelector('.toa-talent-progress');
        if (_pbar) _pbar.style.display = (n <= 1 ? 'none' : '');
        window.scrollTo({ top: form.offsetTop - 80, behavior: 'smooth' });
    }
    form.querySelectorAll('[data-go]').forEach(function(btn) {
        btn.addEventListener('click', function() {
            var to = parseInt(this.dataset.go);
            var current = parseInt(form.querySelector('.toa-talent-step.active').dataset.step);
            if (to > current && !validateStep(current)) {
                // Scroll automatico al primo campo in errore — niente "blocco silenzioso" (2026-05-30)
                var stepEl = form.querySelector('.toa-talent-step[data-step="'+current+'"]');
                var firstErr = stepEl ? stepEl.querySelector('.error, .toa-talent-error-msg.show') : null;
                if (firstErr) firstErr.scrollIntoView({ behavior: 'smooth', block: 'center' });
                return;
            }
            // FIX 2026-06-25 marco — uscendo dallo step 1: controlla SUBITO se l'email è già registrata
            // (così non si compila tutto per poi essere respinti all'invio finale).
            if (current === 1 && to > current) {
                var goBtn = this;
                var emailEl = form.querySelector('[name="email"]');
                var emailVal = emailEl ? emailEl.value.trim() : '';
                if (emailVal) {
                    // FIX 2026-06-28 marco — invia anche nome+cognome+dob per check doppione
                    var nomeVal = (form.querySelector('[name="nome"]') || {}).value || '';
                    var cogVal  = (form.querySelector('[name="cognome"]') || {}).value || '';
                    var dobVal  = (form.querySelector('[name="data_nascita"]') || {}).value || '';
                    var telVal  = (form.querySelector('[name="telefono"]') || {}).value || '';
                    goBtn.disabled = true;
                    checkDupExists(emailVal, nomeVal, cogVal, dobVal, telVal).then(function(j) {
                        goBtn.disabled = false;
                        if (j && j.name_dob_exists) {
                            // Stesso nome+cognome+data: mostra box 4 opzioni
                            showDupBox(j.existing_id, j.email_masked || '');
                            hideRecover();
                            if (emailEl) emailEl.scrollIntoView({ behavior: 'smooth', block: 'center' });
                        } else if (j && j.exists) {
                            showInlineError('toaTalentFormError', '⚠️ ' + tmsg(MSG.emailExists));
                            hideDupBox();
                            showRecover();
                            if (emailEl) emailEl.scrollIntoView({ behavior: 'smooth', block: 'center' });
                        } else {
                            hideRecover();
                            hideDupBox();
                            saveStep1Lead().then(function(){ uploadProfileEarly(); showStep(to); });
                        }
                    }).catch(function() { goBtn.disabled = false; saveStep1Lead().then(function(){ uploadProfileEarly(); showStep(to); }); }); // errore rete → non bloccare
                    return;
                }
            }
            showStep(to);
        });
    });

    // ─── 2. Calcolo età ──────────────────────────────────────
    function calcAge(dateStr) {
        if (!dateStr) return 0;
        var b = new Date(dateStr);
        if (isNaN(b)) return 0;
        var today = new Date();
        var age = today.getFullYear() - b.getFullYear();
        var m = today.getMonth() - b.getMonth();
        if (m < 0 || (m === 0 && today.getDate() < b.getDate())) age--;
        return age;
    }

    var dob = form.querySelector('input[name="data_nascita"]');
    if (dob) {
        dob.addEventListener('change', function() {
            var age = calcAge(this.value);
            toggleGenitoreByAge(age);
            // 2026-08-14 — minorenni: data dello scatto obbligatoria su OGNI foto e
            // album "Fiere e eventi" nascosto (è lavoro vietato ai minori)
            if (typeof aggiornaRegoleMinore === 'function') aggiornaRegoleMinore();
        });
    }

    /* Minorenne? La regola vale in tutto il modulo, non solo nel blocco genitore. */
    function isMinore() {
        var v = dob ? dob.value : '';
        if (!v) return false;
        var a = calcAge(v);           // calcAge torna 0 se la data non è valida: non è "minore", è "non lo so"
        return (a > 0 && a < 18);
    }

    /**
     * Mostra/nasconde le sezioni genitore in base all'età.
     * 0-15: mostra box dati genitore completi
     * 16-17: mostra box checkbox conferma genitore
     * 18+: nasconde tutto
     */
    function toggleGenitoreByAge(age) {
        var show015 = (age !== null && age >= 0 && age < 16);
        var show1617 = (age !== null && age >= 16 && age < 18);

        if (genitoreBox015) {
            genitoreBox015.classList.toggle('show', show015);
            genitoreBox015.querySelectorAll('input').forEach(function(i){
                if (!show015) { i.value = ''; }
            });
        }
        if (genitoreBox1617) {
            genitoreBox1617.classList.toggle('show', show1617);
            if (!show1617) {
                var cb = genitoreBox1617.querySelector('input[name="parent_confirm"]');
                if (cb) cb.checked = false;
            }
        }
    }

    // ─── 3. Categorie chip ───────────────────────────────────
    document.querySelectorAll('.toa-talent-category-chip').forEach(function(chip){
        var cb = chip.querySelector('input');
        if(!cb) return;
        // FIX 2026-06-01 marco: rimosso doppio-toggle label/checkbox (race _toaLock).
        // Il toggle è lasciato al comportamento NATIVO della label+checkbox (1 solo toggle
        // per click fisico); reagiamo al 'change' nativo per aggiornare la classe visiva.
        // Il 'change' nativo continua ad alimentare updateMisureVisibility e il limite
        // max-2 etnie; le checkbox disabilitate dal limite etnie non vengono toggolate dal
        // nativo, quindi il max-2 resta rispettato automaticamente.
        cb.addEventListener('change', function(){ chip.classList.toggle('checked', cb.checked); });
    });

    // ─── 3b. Tipo talent (immagine vs backstage) ──────────────
    if (tipoGroup) {
        tipoGroup.querySelectorAll('.toa-talent-tipo-card').forEach(function(card) {
            card.addEventListener('click', function() {
                if (card.classList.contains('disabled')) return;
                tipoGroup.querySelectorAll('.toa-talent-tipo-card').forEach(function(c){
                    c.classList.remove('active');
                });
                card.classList.add('active');
                tipoTalentSelected = card.dataset.value || '';
                var hidden = tipoGroup.querySelector('input[name="tipo_talent"]');
                if (hidden) hidden.value = tipoTalentSelected;
                updateRuoliVisibility();
            });
        });
    }

    /**
     * Mostra il blocco ruoli + caratteristiche fisiche pertinente al tipo.
     * Resetta i checkbox dell'altro gruppo per evitare ruoli misti.
     */
    function updateRuoliVisibility() {
        var isImg = (tipoTalentSelected === 'immagine');
        var isBks = (tipoTalentSelected === 'backstage');
        if (ruoliImmagineBox) ruoliImmagineBox.style.display = isImg ? '' : 'none';
        if (ruoliBackstageBox) ruoliBackstageBox.style.display = isBks ? '' : 'none';
        if (fisicoBox) fisicoBox.style.display = isImg ? '' : 'none';

        // Reset checkbox del gruppo non visibile
        if (!isImg) {
            document.querySelectorAll('input[name="ruoli_immagine[]"]:checked').forEach(function(cb){
                cb.checked = false;
                var chip = cb.closest('.toa-talent-category-chip');
                if (chip) chip.classList.remove('checked');
            });
        }
        if (!isBks) {
            document.querySelectorAll('input[name="ruoli_backstage[]"]:checked').forEach(function(cb){
                cb.checked = false;
                var chip = cb.closest('.toa-talent-category-chip');
                if (chip) chip.classList.remove('checked');
            });
        }
    }

    // ─── 3c. Misure corpo → visibili se selezionato ruolo modello/a ───────────
    var sessoGroup = form.querySelector('.toa-talent-toggle-group input[name="sesso"]');
    var sessoToggleParent = sessoGroup ? sessoGroup.closest('.toa-talent-toggle-group') : null;
    function updateMisureVisibility() {
        if (!misureBox) return;
        var modelChecked = form.querySelector('input[name="ruoli_immagine[]"][value="model"]:checked');
        misureBox.style.display = modelChecked ? '' : 'none';
        if (!modelChecked) {
            misureBox.querySelectorAll('input').forEach(function(i){ i.value = ''; });
        }
    }
    // Ascolta click su tutti i chip ruolo per aggiornare visibilità misure
    document.querySelectorAll('#toaTalentCategoriesImmagine input[type="checkbox"]').forEach(function(cb) {
        cb.addEventListener('change', updateMisureVisibility);
    });

    // ─── 4. Custom Select ─────────────────────────────────────
    function initCustomSelect(container) {
        var trigger = container.querySelector('.toa-talent-customselect-trigger');
        var optionsBox = container.querySelector('.toa-talent-customselect-options');
        var hiddenInput = container.querySelector('input[type="hidden"]');
        var searchInput = container.querySelector('.toa-talent-customselect-search input');

        trigger.addEventListener('click', function(e) {
            e.stopPropagation();
            document.querySelectorAll('.toa-talent-customselect.open').forEach(function(c) {
                if (c !== container) c.classList.remove('open');
            });
            container.classList.toggle('open');
            if (container.classList.contains('open') && searchInput) {
                searchInput.focus();
            }
        });

        if (searchInput) {
            searchInput.addEventListener('click', function(e) { e.stopPropagation(); });
            searchInput.addEventListener('input', function() {
                // #1017: la tastiera del telefono aggiunge spazi/accenti, non devono svuotare la lista
                var norma = function(t){ return t.toLowerCase().normalize('NFD').replace(/[\u0300-\u036f\s\-'’().]/g, ''); };
                var q = norma(this.value);
                optionsBox.querySelectorAll('.toa-talent-customselect-option').forEach(function(opt) {
                    var txt = norma(opt.textContent);
                    opt.style.display = txt.indexOf(q) > -1 ? '' : 'none';
                });
            });
        }

        // Delegate event sui figli
        optionsBox.addEventListener('click', function(e) {
            var opt = e.target.closest('.toa-talent-customselect-option');
            if (!opt) return;
            optionsBox.querySelectorAll('.toa-talent-customselect-option').forEach(function(o){
                o.classList.remove('selected');
            });
            opt.classList.add('selected');
            hiddenInput.value = opt.dataset.value;
            trigger.querySelector('.toa-talent-customselect-label').textContent = opt.dataset.label || opt.textContent;
            container.classList.remove('open');

            // FIX v3.2: se il container ha 2 input hidden (city_code + city_name)
            // li popoliamo entrambi DIRETTAMENTE qui, non via event bubbling
            // (evita race condition se il listener globale non parte in tempo)
            var allHidden = container.querySelectorAll('input[type="hidden"]');
            if (allHidden.length >= 2) {
                allHidden.forEach(function(h) {
                    if (h.name && h.name.indexOf('_city_name') > -1) {
                        h.value = opt.dataset.label || opt.textContent;
                    } else if (h.name && h.name.indexOf('_city_code') > -1) {
                        h.value = opt.dataset.value;
                    }
                });
            }

            var evt = new CustomEvent('toa:select', {
                bubbles: true,
                detail: { value: opt.dataset.value, label: opt.dataset.label || opt.textContent }
            });
            container.dispatchEvent(evt);
        });
    }
    document.querySelectorAll('.toa-talent-customselect').forEach(initCustomSelect);
    document.addEventListener('click', function() {
        document.querySelectorAll('.toa-talent-customselect.open').forEach(function(c){
            c.classList.remove('open');
        });
    });

    // ─── 5. Toggle sì/no ──────────────────────────────────────
    document.querySelectorAll('.toa-talent-toggle-group').forEach(function(group) {
        var hidden = group.querySelector('input[type="hidden"]');
        var conditional = group.parentNode.querySelector('.toa-talent-conditional');

        group.querySelectorAll('.toa-talent-toggle').forEach(function(btn) {
            btn.addEventListener('click', function() {
                group.querySelectorAll('.toa-talent-toggle').forEach(function(b){ b.classList.remove('active'); });
                btn.classList.add('active');
                hidden.value = btn.dataset.value;

                if (conditional) {
                    if (btn.dataset.value === '1') {
                        conditional.classList.add('show');
                    } else {
                        conditional.classList.remove('show');
                        var inp = conditional.querySelector('input, select');
                        if (inp) inp.value = '';
                    }
                }

                // Trigger custom event (per dom_coincide e altri)
                var evt = new CustomEvent('toa:toggle', { detail: { value: btn.dataset.value, name: hidden.name } });
                group.dispatchEvent(evt);
            });
        });
    });

    // ─── 6. Caricamento dati esterni (nazioni, prefissi, province) ──
    function loadJSON(url) {
        return fetch(url).then(function(r){ return r.json(); });
    }
    function populateSelect(container, items, renderFn) {
        var optionsBox = container.querySelector('.toa-talent-customselect-options');
        optionsBox.innerHTML = '';
        items.forEach(function(item) {
            var opt = document.createElement('div');
            opt.className = 'toa-talent-customselect-option';
            renderFn(opt, item);
            optionsBox.appendChild(opt);
        });
    }

    // Prefissi telefono
    if (phonePrefixSelect) {
        loadJSON(THEME_URI + '/assets/data/phone-prefixes.json').then(function(list) {
            populateSelect(phonePrefixSelect, list, function(opt, item) {
                opt.dataset.value = item.code;
                opt.dataset.label = item.flag + ' ' + item.prefix;
                opt.innerHTML = '<span class="flag">' + item.flag + '</span><span>' + item.prefix + '</span><span class="small-info">' + item.name + '</span>';
                // 2026-10-17 (ticket #665): +39 preselezionato SOLO nella pagina italiana, altrove nessun paese scelto
                if (item.code === 'IT' && (!window.ToaContatti || ToaContatti.preselIT)) {
                    opt.classList.add('selected');
                    phonePrefixSelect.querySelector('input[type="hidden"]').value = 'IT';
                    phonePrefixSelect.querySelector('.toa-talent-customselect-label').textContent = item.flag + ' ' + item.prefix;
                }
            });
            if (window.ToaContatti) ToaContatti.dopoPrefissi(phonePrefixSelect, 'toa-talent');
        }).catch(function(){
            // fallback: solo IT
            populateSelect(phonePrefixSelect, [{code:'IT',prefix:'+39',name:'Italia',flag:'🇮🇹'}], function(opt,item){
                opt.dataset.value = item.code;
                opt.dataset.label = item.flag + ' ' + item.prefix;
                opt.classList.add('selected');
                opt.innerHTML = '<span class="flag">' + item.flag + '</span><span>' + item.prefix + '</span>';
                phonePrefixSelect.querySelector('input[type="hidden"]').value = 'IT';
                phonePrefixSelect.querySelector('.toa-talent-customselect-label').textContent = item.flag + ' ' + item.prefix;
            });
        });
    }

    // 2026-10-17 (ticket #665): "Ripeti email" + "Ripeti numero" (controlli e testi nel CRM, contatti-check-js.php)
    if (window.ToaContatti) ToaContatti.setup({ form: form, cls: 'toa-talent', prefixBox: 'toaTalentPhonePrefix' });

    // Nazioni (residenza + domicilio)
    function loadNations(targetSelect) {
        if (!targetSelect) return;
        loadJSON(GEO_ENDPOINT + '?type=nations').then(function(list) {
            populateSelect(targetSelect, list, function(opt, item) {
                opt.dataset.value = item.code;
                opt.dataset.label = item.display || item.name_local;
                opt.textContent = item.display || item.name_local;
                if (item.code === 'IT') {
                    opt.classList.add('selected');
                    targetSelect.querySelector('input[type="hidden"]').value = 'IT';
                    targetSelect.querySelector('.toa-talent-customselect-label').textContent = item.display || item.name_local;
                }
            });
        }).catch(function(){});
    }
    loadNations(nationSelect);

    // ─── 7. Cambio nazione → adatta UI geografica ──────────────
    // FIX v3.1: usa 3 sotto-container già presenti nel DOM invece di sostituire innerHTML
    function handleNationChange(nationCode, ctx) {
        var prefix = ctx === 'dom' ? 'dom' : 'res';
        var domSuffix = ctx === 'dom' ? 'Dom' : '';
        var provinceContainer = document.getElementById('toaTalent' + domSuffix + 'ProvinceWrap');
        var cityWrap = document.getElementById('toaTalent' + domSuffix + 'CityWrap');

        if (!cityWrap) return;

        // Trova i sotto-container città (typeahead, select, free, area)
        var cityTypeahead = cityWrap.querySelector('.city-typeahead');
        var citySelectBox = cityWrap.querySelector('.city-select');
        var cityFree = cityWrap.querySelector('.city-free');
        var cityArea = cityWrap.querySelector('.city-area'); // 2026-08-26 — paesi esteri con tendina

        // Reset visibility
        [cityTypeahead, citySelectBox, cityFree, cityArea].forEach(function(el) {
            if (el) el.style.display = 'none';
        });

        // Reset valori (per evitare dati vecchi che bloccano validazione)
        cityWrap.querySelectorAll('input').forEach(function(i) { i.value = ''; });
        /* 2026-08-21 — anche la PROVINCIA va azzerata, non solo la città. Prima restava
           quella di prima: chi sceglieva Italia + Torino e poi cambiava in Regno Unito
           veniva salvato con provincia "TO" e città inglese. Verificato dal vivo 21/08. */
        var provOld = document.querySelector('input[name="' + prefix + '_provincia"]');
        if (provOld) provOld.value = '';
        var provLab = provinceContainer ? provinceContainer.querySelector('.toa-talent-customselect-label') : null;
        if (provLab) {
            if (!provLab.dataset.originale) provLab.dataset.originale = provLab.textContent;
            provLab.textContent = provLab.dataset.originale;
        }
        if (provinceContainer) {
            provinceContainer.querySelectorAll('.toa-talent-customselect-option.selected')
                .forEach(function(o) { o.classList.remove('selected'); });
        }
        // Reset trigger custom select
        var trigger = cityWrap.querySelector('.toa-talent-customselect-label');
        if (trigger) trigger.textContent = 'Seleziona...';

        /* 2026-08-26 (TEMA-AREE-GEOGRAFICHE) — solo questi paesi hanno l'elenco comuni completo nel CRM
           (55.101 righe): lì si sceglie il comune vero col typeahead. TUTTI gli altri passano dalla
           tendina delle città grandi (vedi ramo cityArea più sotto).
           Sostituisce la vecchia TYPEAHEAD_NATIONS (~70 paesi): per quelli il typeahead non riempiva
           mai *_provincia, quindi la città pubblica restava vuota. */
        var COMUNI_COMPLETI = ['FR','ES','GB'];
        if (cityTypeahead) cityTypeahead.dataset.nation = nationCode;

        if (nationCode === 'IT') {
            // Provincia visibile
            if (provinceContainer) provinceContainer.style.display = '';
            // Carica province se non caricate
            var provSelect = provinceContainer ? provinceContainer.querySelector('.toa-talent-customselect') : null;
            if (provSelect && !provSelect.dataset.loaded) {
                loadJSON(THEME_URI + '/assets/data/province-italia.json').then(function(list) {
                    populateSelect(provSelect, list, function(opt, item) {
                        opt.dataset.value = item.code;
                        opt.dataset.label = item.name + ' (' + item.code + ')';
                        opt.innerHTML = '<span>' + item.name + '</span><span class="small-info">' + item.code + '</span>';
                    });
                    provSelect.dataset.loaded = '1';
                });
            }
            // Mostra typeahead comuni
            if (cityTypeahead) cityTypeahead.style.display = '';
        }
        else if (COMUNI_COMPLETI.indexOf(nationCode) > -1) {
            /* FR/ES/GB: elenco comuni completo nel CRM, si tiene il typeahead come l'Italia.
               La provincia resta nascosta: il CRM la ricava dal comune scelto. */
            if (provinceContainer) provinceContainer.style.display = 'none';
            if (cityTypeahead) cityTypeahead.style.display = '';
        }
        else if (cityArea) {
            /* ═══ 2026-08-26 (TEMA-AREE-GEOGRAFICHE) — TUTTI GLI ALTRI PAESI ═══
               Tendina delle città grandi (dato PUBBLICO → *_provincia) + posto preciso scritto a
               mano (PRIVATO → *_city_name). Sostituisce sia il vecchio typeahead esteri sia il
               testo libero: quelli lasciavano *_provincia sempre vuoto, per cui sul sito pubblico
               non compariva nessuna città (bug aperto dal 21/08).
               Se il paese non ha città in elenco si ricade sul testo libero, così nessuno resta bloccato. */
            if (provinceContainer) provinceContainer.style.display = 'none';
            var areaSel = cityArea.querySelector('.toa-talent-customselect');
            if (areaSel) areaSel.dataset.loaded = '';
            loadJSON(GEO_ENDPOINT + '?type=aree&nation=' + encodeURIComponent(nationCode)).then(function(list) {
                if (!list || !list.length) {          // paese senza elenco → testo libero come prima
                    if (cityFree) cityFree.style.display = '';
                    return;
                }
                if (areaSel) {
                    populateSelect(areaSel, list, function(opt, item) {
                        opt.dataset.value = item.name;   // il CRM salva il NOME della città, non il code
                        opt.dataset.label = item.name;
                        opt.textContent = item.name;
                    });
                    areaSel.dataset.loaded = '1';
                }
                cityArea.style.display = '';
            }).catch(function() {
                if (cityFree) cityFree.style.display = ''; // endpoint irraggiungibile → non blocchiamo l'iscrizione
            });
        }
        else if (['CH'].indexOf(nationCode) > -1) {
            // Provincia nascosta
            if (provinceContainer) provinceContainer.style.display = 'none';
            // Mostra select città
            if (citySelectBox) {
                citySelectBox.style.display = '';
                var cs = citySelectBox.querySelector('.toa-talent-customselect');
                // Forza ricarica città per il nuovo paese
                if (cs) {
                    cs.dataset.loaded = '';
                    loadJSON(THEME_URI + '/assets/data/cities-foreign-extended.json').then(function(byNation) {
                        var cities = byNation[nationCode] || [];
                        populateSelect(cs, cities, function(opt, item) {
                            opt.dataset.value = item.code;
                            opt.dataset.label = item.name;
                            opt.textContent = item.name;
                        });
                        cs.dataset.loaded = '1';
                    });
                }
            }
        }
        else {
            // Resto del mondo: testo libero
            if (provinceContainer) provinceContainer.style.display = 'none';
            if (cityFree) cityFree.style.display = '';
        }
    }

    /* 2026-08-26 (TEMA-AREE-GEOGRAFICHE) — tendina città grandi → campo *_provincia.
       La tendina tiene la scelta in un suo hidden (res_area_city / dom_area_city) e da lì la copia
       nell'UNICO campo *_provincia del form, quello dentro ProvinceWrap: due input con lo stesso
       name si sarebbero pestati i piedi (il salvataggio legge sempre il primo del DOM). */
    document.addEventListener('toa:select', function(e) {
        var c = e.target;
        if (!c) return;
        var areaInput = c.querySelector('input[name="res_area_city"], input[name="dom_area_city"]');
        if (areaInput) {
            var pfx = areaInput.name.indexOf('dom_') === 0 ? 'dom' : 'res';
            areaInput.value = e.detail.value || '';
            var provReale = document.querySelector('#toaTalent' + (pfx === 'dom' ? 'Dom' : '') + 'ProvinceWrap input[name="' + pfx + '_provincia"]');
            if (provReale) provReale.value = e.detail.value || '';
            c.classList.remove('error');
        }
    });

    // Custom select città estere salva sia code che name
    document.addEventListener('toa:select', function(e) {
        var c = e.target;
        if (!c) return;
        var codeInput = c.querySelector('input[name$="_city_code"]');
        var nameInput = c.querySelector('input[name$="_city_name"]');
        if (codeInput && nameInput) {
            codeInput.value = e.detail.value;
            nameInput.value = e.detail.label;
        }
    });

    // Typeahead comuni IT — attaccato UNA volta ai campi statici
    function attachCityTypeaheadStatic(ctx) {
        var prefix = ctx === 'dom' ? 'dom' : 'res';
        var domSuffix = ctx === 'dom' ? 'Dom' : '';
        var cityWrap = document.getElementById('toaTalent' + domSuffix + 'CityWrap');
        if (!cityWrap) return;
        var typeaheadBox = cityWrap.querySelector('.city-typeahead');
        if (!typeaheadBox) return;
        var input = typeaheadBox.querySelector('input[name="' + prefix + '_city_name"]');
        var hidden = typeaheadBox.querySelector('input[name="' + prefix + '_city_code"]');
        if (!input) return;
        var suggBox = null, t;

        // FIX 2026-08-14 (TEMA REGISTRAZIONE TALENT): trattini, spazi e apostrofi non devono essere
        // vincolanti — "saint vincent", "saint-vincent" e "Saint-Vincent" devono trovare lo stesso
        // comune. L'endpoint fa un match letterale, quindi gli mandiamo la PAROLA PIU' LUNGA digitata
        // (es. "vincent") e poi filtriamo/ordiniamo qui ignorando punteggiatura e accenti.
        function toaNorm(s) {
            return (s || '').toLowerCase().normalize('NFD').replace(/[\u0300-\u036f]/g, '').replace(/[^a-z0-9]/g, '');
        }
        function toaTokens(s) {
            return (s || '').split(/[\s\-'’.]+/).map(toaNorm).filter(function(x) { return x.length > 1; });
        }
        var lastTokens = [];

        input.addEventListener('input', function() {
            clearTimeout(t);
            // se l'utente riscrive a mano dopo aver scelto dall'elenco, il codice comune restava
            // quello vecchio -> testo e codice disallineati.
            if (hidden) hidden.value = '';
            var q = this.value.trim();
            if (q.length < 2) { hideSugg(); return; }
            lastTokens = toaTokens(q);
            var qSend = lastTokens.slice().sort(function(a, b) { return b.length - a.length; })[0] || q;
            t = setTimeout(function() {
                fetch(GEO_ENDPOINT + '?type=cities&nation=' + encodeURIComponent(typeaheadBox.dataset.nation || 'IT') + '&q=' + encodeURIComponent(qSend))
                    .then(function(r){return r.json();})
                    .then(showSugg)
                    .catch(function(){});
            }, 250);
        });
        input.addEventListener('blur', function() { setTimeout(hideSugg, 200); });

        function showSugg(list) {
            hideSugg();
            if (!list || !list.length) return;
            // Tiene solo i comuni che contengono TUTTE le parole digitate (normalizzate) e mette in
            // cima quelli che INIZIANO con la prima parola: senza questo, cercando "saint"
            // Saint-Vincent usciva 16° su 16 e il limite di suggerimenti lo tagliava fuori.
            var toks = lastTokens || [];
            var filtered = list.filter(function(c) {
                var n = toaNorm(c.name_local || c.display);
                return toks.every(function(tk) { return n.indexOf(tk) > -1; });
            });
            if (filtered.length) list = filtered; // se il filtro svuota tutto, meglio i risultati grezzi
            var first = toks[0] || '';
            list = list.slice().sort(function(a, b) {
                var an = toaNorm(a.name_local || a.display), bn = toaNorm(b.name_local || b.display);
                var ap = an.indexOf(first) === 0 ? 0 : 1, bp = bn.indexOf(first) === 0 ? 0 : 1;
                if (ap !== bp) return ap - bp;
                return an.localeCompare(bn);
            });
            suggBox = document.createElement('div');
            suggBox.style.cssText = 'position:absolute; background:#0e0e0e; border:1px solid rgba(200,255,0,0.3); border-radius:8px; max-height:240px; overflow:auto; z-index:1000; box-shadow:0 6px 20px rgba(0,0,0,0.6); margin-top:4px;';
            suggBox.style.width = input.offsetWidth + 'px';
            list.slice(0,30).forEach(function(c) {
                var item = document.createElement('div');
                item.style.cssText = 'padding:10px 14px; cursor:pointer; color:#fff; font-size:0.92rem;';
                item.textContent = c.display || c.name_local;
                item.addEventListener('mouseenter', function(){ item.style.background='rgba(200,255,0,0.12)'; });
                item.addEventListener('mouseleave', function(){ item.style.background='transparent'; });
                item.addEventListener('mousedown', function(e){
                    e.preventDefault();
                    input.value = c.name_local;
                    if (hidden) hidden.value = c.code;
                    /* ═══ AREA PER FR/ES/GB ═══ (2026-08-21, ridotto ai soli 3 paesi il 26/08)
                       Per questi paesi il campo Provincia è nascosto ma serve comunque il dato
                       pubblico: l'area sta fra parentesi nel display dell'endpoint comuni,
                       "Manchester (Greater Manchester)". NON si usa c.regione: per GB è quasi
                       sempre vuoto e per ES/FR contiene la regione grande ("Cataluña" invece di
                       "Barcelona"). Verificato dal vivo sull'endpoint il 21/08/2026.
                       L'Italia resta esclusa (provincia scelta dalla tendina) e gli altri paesi
                       non passano più di qui: usano la tendina città grandi (TEMA-AREE-GEOGRAFICHE). */
                    var natSel = (typeaheadBox.dataset.nation || 'IT').toUpperCase();
                    if (natSel !== 'IT') {
                        var provEst = document.querySelector('input[name="' + prefix + '_provincia"]');
                        if (provEst) {
                            var mArea = /\(([^)]+)\)\s*$/.exec(c.display || '');
                            provEst.value = mArea ? mArea[1].trim() : '';
                        }
                    }
                    hideSugg();
                });
                suggBox.appendChild(item);
            });
            var rect = input.getBoundingClientRect();
            suggBox.style.left = (rect.left + window.scrollX) + 'px';
            suggBox.style.top = (rect.bottom + window.scrollY) + 'px';
            document.body.appendChild(suggBox);
        }
        function hideSugg() {
            if (suggBox && suggBox.parentNode) suggBox.parentNode.removeChild(suggBox);
            suggBox = null;
        }
    }

    /* 2026-08-21 — accende/spegne il blocco agenzia (Step 2) secondo la nazione di RESIDENZA.
       Se si spegne, azzera le risposte: così non restano dati di un paese scelto per sbaglio. */
    function updateAgenziaVisibility(nationCode) {
        var wrap = document.getElementById('toaTalentAgenziaWrap');
        if (!wrap) return;
        var visibile = agenziaVisibileFor(nationCode);
        wrap.style.display = visibile ? '' : 'none';
        if (visibile) return;
        var hid = wrap.querySelector('input[name="ag_presente"]');
        if (hid) hid.value = '0';
        var exHid = wrap.querySelector('input[name="ag_esclusiva"]');
        if (exHid) exHid.value = '0';
        wrap.querySelectorAll('.toa-talent-toggle').forEach(function(b) {
            if (b.dataset.value === '0') { b.classList.add('active'); } else { b.classList.remove('active'); }
        });
        wrap.querySelectorAll('input[type="text"], input[type="date"]').forEach(function(i) { i.value = ''; });
        var box = document.getElementById('toaTalentAgenziaBox');
        if (box) box.style.display = 'none';
        var exBox = document.getElementById('toaTalentAgEsclusivaBox');
        if (exBox) exBox.style.display = 'none';
    }

    // Listener cambio nazione
    if (nationSelect) {
        nationSelect.addEventListener('toa:select', function(e) {
            handleNationChange(e.detail.value, 'res');
            updateAgenziaVisibility(e.detail.value);   // 2026-08-21 blocco agenzia
        });
    }
    if (domNationSelect) {
        domNationSelect.addEventListener('toa:select', function(e) {
            handleNationChange(e.detail.value, 'dom');
        });
    }

    // Init iniziale (default IT)
    setTimeout(function() {
        handleNationChange('IT', 'res');
        updateAgenziaVisibility('IT');   // 2026-08-21 blocco agenzia (IT è UE → nascosto)
        // Attacca typeahead UNA volta sui campi statici (sia residenza che domicilio)
        attachCityTypeaheadStatic('res');
        attachCityTypeaheadStatic('dom');
    }, 600);

    // ─── 8. Toggle domicilio ─────────────────────────────────
    var domicilioToggleGroup = document.getElementById('toaTalentDomCoincideGroup');
    var domicilioBox = document.getElementById('toaTalentDomicilioBox');
    if (domicilioToggleGroup) {
        domicilioToggleGroup.addEventListener('toa:toggle', function(e) {
            // value '1' = coincide → nascondi box, '0' = diverso → mostra
            if (e.detail.value === '0') {
                domicilioBox.style.display = '';
                if (domNationSelect && !domNationSelect.dataset.loaded) {
                    loadNations(domNationSelect);
                    domNationSelect.dataset.loaded = '1';
                    // FIX: dopo aver caricato le nations, inizializza UI per IT (default)
                    setTimeout(function() {
                        handleNationChange('IT', 'dom');
                    }, 700);
                }
            } else {
                domicilioBox.style.display = 'none';
            }
        });
    }

    /* ─── 8-bis. Blocco agenzia (2026-08-21) ──────────────────
       Stesso schema del toggle domicilio: risposta "Sì" → apre il box. */
    var agenziaGroup = document.getElementById('toaTalentAgenziaGroup');
    var agenziaBox   = document.getElementById('toaTalentAgenziaBox');
    if (agenziaGroup && agenziaBox) {
        agenziaGroup.addEventListener('toa:toggle', function(e) {
            agenziaBox.style.display = (e.detail.value === '1') ? '' : 'none';
        });
    }
    var agEsclGroup = document.getElementById('toaTalentAgEsclusivaGroup');
    var agEsclBox   = document.getElementById('toaTalentAgEsclusivaBox');
    if (agEsclGroup && agEsclBox) {
        agEsclGroup.addEventListener('toa:toggle', function(e) {
            agEsclBox.style.display = (e.detail.value === '1') ? '' : 'none';
        });
    }

    // ─── 9. UPLOADER ──────────────────────────────────────────
    var profileThumb = document.getElementById('toaTalentProfileThumb');
    var photosThumbs = document.getElementById('toaTalentPhotosThumbs');
    var photosCounter = document.getElementById('toaTalentPhotosCounter');

    function updateCounters() {
        if (photosCounter) photosCounter.innerHTML = '<strong>' + uploadState.photos.length + '</strong> / ' + MAX_PHOTOS;
        // 2026-08-14: contatore per singola card album + barra completamento
        if (typeof albumCards !== 'undefined' && albumCards) {
            albumCards.forEach(function(card) {
                var n  = photosInAlbum(card.dataset.album);
                var el = document.getElementById('toaTalentCount_' + card.dataset.album);
                if (el) el.textContent = n;
                // verde quando l'album ha raggiunto il minimo consigliato (3)
                var box = document.getElementById('toaTalentCountBox_' + card.dataset.album);
                if (box) box.classList.toggle('ok', n >= MIN_PER_ALBUM);
            });
            updateAlbumVisibility(); // aggiorna anche pallini e numeri sulle linguette
        }
    }
    updateCounters();

    function setupDropzone(zoneId, inputId, mode, album) {
        var zone = document.getElementById(zoneId);
        var input = document.getElementById(inputId);
        if (!zone || !input) return;

        zone.addEventListener('click', function(e) {
            if (e.target === zone || e.target.closest('.toa-talent-dropzone-text, .toa-talent-dropzone-icon, .toa-talent-dropzone-hint')) {
                input.click();
            }
        });
        zone.addEventListener('dragover', function(e) { e.preventDefault(); zone.classList.add('dragover'); });
        zone.addEventListener('dragleave', function() { zone.classList.remove('dragover'); });
        zone.addEventListener('drop', function(e) {
            e.preventDefault();
            zone.classList.remove('dragover');
            handleFiles(e.dataTransfer.files, mode, album);
        });
        input.addEventListener('change', function() {
            handleFiles(input.files, mode, album);
            input.value = '';
        });
    }
    setupDropzone('toaTalentProfileDrop', 'toaTalentProfileInput', 'profile');
    setupDropzone('toaTalentPhotosDrop', 'toaTalentPhotosInput', 'photo'); // resta per compatibilità: se il riquadro unico non c'è più, esce subito

    /* ─── 9-bis. ALBUM FOTO — 2026-08-14 (TEMA REGISTRAZIONE TALENT) ───────────
       Una card per album: si vedono solo quelle che servono ai ruoli spuntati allo Step 3.
       Mappa in page-registrati-talent.php ($TALENT_ALBUM), qui si legge solo data-roles. */
    var albumCards = Array.prototype.slice.call(document.querySelectorAll('.toa-album-card'));
    albumCards.forEach(function(card) {
        setupDropzone('toaTalentDrop_' + card.dataset.album, 'toaTalentInput_' + card.dataset.album, 'photo', card.dataset.album);
    });

    /* 2026-08-14 — pulsante video, solo negli album che lo prevedono (Pola, Portfolio moda,
       Portfolio attore). Il CRM tiene i video come righe separate con album_tipo video_creator
       o video_selftape: non si sovrascrivono. */
    var MAX_VIDEO_MB = 50;
    document.querySelectorAll('.toa-alb-video').forEach(function(zone) {
        var code = zone.id.replace('toaTalentVidDrop_', '');
        var input = document.getElementById('toaTalentVidInput_' + code);
        if (!input) return;
        zone.addEventListener('click', function(e) {
            if (e.target === zone || e.target.closest('.toa-talent-dropzone-text, .toa-talent-dropzone-icon, .toa-talent-dropzone-hint')) input.click();
        });
        input.addEventListener('change', function() {
            var f = input.files[0];
            input.value = '';
            if (!f) return;
            if (!/^video\//i.test(f.type)) { showInlineError('toaTalentPhotosError', tmsg(MSG.fileInvalid) + ': ' + f.name, true); return; }
            if (f.size > MAX_VIDEO_MB * 1024 * 1024) { showInlineError('toaTalentPhotosError', tmsg(MSG.fileTooBig) + ': ' + f.name + ' (max ' + MAX_VIDEO_MB + 'MB)', true); return; }
            // un solo video per tipo: il nuovo sostituisce quello scelto prima
            uploadState.videos = (uploadState.videos || []).filter(function(v) { return v.album !== zone.dataset.albumvideo; });
            uploadState.videos.push({ file: f, album: zone.dataset.albumvideo, id: 'v_' + Date.now() });
            renderVideoScelto(code, zone.dataset.albumvideo, f.name);
        });
    });

    function renderVideoScelto(code, albumVideo, nome) {
        var card = document.querySelector('.toa-album-card[data-album="' + code + '"]');
        if (!card) return;
        var box = card.querySelector('.toa-alb-video-scelto');
        if (!box) {
            box = document.createElement('div');
            box.className = 'toa-alb-video-scelto';
            var nota = card.querySelector('.toa-alb-video-nota');
            if (nota) nota.parentNode.insertBefore(box, nota.nextSibling); else card.appendChild(box);
        }
        box.innerHTML = '';
        var t = document.createElement('span');
        t.textContent = '🎬 ' + nome;
        var del = document.createElement('button');
        del.type = 'button';
        del.className = 'toa-alb-video-del';
        del.textContent = '×';
        del.addEventListener('click', function() {
            uploadState.videos = (uploadState.videos || []).filter(function(v) { return v.album !== albumVideo; });
            box.remove();
        });
        box.appendChild(t);
        box.appendChild(del);
    }

    function photosInAlbum(code) {
        return uploadState.photos.filter(function(p) { return p.album === code; }).length;
    }

    /* 2026-08-14 — le card degli album si vedono SEMPRE tutte (Marco: serve l'impatto visivo di
       quali album esistono). Quelle non richieste dai ruoli scelti restano visibili ma spente. */
    var albumsWrap = document.getElementById('toaTalentAlbums');
    function updateAlbumVisibility() {
        var roles = Array.prototype.map.call(
            document.querySelectorAll('#toaTalentCategoriesImmagine input[type="checkbox"]:checked'),
            function(cb) { return cb.value; }
        );
        var txtOn  = albumsWrap ? (albumsWrap.dataset.serveOn  || '') : '';
        var txtOff = albumsWrap ? (albumsWrap.dataset.serveOff || '') : '';
        albumCards.forEach(function(card) {
            var want = card.dataset.roles || '*';
            var serve = (want === '*') || want.split(',').some(function(r) { return roles.indexOf(r.trim()) > -1; });
            card.classList.toggle('is-off', !serve);
            var lab = card.querySelector('.toa-album-serve');
            if (lab) {
                lab.textContent = serve ? txtOn : txtOff;
                lab.className = 'toa-album-serve ' + (serve ? 'on' : 'off');
            }
            // proposta "aggiungi il ruolo": visibile solo se l'album non serve ai ruoli spuntati
            var addBox = card.querySelector('.toa-alb-addrole');
            if (addBox) addBox.hidden = serve;
            // linguetta: pallino acceso se l'album serve, verde se ha già foto dentro
            var tab = document.querySelector('.toa-alb-tab[data-tab="' + card.dataset.album + '"]');
            if (tab) {
                var n = photosInAlbum(card.dataset.album);
                tab.classList.toggle('serve', serve);
                tab.classList.toggle('done', n >= MIN_PER_ALBUM); // verde solo col minimo consigliato
                var nEl = document.getElementById('toaTalentTabN_' + card.dataset.album);
                if (nEl) nEl.textContent = n > 0 ? '(' + n + ')' : '';
            }
        });
        // WhatsApp fotografo: messaggio "cinema" per chi fa solo l'attore, "moda" negli altri casi
        var cinema = roles.indexOf('actor') > -1 && roles.indexOf('model') === -1;
        document.querySelectorAll('a[data-wa="1"]').forEach(function(a) {
            var msg = cinema ? a.dataset.cinema : a.dataset.moda;
            a.href = 'https://wa.me/' + a.dataset.num + '?text=' + encodeURIComponent(msg || '');
        });
        updateCompleteness();
    }

    /* 2026-08-14 — regole per i minorenni, applicate appena si scrive la data di nascita:
       1) l'album "Fiere e eventi" sparisce (hostess e steward sono lavori vietati ai minori)
       2) il mese/anno dello scatto diventa obbligatorio su OGNI foto, non solo Pola e Dettagli */
    function aggiornaRegoleMinore() {
        var min = isMinore();
        // #739: casella "lavori con l'AI" solo per maggiorenni
        var caiBox = document.getElementById('toaTalentConsensoAi');
        if (caiBox) {
            caiBox.style.display = min ? 'none' : '';
            var caiInp = caiBox.querySelector('input[name="consenso_ai"]');
            if (caiInp && min) caiInp.checked = false;
        }
        var tabEventi  = document.querySelector('.toa-alb-tab[data-tab="eventi"]');
        var cardEventi = document.querySelector('.toa-album-card[data-album="eventi"]');
        if (tabEventi) tabEventi.style.display = min ? 'none' : '';
        if (cardEventi && min) {
            cardEventi.hidden = true;
            // se stavo guardando proprio quell'album, torno al primo
            if (tabEventi && tabEventi.classList.contains('active')) {
                var primo = document.querySelector('.toa-alb-tab');
                if (primo) primo.click();
            }
            // e tolgo le foto eventualmente già caricate lì dentro
            uploadState.photos.filter(function(p) { return p.album === 'eventi'; })
                .forEach(function(p) { removeFile(p.id); });
        }
        // aggiorna l'obbligo sulle date già a video
        document.querySelectorAll('.toa-thumb-data').forEach(function(sel) {
            var card = sel.closest('.toa-album-card');
            var alb  = card ? card.dataset.album : '';
            var obbl = min || DATA_OBBLIGATORIA.indexOf(alb) > -1;
            sel.classList.toggle('obbl', obbl);
            var lab = sel.parentElement.querySelector('label');
            if (lab) {
                var base = tmsg(MSG.scattataIl);
                lab.textContent = obbl ? base + ' *' : base;
            }
        });
        updateAlbumVisibility();
    }

    /* "+ Attore/Attrice": spunta il ruolo allo Step 3 senza tornare indietro a mano.
       Il resto (pallini, barra, album che si accende) si aggiorna da solo. */
    document.querySelectorAll('.toa-alb-addrole-btn').forEach(function(btn) {
        btn.addEventListener('click', function() {
            var cb = document.querySelector('#toaTalentCategoriesImmagine input[value="' + btn.dataset.role + '"]');
            if (!cb) return;
            cb.checked = true;
            // il chip mostra la selezione con la classe 'checked' (vedi riga ~216)
            var chip = cb.closest('.toa-talent-category-chip');
            if (chip) chip.classList.add('checked');
            cb.dispatchEvent(new Event('change', { bubbles: true }));
        });
    });

    /* Linguette: si apre un album alla volta, gli altri restano visibili in cima. */
    document.querySelectorAll('.toa-alb-tab').forEach(function(btn) {
        btn.addEventListener('click', function() {
            var code = btn.dataset.tab;
            document.querySelectorAll('.toa-alb-tab').forEach(function(b) { b.classList.toggle('active', b === btn); });
            albumCards.forEach(function(c) { c.hidden = (c.dataset.album !== code); });
        });
    });

    /* Galleria che scorre dentro le card: stesso comportamento di quella del selfie,
       ma generica (tutte le .toa-foto-gallery con data-auto, non un solo id). */
    /* 2026-08-14 — le due colonne di una scheda scorrono INSIEME: la foto giusta e la foto
       sbagliata dello stesso soggetto restano affiancate. L'ordine delle coppie viene mescolato
       a ogni caricamento, ma con la STESSA permutazione sulle due colonne, altrimenti si
       spaiano. Quando anche la foto di destra è un "sì" (dettagli senza corrispettivo
       sbagliato), la fascia sotto diventa verde. */
    function capTesto(el, kind) {
        var w = document.getElementById('toaTalentAlbums');
        if (!w || !el) return;
        el.textContent = kind === 'si' ? (w.dataset.capSi || '') : (w.dataset.capNo || '');
    }
    function aggiornaDidascalia(fig) {
        var att = fig.querySelector('.toa-fg-slide.active');
        var cap = fig.querySelector('figcaption');
        if (!att || !cap) return;
        var kind = att.dataset.kind || (fig.classList.contains('si') ? 'si' : 'no');
        fig.classList.toggle('si', kind === 'si');
        fig.classList.toggle('no', kind !== 'si');
        capTesto(cap, kind);
        // spunta o croce al centro dell'immagine
        var mark = fig.querySelector('.toa-alb-mark');
        if (mark) mark.textContent = (kind === 'si') ? '✓' : '✕';
    }
    document.querySelectorAll('.toa-alb-ex[data-paired]').forEach(function(ex) {
        var gall = ex.querySelectorAll('.toa-foto-gallery');
        if (!gall.length) return;
        var n = gall[0].querySelectorAll('.toa-fg-slide').length;
        if (!n) return;
        // stessa permutazione per tutte e due le colonne
        var ordine = Array.from({ length: n }, function(_, i) { return i; });
        for (var j = ordine.length - 1; j > 0; j--) {
            var k = Math.floor(Math.random() * (j + 1));
            var t = ordine[j]; ordine[j] = ordine[k]; ordine[k] = t;
        }
        gall.forEach(function(g) {
            var sl = Array.prototype.slice.call(g.querySelectorAll('.toa-fg-slide'));
            ordine.forEach(function(idx) { g.appendChild(sl[idx]); });
            g.querySelectorAll('.toa-fg-slide').forEach(function(el, i) { el.classList.toggle('active', i === 0); });
        });
        ex.querySelectorAll('figure').forEach(aggiornaDidascalia);
        if (n < 2) return;
        var pos = 0;
        setInterval(function() {
            pos = (pos + 1) % n;
            gall.forEach(function(g) {
                var sl = g.querySelectorAll('.toa-fg-slide');
                sl.forEach(function(el, i) { el.classList.toggle('active', i === pos); });
            });
            ex.querySelectorAll('figure').forEach(aggiornaDidascalia);
        }, 2600);
    });
    // galleria singola (foto profilo dello Step 1): comportamento di prima.
    // Niente :not() con selettore composto — su Safari vecchi fa esplodere tutto lo script.
    document.querySelectorAll('.toa-foto-gallery[data-auto]').forEach(function(g) {
        if (g.closest('.toa-alb-ex')) return; // le coppie sono già gestite sopra
        var s = g.querySelectorAll('.toa-fg-slide');
        if (s.length < 2) return;
        var i = 0;
        setInterval(function() {
            s[i].classList.remove('active');
            i = (i + 1) % s.length;
            s[i].classList.add('active');
        }, 2200);
    });
    document.querySelectorAll('#toaTalentCategoriesImmagine input[type="checkbox"]').forEach(function(cb) {
        cb.addEventListener('change', updateAlbumVisibility);
    });

    /* Barra "profilo completo": stessi pesi del CRM (profilo_completezza.php)
       base 40 · polaroid 30 · foto del ruolo 20 · extra 10. Qui è solo una stima
       che si muove mentre l'utente compila; dopo l'invio la verità la dà il CRM. */
    function updateCompleteness() {
        var fill  = document.getElementById('toaTalentCompletenessFill');
        var pctEl = document.getElementById('toaTalentCompletenessPct');
        if (!fill || !pctEl) return;
        var baseFields = ['nome','cognome','email','telefono','data_nascita','res_nation','res_city_name','altezza','taglia'];
        var filled = 0;
        baseFields.forEach(function(n) {
            var el = form.querySelector('[name="' + n + '"]');
            if (el && String(el.value || '').trim()) filled++;
        });
        /* 2026-08-15 — punteggio PROPORZIONALE: a modulo vuoto deve dare 0, e ogni cosa in più
           (una foto, un social, il video) deve muovere la percentuale. Prima l'anagrafica vuota
           dava comunque 20 punti perché la fetta "album del ruolo" veniva regalata. */
        var pct = 40 * filled / baseFields.length;
        var richiesti = albumCards.filter(function(c) {
            return !c.classList.contains('is-off') && c.dataset.album !== 'polaroid' && c.dataset.album !== 'casual';
        });
        // se il ruolo non chiede album extra, quei 20 punti passano alle Pola
        var pesoPola = richiesti.length ? 30 : 50;
        pct += pesoPola * Math.min(photosInAlbum('polaroid'), MIN_PER_ALBUM) / MIN_PER_ALBUM;
        if (richiesti.length) {
            var somma = 0;
            richiesti.forEach(function(c) { somma += Math.min(photosInAlbum(c.dataset.album), MIN_PER_ALBUM) / MIN_PER_ALBUM; });
            pct += 20 * somma / richiesti.length;
        }
        // extra: misure, social, video, foto libere — ognuno vale un quarto della fetta
        var extra = 0;
        var mis = form.querySelector('[name="misura_petto"]');
        if (mis && mis.value) extra++;
        if (['instagram','tiktok','youtube'].some(function(n) { var e = form.querySelector('[name="' + n + '"]'); return e && e.value.trim(); })) extra++;
        if ((uploadState.videos || []).length) extra++;
        if (photosInAlbum('casual') > 0) extra++;
        pct += 10 * extra / 4;
        pct = Math.max(0, Math.min(100, Math.round(pct)));
        fill.style.width = pct + '%';
        pctEl.textContent = pct + '%';
        aggiornaMessaggio(pct);
        aggiornaCosaManca(baseFields);
    }

    /* Quanto manca a chiudere lo Step 1 — è il conto che vede l'utente sulla prima pagina. */
    function statoStep1() {
        var campi = ['nome', 'cognome', 'email', 'telefono', 'data_nascita', 'sesso', 'res_nation', 'res_city_name'];
        var nat = form.querySelector('[name="res_nation"]');
        // 2026-08-26 — la città pubblica conta anche per gli esteri con tendina, non solo per l'Italia
        var areaBoxS1 = document.querySelector('#toaTalentCityWrap .city-area');
        var areaVisS1 = !!(areaBoxS1 && areaBoxS1.style.display !== 'none');
        if ((nat && nat.value === 'IT') || areaVisS1) campi.push('res_provincia');
        var fatti = 0;
        campi.forEach(function(n) {
            var el = form.querySelector('[name="' + n + '"]');
            if (el && String(el.value || '').trim()) fatti++;
        });
        var totali = campi.length + 1;              // +1 = foto primo piano
        if (uploadState.photoProfile) fatti++;
        return { fatti: fatti, totali: totali, mancano: Math.max(0, totali - fatti) };
    }

    /* Messaggio che accompagna la percentuale: più sale, più diventa incoraggiante. */
    function aggiornaMessaggio(pct) {
        var box = document.getElementById('toaTalentSticky');
        var msg = document.getElementById('toaTalentCompMsg');
        var fill = document.getElementById('toaTalentCompletenessFill');
        var pctEl = document.getElementById('toaTalentCompletenessPct');
        if (!box || !msg) return;
        var k = pct >= 100 ? 'm4' : pct >= 90 ? 'm3' : pct >= 70 ? 'm2' : pct >= 40 ? 'm1' : 'm0';
        // 2026-08-15 — colore della barra e parola sul livello: rosso finché è inutile, verde quando conta
        var col = pct >= 90 ? '#22c55e' : pct >= 70 ? '#c8ff00' : pct >= 40 ? '#f59e0b' : '#ef4444';
        var liv = pct >= 70 ? 'alta' : pct >= 40 ? 'media' : 'bassa';
        if (fill) fill.style.background = col;
        if (pctEl) pctEl.style.color = col;
        /* 2026-08-15 — finché è sullo Step 1 e non ha ancora premuto Continua, il messaggio non
           deve dire che è impossibile contattarlo (sta scrivendo proprio in quel momento):
           deve spingerlo a finire quei campi e passare avanti, che è il momento in cui il
           contatto entra davvero nel database. */
        var leadFatto = (typeof step1Lead !== 'undefined' && step1Lead && step1Lead.done);
        var testa;
        if (stepCorrente() === 1 && !leadFatto) {
            /* Sullo Step 1 la barra NON mostra la percentuale globale: mostra solo quanto manca
               a finire QUESTA pagina. L'obiettivo deve sembrare a portata di mano, perché è qui
               che si vince o si perde l'iscrizione. */
            var s1 = statoStep1();
            var quota = Math.round(100 * s1.fatti / s1.totali);
            if (fill) fill.style.background = quota >= 100 ? '#22c55e' : '#c8ff00';
            if (pctEl) { pctEl.textContent = s1.fatti + '/' + s1.totali; pctEl.style.color = quota >= 100 ? '#22c55e' : '#c8ff00'; }
            if (fill) fill.style.width = quota + '%';
            testa = s1.mancano > 0
                ? tmsg(s1.mancano === 1 ? MSG.mancaUno : MSG.mancanoN).replace('%n', s1.mancano)
                : tmsg(MSG.step1Pronto);
            msg.innerHTML = '<strong style="color:' + (quota >= 100 ? '#22c55e' : '#c8ff00') + '">' + testa + '</strong>';
            return;
        } else if (leadFatto && pct < 40) {
            testa = tmsg(MSG.giaDentro);
        } else if (pct === 0) {
            testa = tmsg(MSG.possibZero);
        } else {
            testa = tmsg(MSG.possibilita).replace('%p', pct + '%').replace('%l', tmsg(MSG['liv_' + liv]));
        }
        msg.innerHTML = '<strong style="color:' + col + '">' + testa + '</strong><br>' + (box.dataset[k] || '');
    }

    /* "Scopri cosa manca": elenco cliccabile, ogni voce porta dove va compilata. */
    var ETICHETTE_CAMPI = {
        nome:{it:'Nome',en:'First name',fr:'Prénom',es:'Nombre'},
        cognome:{it:'Cognome',en:'Last name',fr:'Nom',es:'Apellido'},
        email:{it:'Email',en:'Email',fr:'E-mail',es:'Email'},
        telefono:{it:'Telefono',en:'Phone',fr:'Téléphone',es:'Teléfono'},
        data_nascita:{it:'Data di nascita',en:'Date of birth',fr:'Date de naissance',es:'Fecha de nacimiento'},
        res_nation:{it:'Nazione',en:'Country',fr:'Pays',es:'País'},
        res_city_name:{it:'Città',en:'City',fr:'Ville',es:'Ciudad'},
        altezza:{it:'Altezza',en:'Height',fr:'Taille',es:'Altura'},
        taglia:{it:'Taglia',en:'Clothing size',fr:'Taille vêtements',es:'Talla'}
    };
    var STEP_DI = { nome:1, cognome:1, email:1, telefono:1, data_nascita:1, res_nation:1, res_city_name:1, altezza:3, taglia:3 };

    function aggiornaCosaManca(baseFields) {
        var box  = document.getElementById('toaTalentManca');
        var wrap = document.getElementById('toaTalentSticky');
        if (!box || !wrap) return;
        box.innerHTML = '';
        var voci = [];
        baseFields.forEach(function(n) {
            var el = form.querySelector('[name="' + n + '"]');
            if (el && !String(el.value || '').trim()) {
                voci.push({ testo: tmsg(ETICHETTE_CAMPI[n] || { it:n, en:n, fr:n, es:n }), step: STEP_DI[n] || 1, campo: n });
            }
        });
        if (!uploadState.photoProfile) {
            voci.push({ testo: tmsg({ it:'Foto primo piano', en:'Close-up photo', fr:'Photo gros plan', es:'Foto primer plano' }), step: 1 });
        }
        albumCards.forEach(function(c) {
            if (c.classList.contains('is-off')) return;
            var n = photosInAlbum(c.dataset.album);
            if (n >= MIN_PER_ALBUM) return;
            var tab = document.querySelector('.toa-alb-tab[data-tab="' + c.dataset.album + '"]');
            var nome = tab ? tab.childNodes[1].textContent.trim() : c.dataset.album;
            voci.push({
                testo: (MIN_PER_ALBUM - n) + ' ' + tmsg({ it:'foto in', en:'photos in', fr:'photos dans', es:'fotos en' }) + ' ' + nome,
                step: 4, album: c.dataset.album
            });
        });
        document.querySelectorAll('.toa-alb-video').forEach(function(z) {
            var alb = z.dataset.albumvideo;
            var card = z.closest('.toa-album-card');
            if (!card || card.classList.contains('is-off')) return;
            var gia = (uploadState.videos || []).some(function(v) { return v.album === alb; });
            if (gia) return;
            voci.push({
                testo: tmsg({ it:'Video in', en:'Video in', fr:'Vidéo dans', es:'Vídeo en' }) + ' ' + (document.querySelector('.toa-alb-tab[data-tab="' + card.dataset.album + '"]') || {}).textContent.trim(),
                step: 4, album: card.dataset.album
            });
        });
        if (!voci.length) {
            var ok = document.createElement('div');
            ok.className = 'toa-alb-manca-ok';
            ok.textContent = wrap.dataset.tutto || '';
            box.appendChild(ok);
            return;
        }
        voci.slice(0, 12).forEach(function(v) {
            var b = document.createElement('button');
            b.type = 'button';
            b.className = 'toa-alb-manca-chip';
            b.textContent = v.testo;
            b.addEventListener('click', function() {
                var box = document.getElementById('toaTalentManca');
                if (box) box.hidden = true;   // 2026-08-16: su telefono restava aperta e copriva il campo
                vaiA(v);
            });
            box.appendChild(b);
        });
    }

    /* Click su una voce di "cosa manca":
       - se il campo è nello step in cui sei, non ti sposta di passaggio: scorre lì e mette il fuoco
       - se è altrove, cambia passaggio ma ti lascia un pulsante per tornare dov'eri */
    function stepCorrente() {
        var a = form.querySelector('.toa-talent-step.active');
        return a ? parseInt(a.dataset.step, 10) : 1;
    }
    function evidenzia(el) {
        if (!el) return;
        el.scrollIntoView({ block: 'center', behavior: 'smooth' });
        el.classList.add('toa-alb-evidenzia');
        setTimeout(function() { el.classList.remove('toa-alb-evidenzia'); }, 2600);
        if (typeof el.focus === 'function') { try { el.focus({ preventScroll: true }); } catch (e) { el.focus(); } }
    }
    function vaiA(v) {
        var da = stepCorrente();
        if (v.step !== da) {
            showStep(v.step);
            mostraTorna(da);
        }
        if (v.album) {
            var t = document.querySelector('.toa-alb-tab[data-tab="' + v.album + '"]');
            if (t) t.click();
        }
        setTimeout(function() {
            var target = v.campo ? form.querySelector('[name="' + v.campo + '"]') : null;
            if (!target && v.album) target = document.getElementById('toaTalentDrop_' + v.album);
            if (!target) target = document.querySelector('.toa-talent-step[data-step="' + v.step + '"]');
            evidenzia(target);
        }, v.step !== da ? 250 : 0);
    }
    function mostraTorna(step) {
        var barra = document.getElementById('toaTalentSticky');
        if (!barra) return;
        var vecchio = barra.querySelector('.toa-alb-torna');
        if (vecchio) vecchio.remove();
        var b = document.createElement('button');
        b.type = 'button';
        b.className = 'toa-alb-torna';
        b.textContent = tmsg(MSG.tornaA).replace('%s', step);
        b.addEventListener('click', function() {
            showStep(step);
            b.remove();
            var t = document.querySelector('.toa-talent-step[data-step="' + step + '"]');
            if (t) t.scrollIntoView({ block: 'start', behavior: 'smooth' });
        });
        var btn = document.getElementById('toaTalentMancaBtn');
        if (btn) btn.parentNode.insertBefore(b, btn.nextSibling);
    }

    var mancaBtn = document.getElementById('toaTalentMancaBtn');
    if (mancaBtn) {
        var etichettaApri = mancaBtn.textContent;
        mancaBtn.addEventListener('click', function() {
            var box = document.getElementById('toaTalentManca');
            if (!box) return;
            box.hidden = !box.hidden;
            mancaBtn.textContent = box.hidden ? etichettaApri : tmsg(MSG.chiudiElenco);
        });
    }
    if (form) form.addEventListener('input', updateCompleteness);
    updateAlbumVisibility();
    aggiornaRegoleMinore(); // se la data di nascita è già compilata (ritorno sul form)

    /* 2026-08-14 — scorciatoia per le revisioni: ?toa_step=4&toa_ruoli=model,actor apre lo step
       indicato con quei ruoli già spuntati, senza compilare tutto il form. Non salta nessuna
       validazione: al momento dell'invio i controlli restano quelli di sempre. */
    (function() {
        var qs = new URLSearchParams(window.location.search);
        var st = parseInt(qs.get('toa_step'), 10);
        var rl = qs.get('toa_ruoli');
        if (!st && !rl) return;
        if (rl) {
            var want = rl.split(',').map(function(x) { return x.trim(); });
            document.querySelectorAll('#toaTalentCategoriesImmagine input[type="checkbox"]').forEach(function(cb) {
                if (want.indexOf(cb.value) > -1) { cb.checked = true; cb.dispatchEvent(new Event('change', { bubbles: true })); }
            });
        }
        if (st >= 1 && st <= 4) setTimeout(function() { showStep(st); }, 700);

        /* Cambiando lingua dall'intestazione si ripartiva sempre dallo Step 1, quindi non si
           riusciva a rivedere la stessa schermata tradotta. Qui i parametri di revisione
           vengono riportati sui link del selettore lingua (header e footer). */
        document.querySelectorAll('.nav-lang-item, .wpml-ls-link').forEach(function(a) {
            var h = a.getAttribute('href');
            if (!h || h.indexOf('?') > -1) return;
            a.setAttribute('href', h + (h.slice(-1) === '/' ? '' : '/') + window.location.search);
        });
    })();

    function handleFiles(files, mode, album) {
        if (mode === 'profile') {
            // 1 sola foto profilo
            var file = files[0];
            if (!file) return;
            if (!/^image\//i.test(file.type)) { showInlineError('toaTalentProfileError', tmsg(MSG.photoMustBeImage), true); return; }
            if (file.size > MAX_PHOTO_SIZE_MB * 1024 * 1024) { showInlineError('toaTalentProfileError', tmsg(MSG.photoTooBig) + ' (max ' + MAX_PHOTO_SIZE_MB + 'MB)', true); return; }
            uploadState.photoProfile = { file: file, id: 'profile_' + Date.now() };
            renderProfileThumb(uploadState.photoProfile);
            updateCompleteness(); // 2026-08-15: anche la foto profilo conta nel conto dello Step 1
            return;
        }

        // Solo mode='photo' (no video)
        var maxSize = MAX_PHOTO_SIZE_MB * 1024 * 1024;

        Array.prototype.forEach.call(files, function(file) {
            if (uploadState.photos.length >= MAX_PHOTOS) {
                showInlineError('toaTalentPhotosError', tmsg(MSG.maxPhotos) + ' (' + MAX_PHOTOS + ')', true);
                return;
            }
            if (!/^image\//i.test(file.type)) { showInlineError('toaTalentPhotosError', tmsg(MSG.fileInvalid) + ': ' + file.name, true); return; }
            if (file.size > maxSize) {
                showInlineError('toaTalentPhotosError', tmsg(MSG.fileTooBig) + ': ' + file.name + ' (max ' + MAX_PHOTO_SIZE_MB + 'MB)', true);
                return;
            }
            // 2026-08-14: ogni foto porta con sé l'album di destinazione (default polaroid, com'era prima)
            var fileObj = { file: file, id: Date.now() + '_' + Math.random().toString(36).slice(2,8), album: album || 'polaroid' };
            uploadState.photos.push(fileObj);
            var box = document.getElementById('toaTalentThumbs_' + fileObj.album) || photosThumbs;
            if (box) renderThumb(fileObj, box, 'photo');
        });
        updateCounters();
    }

    function renderProfileThumb(fileObj) {
        if (!profileThumb) return;
        profileThumb.innerHTML = '';
        var reader = new FileReader();
        reader.onload = function(e) {
            profileThumb.innerHTML = '<img src="' + e.target.result + '" alt="">'
                + '<button type="button" class="toa-talent-profile-thumb-remove" id="toaTalentProfileRemove">×</button>';
            document.getElementById('toaTalentProfileRemove').addEventListener('click', function() {
                uploadState.photoProfile = null;
                profileThumb.innerHTML = '';
            });
        };
        reader.readAsDataURL(fileObj.file);
    }

    function renderThumb(fileObj, container, mode) {
        var thumb = document.createElement('div');
        thumb.className = 'toa-talent-thumb';
        thumb.dataset.id = fileObj.id;
        /* 2026-08-14 — sotto ogni miniatura, mese e anno in cui la foto è stata SCATTATA.
           Obbligatorio per Pola e Dettagli, facoltativo altrove. */
        if (mode === 'photo' && fileObj.album) {
            // per i minorenni la data dello scatto è obbligatoria su qualsiasi album
            var obbl = isMinore() || DATA_OBBLIGATORIA.indexOf(fileObj.album) > -1;
            var wrap = document.createElement('div');
            wrap.className = 'toa-thumb-data-wrap';
            var lab = document.createElement('label');
            lab.textContent = obbl ? tmsg(MSG.scattataIl) + ' *' : tmsg(MSG.scattataIl);
            // due tendine (mese + anno): il campo "month" del browser mostra solo trattini
            // e non si capisce cosa scrivere.
            var oggi = new Date(), annoOggi = oggi.getFullYear(), meseOggi = oggi.getMonth() + 1;
            var selM = document.createElement('select');
            selM.className = 'toa-thumb-data toa-thumb-mese' + (obbl ? ' obbl' : '');
            selM.dataset.for = fileObj.id;
            selM.innerHTML = '<option value="">' + tmsg(MSG.meseSel) + '</option>';
            tmsg(MSG.mesi).forEach(function(nome, idx) {
                selM.innerHTML += '<option value="' + String(idx + 1).padStart(2, '0') + '">' + nome + '</option>';
            });
            var selA = document.createElement('select');
            selA.className = 'toa-thumb-data toa-thumb-anno' + (obbl ? ' obbl' : '');
            selA.dataset.for = fileObj.id;
            selA.innerHTML = '<option value="">' + tmsg(MSG.annoSel) + '</option>';
            for (var y = annoOggi; y >= annoOggi - 20; y--) selA.innerHTML += '<option value="' + y + '">' + y + '</option>';
            function aggiornaData() {
                var m = selM.value, a = selA.value;
                // niente date future
                if (m && a && (+a > annoOggi || (+a === annoOggi && +m > meseOggi))) {
                    selM.value = ''; m = '';
                    showInlineError('toaTalentPhotosError', tmsg(MSG.dataFutura), true);
                }
                fileObj.data_scatto = (m && a) ? (a + '-' + m) : '';
                var manca = obbl && !fileObj.data_scatto;
                selM.classList.toggle('error', manca);
                selA.classList.toggle('error', manca);
            }
            selM.addEventListener('change', aggiornaData);
            selA.addEventListener('change', aggiornaData);
            wrap.appendChild(lab);
            wrap.appendChild(selM);
            wrap.appendChild(selA);
            fileObj._dataWrap = wrap; // agganciato dopo, dentro reader.onload (che svuota il thumb)
        }
        var reader = new FileReader();
        reader.onload = function(e) {
            thumb.innerHTML = '<img src="' + e.target.result + '" alt="">';
            var btn = document.createElement('button');
            btn.type = 'button';
            btn.className = 'toa-talent-thumb-remove';
            btn.textContent = '×';
            btn.addEventListener('click', function() { removeFile(fileObj.id); });
            thumb.appendChild(btn);
            if (fileObj._dataWrap) thumb.appendChild(fileObj._dataWrap); // 2026-08-14: campo data dello scatto
        };
        reader.readAsDataURL(fileObj.file);
        container.appendChild(thumb);
    }

    function removeFile(id) {
        uploadState.photos = uploadState.photos.filter(function(f) { return f.id !== id; });
        // 2026-08-14: la miniatura può stare in una qualsiasi delle card album, non più in un solo contenitore
        var thumb = document.querySelector('.toa-talent-thumbs [data-id="' + id + '"]');
        if (thumb) thumb.remove();
        updateCounters();
    }

    // ─── 11. Validazione step ────────────────────────────────
    function showFieldError(field, msg) {
        if (!field) return;
        field.classList.add('error');
        var err = field.parentNode.querySelector('.toa-talent-error-msg');
        if (err) { err.textContent = msg; err.classList.add('show'); }
    }
    function clearFieldErrors(scope) {
        scope.querySelectorAll('.toa-talent-input, .toa-talent-customselect').forEach(function(f){ f.classList.remove('error'); });
        scope.querySelectorAll('.toa-talent-error-msg').forEach(function(e){ e.classList.remove('show'); e.textContent = ''; });
    }
    // Mostra un messaggio inline in un .toa-talent-error-msg (sostituisce alert()).
    // el può essere un elemento o un id. auto=true → si auto-nasconde dopo 6s (errori upload transitori).
    function showInlineError(el, msg, auto) {
        if (typeof el === 'string') el = document.getElementById(el);
        if (!el) return;
        el.textContent = msg;
        el.classList.add('show');
        try { el.scrollIntoView({ behavior: 'smooth', block: 'center' }); } catch (e) {}
        if (el._hideT) clearTimeout(el._hideT);
        if (auto) el._hideT = setTimeout(function(){ el.classList.remove('show'); el.textContent = ''; }, 6000);
    }
    function validateStep(n) {
        var scope = form.querySelector('.toa-talent-step[data-step="'+n+'"]');
        if (!scope) return true;
        clearFieldErrors(scope);
        var ok = true;

        if (n === 1) {
            ['nome','cognome','email','telefono','data_nascita'].forEach(function(name) {
                var f = scope.querySelector('[name="'+name+'"]');
                if (f && !f.value.trim()) { showFieldError(f, tmsg(MSG.required)); ok = false; }
            });
            var emailF = scope.querySelector('[name="email"]');
            if (emailF && emailF.value && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(emailF.value)) {
                showFieldError(emailF, tmsg(MSG.emailInvalid)); ok = false;
            }
            // 2026-10-17 (ticket #665): coppie email/telefono + prefisso, regole dal CRM (TOA_CC)
            if (window.ToaContatti && ToaContatti.verifica().length) ok = false;

            // Sesso obbligatorio
            var sessoF = scope.querySelector('input[name="sesso"]');
            if (sessoF && !sessoF.value) {
                var sessoBox = sessoF.closest('.toa-talent-field');
                if (sessoBox) {
                    var er = sessoBox.querySelector('.toa-talent-error-msg');
                    if (er) { er.textContent = tmsg(MSG.pickGender); er.classList.add('show'); }
                }
                ok = false;
            }

            // Validazione genitore in base all'età
            var age = calcAge(dob.value);

            if (age >= 0 && age < 16) {
                // 0-15: dati genitore obbligatori
                ['genitore1_nome','genitore1_email','genitore1_telefono'].forEach(function(name) {
                    var f = scope.querySelector('[name="'+name+'"]');
                    if (f && !f.value.trim()) { showFieldError(f, tmsg(MSG.reqMinor)); ok = false; }
                });
                var gEmail = scope.querySelector('[name="genitore1_email"]');
                if (gEmail && gEmail.value && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(gEmail.value)) {
                    showFieldError(gEmail, tmsg(MSG.parentEmailInvalid)); ok = false;
                }
            } else if (age >= 16 && age < 18) {
                // 16-17: checkbox conferma genitore obbligatorio
                var parentConfirm = document.querySelector('input[name="parent_confirm"]');
                if (parentConfirm && !parentConfirm.checked) {
                    var pcBox = parentConfirm.closest('.toa-talent-field');
                    if (pcBox) {
                        var pcErr = pcBox.querySelector('.toa-talent-error-msg');
                        if (pcErr) { pcErr.textContent = tmsg(MSG.parentConfirm); pcErr.classList.add('show'); }
                    }
                    ok = false;
                }
            }
            if (!uploadState.photoProfile) {
                var photoSec = scope.querySelector('.toa-talent-upload-section');
                var photoErr = photoSec ? photoSec.querySelector('.toa-talent-error-msg') : null;
                if (photoErr) { photoErr.textContent = tmsg(MSG.photoReq); photoErr.classList.add('show'); }
                ok = false;
            }
            var disclaimer = scope.querySelector('[name="disclaimer_consent"]');
            if (disclaimer && !disclaimer.checked) {
                var b = disclaimer.closest('.toa-talent-field');
                if (b) {
                    var er = b.querySelector('.toa-talent-error-msg');
                    if (er) { er.textContent = tmsg(MSG.rulesReq); er.classList.add('show'); }
                }
                ok = false;
            }
            var gdpr = scope.querySelector('[name="gdpr_consent"]');
            if (gdpr && !gdpr.checked) {
                var b2 = gdpr.closest('.toa-talent-field');
                if (b2) {
                    var er2 = b2.querySelector('.toa-talent-error-msg');
                    if (er2) { er2.textContent = tmsg(MSG.gdprReq); er2.classList.add('show'); }
                }
                ok = false;
            }
            // Residenza: nazione + provincia (spostate qui 13/07 — lead capture Step 1 richiede la provincia per IT)
            var s1nation = scope.querySelector('[name="res_nation"]');
            if (!s1nation || !s1nation.value) {
                if (nationSelect) nationSelect.classList.add('error');
                ok = false;
            }
            /* 2026-08-26 (TEMA-AREE-GEOGRAFICHE) — la città pubblica è obbligatoria SEMPRE, non più
               solo per l'Italia: per l'Italia è la tendina province, per i paesi con tendina città
               grandi è quella. L'elemento da evidenziare in errore cambia di conseguenza.
               FR/ES/GB restano fuori: lì *_provincia lo riempie il typeahead comuni, non l'utente. */
            var s1areaBox = document.getElementById('toaTalentArea');
            var s1areaVisibile = !!(s1areaBox && s1areaBox.closest('.city-area') && s1areaBox.closest('.city-area').style.display !== 'none');
            if (s1nation && (s1nation.value === 'IT' || s1areaVisibile)) {
                var s1prov = scope.querySelector('[name="res_provincia"]');
                if (!s1prov || !s1prov.value) {
                    var s1provCs = s1areaVisibile ? s1areaBox : document.getElementById('toaTalentProvince');
                    if (s1provCs) s1provCs.classList.add('error');
                    ok = false;
                }
            }
            // Città/comune (residenza) — spostata nello Step 1 il 13/07 (residenza tutta insieme)
            var s1cityWrap = document.getElementById('toaTalentCityWrap');
            if (s1cityWrap) {
                var s1city = null;
                s1cityWrap.querySelectorAll('input[name="res_city_name"]').forEach(function(inp) {
                    var par = inp.closest('.city-typeahead, .city-select, .city-free, .city-area');
                    if (par && par.style.display !== 'none') s1city = inp;
                });
                if (!s1city) { ok = false; }
                else if (!s1city.value.trim()) { showFieldError(s1city, tmsg(MSG.pickCity)); ok = false; }
            }
        }

        if (n === 2) {
            var failReasons = [];

            // (nazione + provincia validate nello Step 1 — spostate 13/07)

            // (città validata nello Step 1 — spostata 13/07)

            // Domicilio diverso
            var domCoincide = scope.querySelector('[name="dom_coincide"]');
            if (domCoincide && domCoincide.value === '0') {
                var domNationVal = scope.querySelector('[name="dom_nation"]');
                if (!domNationVal || !domNationVal.value) {
                    if (domNationSelect) domNationSelect.classList.add('error');
                    ok = false;
                    failReasons.push('domicilio: nazione vuota');
                }
                var domNatCode = domNationVal ? domNationVal.value : '';
                if (domNatCode === 'IT') {
                    var domProvVal = scope.querySelector('[name="dom_provincia"]');
                    if (!domProvVal || !domProvVal.value) {
                        if (domProvinceSelect) domProvinceSelect.classList.add('error');
                        ok = false;
                        failReasons.push('domicilio: provincia IT vuota');
                    }
                }
                var domCityWrap = document.getElementById('toaTalentDomCityWrap');
                if (domCityWrap) {
                    var visDom = null;
                    var debugDomList = [];
                    domCityWrap.querySelectorAll('input[name="dom_city_name"]').forEach(function(inp, idx) {
                        var parent = inp.closest('.city-typeahead, .city-select, .city-free, .city-area');
                        var disp = parent ? parent.style.display : '?';
                        debugDomList.push('  #' + idx + ' parent=' + (parent?parent.className.replace(/[^a-z\-]/g,''):'?') + ' display="' + disp + '" value="' + inp.value + '"');
                        if (parent && parent.style.display !== 'none') {
                            visDom = inp;
                        }
                    });
                    if (!visDom) {
                        ok = false;
                        failReasons.push('domicilio: nessun campo città visibile\n' + debugDomList.join('\n'));
                    } else if (!visDom.value.trim()) {
                        showFieldError(visDom, tmsg(MSG.pickCity));
                        ok = false;
                        failReasons.push('domicilio: città vuota');
                    }
                }
            }

            /* 2026-08-21 — blocco agenzia: se è visibile e ha risposto "Sì",
               il nome dell'agenzia è l'unico campo davvero necessario. */
            var agWrapV = document.getElementById('toaTalentAgenziaWrap');
            if (agWrapV && agWrapV.style.display !== 'none') {
                var agPres = agWrapV.querySelector('input[name="ag_presente"]');
                if (agPres && agPres.value === '1') {
                    var agNome = agWrapV.querySelector('input[name="ag_nome"]');
                    if (agNome && !agNome.value.trim()) {
                        showFieldError(agNome, tmsg(MSG.required));
                        ok = false;
                        failReasons.push('agenzia: nome vuoto');
                    }
                }
            }

            // Se fallisce, mostra solo console.warn (no alert disturbo)
            if (!ok && failReasons.length) {
                console.warn('[validateStep 2] FAILURES:\n' + failReasons.join('\n'));
            }
        }

        if (n === 3) {
            // Ruolo "selezionato" = chip con classe .checked (verità visiva: la checkbox è display:none).
            // Sincronizziamo input.checked alla classe così il valore parte anche nel FormData. (fix 2026-05-31)
            var roleChips = scope.querySelectorAll('#toaTalentCategoriesImmagine .toa-talent-category-chip');
            var rolesSelected = 0;
            roleChips.forEach(function(c){
                var i = c.querySelector('input[name="ruoli_immagine[]"]');
                var sel = (i && i.checked) || c.classList.contains('checked');
                if (i) i.checked = !!sel; // assicura sincronizzazione
                if (sel) rolesSelected++;
            });
            // FIX 2026-10-14 marco (ticket #622): basta un lavoro fra talent e creativi/tecnici/staff eventi (ruoli_staff[])
            rolesSelected += scope.querySelectorAll('#toaTalentRuoliCrew input[name="ruoli_staff[]"]:checked').length;
            if (!rolesSelected) {
                var ruoliErr = ruoliImmagineBox ? ruoliImmagineBox.querySelector('.toa-talent-error-msg') : null;
                if (ruoliErr) { ruoliErr.textContent = tmsg(MSG.pickRole); ruoliErr.classList.add('show'); }
                ok = false;
            }

            // Caratteristiche fisiche obbligatorie — messaggio multilingua "[campo] è obbligatorio"
            ['altezza','scarpe'].forEach(function(name) {
                var f = scope.querySelector('[name="'+name+'"]');
                if (f && !f.value.trim()) {
                    showFieldError(f, tmsg(FLBL[name]) + ' ' + tmsg(MSG.reqSuffix));
                    ok = false;
                }
            });
            // Custom select obbligatori
            ['taglia','occhi','capelli'].forEach(function(name) {
                var f = scope.querySelector('[name="'+name+'"]');
                if (f && !f.value) {
                    var cs = f.closest('.toa-talent-customselect');
                    if (cs) cs.classList.add('error');
                    var errDiv = f.closest('.toa-talent-field') ? f.closest('.toa-talent-field').querySelector('.toa-talent-error-msg') : null;
                    if (errDiv) { errDiv.textContent = tmsg(MSG.required); errDiv.classList.add('show'); }
                    ok = false;
                }
            });

            // Etnia: almeno 1 selezionata — match sulla classe .checked (checkbox display:none) + sync input
            var etniaChips = scope.querySelectorAll('#toaTalentEtnieList .toa-talent-category-chip');
            var etnieSelected = 0;
            etniaChips.forEach(function(c){
                var i = c.querySelector('input[name="etnia[]"]');
                var sel = (i && i.checked) || c.classList.contains('checked');
                if (i) i.checked = !!sel; // assicura sincronizzazione
                if (sel) etnieSelected++;
            });
            if (!etnieSelected) {
                var etniaField = scope.querySelector('#toaTalentEtniaField');
                var etniaErr = etniaField ? etniaField.querySelector('.toa-talent-error-msg') : null;
                if (etniaErr) { etniaErr.textContent = tmsg(MSG.pickEthnicity); etniaErr.classList.add('show'); }
                ok = false;
            }

            // Misure petto/vita/fianchi: facoltative (nessuna validazione)
        }

        if (n === 4) {
            // foto profilo + disclaimer + gdpr: validazione spostata nello Step 1 (lead-capture 2026-07-12)

            /* 2026-08-14 — Pola e Dettagli: per ogni foto caricata serve il mese/anno dello SCATTO.
               Negli altri album la data è facoltativa. Se manca, si evidenzia il campo e non si invia. */
            var mancanti = 0;
            uploadState.photos.forEach(function(p) {
                if (!isMinore() && DATA_OBBLIGATORIA.indexOf(p.album) === -1) return;
                if (p.data_scatto) return;
                mancanti++;
                document.querySelectorAll('.toa-thumb-data[data-for="' + p.id + '"]').forEach(function(inp) { inp.classList.add('error'); });
            });
            if (mancanti) {
                ok = false;
                showInlineError('toaTalentPhotosError', tmsg(MSG.dataScattoMancante), true);
                // porta l'utente sull'album incriminato
                var primo = uploadState.photos.filter(function(p) {
                    return DATA_OBBLIGATORIA.indexOf(p.album) > -1 && !p.data_scatto;
                })[0];
                if (primo) {
                    var tab = document.querySelector('.toa-alb-tab[data-tab="' + primo.album + '"]');
                    if (tab) tab.click();
                }
            }
        }

        return ok;
    }

    // ─── 12. Submit ──────────────────────────────────────────
    var REGISTER_ENDPOINT = '/crm_toagency/actions/registra-talent.php';
    var UPLOAD_ENDPOINT = '/crm_toagency/actions/upload-foto-talent.php';
    // FIX 2026-06-25 marco — controllo leggero email già registrata (fine step 1)
    var CHECK_EMAIL_ENDPOINT = '/crm_toagency/actions/check-email-talent.php';
    // FIX 2026-06-28 marco — re-invia link self-edit all'email on-file
    var RESEND_SELF_EDIT_EP  = '/crm_toagency/actions/resend-self-edit.php';
    // FIX 2026-06-28 marco — check completo nome+cognome+dob (ritorna JSON, non solo bool)
    function checkDupExists(email, nome, cognome, dob, telefono) {
        var fd = new FormData();
        fd.append('email', email);
        if (nome)    fd.append('nome', nome);
        if (cognome) fd.append('cognome', cognome);
        if (dob)     fd.append('data_nascita', dob);
        if (telefono) fd.append('telefono', telefono);
        return fetch(CHECK_EMAIL_ENDPOINT, { method: 'POST', body: fd, credentials: 'same-origin' })
            .then(function(r) { return r.json(); });
    }
    function checkEmailExists(email) { // alias retrocompat
        return checkDupExists(email,'','','').then(function(j){return !!(j&&j.exists);});
    }
    // 2026-07-12 marco — LEAD CAPTURE Step 1: salva il lead SUBITO a fine Step 1
    var STEP1_ENDPOINT = '/crm_toagency/actions/registra-step1.php';
    var step1Lead = { id: null, uuid: null, token: null, done: false, giaEsiste: false, inflight: false, photoUploaded: false, photoInflight: false };
    function _s1cb(name){ var el = form.querySelector('[name="'+name+'"]'); return (el && el.checked) ? '1' : ''; }
    // #739: token ?t= (link Brevo / invito crew) rimandato al CRM per collegare la scheda crew al nuovo talent
    function _prefillT(){ try { var t = new URLSearchParams(location.search).get('t'); return (t && /^[A-Za-z0-9_-]{10,}$/.test(t)) ? t : ''; } catch(e){ return ''; } }
    function _s1v(name){ var el = form.querySelector('[name="'+name+'"]'); return el ? (el.value||'').trim() : ''; }
    function saveStep1Lead(){
        if (step1Lead.inflight) return Promise.resolve(step1Lead);
        step1Lead.inflight = true;
        var htmlLang = (document.documentElement.getAttribute('lang')||'it').substring(0,2);
        var body = {
            nome: _s1v('nome'), cognome: _s1v('cognome'), email: _s1v('email'),
            telefono: _s1v('telefono'), data_nascita: _s1v('data_nascita'),
            sesso: _s1v('sesso'), res_nation: _s1v('res_nation'), res_provincia: _s1v('res_provincia'),
            tel_paese_code: _s1v('tel_paese_code'), lang: htmlLang, // 2026-10-17 (#665): niente 'IT' di riserva, il prefisso lo sceglie la persona
            gdpr_consent: _s1cb('gdpr_consent') || '1',
            pubblicazione_immagini_consent: _s1cb('pubblicazione_immagini_consent'),
            disclaimer_consent: _s1cb('disclaimer_consent'),
            wa_consent: _s1cb('wa_consent'), sms_consent: _s1cb('sms_consent'),
            honeypot_url: _s1v('honeypot_url'),
            consenso_ai: (_s1cb('consenso_ai') && !isMinore()) ? '1' : '', // #739: facoltativo, mai per minorenni (il CRM comunque lo ignora)
            prefill_t: _prefillT()
        };
        if (window.TOAFigSpec) window.TOAFigSpec.utm(body); // #1067: fonte dell'annuncio
        if (window.ToaContatti) { var _cf = ToaContatti.conferme(); for (var _k in _cf) body[_k] = _cf[_k]; } // #665: email_conferma, telefono_conferma
        return fetch(STEP1_ENDPOINT, {
            method:'POST', headers:{'Content-Type':'application/json'},
            body: JSON.stringify(body), credentials:'same-origin'
        }).then(function(r){ return r.json(); }).then(function(j){
            step1Lead.inflight = false;
            if (j && j.success) {
                if (j.id)   step1Lead.id = j.id;
                if (j.uuid) step1Lead.uuid = j.uuid;
                if (j.token) step1Lead.token = j.token;   // 'gia_esiste' non ritorna token
                step1Lead.giaEsiste = !!j.gia_esiste;
                step1Lead.done = true;
                console.log('[step1] lead salvato:', j);
            } else {
                console.warn('[step1] risposta senza success:', j);
            }
            return step1Lead;
        }).catch(function(err){
            step1Lead.inflight = false;
            console.warn('[step1] POST fallito (non blocco la navigazione):', err);
            return step1Lead;
        });
    }
    // 2026-07-12 marco — upload foto profilo SUBITO dopo lo Step 1 (non bloccante; fallback allo Step finale)
    function uploadProfileEarly(){
        if (step1Lead.photoUploaded || step1Lead.photoInflight) return;
        if (step1Lead.giaEsiste) return;                  // profilo completo gia' esistente
        if (!step1Lead.id || !step1Lead.token) return;    // serve il token dello Step 1
        if (!uploadState.photoProfile || !uploadState.photoProfile.file) return;
        step1Lead.photoInflight = true;
        uploadOneFile(step1Lead.id, step1Lead.token, uploadState.photoProfile.file, 'foto_profilo')
            .then(function(res){
                step1Lead.photoInflight = false;
                if (res && res.ok === true) { step1Lead.photoUploaded = true; console.log('[step1] foto profilo caricata subito'); }
                else { console.warn('[step1] upload foto anticipato non ok (riprovo allo Step finale):', res); }
            })
            .catch(function(err){
                step1Lead.photoInflight = false;
                console.warn('[step1] upload foto anticipato fallito (riprovo allo Step finale):', err);
            });
    }
    var talentIdAfterRegister = null;
    var talentUuidAfterRegister = null;
    var talentTokenAfterRegister = null;
    var regCrewEsito = ''; // FIX 2026-10-14 marco (ticket #622)
    // FIX 2026-06-25 marco — se l'upload foto profilo fallisce, qui salviamo id+token
    // così il prossimo "Invia" riprova SOLO l'upload (niente secondo profilo / niente email_exists).
    var pendingUpload = null;

    // FIX 2026-06-25 marco — esito upload: la foto profilo (sempre 1° elemento della coda) DEVE riuscire.
    function afterUploadDone(results) {
        // foto profilo: se caricata allo Step 1 non e' in coda -> gia' ok
        var profOk = step1Lead.photoUploaded || (results && results.length && results[0] && results[0].ok === true);
        if (!profOk) { afterUploadFailed(); return; }
        pendingUpload = null;
        var portfolioResults = step1Lead.photoUploaded ? results : results.slice(1);
        var portfolioFail = portfolioResults.some(function(r){ return !r || r.ok !== true; });
        if (portfolioFail) {
            var _w = document.getElementById('toaTalentUploadWarn');
            if (_w) { _w.textContent = tmsg(MSG.uploadPartialFail); _w.style.display = 'block'; }
        }
        showSuccess();
    }
    function afterUploadFailed() {
        // Profilo creato ma foto profilo NON caricata → niente "successo": si riprova solo la foto.
        pendingUpload = { talentId: talentIdAfterRegister, token: talentTokenAfterRegister };
        showStep(4);
        showInlineError('toaTalentFormError', '⚠️ ' + tmsg(MSG.photoUploadFail));
    }

    /* TASK hardening-upload STEP A 2026-06-04 marco — compressione foto client */
    function toaCompressImage(file, maxLong, quality){
      maxLong = maxLong || 1280; quality = quality || 0.78; /* TASK hardening-upload STEP A.2 2026-06-04 — 1280px q78 */
      return new Promise(function(resolve){
        if (!file || !/^image\//i.test(file.type||'')) { resolve(file); return; }
        var url = URL.createObjectURL(file), img = new Image();
        img.onload = function(){
          try {
            var w=img.naturalWidth, h=img.naturalHeight;
            if(!w||!h){ URL.revokeObjectURL(url); resolve(file); return; }
            var scale = Math.min(1, maxLong/Math.max(w,h));
            var nw=Math.round(w*scale), nh=Math.round(h*scale);
            var c=document.createElement('canvas'); c.width=nw; c.height=nh;
            c.getContext('2d').drawImage(img,0,0,nw,nh);
            URL.revokeObjectURL(url);
            c.toBlob(function(blob){
              if(!blob){ resolve(file); return; }
              if(scale===1 && blob.size>=file.size){ resolve(file); return; }
              var name=(file.name||'foto').replace(/\.(heic|heif|png|webp|gif|jpe?g)$/i,'')+'.jpg';
              resolve(new File([blob], name, {type:'image/jpeg', lastModified:Date.now()}));
            }, 'image/jpeg', quality);
          } catch(e){ URL.revokeObjectURL(url); resolve(file); }
        };
        img.onerror = function(){ URL.revokeObjectURL(url); resolve(file); }; // HEIC non decodificabile → originale, lo gestisce il server/cron
        img.src = url;
      });
    }

    // Upload sequenziale: foto profilo → foto portfolio (no video per i talent)
    function uploadOneFile(talentId, token, file, tipo, album, dataScatto) {
        /* TASK hardening-upload STEP A 2026-06-04 marco — comprimi prima di spedire, poi catena identica */
        return toaCompressImage(file, 1280, 0.78).then(function(cfile) { /* TASK hardening-upload STEP A.2 2026-06-04 — 1280px q78 */
            var fd = new FormData();
            var endpoint = UPLOAD_ENDPOINT;
            /* 2026-08-14 (TEMA REGISTRAZIONE TALENT) — se l'interruttore è acceso e la foto ha un album,
               si usa l'endpoint del self-edit che sa dove metterla. Altrimenti tutto come prima. */
            if (USE_ALBUM_UPLOAD && album && (tipo === 'foto' || tipo === 'video') && talentUuidAfterRegister) {
                endpoint = ALBUM_ENDPOINT;
                fd.append('uuid', talentUuidAfterRegister);
                fd.append('t', token);
                fd.append('album_tipo', album);
                fd.append('foto', cfile);
                fd.append('dichiarazione_legale', '1');
                fd.append('veridicita', '1');
                // data dello SCATTO indicata dall'utente (YYYY-MM → primo del mese); se manca, oggi
                fd.append('data_scatto', dataScatto ? dataScatto + '-01' : new Date().toISOString().slice(0, 10));
                return fetch(endpoint, {
                    method: 'POST',
                    body: fd,
                    credentials: 'same-origin'
                }).then(function(r) {
                    return r.text().then(function(t) {
                        try { return JSON.parse(t); }
                        catch (e) {
                            console.error('[upload album] non-JSON:', t.substring(0, 200));
                            return { ok: false, error: 'invalid_response' };
                        }
                    });
                });
            }
            fd.append('talent_id', talentId);
            fd.append('token_profilo', token);
            fd.append('tipo', tipo);
            fd.append('file', cfile);
            return fetch(endpoint, {
                method: 'POST',
                body: fd,
                credentials: 'same-origin'
            }).then(function(r) {
                return r.text().then(function(t) {
                    try { return JSON.parse(t); }
                    catch (e) {
                        console.error('[upload] non-JSON:', t.substring(0, 200));
                        return { ok: false, error: 'invalid_response' };
                    }
                });
            });
        });
    }

    function uploadAllFiles(talentId, token) {
        console.log('[uploadAll] CHIAMATA. uploadState:', uploadState);
        console.log('[uploadAll] photoProfile:', uploadState.photoProfile);
        console.log('[uploadAll] photos count:', uploadState.photos.length, uploadState.photos);

        var queue = [];
        // 1. Foto profilo — salta se gia' caricata allo Step 1 (lead-capture 2026-07-12)
        if (!step1Lead.photoUploaded && uploadState.photoProfile && uploadState.photoProfile.file) {
            queue.push({ file: uploadState.photoProfile.file, tipo: 'foto_profilo' });
        }
        // 2. Foto portfolio (no video per i talent)
        uploadState.photos.forEach(function(p) {
            queue.push({ file: p.file, tipo: 'foto', album: p.album || 'polaroid', data_scatto: p.data_scatto || '' }); // 2026-08-14: album e data dello scatto viaggiano con la foto
        });
        // 2026-08-14 — video scelti negli album (video_creator / video_selftape)
        (uploadState.videos || []).forEach(function(v) {
            queue.push({ file: v.file, tipo: 'video', album: v.album, data_scatto: '' });
        });

        console.log('[uploadAll] queue length:', queue.length, queue);

        if (queue.length === 0) {
            console.warn('[uploadAll] QUEUE VUOTA - nessun file da uploadare!');
            return Promise.resolve([]);
        }

        // Mostra messaggio "Upload in corso..."
        var submitBtn = document.getElementById('toaTalentSubmit');
        var totalCount = queue.length;
        var doneCount = 0;
        if (submitBtn) {
            submitBtn.textContent = 'Upload file 0/' + totalCount + '...';
        }

        // Upload sequenziale per non saturare il server
        var promise = Promise.resolve();
        var results = [];
        queue.forEach(function(item) {
            promise = promise.then(function() {
                return uploadOneFile(talentId, token, item.file, item.tipo, item.album, item.data_scatto).then(function(res) {
                    doneCount++;
                    if (submitBtn) {
                        submitBtn.textContent = 'Upload file ' + doneCount + '/' + totalCount + '...';
                    }
                    results.push(res);
                    return res;
                });
            });
        });
        return promise.then(function() { return results; });
    }

    form.addEventListener('submit', function(e) {
        e.preventDefault();
        // Pulisci eventuale errore form-level (network/server) da un tentativo precedente
        var _fe = document.getElementById('toaTalentFormError');
        if (_fe) { _fe.classList.remove('show'); _fe.textContent = ''; }
        hideRecover(); // FIX 2026-06-25 marco — nascondi bottone recupero da tentativo precedente

        // FIX 2026-06-25 marco — RIPROVA SOLO FOTO: profilo già creato, ricarica solo i file (no re-register).
        if (pendingUpload) {
            if (!validateStep(4)) { showStep(4); return; }
            var rBtn = document.getElementById('toaTalentSubmit');
            if (rBtn) { rBtn.disabled = true; rBtn.textContent = 'Invio in corso...'; }
            uploadAllFiles(pendingUpload.talentId, pendingUpload.token)
                .then(afterUploadDone)
                .catch(function(err) { console.error('[upload retry] error:', err); afterUploadFailed(); })
                .finally(function() { if (rBtn) { rBtn.disabled = false; rBtn.textContent = 'Invia candidatura'; } });
            return;
        }

        for (var i = 1; i <= 4; i++) {
            if (!validateStep(i)) { showStep(i); return; }
        }

        // Disabilita bottone submit per evitare doppi invii
        var submitBtn = document.getElementById('toaTalentSubmit');
        if (submitBtn) {
            submitBtn.disabled = true;
            submitBtn.textContent = 'Invio in corso...';
        }

        // FIX v3.3: Disabilita gli input nei container città NASCOSTI
        // Altrimenti FormData prende l'ULTIMO valore (vuoto) sovrascrivendo quello buono
        ['toaTalentCityWrap', 'toaTalentDomCityWrap'].forEach(function(wrapId) {
            var wrap = document.getElementById(wrapId);
            if (!wrap) return;
            wrap.querySelectorAll('.city-typeahead, .city-select, .city-free, .city-area').forEach(function(box) {
                var hidden = box.style.display === 'none';
                box.querySelectorAll('input').forEach(function(inp) {
                    inp.disabled = hidden;
                });
            });
        });

        /* 2026-08-21 — STESSO MOTIVO delle città qui sopra: i campi agenzia nascosti
           (paese UE, oppure risposta "No") vanno disabilitati, altrimenti FormData
           spedisce campi vuoti al CRM. Vengono riabilitati nel .finally() in fondo. */
        var agWrap = document.getElementById('toaTalentAgenziaWrap');
        if (agWrap) {
            var agOff  = (agWrap.style.display === 'none');
            var agBox2 = document.getElementById('toaTalentAgenziaBox');
            var boxOff = agOff || !agBox2 || agBox2.style.display === 'none';
            if (agBox2) agBox2.querySelectorAll('input').forEach(function(i) { i.disabled = boxOff; });
            var exBox2 = document.getElementById('toaTalentAgEsclusivaBox');
            if (exBox2) {
                var exOff = boxOff || exBox2.style.display === 'none';
                exBox2.querySelectorAll('input').forEach(function(i) { i.disabled = exOff; });
            }
            var agHid = agWrap.querySelector('input[name="ag_presente"]');
            if (agHid) agHid.disabled = agOff;
            var exHid2 = agWrap.querySelector('input[name="ag_esclusiva"]');
            if (exHid2) exHid2.disabled = boxOff;
        }

        // Prepara FormData con TUTTI i campi del form
        var fd = new FormData(form);
        // #739: consenso AI solo se spuntato e maggiorenne; prefill_t per collegare la scheda crew
        fd.delete('consenso_ai');
        var _cai = form.querySelector('[name="consenso_ai"]');
        if (_cai && _cai.checked && !isMinore()) fd.append('consenso_ai', '1');
        var _pt = _prefillT();
        if (_pt) fd.append('prefill_t', _pt);
        /* 2026-08-15 — UGC dichiarato ma senza contenuti: il CRM lo segna come "potenziale UGC"
           e NON lo mette nel database UGC finché non arrivano i video. */
        var vuoleUgc = !!document.querySelector('#toaTalentCategoriesImmagine input[value="ugc_creator"]:checked');
        var haUgc = (uploadState.videos || []).some(function(v) { return v.album === 'video_creator'; }) || photosInAlbum('ugc') > 0;
        if (vuoleUgc) fd.append('ugc_potenziale', haUgc ? '0' : '1');
        // Aggiungi lingua corrente (per contenuti email future)
        var htmlLang = document.documentElement.getAttribute('lang') || 'it';
        fd.append('lang', htmlLang.substring(0, 2));

        // 2026-07-12 marco — LEAD CAPTURE: collega il submit alla bozza dello Step 1 (update idempotente)
        if (step1Lead.id && step1Lead.token) {
            fd.append('lead_id', step1Lead.id);
            fd.append('lead_uuid', step1Lead.uuid || '');
            fd.append('lead_token', step1Lead.token);
        }

        fetch(REGISTER_ENDPOINT, {
            method: 'POST',
            body: fd,
            credentials: 'same-origin'
        })
        .then(function(r) {
            return r.text().then(function(txt) {
                try { return JSON.parse(txt); }
                catch (e) {
                    console.error('[register] risposta non JSON:', txt);
                    throw new Error('Risposta server non valida');
                }
            });
        })
        .then(function(res) {
            console.log('[register] response:', res);
            if (res.ok) {
                talentIdAfterRegister = res.talent_id;
                talentUuidAfterRegister = res.uuid;
                talentTokenAfterRegister = res.token_profilo;
                regCrewEsito = res.crew || ''; // FIX 2026-10-14 marco (ticket #622): scheda crew collegata creata|aggiornata|invariata|saltata
                if (window.TOAFigSpec) window.TOAFigSpec.invia(res.uuid, res.token_profilo); // #1067: artista di spettacolo
                var isMinore = (res.is_minore === true);
                // Avvia upload sequenziale dei file caricati.
                // NB: return → la .finally() attende il completamento upload
                // prima di riabilitare il bottone (evita doppio invio durante upload).
                return uploadAllFiles(res.talent_id, res.token_profilo)
                    .then(afterUploadDone)   // FIX 2026-06-25 marco — successo SOLO se la foto profilo è caricata
                    .catch(function(err) {
                        console.error('[upload] error:', err);
                        afterUploadFailed(); // niente "successo": si riprova solo la foto
                    });
            } else {
                if (res && res.error === 'lead_auth_failed') { step1Lead.id = null; step1Lead.uuid = null; step1Lead.token = null; }
                handleRegisterError(res);
            }
        })
        .catch(function(err) {
            console.error('[register] errore network:', err);
            showInlineError('toaTalentFormError', tmsg(MSG.networkError));
        })
        .finally(function() {
            if (submitBtn) {
                submitBtn.disabled = false;
                submitBtn.textContent = 'Invia candidatura';
            }
            // Riabilita TUTTI gli input dei container città (per permettere di riprovare)
            ['toaTalentCityWrap', 'toaTalentDomCityWrap'].forEach(function(wrapId) {
                var wrap = document.getElementById(wrapId);
                if (!wrap) return;
                wrap.querySelectorAll('input').forEach(function(inp) { inp.disabled = false; });
            });
            // 2026-08-21 — riabilita anche i campi agenzia (per permettere di riprovare)
            var agWrapR = document.getElementById('toaTalentAgenziaWrap');
            if (agWrapR) agWrapR.querySelectorAll('input').forEach(function(inp) { inp.disabled = false; });
        });
    });

    function handleRegisterError(res) {
        var errorMsg = res.message || 'Errore sconosciuto';
        var stepToGo = 4;

        // Mappa errori → step a cui tornare
        switch (res.error) {
            case 'missing_name':
            case 'invalid_email':
            case 'missing_phone':
            case 'missing_dob':
            case 'age_too_low':
            case 'missing_parent_data':
            case 'contatti_conferma': // #665: il server ha trovato email/telefono ripetuti diversi o numero non valido (res.message già nella lingua)
                stepToGo = 1;
                break;
            case 'missing_nation':
            case 'missing_city':
            case 'missing_province':
            case 'missing_domicilio':
                stepToGo = 2;
                break;
            case 'missing_category':
            case 'age_restricted_category':
                stepToGo = 3;
                break;
            case 'email_exists':
                // FIX 2026-09-14 marco (caso Battenti: fratelli, stessa email genitore) —
                // per un minore offri anche "e' un altro mio figlio" (force_create), il backend
                // decide se accettarlo; per un adulto comportamento identico a prima.
                stepToGo = 1;
                if (isMinore()) {
                    hideRecover();
                    showDupBox(res.existing_id, '', true);
                } else {
                    errorMsg = tmsg(MSG.emailExists);
                    hideDupBox();
                    showRecover();
                }
                break;
            case 'name_exists': // FIX 2026-06-25 marco — anche nome+cognome già presente
                errorMsg = tmsg(MSG.emailExists);
                stepToGo = 1;
                hideDupBox();
                showRecover();
                break;
            case 'name_dob_exists': // FIX 2026-06-28 marco — stesso nome+cognome+dob, email diversa
                errorMsg = '';
                stepToGo = 1;
                hideRecover();
                showDupBox(res.existing_id, res.email_masked || '');
                break;
            case 'missing_social': /* TASK social-ux STEP 7 2026-06-04 marco */
                stepToGo = 3;
                break;
            default:
                stepToGo = 4;
        }

        if (errorMsg) showInlineError('toaTalentFormError', '⚠️ ' + errorMsg);
        showStep(stepToGo);
        /* TASK social-ux STEP 7 2026-06-04 marco — porta l'utente sul primo campo social */
        if (stepToGo === 3) {
            setTimeout(function() {
                var ig = document.querySelector('[name="instagram"]');
                if (ig) { ig.scrollIntoView({ behavior: 'smooth', block: 'center' }); ig.focus({ preventScroll: true }); }
            }, 350);
        }
    }

    /**
     * Mostra il modale di successo (unico per tutti).
     */
    function toaTalentWaVideo() {
        var fn = document.querySelector('input[name="nome"]'), fc = document.querySelector('input[name="cognome"]');
        var full = (((fn && fn.value) || '') + ' ' + ((fc && fc.value) || '')).trim() || 'un talent';
        var msg = 'Ciao, sono ' + full + ', vi invio il mio video di presentazione per la scheda TOAgency';
        return 'https://wa.me/393518468516?text=' + encodeURIComponent(msg);
    }
    var talentVideoFile = null;
    function setupTalentVideo() {
        var sec = document.getElementById('toaTalentVideo');
        if (!sec || !talentUuidAfterRegister || !talentTokenAfterRegister) return;
        sec.style.display = 'block';
        var input = document.getElementById('toaTalentVideoInput'),
            nameEl = document.getElementById('toaTalentVideoName'),
            status = document.getElementById('toaTalentVideoStatus'),
            heavy = document.getElementById('toaTalentVideoHeavy'),
            chooseBtn = document.getElementById('toaTalentVideoChoose'),
            goBtn = document.getElementById('toaTalentVideoGo');
        function showHeavy() { if (heavy) heavy.style.display = 'block'; var wa = document.getElementById('toaTalentVideoWa'); if (wa) wa.href = toaTalentWaVideo(); }
        if (chooseBtn) chooseBtn.onclick = function () { input.click(); };
        if (input) input.onchange = function () {
            talentVideoFile = (input.files && input.files[0]) ? input.files[0] : null;
            if (nameEl) nameEl.textContent = talentVideoFile ? talentVideoFile.name : '—';
            if (status) { status.textContent = ''; status.style.color = ''; }
            // FIX 2026-10-02 marco ticket-442: il peso si controlla DOPO la riduzione nel browser (goBtn), non alla scelta del file
            if (heavy) heavy.style.display = 'none';
        };
        if (goBtn) goBtn.onclick = function () {
            var legal = document.getElementById('toaTalentVideoLegal');
            if (!talentVideoFile) { status.textContent = 'Scegli prima un video'; status.style.color = '#ef4444'; return; }
            if (!legal || !legal.checked) { status.textContent = (window.toaDich && window.toaDich.errore) || 'Spunta il consenso per caricare'; status.style.color = '#ef4444'; return; }
            goBtn.disabled = true; status.textContent = 'Caricamento…'; status.style.color = '#c8ff00';
            // FIX 2026-10-02 marco ticket-442: riduco il video NEL BROWSER prima di inviarlo (assets/toa-video-reduce.js: MP4 H.264, max 720 px, ~1,5 Mbit/s).
            // Se il browser non puo', toaVideoRiduci restituisce l'originale e decide il tetto di peso (30 MB). Testo di stato nelle 4 lingue da data-reducing.
            var daInviare = window.toaVideoRiduci
                ? window.toaVideoRiduci(talentVideoFile, function (t) { status.textContent = t; }, status.getAttribute('data-reducing') || 'Riduco il video… {p}%')
                : Promise.resolve(talentVideoFile);
            daInviare.then(function (vf) {
                if (vf.size > 30 * 1024 * 1024) return { ok: false, error: 'too_big', message: status.getAttribute('data-toobig') || 'Video oltre 30MB: accorcialo e riprova' };
                status.textContent = 'Caricamento…'; status.style.color = '#c8ff00';
                var fd = new FormData();
                fd.append('uuid', talentUuidAfterRegister); fd.append('t', talentTokenAfterRegister);
                fd.append('video', vf); fd.append('dichiarazione_legale', '1'); fd.append('context', 'registrazione'); if (window.toaDich) window.toaDich.aggiungi(fd);
                return fetch('/crm_toagency/actions/talent-self-edit-video.php', { method: 'POST', body: fd, credentials: 'same-origin' })
                    .then(function (r) { return r.json(); });
            })
                .then(function (res) {
                    if (res.ok) { status.textContent = '✓ ' + (res.message || 'Video caricato, in attesa di approvazione.'); status.style.color = '#c8ff00'; talentVideoFile = null; if (nameEl) nameEl.textContent = '—'; if (input) input.value = ''; if (heavy) heavy.style.display = 'none'; }
                    else { status.textContent = '✗ ' + (res.message || res.error || 'Errore'); status.style.color = '#ef4444'; if (res.error === 'too_big' || res.error === 'too_big_server') showHeavy(); }
                })
                .catch(function () { status.textContent = '✗ Errore di rete'; status.style.color = '#ef4444'; })
                .finally(function () { goBtn.disabled = false; });
        };
    }

    function showSuccess() {
        setupTalentVideo();
        // FIX 2026-06-25 marco — popola la CTA "Completa il profilo" (step 2) con uuid+token del profilo creato
        var cta = document.getElementById('toaTalentCompleteCta');
        if (cta) {
            if (talentUuidAfterRegister && talentTokenAfterRegister) {
                var lg = (document.documentElement.getAttribute('lang') || 'it').substring(0, 2);
                cta.href = '/talent-self-edit/?uuid=' + encodeURIComponent(talentUuidAfterRegister)
                         + '&t=' + encodeURIComponent(talentTokenAfterRegister)
                         + '&lang=' + encodeURIComponent(lg);
                cta.style.display = 'block';
            } else {
                cta.style.display = 'none';
            }
        }
        if (window.TOARuoliReg) window.TOARuoliReg.successo(regCrewEsito); // FIX 2026-10-14 marco (ticket #622)
        if (successModal) {
            successModal.classList.add('show');
            document.body.style.overflow = 'hidden';
        }
    }

    // FIX 2026-06-25 marco — bottone "Recupera il tuo profilo" (email già registrata) → recupera-link.php
    function showRecover() {
        var box = document.getElementById('toaTalentRecover');
        var link = document.getElementById('toaTalentRecoverLink');
        if (link) {
            var lg2 = (document.documentElement.getAttribute('lang') || 'it').substring(0, 2);
            link.href = '/crm_toagency/recupera-link.php?lang=' + encodeURIComponent(lg2);
        }
        if (box) box.style.display = 'block';
    }
    function hideRecover() {
        var box = document.getElementById('toaTalentRecover');
        if (box) box.style.display = 'none';
    }

    // FIX 2026-06-28 marco — box doppione nome+cognome+dob (4 opzioni)
    var _dupExistingId = 0;
    function showDupBox(existingId, emailMasked, isEmailCase) {
        _dupExistingId = existingId || 0;
        var box      = document.getElementById('toaTalentDupBox');
        var viewLink = document.getElementById('toaDupViewLink');
        var resendOk = document.getElementById('toaDupResendOk');
        var resendBtn= document.getElementById('toaDupResendBtn');
        // FIX 2026-09-14 marco (caso Battenti) — messaggio/bottone diversi per il caso email condivisa (minori)
        var msgDef      = document.getElementById('toaDupBoxMsgDefault');
        var msgEmail    = document.getElementById('toaDupBoxMsgEmail');
        var forceBtn    = document.getElementById('toaDupForceBtn');
        var forceBtnMin = document.getElementById('toaDupForceBtnMinore');
        if (viewLink && existingId) {
            viewLink.href = '/talent-profile.php?id=' + existingId + '&pk=toa_prev_k26x';
        }
        if (resendOk)  { resendOk.style.display  = 'none'; }
        if (resendBtn) { resendBtn.style.display  = 'block'; resendBtn.disabled = false; }
        if (msgDef)      msgDef.style.display      = isEmailCase ? 'none'  : 'block';
        if (msgEmail)    msgEmail.style.display    = isEmailCase ? 'block' : 'none';
        if (forceBtn)    forceBtn.style.display    = isEmailCase ? 'none'  : 'block';
        if (forceBtnMin) forceBtnMin.style.display = isEmailCase ? 'block' : 'none';
        if (box) { box.style.display = 'block'; box.scrollIntoView({ behavior: 'smooth', block: 'center' }); }
    }
    function hideDupBox() {
        var box = document.getElementById('toaTalentDupBox');
        if (box) box.style.display = 'none';
        _dupExistingId = 0;
        // FIX 2026-09-14 marco (caso Battenti) — reset al default cosi' non resta appeso lo stato "email minori"
        var msgDef      = document.getElementById('toaDupBoxMsgDefault');
        var msgEmail    = document.getElementById('toaDupBoxMsgEmail');
        var forceBtn    = document.getElementById('toaDupForceBtn');
        var forceBtnMin = document.getElementById('toaDupForceBtnMinore');
        if (msgDef)      msgDef.style.display      = 'block';
        if (msgEmail)    msgEmail.style.display    = 'none';
        if (forceBtn)    forceBtn.style.display    = 'block';
        if (forceBtnMin) forceBtnMin.style.display = 'none';
    }
    // Wiring bottoni dup box (eseguito una sola volta al caricamento)
    (function() {
        var resendBtn = document.getElementById('toaDupResendBtn');
        var forceBtn  = document.getElementById('toaDupForceBtn');
        var resendOk  = document.getElementById('toaDupResendOk');
        if (resendBtn) {
            resendBtn.addEventListener('click', function() {
                if (!_dupExistingId) return;
                resendBtn.disabled = true;
                var lg = (document.documentElement.getAttribute('lang') || 'it').substring(0, 2);
                var fd = new FormData();
                fd.append('id', _dupExistingId);
                fd.append('lang', lg);
                fetch(RESEND_SELF_EDIT_EP, { method: 'POST', body: fd, credentials: 'same-origin' })
                    .then(function(r) { return r.json(); })
                    .then(function(j) {
                        resendBtn.style.display = 'none';
                        if (resendOk) {
                            var em = (j && j.email_masked) ? j.email_masked : '***';
                            resendOk.textContent = '📧 Link inviato a ' + em;
                            resendOk.style.display = 'block';
                        }
                    })
                    .catch(function() { resendBtn.disabled = false; });
            });
        }
        if (forceBtn) {
            forceBtn.addEventListener('click', function() {
                var fc = document.getElementById('toaForceCreate');
                if (fc) fc.value = '1';
                hideDupBox();
                hideRecover();
                // Avanza allo step successivo (step 1 già validato)
                var activeEl = form.querySelector('.toa-talent-step.active');
                var cur = activeEl ? parseInt(activeEl.dataset.step) : 1;
                showStep(cur + 1);
            });
        }
        // FIX 2026-09-14 marco (caso Battenti) — stesso comportamento di forceBtn, bottone diverso
        var forceBtnMin = document.getElementById('toaDupForceBtnMinore');
        if (forceBtnMin) {
            forceBtnMin.addEventListener('click', function() {
                var fc = document.getElementById('toaForceCreate');
                if (fc) fc.value = '1';
                hideDupBox();
                hideRecover();
                var activeEl = form.querySelector('.toa-talent-step.active');
                var cur = activeEl ? parseInt(activeEl.dataset.step) : 1;
                showStep(cur + 1);
            });
        }
    })();

    function resetFormAfterSuccess(modal) {
        modal.classList.remove('show');
        document.body.style.overflow = '';
        form.reset();
        uploadState = { photoProfile: null, photos: [], videos: [] };
        tipoTalentSelected = 'immagine';
        if (profileThumb) profileThumb.innerHTML = '';
        if (photosThumbs) photosThumbs.innerHTML = '';
        updateCounters();
        document.querySelectorAll('.toa-talent-category-chip.checked, .toa-rt.checked').forEach(function(c){ c.classList.remove('checked'); }); // FIX 2026-10-14 marco (#622): anche le piastrelle staff
        if (genitoreBox015) genitoreBox015.classList.remove('show');
        if (genitoreBox1617) genitoreBox1617.classList.remove('show');
        if (misureBox) misureBox.style.display = 'none';
        // FIX 2026-06-28 marco — resetta dup box e force_create al chiudersi del modale successo
        hideDupBox();
        hideRecover();
        var fc = document.getElementById('toaForceCreate');
        if (fc) fc.value = '';
        showStep(1);
    }

    if (successCloseBtn) {
        successCloseBtn.addEventListener('click', function() { resetFormAfterSuccess(successModal); });
    }
})();
