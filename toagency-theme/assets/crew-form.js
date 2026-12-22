/**
 * TOAgency — Form registrazione crew
 * v3.1 — 2026-07-23: anno_inizio_attivita (ex anni_esperienza) + anno_partita_iva (per eta/anzianita scheda)
 * v3.0 — 28 Aprile 2026
 * Path: /wp-content/themes/toagency-theme/assets/crew-form.js
 *
 * Funzionalità nuove v3:
 * - Prefisso telefono internazionale (tendina)
 * - P.IVA con label dinamica per paese
 * - Geografia per paese: IT (province + comuni), FR/ES/CH/GB (15 città), altri (testo libero)
 * - Foto profilo separata + portfolio
 * - Domicilio diverso da residenza con avviso casting
 * - Limiti file: foto 5MB, video 50MB
 */

(function () {
    'use strict';

    var GEO_ENDPOINT = '/crm_toagency/actions/cerca-comune.php';
    var THEME_URI = (window.toaThemeUri || '/wp-content/themes/toagency-theme');

    var MAX_PHOTOS = 15;
    var MAX_VIDEOS = 6; /* 2026-07-23: allineato allo standard (era 5) */
    var MAX_PHOTO_SIZE_MB = 60; /* TASK hardening-upload-crew 2026-06-04 marco — era 5: le foto grandi passano e vengono compresse client-side */
    var MAX_VIDEO_SIZE_MB = 50;

    // Etichette P.IVA per paese
    var PIVA_LABELS = {
        'IT': 'Partita IVA',
        'FR': 'N° SIRET / TVA',
        'ES': 'NIF / CIF',
        'GB': 'VAT Number',
        'CH': 'MwSt-Nr / N° TVA',
        'DE': 'USt-IdNr',
        'PT': 'NIF',
        'AT': 'UID-Nummer',
        'BE': 'BTW / TVA',
        'NL': 'BTW-nummer'
    };
    function getPivaLabel(code) {
        return PIVA_LABELS[code] || 'Tax ID / VAT Number';
    }

    var uploadState = {
        photoProfile: null,
        photos: [],
        videos: []
    };

    var form = document.getElementById('toaCrewForm');
    if (!form) return;

    var steps = form.querySelectorAll('.toa-crew-step');
    var progressDots = form.querySelectorAll('.toa-crew-progress-step');
    var ageBlock = document.getElementById('toaCrewAgeBlock');
    var genitoreBox = document.getElementById('toaCrewGenitore');
    var successModal = document.getElementById('toaCrewSuccess');
    var successCloseBtn = document.getElementById('toaCrewSuccessClose');

    // Custom select containers
    var phonePrefixSelect = document.getElementById('toaCrewPhonePrefix');
    var nationSelect = document.getElementById('toaCrewNation');
    var domNationSelect = document.getElementById('toaCrewDomNation');
    var provinceSelect = document.getElementById('toaCrewProvince');
    var domProvinceSelect = document.getElementById('toaCrewDomProvince');
    var citySelect = document.getElementById('toaCrewCity');
    var domCitySelect = document.getElementById('toaCrewDomCity');

    // ─── 1. Navigazione step ─────────────────────────────────
    function showStep(n) {
        steps.forEach(function(s) { s.classList.remove('active'); });
        progressDots.forEach(function(d) { d.classList.remove('active'); });
        var target = form.querySelector('.toa-crew-step[data-step="'+n+'"]');
        if (target) target.classList.add('active');
        progressDots.forEach(function(d) {
            if (parseInt(d.dataset.step) <= n) d.classList.add('active');
        });
        if (n === 4) updateTemaOptions();
        window.scrollTo({ top: form.offsetTop - 80, behavior: 'smooth' });
    }

    // 2026-07-26 — Tema portfolio (album_ruolo): se il crew ha scelto 2+ categorie in step 3,
    // mostra un selettore per taggare le foto/video con la categoria giusta (album_ruolo=codice ruolo,
    // confermato dal CRM: valida contro le categorie già dichiarate, non i "temi" granulari di crew-temi.php).
    // Diff CREW_CATEGORIES (tema, 19 codici) vs lib/ruoli.php $RUOLI_CREW (CRM, ~24 codici) confermato 26/07:
    // "parrucchiere" e "fashion_journalist" NON esistono lato CRM → album_ruolo con questi codici cade
    // silenziosamente in Generale (nessun errore, ma scelta inutile per l'utente) → li escludiamo dal selettore.
    var TEMA_CODICI_NON_VALIDATI_CRM = ['parrucchiere', 'fashion_journalist'];
    function categoriaLabel(input) {
        var chip = input.closest('.toa-crew-category-chip');
        if (!chip) return input.value;
        var clone = chip.cloneNode(true);
        var badge = clone.querySelector('.age-badge'); if (badge) badge.remove();
        var chk = clone.querySelector('input'); if (chk) chk.remove();
        return clone.textContent.trim();
    }
    // Etichetta "Generale" già renderizzata server-side (4 lingue via _ht_crew) nell'opzione statica iniziale:
    // la leggiamo una volta sola invece di duplicarla hardcoded in JS.
    var TEMA_GENERALE_LABEL = (function () {
        var el = document.querySelector('#toaCrewTemaOptions .toa-crew-customselect-option');
        return el ? el.textContent.trim() : 'Generale';
    })();
    function updateTemaOptions() {
        var field = document.getElementById('toaCrewTemaField');
        var optionsBox = document.getElementById('toaCrewTemaOptions');
        var hidden = document.getElementById('toaCrewTemaValue');
        var trigger = field ? field.querySelector('.toa-crew-customselect-label') : null;
        if (!field || !optionsBox || !hidden) return;
        var checkedAll = form.querySelectorAll('input[name="categorie[]"]:checked');
        var checked = Array.prototype.filter.call(checkedAll, function (input) {
            return TEMA_CODICI_NON_VALIDATI_CRM.indexOf(input.value) === -1;
        });
        if (checked.length < 2) {
            field.style.display = 'none';
            hidden.value = checked.length === 1 ? checked[0].value : '';
            return;
        }
        var html = '<div class="toa-crew-customselect-option selected" data-value="">' + TEMA_GENERALE_LABEL + '</div>';
        checked.forEach(function (input) {
            html += '<div class="toa-crew-customselect-option" data-value="' + input.value + '">' + categoriaLabel(input) + '</div>';
        });
        optionsBox.innerHTML = html;
        hidden.value = '';
        if (trigger) trigger.textContent = TEMA_GENERALE_LABEL;
        field.style.display = 'block';
    }
    form.querySelectorAll('[data-go]').forEach(function(btn) {
        btn.addEventListener('click', function() {
            var to = parseInt(this.dataset.go);
            var current = parseInt(form.querySelector('.toa-crew-step.active').dataset.step);
            if (to > current && !validateStep(current)) return;
            if (to > current) salvaContatto(current);
            showStep(to);
        });
    });

    // #769 (regola di Marco 29/10): un'iscrizione non si perde. A ogni «Avanti» il contatto va al CRM
    // in silenzio: non aspetta risposta, non blocca, non mostra errori. La scheda vera la crea il submit finale.
    function salvaContatto(step) {
        try {
            var fd = new FormData();
            ['email','nome','cognome','telefono','tel_paese_code','data_nascita','res_nation','res_provincia','res_city_name','honeypot_url'].forEach(function(name) {
                var val = '';
                form.querySelectorAll('[name="' + name + '"]').forEach(function(inp) {
                    // la città ha più campi con lo stesso nome: vale solo quello del riquadro visibile
                    var box = inp.closest('.city-typeahead, .city-select, .city-free, .city-area');
                    if (box && box.style.display === 'none') return;
                    if (inp.value && inp.value.trim()) val = inp.value.trim();
                });
                if (val) fd.append(name, val);
            });
            form.querySelectorAll('input[name="categorie[]"]:checked').forEach(function(c) { fd.append('categorie[]', c.value); });
            fd.append('lang', (document.documentElement.getAttribute('lang') || 'it').substring(0, 2));
            fd.append('step', step);
            fetch('/crm_toagency/actions/registra-crew-lead.php', { method: 'POST', body: fd, credentials: 'same-origin', keepalive: true }).catch(function() {});
        } catch (e) {}
    }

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
            if (this.value && age < 16) {
                ageBlock.classList.add('show');
                form.querySelector('[data-go="2"]').disabled = true;
            } else {
                ageBlock.classList.remove('show');
                form.querySelector('[data-go="2"]').disabled = false;
            }
            toggleCategoriesByAge(age);
            toggleGenitoreByAge(age);
        });
    }

    function toggleCategoriesByAge(age) {
        document.querySelectorAll('.toa-crew-category-chip').forEach(function(chip) {
            var minAge = parseInt(chip.dataset.minAge || 16);
            if (age && age < minAge) {
                chip.classList.add('disabled');
                var cb = chip.querySelector('input');
                if (cb.checked) {
                    cb.checked = false;
                    chip.classList.remove('checked');
                }
            } else {
                chip.classList.remove('disabled');
            }
        });
    }
    function toggleGenitoreByAge(age) {
        var require = (age >= 16 && age < 18);
        if (require) {
            genitoreBox.classList.add('show');
            genitoreBox.querySelectorAll('input').forEach(function(i){ i.required = true; });
        } else {
            genitoreBox.classList.remove('show');
            genitoreBox.querySelectorAll('input').forEach(function(i){ i.required = false; i.value = ''; });
        }
    }

    // ─── 2026-10-28 (ticket #710): bio guidata / CV per bartender, cameriere, autista ───
    function cvRoles() {
        return Array.prototype.map.call(form.querySelectorAll('input[name="categorie[]"]:checked'), function (i) { return i.value; });
    }
    function cvSync() { if (window.TOACrewCV) window.TOACrewCV.reg.sync(cvRoles()); }
    // #646: righe di aiuto per DJ e tecnici
    function hintRuoli() {
        var sel = cvRoles();
        form.querySelectorAll('[data-hint-ruoli]').forEach(function (p) {
            var vis = p.getAttribute('data-hint-ruoli').split(' ').some(function (r) { return sel.indexOf(r) > -1; });
            p.style.display = vis ? 'block' : 'none';
        });
    }
    form.addEventListener('change', function (e) {
        if (e.target && e.target.name === 'categorie[]') { cvSync(); hintRuoli(); }
    });
    cvSync(); hintRuoli();

    // ─── 3. Categorie chip ───────────────────────────────────
    document.querySelectorAll('.toa-crew-category-chip').forEach(function(chip) {
        chip.addEventListener('click', function() {
            if (chip.classList.contains('disabled')) return;
            setTimeout(function() {
                var cb = chip.querySelector('input');
                chip.classList.toggle('checked', cb.checked);
            }, 0);
        });
    });

    // ─── 4. Custom Select ─────────────────────────────────────
    function initCustomSelect(container) {
        var trigger = container.querySelector('.toa-crew-customselect-trigger');
        var optionsBox = container.querySelector('.toa-crew-customselect-options');
        var hiddenInput = container.querySelector('input[type="hidden"]');
        var searchInput = container.querySelector('.toa-crew-customselect-search input');

        trigger.addEventListener('click', function(e) {
            e.stopPropagation();
            document.querySelectorAll('.toa-crew-customselect.open').forEach(function(c) {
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
                optionsBox.querySelectorAll('.toa-crew-customselect-option').forEach(function(opt) {
                    var txt = norma(opt.textContent);
                    opt.style.display = txt.indexOf(q) > -1 ? '' : 'none';
                });
            });
        }

        // Delegate event sui figli
        optionsBox.addEventListener('click', function(e) {
            var opt = e.target.closest('.toa-crew-customselect-option');
            if (!opt) return;
            optionsBox.querySelectorAll('.toa-crew-customselect-option').forEach(function(o){
                o.classList.remove('selected');
            });
            opt.classList.add('selected');
            hiddenInput.value = opt.dataset.value;
            trigger.querySelector('.toa-crew-customselect-label').textContent = opt.dataset.label || opt.textContent;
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
    document.querySelectorAll('.toa-crew-customselect').forEach(initCustomSelect);
    document.addEventListener('click', function() {
        document.querySelectorAll('.toa-crew-customselect.open').forEach(function(c){
            c.classList.remove('open');
        });
    });

    // ─── 5. Toggle sì/no ──────────────────────────────────────
    document.querySelectorAll('.toa-crew-toggle-group').forEach(function(group) {
        var hidden = group.querySelector('input[type="hidden"]');
        var conditional = group.parentNode.querySelector('.toa-crew-conditional');

        group.querySelectorAll('.toa-crew-toggle').forEach(function(btn) {
            btn.addEventListener('click', function() {
                group.querySelectorAll('.toa-crew-toggle').forEach(function(b){ b.classList.remove('active'); });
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
        var optionsBox = container.querySelector('.toa-crew-customselect-options');
        optionsBox.innerHTML = '';
        items.forEach(function(item) {
            var opt = document.createElement('div');
            opt.className = 'toa-crew-customselect-option';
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
                    phonePrefixSelect.querySelector('.toa-crew-customselect-label').textContent = item.flag + ' ' + item.prefix;
                }
            });
            if (window.ToaContatti) ToaContatti.dopoPrefissi(phonePrefixSelect, 'toa-crew');
        }).catch(function(){
            // fallback: solo IT
            populateSelect(phonePrefixSelect, [{code:'IT',prefix:'+39',name:'Italia',flag:'🇮🇹'}], function(opt,item){
                opt.dataset.value = item.code;
                opt.dataset.label = item.flag + ' ' + item.prefix;
                opt.classList.add('selected');
                opt.innerHTML = '<span class="flag">' + item.flag + '</span><span>' + item.prefix + '</span>';
                phonePrefixSelect.querySelector('input[type="hidden"]').value = 'IT';
                phonePrefixSelect.querySelector('.toa-crew-customselect-label').textContent = item.flag + ' ' + item.prefix;
            });
        });
    }

    // 2026-10-17 (ticket #665): "Ripeti email" + "Ripeti numero" (controlli e testi nel CRM, contatti-check-js.php)
    if (window.ToaContatti) ToaContatti.setup({ form: form, cls: 'toa-crew', prefixBox: 'toaCrewPhonePrefix' });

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
                    targetSelect.querySelector('.toa-crew-customselect-label').textContent = item.display || item.name_local;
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
        var provinceContainer = document.getElementById('toaCrew' + domSuffix + 'ProvinceWrap');
        var cityWrap = document.getElementById('toaCrew' + domSuffix + 'CityWrap');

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
        // Reset trigger custom select
        var trigger = cityWrap.querySelector('.toa-crew-customselect-label');
        if (trigger) trigger.textContent = 'Seleziona...';
        /* 2026-08-26 — la tendina città grandi scrive nel *_provincia REALE, che sta FUORI da cityWrap
           (dentro ProvinceWrap): il reset di riga 379 non lo tocca. Senza questo, chi sceglieva un
           paese estero e poi tornava a un altro paese si portava dietro la provincia vecchia. */
        var provOld = document.querySelector('input[name="' + prefix + '_provincia"]');
        if (provOld) provOld.value = '';
        var provLab = provinceContainer ? provinceContainer.querySelector('.toa-crew-customselect-label') : null;
        if (provLab) {
            if (!provLab.dataset.originale) provLab.dataset.originale = provLab.textContent;
            provLab.textContent = provLab.dataset.originale;
        }
        if (provinceContainer) {
            provinceContainer.querySelectorAll('.toa-crew-customselect-option.selected')
                .forEach(function(o) { o.classList.remove('selected'); });
            provinceContainer.classList.remove('error');
        }

        /* 2026-08-26 (TEMA-AREE-GEOGRAFICHE) — solo questi paesi hanno l'elenco comuni completo nel CRM:
           lì si sceglie il comune vero col typeahead. TUTTI gli altri (Svizzera compresa) passano dalla
           tendina città grandi (ramo cityArea più sotto) — sostituisce sia la vecchia TYPEAHEAD_NATIONS
           (~70 paesi che non scrivevano mai la provincia) sia il ramo dedicato CH col JSON locale. */
        var COMUNI_COMPLETI = ['FR','ES','GB'];
        if (cityTypeahead) cityTypeahead.dataset.nation = nationCode;

        if (nationCode === 'IT') {
            // Provincia visibile
            if (provinceContainer) provinceContainer.style.display = '';
            // Carica province se non caricate
            var provSelect = provinceContainer ? provinceContainer.querySelector('.toa-crew-customselect') : null;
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
            // FR/ES/GB: elenco comuni completo, typeahead come l'Italia, provincia nascosta
            if (provinceContainer) provinceContainer.style.display = 'none';
            if (cityTypeahead) cityTypeahead.style.display = '';
        }
        else if (cityArea) {
            /* ═══ 2026-08-26 (TEMA-AREE-GEOGRAFICHE) — TUTTI GLI ALTRI PAESI ═══
               Tendina città grandi (dato PUBBLICO -> *_provincia) + posto preciso a mano (PRIVATO ->
               *_city_name). Se il paese non ha città in elenco si ricade sul testo libero. */
            if (provinceContainer) provinceContainer.style.display = 'none';
            var areaSel = cityArea.querySelector('.toa-crew-customselect');
            if (areaSel) areaSel.dataset.loaded = '';
            loadJSON(GEO_ENDPOINT + '?type=aree&nation=' + encodeURIComponent(nationCode)).then(function(list) {
                if (!list || !list.length) {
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
                if (cityFree) cityFree.style.display = ''; // endpoint irraggiungibile -> non blocchiamo l'iscrizione
            });
        }
        else {
            // Non dovrebbe capitare (cityArea manca dal DOM): fallback di sicurezza
            if (provinceContainer) provinceContainer.style.display = 'none';
            if (cityFree) cityFree.style.display = '';
        }
    }

    /* 2026-08-26 (TEMA-AREE-GEOGRAFICHE) — tendina città grandi -> campo *_provincia reale.
       La tendina tiene la scelta in un suo hidden (res_area_city / dom_area_city) e da lì la copia
       nell'UNICO campo *_provincia dentro ProvinceWrap: due input con lo stesso name si sarebbero
       pestati i piedi (il salvataggio legge sempre il primo del DOM). */
    document.addEventListener('toa:select', function(e) {
        var c = e.target;
        if (!c) return;
        var areaInput = c.querySelector('input[name="res_area_city"], input[name="dom_area_city"]');
        if (areaInput) {
            var pfx = areaInput.name.indexOf('dom_') === 0 ? 'dom' : 'res';
            areaInput.value = e.detail.value || '';
            var wrapId = pfx === 'dom' ? 'toaCrewDomProvinceWrap' : 'toaCrewProvinceWrap';
            var provReale = document.querySelector('#' + wrapId + ' input[name="' + pfx + '_provincia"]');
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
        var cityWrap = document.getElementById('toaCrew' + domSuffix + 'CityWrap');
        if (!cityWrap) return;
        var typeaheadBox = cityWrap.querySelector('.city-typeahead');
        if (!typeaheadBox) return;
        var input = typeaheadBox.querySelector('input[name="' + prefix + '_city_name"]');
        var hidden = typeaheadBox.querySelector('input[name="' + prefix + '_city_code"]');
        if (!input) return;
        var suggBox = null, t;

        input.addEventListener('input', function() {
            clearTimeout(t);
            var q = this.value.trim();
            if (q.length < 2) { hideSugg(); return; }
            t = setTimeout(function() {
                fetch(GEO_ENDPOINT + '?type=cities&nation=' + encodeURIComponent(typeaheadBox.dataset.nation || 'IT') + '&q=' + encodeURIComponent(q))
                    .then(function(r){return r.json();})
                    .then(showSugg)
                    .catch(function(){});
            }, 250);
        });
        input.addEventListener('blur', function() { setTimeout(hideSugg, 200); });

        function showSugg(list) {
            hideSugg();
            if (!list || !list.length) return;
            suggBox = document.createElement('div');
            suggBox.style.cssText = 'position:absolute; background:#0e0e0e; border:1px solid rgba(200,255,0,0.3); border-radius:8px; max-height:240px; overflow:auto; z-index:1000; box-shadow:0 6px 20px rgba(0,0,0,0.6); margin-top:4px;';
            suggBox.style.width = input.offsetWidth + 'px';
            list.slice(0,12).forEach(function(c) {
                var item = document.createElement('div');
                item.style.cssText = 'padding:10px 14px; cursor:pointer; color:#fff; font-size:0.92rem;';
                item.textContent = c.display || c.name_local;
                item.addEventListener('mouseenter', function(){ item.style.background='rgba(200,255,0,0.12)'; });
                item.addEventListener('mouseleave', function(){ item.style.background='transparent'; });
                item.addEventListener('mousedown', function(e){
                    e.preventDefault();
                    input.value = c.name_local;
                    if (hidden) hidden.value = c.code;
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

    // Listener cambio nazione
    if (nationSelect) {
        nationSelect.addEventListener('toa:select', function(e) {
            handleNationChange(e.detail.value, 'res');
            // Aggiorna anche label P.IVA
            updatePivaLabel(e.detail.value);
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
        updatePivaLabel('IT');
        // Attacca typeahead UNA volta sui campi statici (sia residenza che domicilio)
        attachCityTypeaheadStatic('res');
        attachCityTypeaheadStatic('dom');
    }, 600);

    // ─── 8. Toggle domicilio ─────────────────────────────────
    var domicilioToggleGroup = document.getElementById('toaCrewDomCoincideGroup');
    var domicilioBox = document.getElementById('toaCrewDomicilioBox');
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

    // ─── 9. Etichetta P.IVA dinamica ─────────────────────────
    function updatePivaLabel(nationCode) {
        var pivaLabel = document.getElementById('toaCrewPivaLabel');
        if (pivaLabel) {
            pivaLabel.textContent = 'Hai ' + getPivaLabel(nationCode) + '?';
        }
        var pivaInput = document.querySelector('input[name="partita_iva"]');
        if (pivaInput) {
            pivaInput.placeholder = getPivaLabel(nationCode);
        }
    }

    // ─── 10. UPLOADER ─────────────────────────────────────────
    var profileThumb = document.getElementById('toaCrewProfileThumb');
    var photosThumbs = document.getElementById('toaCrewPhotosThumbs');
    var videosThumbs = document.getElementById('toaCrewVideosThumbs');
    var photosCounter = document.getElementById('toaCrewPhotosCounter');
    var videosCounter = document.getElementById('toaCrewVideosCounter');

    function updateCounters() {
        if (photosCounter) photosCounter.innerHTML = '<strong>' + uploadState.photos.length + '</strong> / ' + MAX_PHOTOS;
        if (videosCounter) videosCounter.innerHTML = '<strong>' + uploadState.videos.length + '</strong> / ' + MAX_VIDEOS;
    }
    updateCounters();

    function setupDropzone(zoneId, inputId, mode) {
        var zone = document.getElementById(zoneId);
        var input = document.getElementById(inputId);
        if (!zone || !input) return;

        zone.addEventListener('click', function(e) {
            if (e.target === zone || e.target.closest('.toa-crew-dropzone-text, .toa-crew-dropzone-icon, .toa-crew-dropzone-hint')) {
                input.click();
            }
        });
        zone.addEventListener('dragover', function(e) { e.preventDefault(); zone.classList.add('dragover'); });
        zone.addEventListener('dragleave', function() { zone.classList.remove('dragover'); });
        zone.addEventListener('drop', function(e) {
            e.preventDefault();
            zone.classList.remove('dragover');
            handleFiles(e.dataTransfer.files, mode);
        });
        input.addEventListener('change', function() {
            handleFiles(input.files, mode);
            input.value = '';
        });
    }
    setupDropzone('toaCrewProfileDrop', 'toaCrewProfileInput', 'profile');
    setupDropzone('toaCrewPhotosDrop', 'toaCrewPhotosInput', 'photo');
    setupDropzone('toaCrewVideosDrop', 'toaCrewVideosInput', 'video');

    function handleFiles(files, mode) {
        if (mode === 'profile') {
            // 1 sola foto profilo
            var file = files[0];
            if (!file) return;
            if (!/^image\//i.test(file.type)) { alert('La foto profilo deve essere un\'immagine'); return; }
            if (file.size > MAX_PHOTO_SIZE_MB * 1024 * 1024) { alert('Foto profilo troppo grande (max ' + MAX_PHOTO_SIZE_MB + 'MB)'); return; }
            uploadState.photoProfile = { file: file, id: 'profile_' + Date.now() };
            renderProfileThumb(uploadState.photoProfile);
            return;
        }

        var maxCount = mode === 'photo' ? MAX_PHOTOS : MAX_VIDEOS;
        var maxSize = (mode === 'photo' ? MAX_PHOTO_SIZE_MB : MAX_VIDEO_SIZE_MB) * 1024 * 1024;
        var current = uploadState[mode === 'photo' ? 'photos' : 'videos'];
        var thumbsContainer = mode === 'photo' ? photosThumbs : videosThumbs;
        var typePattern = mode === 'photo' ? /^image\//i : /^video\//i;

        Array.prototype.forEach.call(files, function(file) {
            if (current.length >= maxCount) {
                alert('Hai raggiunto il limite di ' + maxCount + ' file.');
                return;
            }
            if (!typePattern.test(file.type)) { alert('File non valido: ' + file.name); return; }
            if (file.size > maxSize) {
                alert('File troppo grande: ' + file.name + ' (max ' + (maxSize/1024/1024) + ' MB)');
                return;
            }
            var fileObj = { file: file, id: Date.now() + '_' + Math.random().toString(36).slice(2,8) };
            current.push(fileObj);
            renderThumb(fileObj, thumbsContainer, mode);
        });
        updateCounters();
    }

    function renderProfileThumb(fileObj) {
        if (!profileThumb) return;
        profileThumb.innerHTML = '';
        var reader = new FileReader();
        reader.onload = function(e) {
            profileThumb.innerHTML = '<img src="' + e.target.result + '" alt="">'
                + '<button type="button" class="toa-crew-profile-thumb-remove" id="toaCrewProfileRemove">×</button>';
            document.getElementById('toaCrewProfileRemove').addEventListener('click', function() {
                uploadState.photoProfile = null;
                profileThumb.innerHTML = '';
            });
        };
        reader.readAsDataURL(fileObj.file);
    }

    function renderThumb(fileObj, container, mode) {
        var thumb = document.createElement('div');
        thumb.className = 'toa-crew-thumb';
        thumb.dataset.id = fileObj.id;
        var reader = new FileReader();
        reader.onload = function(e) {
            if (mode === 'photo') {
                thumb.innerHTML = '<img src="' + e.target.result + '" alt="">';
            } else {
                thumb.innerHTML = '<video src="' + e.target.result + '" muted></video>';
            }
            var btn = document.createElement('button');
            btn.type = 'button';
            btn.className = 'toa-crew-thumb-remove';
            btn.textContent = '×';
            btn.addEventListener('click', function() { removeFile(fileObj.id, mode); });
            thumb.appendChild(btn);
        };
        reader.readAsDataURL(fileObj.file);
        container.appendChild(thumb);
    }

    function removeFile(id, mode) {
        var key = mode === 'photo' ? 'photos' : 'videos';
        uploadState[key] = uploadState[key].filter(function(f) { return f.id !== id; });
        var container = mode === 'photo' ? photosThumbs : videosThumbs;
        var thumb = container.querySelector('[data-id="' + id + '"]');
        if (thumb) thumb.remove();
        updateCounters();
    }

    // ─── 11. Validazione step ────────────────────────────────
    function showFieldError(field, msg) {
        if (!field) return;
        field.classList.add('error');
        var err = field.parentNode.querySelector('.toa-crew-error-msg');
        if (err) { err.textContent = msg; err.classList.add('show'); }
    }
    function clearFieldErrors(scope) {
        scope.querySelectorAll('.toa-crew-input, .toa-crew-customselect').forEach(function(f){ f.classList.remove('error'); });
        scope.querySelectorAll('.toa-crew-error-msg').forEach(function(e){ e.classList.remove('show'); e.textContent = ''; });
    }
    function validateStep(n) {
        var scope = form.querySelector('.toa-crew-step[data-step="'+n+'"]');
        if (!scope) return true;
        clearFieldErrors(scope);
        var ok = true;

        if (n === 1) {
            ['nome','cognome','email','telefono','data_nascita'].forEach(function(name) {
                var f = scope.querySelector('[name="'+name+'"]');
                if (f && !f.value.trim()) { showFieldError(f, 'Campo obbligatorio'); ok = false; }
            });
            var emailF = scope.querySelector('[name="email"]');
            if (emailF && emailF.value && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(emailF.value)) {
                showFieldError(emailF, 'Email non valida'); ok = false;
            }
            // 2026-10-17 (ticket #665): coppie email/telefono + prefisso, regole dal CRM (TOA_CC)
            if (window.ToaContatti && ToaContatti.verifica().length) ok = false;
            var age = calcAge(dob.value);
            if (dob.value && age < 16) { showFieldError(dob, 'Devi avere almeno 16 anni'); ok = false; }
        }

        if (n === 2) {
            var failReasons = [];

            // Nazione obbligatoria
            var nationVal = scope.querySelector('[name="res_nation"]');
            if (!nationVal || !nationVal.value) {
                if (nationSelect) nationSelect.classList.add('error');
                ok = false;
                failReasons.push('residenza: nazione vuota');
            }

            var natCode = nationVal ? nationVal.value : '';

            // 2026-08-26 — la città pubblica è obbligatoria anche per gli esteri con tendina, non solo per l'IT
            var resAreaBox = document.querySelector('#toaCrewCityWrap .city-area');
            var resAreaVis = !!(resAreaBox && resAreaBox.style.display !== 'none');
            if (natCode === 'IT' || resAreaVis) {
                var provVal = scope.querySelector('[name="res_provincia"]');
                if (!provVal || !provVal.value) {
                    var provCs = resAreaVis ? document.getElementById('toaCrewArea') : document.getElementById('toaCrewProvince');
                    if (provCs) provCs.classList.add('error');
                    ok = false;
                    failReasons.push('residenza: provincia vuota (nat=' + natCode + ')');
                }
            }

            // Città visibile - residenza
            var cityWrap = document.getElementById('toaCrewCityWrap');
            if (cityWrap) {
                var visibleCityInput = null;
                var debugCityList = [];
                cityWrap.querySelectorAll('input[name="res_city_name"]').forEach(function(inp, idx) {
                    var parent = inp.closest('.city-typeahead, .city-select, .city-free, .city-area');
                    var disp = parent ? parent.style.display : '?';
                    debugCityList.push('  #' + idx + ' parent=' + (parent?parent.className.replace(/[^a-z\-]/g,''):'?') + ' display="' + disp + '" value="' + inp.value + '"');
                    if (parent && parent.style.display !== 'none') {
                        visibleCityInput = inp;
                    }
                });
                if (!visibleCityInput) {
                    ok = false;
                    failReasons.push('residenza: nessun campo città visibile\n' + debugCityList.join('\n'));
                } else if (!visibleCityInput.value.trim()) {
                    showFieldError(visibleCityInput, 'Indica la città');
                    ok = false;
                    failReasons.push('residenza: città vuota (input visibile=' + (visibleCityInput.closest('.city-typeahead, .city-select, .city-free, .city-area')||{}).className + ')');
                }
            } else {
                ok = false;
                failReasons.push('residenza: cityWrap non trovato');
            }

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
                var domAreaBox = document.querySelector('#toaCrewDomCityWrap .city-area');
                var domAreaVis = !!(domAreaBox && domAreaBox.style.display !== 'none');
                if (domNatCode === 'IT' || domAreaVis) {
                    var domProvVal = scope.querySelector('[name="dom_provincia"]');
                    if (!domProvVal || !domProvVal.value) {
                        var domProvCs = domAreaVis ? document.getElementById('toaCrewDomArea') : domProvinceSelect;
                        if (domProvCs) domProvCs.classList.add('error');
                        ok = false;
                        failReasons.push('domicilio: provincia vuota (nat=' + domNatCode + ')');
                    }
                }
                var domCityWrap = document.getElementById('toaCrewDomCityWrap');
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
                        showFieldError(visDom, 'Indica la città');
                        ok = false;
                        failReasons.push('domicilio: città vuota');
                    }
                }
            }

            // Se fallisce, mostra solo console.warn (no alert disturbo)
            if (!ok && failReasons.length) {
                console.warn('[validateStep 2] FAILURES:\n' + failReasons.join('\n'));
            }
        }

        if (n === 3) {
            var checked = scope.querySelectorAll('input[name="categorie[]"]:checked');
            if (!checked.length) {
                var catContainer = document.getElementById('toaCrewCategories');
                if (catContainer) {
                    var err = catContainer.parentNode.querySelector('.toa-crew-error-msg');
                    if (err) { err.textContent = 'Seleziona almeno una categoria'; err.classList.add('show'); }
                }
                ok = false;
            }
            // ticket #710: per bartender/cameriere/autista basta la bio scritta OPPURE il CV
            if (window.TOACrewCV) {
                var bioEl = form.querySelector('[name="bio"]');
                if (!window.TOACrewCV.reg.validate(cvRoles(), bioEl ? bioEl.value : '', document.getElementById('toaCvErr'))) ok = false;
            }
        }

        if (n === 4) {
            if (!uploadState.photoProfile) {
                alert('La foto profilo è obbligatoria.');
                ok = false;
            }
            var disclaimer = scope.querySelector('[name="disclaimer_consent"]');
            if (disclaimer && !disclaimer.checked) {
                var b = disclaimer.closest('.toa-crew-field');
                if (b) {
                    var er = b.querySelector('.toa-crew-error-msg');
                    if (er) { er.textContent = 'Devi confermare di aver letto le regole'; er.classList.add('show'); }
                }
                ok = false;
            }
            var gdpr = scope.querySelector('[name="gdpr_consent"]');
            if (gdpr && !gdpr.checked) {
                var b2 = gdpr.closest('.toa-crew-field');
                if (b2) {
                    var er2 = b2.querySelector('.toa-crew-error-msg');
                    if (er2) { er2.textContent = 'Devi accettare la privacy policy'; er2.classList.add('show'); }
                }
                ok = false;
            }
            var pubbl = scope.querySelector('[name="pubblicazione_immagini_consent"]');
            if (pubbl && !pubbl.checked) {
                var b3 = pubbl.closest('.toa-crew-field');
                if (b3) {
                    var er3 = b3.querySelector('.toa-crew-error-msg');
                    if (er3) { er3.textContent = 'Devi dare il consenso alla pubblicazione per comparire ai clienti'; er3.classList.add('show'); }
                }
                ok = false;
            }
        }

        return ok;
    }

    // ─── 12. Submit ──────────────────────────────────────────
    var REGISTER_ENDPOINT = '/crm_toagency/actions/registra-crew.php';
    var UPLOAD_ENDPOINT = '/crm_toagency/actions/upload-portfolio-crew.php';
    var crewIdAfterRegister = null;
    var crewUuidAfterRegister = null;
    var crewTokenAfterRegister = null;

    /* TASK hardening-upload-crew 2026-06-04 marco — compressione foto client (identica a talent-form-v40.js) */
    function toaCompressImage(file, maxLong, quality){
      maxLong = maxLong || 1280; quality = quality || 0.78;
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

    // Upload sequenziale: foto profilo → foto portfolio → video
    // 2026-07-26 — album_ruolo (confermato CRM): solo per tipo=foto/video, ignorato per foto_profilo.
    function uploadOneFile(crewId, token, file, tipo, albumRuolo) {
        /* TASK hardening-upload-crew 2026-06-04 marco — comprimi prima di spedire (video passano intatti), poi catena identica */
        return toaCompressImage(file, 1280, 0.78).then(function(cfile) {
            var fd = new FormData();
            fd.append('crew_id', crewId);
            fd.append('token_profilo', token);
            fd.append('tipo', tipo);
            if (albumRuolo && (tipo === 'foto' || tipo === 'video')) fd.append('album_ruolo', albumRuolo);
            fd.append('file', cfile);
            return fetch(UPLOAD_ENDPOINT, {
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

    function uploadAllFiles(crewId, token) {
        console.log('[uploadAll] CHIAMATA. uploadState:', uploadState);
        console.log('[uploadAll] photoProfile:', uploadState.photoProfile);
        console.log('[uploadAll] photos count:', uploadState.photos.length, uploadState.photos);
        console.log('[uploadAll] videos count:', uploadState.videos.length, uploadState.videos);

        // 2026-07-26 — album_ruolo: valore corrente del selettore tema (categoria singola auto-settata,
        // o quella scelta dall'utente se ne ha selezionate 2+); '' = Generale, va bene così a upload-portfolio-crew.php
        var temaEl = document.getElementById('toaCrewTemaValue');
        var albumRuolo = temaEl ? temaEl.value : '';

        var queue = [];
        // 1. Foto profilo
        if (uploadState.photoProfile && uploadState.photoProfile.file) {
            queue.push({ file: uploadState.photoProfile.file, tipo: 'foto_profilo' });
        }
        // 2. Foto portfolio
        uploadState.photos.forEach(function(p) {
            queue.push({ file: p.file, tipo: 'foto', albumRuolo: albumRuolo });
        });
        // 3. Video
        uploadState.videos.forEach(function(v) {
            queue.push({ file: v.file, tipo: 'video', albumRuolo: albumRuolo });
        });

        console.log('[uploadAll] queue length:', queue.length, queue);

        if (queue.length === 0) {
            console.warn('[uploadAll] QUEUE VUOTA - nessun file da uploadare!');
            return Promise.resolve([]);
        }

        // Mostra messaggio "Upload in corso..."
        var submitBtn = document.getElementById('toaCrewSubmit');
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
                return uploadOneFile(crewId, token, item.file, item.tipo, item.albumRuolo).then(function(res) {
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
        for (var i = 1; i <= 4; i++) {
            if (!validateStep(i)) { showStep(i); return; }
        }

        // Disabilita bottone submit per evitare doppi invii
        var submitBtn = document.getElementById('toaCrewSubmit');
        if (submitBtn) {
            submitBtn.disabled = true;
            submitBtn.textContent = 'Invio in corso...';
        }

        // FIX v3.3: Disabilita gli input nei container città NASCOSTI
        // Altrimenti FormData prende l'ULTIMO valore (vuoto) sovrascrivendo quello buono
        ['toaCrewCityWrap', 'toaCrewDomCityWrap'].forEach(function(wrapId) {
            var wrap = document.getElementById(wrapId);
            if (!wrap) return;
            wrap.querySelectorAll('.city-typeahead, .city-select, .city-free, .city-area').forEach(function(box) {
                var hidden = box.style.display === 'none';
                box.querySelectorAll('input').forEach(function(inp) {
                    inp.disabled = hidden;
                });
            });
        });

        // Prepara FormData con TUTTI i campi del form
        var fd = new FormData(form);
        // 2026-07-23: compat + eta — ha_partita_iva (= ha_piva) e anni_esperienza derivato da anno_inizio_attivita
        var _hp = form.querySelector('input[name="ha_piva"]');
        if (_hp) fd.append('ha_partita_iva', _hp.value);
        var _ai = form.querySelector('input[name="anno_inizio_attivita"]');
        if (_ai && _ai.value) { var _ae = (new Date().getFullYear()) - parseInt(_ai.value, 10); if (_ae >= 0 && _ae <= 80) fd.append('anni_esperienza', _ae); }
        // Aggiungi lingua corrente (per contenuti email future)
        var htmlLang = document.documentElement.getAttribute('lang') || 'it';
        fd.append('lang', htmlLang.substring(0, 2));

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
                crewIdAfterRegister = res.crew_id;
                crewUuidAfterRegister = res.uuid;
                crewTokenAfterRegister = res.token_profilo;
                // Avvia upload sequenziale dei file caricati
                uploadAllFiles(res.crew_id, res.token_profilo)
                    .then(function() {
                        // ticket #710: il CV si carica subito dopo (stesso schema delle foto), mai dentro registra-crew
                        return window.TOACrewCV ? window.TOACrewCV.reg.afterRegister(cvRoles(), res.uuid, res.token_profilo) : { note: '' };
                    })
                    .then(function(cvRes) {
                        var cvNote = document.getElementById('toaCrewCvNote');
                        if (cvNote) { cvNote.textContent = (cvRes && cvRes.note) || ''; cvNote.hidden = !(cvRes && cvRes.note); }
                        showSuccess(res);
                    })
                    .catch(function(err) {
                        console.error('[upload] error:', err);
                        // Profilo creato ma upload fallito → mostra success con avviso
                        showSuccess(res);
                    });
            } else {
                handleRegisterError(res);
            }
        })
        .catch(function(err) {
            console.error('[register] errore network:', err);
            alert('Errore di connessione. Riprova fra qualche secondo.');
        })
        .finally(function() {
            if (submitBtn) {
                submitBtn.disabled = false;
                submitBtn.textContent = 'Invia candidatura';
            }
            // Riabilita TUTTI gli input dei container città (per permettere di riprovare)
            ['toaCrewCityWrap', 'toaCrewDomCityWrap'].forEach(function(wrapId) {
                var wrap = document.getElementById(wrapId);
                if (!wrap) return;
                wrap.querySelectorAll('input').forEach(function(inp) { inp.disabled = false; });
            });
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
            case 'contatti_conferma': // #665: email/telefono ripetuti diversi o numero non valido (res.message già nella lingua)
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
                errorMsg = 'Questa email è già registrata. Se è la tua, contattaci.';
                stepToGo = 1;
                break;
            default:
                stepToGo = 4;
        }

        alert('⚠️ ' + errorMsg);
        showStep(stepToGo);
    }

    // 2026-10-27 (ticket #739): riquadro "iscriviti anche come talent" — testi e link arrivano dal CRM (lib/invito_crew_talent.php), non si riscrivono qui
    function mostraInvitoTalent(res) {
        var old = document.getElementById('toaCrewInvitoTalent');
        if (old && old.parentNode) old.parentNode.removeChild(old);
        if (!res || !res.invito_talent_url || !/^https?:\/\//i.test(res.invito_talent_url)) return;
        var t = res.invito_talent_testi || {};
        var card = successModal.querySelector('.toa-crew-success-card');
        var closeBtn = document.getElementById('toaCrewSuccessClose');
        if (!card || !closeBtn) return;
        var box = document.createElement('div');
        box.id = 'toaCrewInvitoTalent';
        box.style.cssText = 'margin:16px 0;padding:16px;border:1px solid #c8ff00;border-radius:10px;text-align:center;';
        if (t.titolo) { var h = document.createElement('div'); h.style.cssText = 'font-weight:700;font-size:16px;margin-bottom:6px;'; h.textContent = t.titolo; box.appendChild(h); }
        if (t.testo) { var p = document.createElement('p'); p.style.cssText = 'margin:0 0 12px;font-size:14px;line-height:1.4;'; p.textContent = t.testo; box.appendChild(p); }
        var a = document.createElement('a');
        a.href = res.invito_talent_url;
        a.className = 'toa-crew-btn toa-crew-btn-primary';
        a.style.cssText = 'display:block;padding:14px 16px;border-radius:8px;background:#c8ff00;color:#000;font-weight:700;text-decoration:none;';
        a.textContent = t.btn || 'OK';
        box.appendChild(a);
        if (t.no) {
            var no = document.createElement('a');
            no.href = '#';
            no.style.cssText = 'display:inline-block;margin-top:12px;font-size:13px;color:inherit;opacity:.7;text-decoration:underline;';
            no.textContent = t.no;
            no.addEventListener('click', function(e) { e.preventDefault(); box.parentNode && box.parentNode.removeChild(box); });
            box.appendChild(no);
        }
        card.insertBefore(box, closeBtn);
    }

    function showSuccess(res) {
        mostraInvitoTalent(res);
        successModal.classList.add('show');
        document.body.style.overflow = 'hidden';
    }
    if (successCloseBtn) {
        successCloseBtn.addEventListener('click', function() {
            successModal.classList.remove('show');
            document.body.style.overflow = '';
            form.reset();
            uploadState = { photoProfile: null, photos: [], videos: [] };
            if (profileThumb) profileThumb.innerHTML = '';
            if (photosThumbs) photosThumbs.innerHTML = '';
            if (videosThumbs) videosThumbs.innerHTML = '';
            updateCounters();
            document.querySelectorAll('.toa-crew-category-chip.checked').forEach(function(c){ c.classList.remove('checked'); });
            if (window.TOACrewCV) window.TOACrewCV.reg.reset();
            showStep(1);
        });
    }
})();
