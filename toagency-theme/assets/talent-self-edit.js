/**
 * talent-self-edit.js — v2.0 (2026-05-19, S8.A)
 * v1.0 (S7): self-edit campi anagrafici talent_database.
 * v2.1 (2026-07-24): video di presentazione facoltativo (talent-self-edit-video.php, 50MB, WhatsApp fallback)
 * v2.0 (S8.A): aggiunge upload 4 album media (polaroid/dettaglio/portfolio/eventi)
 *              con disclaimer legale + veridicità per-album.
 */
(function () {
    'use strict';

    var cfg = window.talentEditConfig || {};
    var API_LOAD     = cfg.apiLoad;
    var API_SAVE     = cfg.apiSave;
    var API_MEDIA_LS = cfg.apiMediaList;
    var API_MEDIA_UP = cfg.apiMediaUp;
    var API_VIDEO = cfg.apiVideo || '/crm_toagency/actions/talent-self-edit-video.php';
    var talentNome = '', talentCognome = '', videoFile = null, videoFileDet = null, videoFileDan = null; // FIX 2026-10-02 marco #451: +videoFileDet (box Video dettagli)
    var API_STATO    = cfg.apiStato;
    var UUID  = cfg.uuid  || '';
    var TOKEN = cfg.token || '';
    var STR   = cfg.strings || {};

    // FIX 2026-06-28 marco — aggiunti comune + provincia
    // 2026-08-08 TEMA — 'telefono' tolto da qui: gestito a parte (prefisso internazionale + numero)
    // 2026-08-08 TEMA — aggiunto 'paese_residenza': senza, la tendina Paese non veniva mai salvata (bug trovato in revisione)
    var FIELDS = ['nome','cognome','instagram','tiktok','altezza','taglia','scarpe','capelli','occhi','sesso',
                  'comune_residenza','provincia_domicilio','paese_residenza']; // 'sesso' aggiunto 2026-09-19 marco
    // 2026-08-08 TEMA — nuovo album 'casual' (foto random tipo smartphone/vacanza, non rientrano negli altri)
    // FIX 2026-09-22 marco (CRM - EVENTS DATABASE) — album dalla definizione UNICA condivisa con la registrazione
    // (templates/_talent-albums.php): stessi nomi e spiegazioni, + Portfolio attore (prima invisibile al talent).
    var ALBUM_DEFS = (STR.albumDefs && STR.albumDefs.length) ? STR.albumDefs : null;
    var ALBUMS = ALBUM_DEFS ? ALBUM_DEFS.map(function (a) { return a.code; }) : ['polaroid','dettaglio','portfolio','eventi','casual'];
    var currentAlbum = 'polaroid';
    var albumsData = {}; ALBUMS.forEach(function (a) { albumsData[a] = []; });
    function albumDef(code) { if (!ALBUM_DEFS) return null; for (var i = 0; i < ALBUM_DEFS.length; i++) if (ALBUM_DEFS[i].code === code) return ALBUM_DEFS[i]; return null; }
    var mediaInfo = { ha_principale: false, principale_in_album: false }; // FIX 2026-09-22 marco
    var ALBUM_PRINCIPALE_OK = ['portfolio','portfolio_cinema','polaroid','eventi']; // come lib/talent_cover.php
    function albumLabel(code) { var d = albumDef(code); return d ? d.label : ((STR.albumLabels || {})[code] || code); }
    var paeseResidenza = '';
    // 2026-08-08 TEMA — livello + certificazioni per lingua (sostituisce "mostra ai clienti", ora decisa dallo staff)
    var LINGUE_LIVELLI = ['A1', 'A2', 'B1', 'B2', 'C1', 'C2', 'nativo'];
    var lingueDettaglioData = {};

    function $(id) { return document.getElementById(id); }

    // 2026-09-29 ticket #369 — il load CRM manda lingue_dettaglio.per_lingua[lg] {livello, cert, certificazioni}
    // (vecchia forma piatta {lg:{...}} ancora accettata). Livello -> MAIUSCOLO (nativo minuscolo); cert dedotto dal testo se manca.
    function normalizzaLingueDettaglio(src) {
        var out = {};
        if (!src || typeof src !== 'object') return out;
        var map = (src.per_lingua && typeof src.per_lingua === 'object') ? src.per_lingua : src;
        Object.keys(map).forEach(function (code) {
            var v = map[code];
            if (!v || typeof v !== 'object') return;
            var liv = String(v.livello || '').trim();
            liv = (liv.toLowerCase() === 'nativo') ? 'nativo' : liv.toUpperCase();
            if (LINGUE_LIVELLI.indexOf(liv) === -1) liv = '';
            var testo = String(v.certificazioni || '').trim();
            var cert = String(v.cert || '').toLowerCase();
            if (cert !== 'si' && cert !== 'no') cert = testo ? 'si' : '';
            out[code] = { livello: liv, cert: cert, certificazioni: testo, altro_testo: v.altro_testo || '' };
        });
        return out;
    }

    // 2026-08-08 TEMA — ridisegna le righe livello+certificazioni per le lingue attualmente selezionate,
    // preservando i valori già inseriti anche se l'utente spunta/despunta altre lingue nel frattempo.
    function renderLingueDettaglio() {
        var box = $('tse-lingue-dettaglio');
        var chipsBox = $('f-lingue');
        if (!box || !chipsBox) return;
        // salva i valori delle righe attuali prima di ridisegnare
        box.querySelectorAll('[data-lang]').forEach(function (row) {
            var code = row.getAttribute('data-lang');
            var liv = row.querySelector('.tse-ld-livello');
            var cert = row.querySelector('.tse-ld-cert');
            var certSel = row.querySelector('.tse-ld-certsel'); // 2026-09-29 ticket #369
            var altroTxt = row.querySelector('.tse-ld-altro');
            lingueDettaglioData[code] = {
                livello: liv ? liv.value : '',
                cert: certSel ? certSel.value : '',
                certificazioni: cert ? cert.value.trim() : '',
                altro_testo: altroTxt ? altroTxt.value.trim() : ''
            };
        });
        var checked = Array.prototype.slice.call(chipsBox.querySelectorAll('input[type=checkbox]:checked')).map(function (el) { return el.value; });
        var labels = STR.lingueLabels || {};
        box.innerHTML = '';
        checked.forEach(function (code) {
            var d = lingueDettaglioData[code] || {};
            var row = document.createElement('div');
            row.setAttribute('data-lang', code);
            row.style.cssText = 'display:flex;gap:8px;align-items:center;margin:6px 0;flex-wrap:wrap;';

            var span = document.createElement('span');
            span.style.cssText = 'min-width:82px;font-size:13px;color:#e5e7eb;';
            span.textContent = labels[code] || code;
            row.appendChild(span);

            var sel = document.createElement('select');
            sel.className = 'tse-select tse-ld-livello';
            sel.style.cssText = 'max-width:210px;';
            var optEmpty = document.createElement('option');
            optEmpty.value = ''; optEmpty.textContent = STR.livelloSelect || '—';
            sel.appendChild(optEmpty);
            LINGUE_LIVELLI.forEach(function (lv) {
                var o = document.createElement('option');
                o.value = lv;
                // 2026-09-29 ticket #369 — etichetta comprensibile, mai il codice CEFR
                o.textContent = (STR.livelliLabel && STR.livelliLabel[lv]) || ((lv === 'nativo') ? (STR.livelloNativo || 'Madrelingua') : lv);
                if (d.livello === lv) o.selected = true;
                sel.appendChild(o);
            });
            row.appendChild(sel);

            // 2026-09-29 ticket #369 — scelta separata: '' (Certificato?) / no / si; il testo compare solo con 'si'
            var certSel = document.createElement('select');
            certSel.className = 'tse-select tse-ld-certsel';
            certSel.style.cssText = 'max-width:210px;';
            [['', STR.certVuoto || 'Certificato?'], ['no', STR.certNo || 'Nessun certificato'], ['si', STR.certSi || 'Sì, ho un certificato']].forEach(function (p) {
                var o = document.createElement('option');
                o.value = p[0]; o.textContent = p[1];
                if ((d.cert || '') === p[0]) o.selected = true;
                certSel.appendChild(o);
            });
            row.appendChild(certSel);

            var cert = document.createElement('input');
            cert.type = 'text';
            cert.className = 'tse-input tse-ld-cert';
            cert.placeholder = STR.certPlaceholder || 'Quale certificato? (es. IELTS 7)';
            cert.style.cssText = 'flex:1;min-width:150px;';
            cert.value = d.certificazioni || '';
            cert.style.display = (certSel.value === 'si') ? '' : 'none';
            certSel.addEventListener('change', function () {
                cert.style.display = (certSel.value === 'si') ? '' : 'none';
                cert.classList.remove('tse-missing');
                if (certSel.value === 'si') cert.focus();
            });
            row.appendChild(cert);

            // 2026-08-08 TEMA — "Altro": serve sapere QUALE lingua è (può essere più di una, testo libero).
            // Appeso dentro la stessa riga (data-lang) cosi' il salvataggio a inizio funzione lo ritrova.
            if (code === 'altro') {
                var altroInput = document.createElement('input');
                altroInput.type = 'text';
                altroInput.className = 'tse-input tse-ld-altro';
                altroInput.placeholder = STR.altroLinguaPlaceholder || 'Quali lingue? (es: Rumeno B2, Polacco A2)';
                altroInput.style.cssText = 'flex:1 1 100%;margin-top:4px;';
                altroInput.value = d.altro_testo || '';
                row.appendChild(altroInput);
            }

            box.appendChild(row);
        });
    }

    // FIX 2026-07-16 marco — guida album consigliati per ruolo (talent.ruoli dal load)
    var ROLE_ALBUMS = { model:['portfolio','dettaglio'], actor:['portfolio'], hostess:['eventi'], creator:['dettaglio','casual'], ugc_creator:['dettaglio','casual'], influencer:['dettaglio','casual'] }; // 2026-09-25 aggiunti creator/ugc_creator/influencer (ticket #291); 27/09 riportato sulla versione 23/09 (ticket #295)
    if (ALBUM_DEFS) { // FIX 2026-09-22 marco — mappa ruolo->album presa dalla definizione condivisa
        ROLE_ALBUMS = {};
        ALBUM_DEFS.forEach(function (a) {
            if (!a.roles || a.roles === '*') return;
            a.roles.split(',').forEach(function (r) { r = r.trim(); (ROLE_ALBUMS[r] = ROLE_ALBUMS[r] || []).push(a.code); });
        });
    }
    // FIX 2026-09-22 marco — linguette: prima gli album utili al ruolo (pallino verde), poi gli altri
    function _tseOrderTabs(want) {
        var box = $('tse-album-tabs'); if (!box) return;
        var tabs = Array.prototype.slice.call(box.querySelectorAll('.tse-album-tab'));
        tabs.sort(function (a, b) {
            var ia = want.indexOf(a.getAttribute('data-album')), ib = want.indexOf(b.getAttribute('data-album'));
            return (ia < 0 ? 99 : ia) - (ib < 0 ? 99 : ib);
        });
        tabs.forEach(function (t) {
            if (want.indexOf(t.getAttribute('data-album')) > -1 && !t.querySelector('.tse-dot')) {
                var dot = document.createElement('span'); dot.className = 'tse-dot'; t.insertBefore(dot, t.firstChild);
            }
            box.appendChild(t);
        });
    }
    function renderRuoloGuida(ruoli) {
        var box = $('tse-ruolo-guida');
        if (!box) return;
        if (!ruoli || !ruoli.length) { box.style.display = 'none'; return; }
        var L = STR.albumLabels || {};
        var want = ['polaroid'];
        ruoli.forEach(function (r) {
            (ROLE_ALBUMS[r] || []).forEach(function (a) { if (want.indexOf(a) < 0) want.push(a); });
        });
        _tseOrderTabs(want); // FIX 2026-09-22 marco
        var labels = want.map(function (a) { return albumLabel(a); });
        box.textContent = (STR.guidaRuoloIntro || 'Album consigliati') + ': ' + labels.join(', ') + '. ' + (STR.guidaPolaroidObblig || '');
        box.style.display = 'block';
    }

    // FIX 2026-07-01 marco — comune self-edit: ricerca a suggerimenti da cerca-comune.php, SENZA testo libero.
    // Visibile = f-comune_search (ricerca); valore salvato = hidden f-comune_residenza (solo se scelto dalla lista).
    function initComuneTypeahead(saved, nation) {
        var search = $('f-comune_search');
        var hidden = $('f-comune_residenza');
        var dd     = $('f-comune_dropdown');
        if (!search || !hidden || !dd) return;
        var apiBase = (window.talentEditConfig || {}).comuneApiUrl;
        if (!apiBase) return;
        var nat = (nation || 'IT').toUpperCase();
        var lastValid = saved || '';        // il valore già salvato è considerato valido
        hidden.value = saved || '';
        search.value = saved || '';
        search.dataset.valid = saved ? '1' : '';
        var timer = null;

        function closeDD() { dd.style.display = 'none'; dd.innerHTML = ''; }

        function fetchSug(q) {
            fetch(apiBase + '?type=cities&nation=' + encodeURIComponent(nat) + '&q=' + encodeURIComponent(q))
                .then(function (r) { return r.json(); })
                .then(function (list) {
                    dd.innerHTML = '';
                    if (!list || !list.length) { closeDD(); return; }
                    list.slice(0, 20).forEach(function (item) {
                        var row = document.createElement('div');
                        row.textContent = item.display || item.name_local;
                        row.style.cssText = 'padding:10px 12px;cursor:pointer;border-bottom:1px solid #222;color:#e5e7eb;font-size:14px;';
                        row.addEventListener('mouseenter', function () { row.style.background = '#1f1f27'; });
                        row.addEventListener('mouseleave', function () { row.style.background = ''; });
                        row.addEventListener('mousedown', function (e) {
                            e.preventDefault();               // evita il blur prima del click
                            var val = item.name_local || item.display;
                            hidden.value = val;
                            search.value = val;
                            search.dataset.valid = '1';
                            lastValid = val;
                            closeDD();
                        });
                        dd.appendChild(row);
                    });
                    dd.style.display = 'block';
                })
                .catch(function () { closeDD(); });
        }

        search.addEventListener('input', function () {
            search.dataset.valid = '';     // finché non scegli dalla lista, non è valido
            hidden.value = '';
            var q = search.value.trim();
            clearTimeout(timer);
            if (q.length < 2) { closeDD(); return; }
            timer = setTimeout(function () { fetchSug(q); }, 250);
        });

        search.addEventListener('blur', function () {
            setTimeout(function () {        // lascia scattare prima l'eventuale scelta (mousedown)
                closeDD();
                if (search.dataset.valid !== '1') {   // niente scelta valida → ripristina l'ultimo valido (no testo libero)
                    search.value = lastValid;
                    hidden.value = lastValid;
                    if (lastValid) search.dataset.valid = '1';
                }
            }, 180);
        });
    }

    // FIX 2026-07-01 marco — popola tendina provincia da province-italia.json (valore = nome canonico)
    function populateProvince(selected) {
        var sel = $('f-provincia_domicilio');
        if (!sel || sel.tagName !== 'SELECT') return;
        var url = (window.talentEditConfig || {}).provinceJsonUrl;
        if (!url) return;
        fetch(url).then(function (r) { return r.json(); }).then(function (list) {
            (list || []).forEach(function (p) {
                var o = document.createElement('option');
                o.value = p.name;                       // canonico = nome pieno (es. "Torino")
                o.textContent = p.name + ' (' + p.code + ')';
                sel.appendChild(o);
            });
            if (selected) {
                sel.value = selected;
                if (sel.value !== selected) {           // valore vecchio non in lista: preservalo, niente svuotamenti
                    var o2 = document.createElement('option');
                    o2.value = selected;
                    o2.textContent = selected;
                    sel.appendChild(o2);
                    sel.value = selected;
                }
            }
        }).catch(function () {});
    }

    // 2026-08-08 TEMA — Paese di residenza, stessa fonte dati della registrazione (cerca-comune.php?type=nations)
    function populateNazioni(selected) {
        var sel = $('f-paese_residenza');
        if (!sel) return;
        var apiBase = (window.talentEditConfig || {}).comuneApiUrl;
        if (!apiBase) return;
        fetch(apiBase + '?type=nations').then(function (r) { return r.json(); }).then(function (list) {
            (list || []).forEach(function (item) {
                var o = document.createElement('option');
                o.value = item.code;
                o.textContent = item.display || item.name_local || item.code;
                sel.appendChild(o);
            });
            sel.value = selected || 'IT';
            if (!sel.value) sel.value = 'IT';           // codice salvato non in lista: default Italia, non blocca il resto
            syncPaeseUI();
        }).catch(function () {});
    }

    // 2026-08-08 TEMA — mostra comune+provincia (Italia) oppure città libera (resto del mondo) in base al Paese scelto
    function syncPaeseUI() {
        var sel = $('f-paese_residenza');
        var rowIt = $('tse-row-it');
        var rowEstero = $('tse-row-estero');
        var esteroInput = $('f-comune_estero_visible');
        var hidden = $('f-comune_residenza');
        if (!sel) return;
        var isIT = (sel.value || 'IT') === 'IT';
        if (rowIt) rowIt.style.display = isIT ? '' : 'none';
        if (rowEstero) rowEstero.style.display = isIT ? 'none' : '';
        if (!isIT && esteroInput && hidden && !esteroInput.dataset.userEdited) esteroInput.value = hidden.value || '';
    }

    // 2026-11-18 (TEMA SCHEDA LINK): dal menu «Modifica la tua scheda» si arriva senza codice personale.
    // Senza uuid/token non si mostra un errore: si porta la persona a recuperare il link via email.
    function recoverUrl() { return 'https://toagency.it/crm_toagency/recupera-link.php?lang=' + encodeURIComponent(cfg.lang || 'it'); }
    function showInvalidLink(msg) {
        if (!UUID || !TOKEN) { window.location.replace(recoverUrl()); return; }
        showError(msg);
        var st = $('tse-status');
        var lbl = { it: 'Recupera il link', en: 'Get your link back', fr: 'Récupérer ton lien', es: 'Recuperar tu enlace' }[cfg.lang || 'it'] || 'Recupera il link';
        var a = document.createElement('a');
        a.href = recoverUrl(); a.textContent = lbl;
        a.style.cssText = 'display:block;margin-top:14px;color:#c8ff00;font-weight:700;text-decoration:underline;';
        st.appendChild(a);
    }

    function showError(msg) {
        $('tse-status').textContent = msg;
        $('tse-status').classList.add('error');
        $('tse-form').classList.remove('visible');
        // FIX 2026-09-11 marco — con link non valido restava visibile solo la sezione video
        // (unica fuori da #tse-form, senza display:none di partenza): nasconderla col resto.
        var vs = $('tse-video-section'); if (vs) vs.style.display = 'none';
    }

    // FIX 2026-07-16 marco — barra % completezza profilo (talent-profilo-stato.php)
    function loadCompletezza() {
        if (!API_STATO) return;
        fetch(API_STATO + '?uuid=' + encodeURIComponent(UUID) + '&t=' + encodeURIComponent(TOKEN) + '&lang=' + encodeURIComponent(cfg.lang || 'it') + '&_=' + Date.now(), { credentials:'same-origin' })
            .then(function (r) { return r.json(); })
            .then(function (d) {
                if (!d || !d.success || !d.completezza) return;
                var p = Math.max(0, Math.min(100, parseInt(d.completezza.percent, 10) || 0));
                var box = $('tse-completezza'), fill = $('tse-compl-fill'), pct = $('tse-compl-pct');
                if (fill) fill.style.width = p + '%';
                if (pct)  pct.textContent = p + '%';
                if (box)  box.style.display = 'block';
                if (window.TOARuoliSE) { window.TOARuoliSE.pronto(d.presentabile); if (d.ruoli_stato) window.TOARuoliSE.setStato(d.ruoli_stato); } // FIX 2026-10-14 marco (#622)
                var pol = d.completezza.polaroid || {};
                var pscad = $('tse-polaroid-scadute');
                if (pscad) pscad.style.display = pol.scadute ? 'block' : 'none';
                var mancano = (d.completezza.mancano) || [];
                var mbox = $('tse-mancano');
                if (mbox) {
                    if (mancano.length) {
                        var ML = STR.mancanoLabels || {};
                        var chips = mancano.map(function (k) { return '<span class="tse-manca-chip">' + escapeHtml(ML[k] || k) + '</span>'; }).join('');
                        mbox.innerHTML = '<div class="tse-manca-title">' + escapeHtml(STR.mancanoTitolo || 'Da completare') + '</div><div class="tse-manca-chips">' + chips + '</div>';
                        mbox.style.display = 'block';
                    } else {
                        mbox.style.display = 'none';
                    }
                }
            })
            .catch(function () {});
    }

    // FIX 2026-09-15 marco — card di stato prima del form pesante (Step 2 pagina-stato, chat CRM-MINORI-EMAIL-BATTENTI)
    function renderStatusCard(d) {
        var rows = [];
        if (d.visibile_pubblico) {
            rows.push('<div class="tse-status-row tse-status-ok"><span class="tse-status-dot tse-status-dot-ok"></span>' + escapeHtml(STR.statusPublic || '') + '</div>');
        } else {
            rows.push('<div class="tse-status-row tse-status-review"><span class="tse-status-dot tse-status-dot-review"></span>' + escapeHtml(STR.statusReview || '') + '</div>');
        }
        var nFoto = parseInt(d.foto_in_attesa, 10) || 0;
        if (nFoto > 0) {
            var txt = (STR.statusPhotosPending || '').replace('{n}', nFoto);
            rows.push('<div class="tse-status-row tse-status-pending"><span class="tse-status-dot tse-status-dot-pending"></span>' + escapeHtml(txt) + '</div>');
        }
        var pct = (d.completezza && d.completezza.percent !== undefined) ? Math.max(0, Math.min(100, parseInt(d.completezza.percent, 10) || 0)) : 0;
        // FIX 2026-10-14 marco (ticket #622): profilo già proponibile (>= 3 foto + dati principali) = riga verde; mai «non possiamo presentarti»
        if (window.TOARuoliSE && d.presentabile && d.presentabile.ok) {
            rows.push('<div class="tse-status-row tse-status-ok"><span class="tse-status-dot tse-status-dot-ok"></span>' + escapeHtml(window.TOARuoliSE.rigaPronto()) + '</div>');
            rows.push('<div class="tse-status-row tse-status-info">' + escapeHtml(window.TOARuoliSE.rigaCompl(pct)) + '</div>');
        } else
        rows.push('<div class="tse-status-row tse-status-info">' + escapeHtml(STR.complLabel || 'Profilo completo') + ': ' + pct + '%</div>');
        var box = $('tse-statuscard-rows');
        if (box) box.innerHTML = rows.join('');
    }

    var _tseGoFoto = false; // FIX 2026-09-22 marco — bottone "Le mie foto" della card di stato
    function talentShowForm(target) {
        _tseGoFoto = (target === 'foto');
        var card = $('tse-statuscard');
        if (card) card.style.display = 'none';
        var st = $('tse-status');
        if (st) { st.style.display = 'block'; st.textContent = STR.loading || 'Caricamento…'; st.classList.remove('error'); }
        loadData();
    }
    window.talentShowForm = talentShowForm; // FIX 2026-09-18 marco (bug reale) - mancava export su window, onclick bottone morto

    // Prima cosa che si vede: card leggera (stato pubblico, foto in attesa, % completezza) invece del form pesante.
    // Se qualcosa va storto qui, si cade sempre sul comportamento di prima (form diretto) — mai un vicolo cieco.
    function loadStatusCard() {
        if (!UUID || !TOKEN) { showInvalidLink(STR.invalidLink || 'Link non valido'); return; }
        fetch(API_STATO + '?uuid=' + encodeURIComponent(UUID) + '&t=' + encodeURIComponent(TOKEN) + '&lang=' + encodeURIComponent(cfg.lang || 'it') + '&_=' + Date.now(), { credentials:'same-origin' })
            .then(function (r) { return r.json(); })
            .then(function (d) {
                if (!d || !d.success) { loadData(); return; }
                renderStatusCard(d);
                var st = $('tse-status'); if (st) st.style.display = 'none';
                var card = $('tse-statuscard'); if (card) card.style.display = 'block';
                reloadVideoElenco(); // ticket #836: i box video sono visibili già con la card, l'elenco va caricato subito (loadData lo fa solo ad aprire il modulo)
            })
            .catch(function () { loadData(); });
    }

    // FIX 2026-07-16 TEMA — chip multi-select (etnia/ruoli/lingue) + limite max
    function setChips(groupId, values) {
        var g = $(groupId); if (!g) return;
        var vals = Array.isArray(values) ? values.map(String) : [];
        g.querySelectorAll('input[type=checkbox]').forEach(function (cb) {
            cb.checked = vals.indexOf(String(cb.value)) >= 0;
        });
    }
    function getChips(groupId) {
        var g = $(groupId); if (!g) return [];
        var out = [];
        g.querySelectorAll('input[type=checkbox]:checked').forEach(function (cb) { out.push(cb.value); });
        return out;
    }
    function initChipMax(groupId) {
        var g = $(groupId); if (!g) return;
        var max = parseInt(g.getAttribute('data-max') || '0', 10);
        if (!max) return;
        g.addEventListener('change', function (e) {
            var checked = g.querySelectorAll('input[type=checkbox]:checked');
            if (checked.length > max && e.target && e.target.checked) { e.target.checked = false; }
        });
    }

    function loadData() {
        if (!UUID || !TOKEN) { showInvalidLink(STR.invalidLink || 'Link non valido'); return; }
        fetch(API_LOAD + '?uuid=' + encodeURIComponent(UUID) + '&t=' + encodeURIComponent(TOKEN) + '&lang=' + encodeURIComponent(cfg.lang || 'it'), { // FIX 2026-10-14 marco (#622): lingua per i ruoli
            method: 'GET',
            credentials: 'same-origin'
        })
        .then(function (r) { return r.json(); })
        .then(function (d) {
            if (!d.success) { showInvalidLink(STR.invalidLink || 'Link non valido'); return; }
            if (d.redirect_to) { var __rsep = d.redirect_to.indexOf('?') > -1 ? '&' : '?'; window.location.href = d.redirect_to + __rsep + 'lang=' + encodeURIComponent(cfg.lang || 'it'); return; } // FIX 2026-09-19 marco - redirect verso completa-scheda.php non portava lang, pagina tornava italiano
            mostraElimina(d);
            $('tse-uuid-display').textContent = '#' + (d.uuid_short || UUID.substring(0,8));
            $('tse-name-display').innerHTML = 'Stai modificando il profilo di <strong>' +
                escapeHtml(d.talent.nome || '—') + '</strong>';
            talentNome = (d.talent.nome || ''); talentCognome = (d.talent.cognome || '');

            // FIX 2026-06-27 marco — dati live subito: niente più avviso "in attesa di revisione"
            $('tse-pending').style.display = 'none';

            FIELDS.forEach(function (f) {
                var el = $('f-' + f);
                if (el) el.value = (d.talent[f] !== null && d.talent[f] !== undefined) ? d.talent[f] : '';
            });

            // 2026-08-08 TEMA — telefono: separa prefisso internazionale dal numero salvato
            (function () {
                var raw = (d.talent.telefono || '').trim();
                var pfxEl = $('f-telefono-prefix'), numEl = $('f-telefono');
                if (!numEl) return;
                var m = raw.match(/^(\+\d{1,3})[\s.-]*(.*)$/);
                if (m) {
                    if (pfxEl) pfxEl.value = m[1];
                    numEl.value = m[2];
                } else {
                    if (pfxEl) pfxEl.value = '+39';
                    numEl.value = raw;
                }
                _tseTel.pfx = m ? m[1] : '+39'; // #665: prefisso salvato, da riapplicare se la tendina viene riempita dopo
                tseTelRiparti(); // #665: il numero appena caricato è quello "originale"
            })();

            // Misure (sotto-step 2, 15/07) — popola da talent.misure + misure_prese_il
            var _M = d.talent.misure || {};
            var _anyExtra = false;
            var _EXTRA = ['spalle','collo','cavallo_interno','cavallo_esterno','coscia','polpaccio','manica','bicipite','avambraccio','polso'];
            document.querySelectorAll('.tse-mis').forEach(function (el) {
                var k = el.getAttribute('data-mis');
                if (k && _M[k] !== undefined && _M[k] !== null && _M[k] !== '') {
                    el.value = _M[k];
                    if (_EXTRA.indexOf(k) > -1) _anyExtra = true;
                }
            });
            var _pr = $('f-misure-prese'); if (_pr) _pr.value = d.talent.misure_prese_il || '';
            window.__tseOrigPVF = { petto: String(_M.petto || ''), vita: String(_M.vita || ''), fianchi: String(_M.fianchi || '') }; // 2026-10-14 marco (#628)
            var _tg = $('f-mis-toggle');
            if (_anyExtra && _tg && !_tg.checked) { _tg.checked = true; _tg.dispatchEvent(new Event('change')); }
            document.querySelectorAll('.tse-mis, #f-altezza, #f-scarpe').forEach(function (el) { el.dispatchEvent(new Event('input')); });

            // FIX 2026-07-01 marco — tendina provincia self-edit
            populateProvince(d.talent.provincia_domicilio || '');

            // FIX 2026-07-01 marco — ricerca comune self-edit (no testo libero). Solo Italia: la riga è visibile
            // solo quando il Paese scelto è IT (vedi syncPaeseUI), quindi qui la nazione è sempre 'IT'.
            initComuneTypeahead(d.talent.comune_residenza || '', 'IT');

            // 2026-08-08 TEMA — Paese di residenza (prima il paese, poi comune/città — come in registrazione)
            populateNazioni(d.talent.paese_residenza || 'IT');

            // FIX 2026-05-26 marco — community + highlight campi mancanti
            // 2026-08-08 TEMA — non più solo Italia: link dinamico per paese/lingua (stesso pattern di page-registrati-talent.php)
            paeseResidenza = d.talent.paese_residenza || '';
            (function () {
                var cb = $('tse-community-block');
                if (!cb) return;
                cb.style.display = 'block';
                var btn = $('tse-community-wa-btn');
                if (!btn) return;
                var iso = (paeseResidenza || '').toUpperCase();
                if (['IT', 'ES', 'FR'].indexOf(iso) === -1) iso = 'INT';
                var lg = (cfg.lang || 'it');
                if (['it', 'en', 'fr', 'es'].indexOf(lg) === -1) lg = 'it';
                var href = 'https://toagency.it/crm_toagency/onboarding-community.php?paese=' + iso + '&lang=' + lg;
                if (talentNome) href += '&nome=' + encodeURIComponent(talentNome.trim().substring(0, 40));
                btn.href = href;
            })();
            highlightMissingFields(d.talent);
            // FIX 2026-07-16 marco — guida album per ruolo
            renderRuoloGuida(d.talent.ruoli);
            // FIX 2026-07-16 TEMA — precompila profilo professionale
            setChips('f-etnia',  d.talent.etnia);
            setChips('f-ruoli',  d.talent.ruoli);
            _tseVideoDetRefresh(); // FIX 2026-10-02 marco #451: box Video dettagli solo per model
            // TEMA 26/08 — "Bambino/a" non si sceglie a mano: si calcola da data_nascita (<18 anni).
            // Se data_nascita non arriva dal CRM non tocchiamo lo stato (niente da calcolare).
            (function () {
                var dn = d.talent.data_nascita;
                if (!dn) return;
                var bd = new Date(dn);
                if (isNaN(bd.getTime())) return;
                var oggi = new Date();
                var eta = oggi.getFullYear() - bd.getFullYear();
                var m = oggi.getMonth() - bd.getMonth();
                if (m < 0 || (m === 0 && oggi.getDate() < bd.getDate())) eta--;
                var cbBambino = document.querySelector('#f-ruoli input[value="bambino"]');
                if (cbBambino) cbBambino.checked = (eta < 18);
            })();
            if (window.TOARuoliSE) window.TOARuoliSE.init(d); // FIX 2026-10-14 marco (ticket #622): «I tuoi lavori» + scelta ruoli a icone
            setChips('f-lingue', d.talent.lingue);
            // FIX 2026-09-22 marco (Fase 2) — profilo eventi
            (function () {
                var ep = d.talent.eventi_profilo || {};
                setChips('f-ev-tipi', ep.tipi || []);
                setChips('f-ev-cert', ep.certificati || []);
                if ($('f-ev-anni')) $('f-ev-anni').value = ep.anni || '';
                if ($('f-ev-certaltro')) $('f-ev-certaltro').value = ep.cert_altro || '';
                _tseEvMinore = (function () { var dn = d.talent.data_nascita; if (!dn) return false; var b = new Date(dn); if (isNaN(b)) return false; var o = new Date(); var e = o.getFullYear() - b.getFullYear(); var m = o.getMonth() - b.getMonth(); if (m < 0 || (m === 0 && o.getDate() < b.getDate())) e--; return e < 18; })();
                _tseEvRefresh();
                var fr = $('f-ruoli'); if (fr) fr.addEventListener('change', _tseEvRefresh);
                if (fr) fr.addEventListener('change', _tseVideoDetRefresh); // FIX 2026-10-02 marco #451
            })();
            // 2026-08-08 TEMA — livello+certificazioni per lingua (sostituisce lingue_pubbliche, tolta dal form talent)
            lingueDettaglioData = normalizzaLingueDettaglio(d.talent.lingue_dettaglio);
            renderLingueDettaglio();
            var _pat = $('f-patente'); if (_pat) _pat.checked = (d.talent.patente == 1 || d.talent.patente === true);
            // 2026-08-04 TEMA — automunito
            var _auto = $('f-automunito'); if (_auto) _auto.checked = (d.talent.automunito == 1 || d.talent.automunito === true);
            // 2026-08-08 TEMA — riallinea visibilità automunito (dipende da patente) dopo il load
            if (_pat) _pat.dispatchEvent(new Event('change'));
            loadCompletezza();

            $('tse-status').style.display = 'none';
            $('tse-form').classList.add('visible');

            // S8.A: carica anche i media e mostra la sezione foto
            loadMedia();
            renderVideoElenco(d.video_elenco); // ticket #836: elenco dei video già caricati
            renderVideoLimiti(d.video_sezioni); // ticket #864: contatori «X su Y» (limiti dal CRM)
            renderPaginaPubblica(d.pagina_pubblica); // 2026-11-17: link fisso pagina pubblica
            renderSelftape(d.selftape_attori); // ticket #1237: guida self-tape attori (null = non si mostra)
        })
        .catch(function (err) {
            console.error('[tse] load:', err);
            showError(STR.invalidLink || 'Errore caricamento');
        });
    }

    // ─── 2026-10-17 (ticket #665) — "Ripeti il numero" SOLO quando il talent cambia il telefono ───
    // Regole e testi dal CRM (TOA_CC, contatti-check-js.php). Se lo script non si carica, il campo non compare e si salva come prima.
    var _tseTel = { orig: null, wrap: null, input: null, ok: false, started: false, pfx: '' };
    function tseTelComposto() {
        var p = $('f-telefono-prefix'), n = $('f-telefono');
        var num = (n && n.value.trim()) || '';
        return num ? (((p && p.value.trim()) || '+39') + ' ' + num) : '';
    }
    function tseTelNorm(s) { return String(s || '').replace(/[^\d+]/g, ''); }
    function tseTelCambiato() { return _tseTel.orig !== null && tseTelNorm(tseTelComposto()) !== tseTelNorm(_tseTel.orig); }
    function tseTelAggiorna() {
        if (!_tseTel.wrap) return;
        var c = tseTelCambiato();
        _tseTel.wrap.style.display = c ? '' : 'none';
        if (!c) _tseTel.input.value = '';
    }
    function tseTelRiparti() {
        _tseTel.orig = tseTelComposto();
        tseTelAggiorna();
        if (_tseTel.started || !window.ToaContatti) return;
        _tseTel.started = true;
        var tel = $('f-telefono'), pfx = $('f-telefono-prefix');
        if (!tel) return;
        ToaContatti.loadCC(function (ok) {
            if (!ok || !window.TOA_CC) { console.warn('[contatti] script CRM non caricato: modifica profilo senza doppia digitazione'); return; }
            var T = window.TOA_CC.T || {};
            // #665: tendina con tutti i Paesi nella lingua della pagina (elenco del CRM); value '+39', data-iso 'IT'
            if (pfx && typeof window.TOA_CC.riempiPrefissi === 'function') {
                window.TOA_CC.riempiPrefissi(pfx, '', null);
                if (_tseTel.pfx) pfx.value = _tseTel.pfx;
            }
            var f = ToaContatti.creaCampo('tse', tel, 'f-telefono2', 'telefono_conferma', T.lbl_tel2 || 'Tel', 'tel', T.ph_tel2 || '', 'off');
            if (!f) return;
            _tseTel.wrap = f.wrap; _tseTel.input = f.input; _tseTel.ok = true;
            window.TOA_CC.aggancia({ tel: '#f-telefono', tel2: '#f-telefono2', prefisso: function () { return pfx ? pfx.value : ''; } });
            tel.addEventListener('input', tseTelAggiorna);
            if (pfx) pfx.addEventListener('change', tseTelAggiorna);
            tseTelAggiorna();
        });
    }

    window.talentEditSubmit = function () {
        var btn = $('tse-btn-save');
        // #665: numero cambiato → i due numeri devono coincidere (e il numero deve tornare) prima di inviare
        if (_tseTel.ok && tseTelCambiato() && window.TOA_CC) {
            var _pf = $('f-telefono-prefix');
            var _er = window.TOA_CC.verifica({ tel: '#f-telefono', tel2: '#f-telefono2', prefisso: function () { return _pf ? _pf.value : ''; } }) || [];
            if (_er.length) {
                showResult('err', _er[0].msg);
                var _fe = _er[0].el || $('f-telefono'); if (_fe && _fe.scrollIntoView) _fe.scrollIntoView({ block: 'center' });
                return;
            }
        }
        $('tse-result').innerHTML = '';
        btn.disabled = true;
        btn.textContent = STR.saving || 'Invio…';

        var payload = { uuid: UUID, t: TOKEN, honeypot_url: $('f-honeypot').value };
        FIELDS.forEach(function (f) {
            var el = $('f-' + f);
            payload[f] = el ? el.value.trim() : '';
        });

        // 2026-08-08 TEMA — telefono: ricompone prefisso + numero in un'unica stringa (stesso campo DB di prima)
        (function () {
            var pfx = ($('f-telefono-prefix') && $('f-telefono-prefix').value.trim()) || '+39';
            var num = ($('f-telefono') && $('f-telefono').value.trim()) || '';
            payload.telefono = num ? (pfx + ' ' + num) : '';
            // #665: conferma solo se il numero è cambiato (il server la controlla solo allora)
            if (_tseTel.ok && tseTelCambiato() && _tseTel.input) {
                payload.telefono_conferma = _tseTel.input.value.trim() ? (pfx + ' ' + _tseTel.input.value.trim()) : '';
                var _po = $('f-telefono-prefix'), _opt = _po && _po.options[_po.selectedIndex];
                if (_opt && _opt.getAttribute('data-iso')) payload.tel_paese_code = _opt.getAttribute('data-iso'); // distingue +1 USA/Canada
            }
        })();

        // Misure (sotto-step 2, 15/07) — oggetto misure + data
        var _mis = {};
        document.querySelectorAll('.tse-mis').forEach(function (el) {
            var k = el.getAttribute('data-mis'); var v = (el.value || '').trim();
            if (k && v !== '') _mis[k] = v;
        });
        payload.misure = _mis;
        var _preseEl = $('f-misure-prese');
        if (_preseEl && _preseEl.value) payload.misure_prese_il = _preseEl.value;
        // 2026-10-14 marco (#628) — se cambiano seno/vita/fianchi la data è obbligatoria, non futura, max 12 mesi
        var _misErr = null;
        (function () {
            var o = window.__tseOrigPVF || {}, changed = false;
            ['petto', 'vita', 'fianchi'].forEach(function (k) { if (String(_mis[k] || '') !== String(o[k] || '')) changed = true; });
            if (!changed) return;
            var v = _preseEl ? _preseEl.value : '';
            var n = new Date(), cur = n.getFullYear() * 12 + n.getMonth();
            var m = /^(\d{4})-(\d{2})$/.exec(v || '');
            if (!m) { _misErr = STR.errMisManca; return; }
            var val = (+m[1]) * 12 + (+m[2]) - 1;
            if (val > cur) _misErr = STR.errMisFutura; else if (cur - val > 12) _misErr = STR.errMisVecchia;
        })();
        if (_misErr) { showResult('err', _misErr); if (_preseEl) _preseEl.focus(); btn.disabled = false; btn.textContent = STR.save || 'Invia'; return; }
        payload.etnia   = getChips('f-etnia');
        payload.ruoli   = getChips('f-ruoli');
        if (window.TOARuoliSE) { var _rs = window.TOARuoliSE.staffPayload(); if (_rs) payload.ruoli_staff = _rs; } // FIX 2026-10-14 marco (#622)
        payload.lingue  = getChips('f-lingue');
        // 2026-08-08 TEMA — livello+certificazioni solo per le lingue attualmente selezionate
        var _certErr = null;
        (function () {
            var det = {};
            var _lbl = STR.lingueLabels || {};
            document.querySelectorAll('#tse-lingue-dettaglio [data-lang]').forEach(function (row) {
                var code = row.getAttribute('data-lang');
                var liv = row.querySelector('.tse-ld-livello');
                var cert = row.querySelector('.tse-ld-cert');
                var certSel = row.querySelector('.tse-ld-certsel');
                var altroTxt = row.querySelector('.tse-ld-altro');
                // 2026-09-29 ticket #369 — manda {livello, cert, certificazioni}; il testo parte solo con cert='si'
                var c = certSel ? certSel.value : '';
                var txt = (c === 'si' && cert) ? cert.value.trim() : '';
                if (c === 'si' && !txt && !_certErr) { _certErr = (_lbl[code] || code) + ': ' + (STR.errCert || 'Indica quale certificato hai, oppure scegli "Nessun certificato".'); if (cert) cert.classList.add('tse-missing'); if (cert) cert.scrollIntoView({ block: 'center' }); }
                det[code] = {
                    livello: liv ? liv.value : '',
                    cert: c,
                    certificazioni: txt,
                    altro_testo: altroTxt ? altroTxt.value.trim() : ''
                };
            });
            payload.lingue_dettaglio = det;
        })();
        if (_certErr) { // 2026-09-29 ticket #369 — cert=si senza testo: niente invio
            showResult('err', _certErr);
            btn.disabled = false;
            btn.textContent = STR.save || 'Invia';
            return;
        }
        payload.patente = ($('f-patente') && $('f-patente').checked) ? 1 : 0;
        payload.automunito = ($('f-automunito') && $('f-automunito').checked) ? 1 : 0;
        // FIX 2026-09-22 marco (Fase 2) — profilo eventi: si manda solo per hostess/steward o se compilato
        (function () {
            var ep = { tipi: getChips('f-ev-tipi'), anni: ($('f-ev-anni') ? $('f-ev-anni').value : ''), certificati: getChips('f-ev-cert'), cert_altro: ($('f-ev-certaltro') ? $('f-ev-certaltro').value.trim() : '') };
            var pieno = ep.tipi.length || ep.anni || ep.certificati.length || ep.cert_altro;
            if (_tseIsHostess() || pieno) payload.eventi_profilo = ep;
        })();

        fetch(API_SAVE, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(payload),
            credentials: 'same-origin'
        })
        .then(function (r) { return r.json(); })
        .then(function (d) {
            if (d.success) {
                if (d.changes_count === 0) {
                    showResult('err', STR.noChanges || 'Nessuna modifica');
                } else {
                    // FIX 2026-06-27 marco — dati live subito: popup con elenco modifiche
                    showLivePopup(d.changes || []);
                    setTimeout(loadData, 600);
                    setTimeout(loadCompletezza, 900);
                }
            } else {
                showResult('err', (STR.errorPrefix || 'Errore: ') + (d.message || d.error || 'unknown'));
            }
        })
        .catch(function () {
            showResult('err', (STR.errorPrefix || 'Errore: ') + 'rete');
        })
        .finally(function () {
            btn.disabled = false;
            btn.textContent = STR.save || 'Invia';
        });
    };

    // ─── S8.A — media album ───
    function loadMedia() {
        fetch(API_MEDIA_LS + '?uuid=' + encodeURIComponent(UUID) + '&t=' + encodeURIComponent(TOKEN) + '&scope=self&_=' + Date.now(), {
            method: 'GET',
            credentials: 'same-origin'
        })
        .then(function (r) { return r.json(); })
        .then(function (d) {
            if (!d.ok) return;
            ALBUMS.forEach(function (a) { albumsData[a] = d.albums[a] || []; });
            mediaInfo.ha_principale = !!d.ha_principale; mediaInfo.principale_in_album = !!d.principale_in_album; // FIX 2026-09-22 marco
            // FIX 2026-09-22 marco — minorenni: niente album Fiere e eventi (hostess/steward vietati ai minori), come in registrazione
            if (d.minore) {
                var _te = document.querySelector('.tse-album-tab[data-album="eventi"]');
                if (_te) _te.style.display = 'none';
                if (currentAlbum === 'eventi') currentAlbum = 'polaroid';
            }
            // FIX 2026-05-26 marco — photo alert se nessuna polaroid
            var pa = $('tse-photo-alert');
            if (pa) pa.style.display = albumsData['polaroid'].length === 0 ? 'block' : 'none';
            $('tse-foto-section').style.display = 'block';
            renderAlbum(currentAlbum);
            if (window.TOARuoliSE) window.TOARuoliSE.onMedia(albumsData); // FIX 2026-10-14 marco (#622): solo gli album che servono
            _tseEvRefresh(); // FIX 2026-09-22 marco (Fase 2)
            if (_tseGoFoto) { _tseGoFoto = false; $('tse-foto-section').scrollIntoView({ behavior: 'smooth', block: 'start' }); }
        })
        .catch(function (err) { console.error('[tse] media load:', err); });
    }

    function renderAlbum(album) {
        currentAlbum = album;
        // Tab attivo
        var tabs = document.querySelectorAll('.tse-album-tab');
        for (var i=0; i<tabs.length; i++) {
            tabs[i].classList.toggle('active', tabs[i].getAttribute('data-album') === album);
        }
        if (window.TOARuoliSE) window.TOARuoliSE.onAlbum(album); // FIX 2026-10-14 marco (#622): guida Pola + album visibili
        // Descrizione album
        // FIX 2026-09-22 marco — spiegazione dall'album condiviso (a cosa serve + quante foto)
        var _ad = albumDef(album);
        var desc = _ad ? ((_ad.hint || '') + (_ad.quante ? ' ' + _ad.quante : '')) : ((STR.albumDesc && STR.albumDesc[album]) || '');
        $('tse-album-desc').textContent = desc;

        // Veridicità testo per album
        var v = (STR.verita && (STR.verita[album] || (album === 'portfolio_cinema' ? STR.verita.portfolio : ''))) || ''; // FIX 2026-09-22 marco
        $('tse-verita-text').textContent = v;

        // FIX 2026-06-27 marco — data scatto su TUTTI gli album (obbligatoria polaroid, facoltativa le altre)
        $('tse-data-scatto-wrap').style.display = 'block';
        var _lbl = $('tse-data-scatto-label');
        var _hint = $('tse-data-scatto-hint');
        if (album === 'polaroid') {
            if (_lbl)  _lbl.textContent  = (STR.dataScattoLabelReq  || 'Data scatto (obbligatoria)');
            if (_hint) _hint.textContent = (STR.dataScattoHintPolaroid || 'Quando è stata SCATTATA la foto (non quando la carichi). Max 5 anni fa, verrà stampata sulla foto.');
        } else {
            if (_lbl)  _lbl.textContent  = (STR.dataScattoLabelOpt  || 'Data scatto (facoltativa)');
            if (_hint) _hint.textContent = (STR.dataScattoHintAltri || 'Quando è stata SCATTATA la foto (non quando la carichi). Facoltativa ma utile.');
        }

        // Grid
        var grid = $('tse-album-grid');
        var items = albumsData[album] || [];

        // Rimuovi vecchio counter (se presente)
        var oldCount = grid.parentElement.querySelector('.tse-album-count-wrap');
        if (oldCount) oldCount.remove();

        if (!items.length) {
            grid.innerHTML = '<div class="tse-album-empty">' + escapeHtml(STR.noPhotos || 'Nessuna foto') + '</div>';
            return; // FIX 2026-10-09 marco (#466): cambiare album NON azzera piu' file/spunte/data gia' scelti
        }
        // FIX 2026-09-22 marco (CRM - EVENTS DATABASE) — foto semplici:
        //  - "Elimina" e "Sposta" SCRITTI sotto ogni foto, sempre visibili (prima: iconcine sopra la foto)
        //  - doppioni (stessa foto su 2 righe, tipico da candidatura) mostrati UNA volta; Elimina/Sposta agiscono su tutte le copie
        grid.innerHTML = '';
        var _seen = {}, _shown = [];
        items.forEach(function (it) {
            if (_seen[it.url]) { _seen[it.url].dupIds.push(it.id); return; }
            it.dupIds = [it.id]; _seen[it.url] = it; _shown.push(it);
        });
        _shown.forEach(function (it) {
            var stateClass = '', stateTxt = '';
            if (it.motivo_rifiuto) { stateClass = 'rejected'; stateTxt = STR.stateRejected || 'Rifiutata'; }
            else if (!it.approvato_staff) { stateClass = 'pending'; stateTxt = STR.statePending || 'In verifica'; }
            var thumb = document.createElement('div');
            thumb.className = 'tse-album-thumb' + (stateClass ? ' ' + stateClass : '');
            thumb.setAttribute('data-id', it.id); // FIX 2026-07-10 marco — drag&drop riordino
            var box = document.createElement('div');
            box.className = 'tse-thumb-img';
            var img = document.createElement('img');
            img.src = it.url; img.alt = ''; img.loading = 'lazy';
            box.appendChild(img);
            if (it.principale || (currentAlbum === 'eventi' && it.is_cover)) { // FIX 2026-09-22 marco
                var bdg = document.createElement('span');
                bdg.className = 'tse-thumb-princ';
                bdg.textContent = it.principale ? (STR.princBadge || '⭐ Foto principale') : (STR.coverEvBadge || '⭐ Copertina');
                box.appendChild(bdg);
            }
            if (stateTxt) {
                var st = document.createElement('span');
                st.className = 'tse-thumb-state' + (stateClass === 'rejected' ? ' rej' : '');
                st.textContent = stateTxt;
                box.appendChild(st);
            }
            (function (url) { box.addEventListener('click', function () { talentShowLightbox(url); }); })(it.url);
            thumb.appendChild(box);

            (function (ids, isPrinc, item) {
                var acts = document.createElement('div');
                acts.className = 'tse-thumb-actions';
                var delBtn = document.createElement('button');
                delBtn.type = 'button';
                delBtn.className = 'tse-thumb-btn tse-thumb-del';
                delBtn.textContent = STR.delLabel || 'Elimina';
                delBtn.addEventListener('click', function (e) {
                    e.stopPropagation();
                    if (isPrinc) { tseNotice(STR.noDelPrinc || 'Questa è la foto che vedono i clienti: prima scegline un\'altra come principale.'); return; } // FIX 2026-09-22 marco
                    tseDialog(STR.confirmDel || 'Eliminare questa foto?', STR.delYes || 'Sì, elimina', function () { talentMediaDelete(ids); });
                });
                acts.appendChild(delBtn);

                var moveBtn = document.createElement('button');
                moveBtn.type = 'button';
                moveBtn.className = 'tse-thumb-btn tse-thumb-move';
                moveBtn.textContent = STR.moveLabel || 'Sposta';
                var moveMenu = document.createElement('div');
                moveMenu.className = 'tse-move-menu';
                ALBUMS.forEach(function (alb) {
                    if (alb === currentAlbum) return;
                    var opt = document.createElement('button');
                    opt.type = 'button';
                    opt.textContent = albumLabel(alb);
                    opt.addEventListener('click', function (e) {
                        e.stopPropagation();
                        moveMenu.style.display = 'none';
                        ids.forEach(function (id) { talentMediaMove(id, alb); });
                    });
                    moveMenu.appendChild(opt);
                });
                moveBtn.addEventListener('click', function (e) {
                    e.stopPropagation();
                    var open = moveMenu.style.display === 'block';
                    document.querySelectorAll('.tse-move-menu').forEach(function (m) { m.style.display = 'none'; });
                    moveMenu.style.display = open ? 'none' : 'block';
                });
                acts.appendChild(moveBtn);
                acts.appendChild(moveMenu);
                // FIX 2026-09-22 marco — il talent sceglie la foto che vedono i clienti e il primo piano eventi
                if (currentAlbum === 'eventi') { // FIX 2026-09-22 marco (Fase 2) — etichetta Elegante/Sportivo
                    var stBtn = document.createElement('button');
                    stBtn.type = 'button'; stBtn.className = 'tse-thumb-btn tse-thumb-stile';
                    var sp = (item.stile === 'sportivo');
                    stBtn.textContent = sp ? (STR.stileSp || 'Sportivo') : (STR.stileEl || 'Elegante');
                    stBtn.addEventListener('click', function (e) { e.stopPropagation(); talentSetStile(ids[0], sp ? 'elegante' : 'sportivo'); });
                    acts.appendChild(stBtn);
                }
                if (currentAlbum === 'eventi' && !item.is_cover) {
                    var cvBtn = document.createElement('button');
                    cvBtn.type = 'button'; cvBtn.className = 'tse-thumb-btn tse-thumb-star';
                    cvBtn.textContent = STR.setCoverEv || '⭐ Copertina';
                    cvBtn.addEventListener('click', function (e) { e.stopPropagation(); talentSetCover(ids[0], 'eventi'); });
                    acts.appendChild(cvBtn);
                } else if (currentAlbum !== 'eventi' && !isPrinc && ALBUM_PRINCIPALE_OK.indexOf(currentAlbum) > -1 && item.approvato_staff && !item.motivo_rifiuto) {
                    var prBtn = document.createElement('button');
                    prBtn.type = 'button'; prBtn.className = 'tse-thumb-btn tse-thumb-star';
                    prBtn.textContent = STR.setPrinc || '⭐ Principale';
                    prBtn.addEventListener('click', function (e) { e.stopPropagation(); talentSetCover(ids[0], 'principale'); });
                    acts.appendChild(prBtn);
                }
                thumb.appendChild(acts);
            })(it.dupIds.slice(), !!it.principale, it);

            grid.appendChild(thumb);
        });

        _tseInitSort(grid, album); // FIX 2026-07-10 marco — drag&drop riordino foto
        var _pn = $('tse-princ-note'); // FIX 2026-09-22 marco
        if (_pn) { _pn.hidden = !(mediaInfo.ha_principale && !mediaInfo.principale_in_album); }

        // Contatore pending/rejected sotto la griglia
        var pendingCount = items.filter(function (i) { return !i.motivo_rifiuto && !i.approvato_staff; }).length;
        var rejectedCount = items.filter(function (i) { return !!i.motivo_rifiuto; }).length;
        if (pendingCount || rejectedCount) {
            var wrap = document.createElement('div');
            wrap.className = 'tse-album-count-wrap';
            var info = document.createElement('div');
            info.className = 'tse-album-count';
            var parts = [];
            if (pendingCount)  parts.push('🟡 ' + pendingCount + ' in attesa di approvazione');
            if (rejectedCount) parts.push('❌ ' + rejectedCount + ' rifiutate');
            info.textContent = parts.join(' · ');
            wrap.appendChild(info);
            grid.parentElement.insertBefore(wrap, grid.nextSibling);
        }

    }

    function resetUploadForm() {
        $('tse-file-input').value = '';
        $('tse-upload-fname').textContent = '—';
        $('tse-legal-ok').checked = false;
        $('tse-verita-ok').checked = false;
        $('tse-data-scatto').value = '';
        $('tse-upload-status').textContent = '';
        $('tse-upload-status').className = 'tse-upload-status';
    }

    // FIX 2026-09-22 marco — il pannello di caricamento si apre solo quando serve
    window.talentToggleUpload = function (open) {
        var box = $('tse-upload-box'), btn = $('tse-add-photo');
        if (box) box.hidden = !open;
        if (btn) btn.hidden = !!open;
        if (open && box) box.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
    };

    window.talentAlbumSwitch = function (album) {
        if (ALBUMS.indexOf(album) < 0) return;
        renderAlbum(album);
    };

    window.talentFileChosen = function (input) {
        var f = input.files && input.files[0];
        $('tse-upload-fname').textContent = f ? f.name : '—';
        $('tse-upload-status').textContent = '';
        $('tse-upload-status').className = 'tse-upload-status';
    };

    // #466: su telefono il messaggio d'errore stava fuori schermo -> sembrava che il pulsante non facesse nulla
    function upShow(el) { try { el.scrollIntoView({ block: 'center', behavior: 'smooth' }); } catch (e) {} }

    window.talentUploadGo = function () {
        var btn = $('tse-upload-go');
        var status = $('tse-upload-status');
        var file = $('tse-file-input').files[0];
        if (!file) { status.textContent = STR.upNeedFile || 'Seleziona un file'; status.className = 'tse-upload-status err'; upShow(status); return; }
        if (!$('tse-legal-ok').checked || !$('tse-verita-ok').checked) {
            status.textContent = (!$('tse-legal-ok').checked && window.toaDich && window.toaDich.errore) || STR.upNeedAccept || 'Devi accettare disclaimer + veridicità';
            status.className = 'tse-upload-status err';
            upShow(status);
            return;
        }
        // FIX 2026-06-27 marco — data scatto letta per tutti gli album; obbligatoria solo polaroid
        var dataScatto = $('tse-data-scatto').value;
        if (currentAlbum === 'polaroid' && !dataScatto) {
            status.textContent = STR.upNeedDate || 'Data scatto obbligatoria per polaroid'; status.className = 'tse-upload-status err'; upShow(status); return;
        }
        // FIX 2026-10-14 marco (ticket #622): album di un lavoro non scelto → aggiungi il lavoro / metti in Altre foto / annulla
        if (window.TOARuoliSE && window.TOARuoliSE.fermaUpload(currentAlbum)) return;

        var fd = new FormData();
        fd.append('uuid', UUID);
        fd.append('t', TOKEN);
        fd.append('album_tipo', currentAlbum);
        fd.append('dichiarazione_legale', '1'); if (window.toaDich) window.toaDich.aggiungi(fd);
        fd.append('veridicita', '1');
        if (dataScatto) fd.append('data_scatto', /^[0-9]{4}-[0-9]{2}$/.test(dataScatto) ? dataScatto + '-01' : dataScatto);
        fd.append('foto', file);

        btn.disabled = true;
        btn.textContent = STR.uploading || 'Caricamento…';
        status.textContent = STR.uploading || 'Caricamento…';
        status.className = 'tse-upload-status loading';

        fetch(API_MEDIA_UP, { method:'POST', body:fd, credentials:'same-origin' })
        .then(function (r) { return r.json(); })
        .then(function (d) {
            if (d.ok) {
                status.textContent = '✓ ' + (d.message || 'Foto caricata');
                status.className = 'tse-upload-status ok';
                setTimeout(function () { loadMedia(); resetUploadForm(); }, 600); // #466: il form si svuota solo dopo un caricamento riuscito
                setTimeout(loadCompletezza, 900);
            } else {
                status.textContent = (STR.errorPrefix || 'Errore: ') + (d.message || d.error || 'upload');
                status.className = 'tse-upload-status err';
            }
        })
        .catch(function () {
            status.textContent = (STR.errorPrefix || 'Errore: ') + 'rete';
            status.className = 'tse-upload-status err';
        })
        .finally(function () {
            btn.disabled = false;
            btn.textContent = STR.upload || 'Carica foto';
        });
    };

    function showResult(type, text) {
        $('tse-result').innerHTML = '<div class="tse-result ' + type + '">' + escapeHtml(text) + '</div>';
    }

    // FIX 2026-06-27 marco — popup "modifiche ora online" con elenco vecchio → nuovo
    function showLivePopup(changes) {
        var emptyTxt = STR.liveEmpty || '(vuoto)';
        var rows = (changes || []).map(function (c) {
            var ov = (c.old === null || c.old === '') ? emptyTxt : c.old;
            var nv = (c.new === null || c.new === '') ? emptyTxt : c.new;
            return '<div class="tse-live-row">' +
                       '<span class="tse-live-lbl">' + escapeHtml(c.label) + '</span>' +
                       '<span class="tse-live-vals"><span class="tse-live-old">' + escapeHtml(ov) + '</span>' +
                       ' <span class="tse-live-arrow">→</span> ' +
                       '<span class="tse-live-new">' + escapeHtml(nv) + '</span></span>' +
                   '</div>';
        }).join('');
        var ov = document.createElement('div');
        ov.className = 'tse-live-overlay';
        ov.innerHTML =
            '<div class="tse-live-modal" role="dialog" aria-modal="true">' +
                '<div class="tse-live-title">' + escapeHtml(STR.liveTitle || '✅ Le tue modifiche sono ora online!') + '</div>' +
                '<div class="tse-live-list">' + rows + '</div>' +
                '<button type="button" class="tse-live-btn">' + escapeHtml(STR.liveClose || 'Chiudi') + '</button>' +
            '</div>';
        document.body.appendChild(ov);
        function close() { if (ov.parentNode) ov.parentNode.removeChild(ov); }
        ov.addEventListener('click', function (e) { if (e.target === ov) close(); });
        ov.querySelector('.tse-live-btn').addEventListener('click', close);
    }

    // FIX 2026-05-26 marco — evidenzia campi obbligatori mancanti
    function highlightMissingFields(talent) {
        var checks = {
            'f-altezza':  talent.altezza,
            'f-taglia':   talent.taglia,
            'f-scarpe':   talent.scarpe,
            'f-capelli':  talent.capelli,
            'f-telefono': talent.telefono
        };
        var hasSocial = !!(talent.instagram || talent.tiktok);
        Object.keys(checks).forEach(function (id) {
            var el = $(id);
            if (!el) return;
            var missing = !checks[id];
            el.classList.toggle('tse-missing', missing);
            var hint = el.parentElement.querySelector('.tse-missing-hint');
            if (missing && !hint) {
                var h = document.createElement('div');
                h.className = 'tse-missing-hint';
                h.textContent = 'Campo mancante — completalo';
                el.parentElement.appendChild(h);
            } else if (!missing && hint) {
                hint.remove();
            }
        });
        ['f-instagram','f-tiktok'].forEach(function (id) {
            var el = $(id);
            if (el) el.classList.toggle('tse-missing', !hasSocial);
        });
    }

    // FIX 2026-06-28 marco — elimina foto dal self-edit
    // FIX 2026-09-22 marco — accetta piu' id (copie della stessa foto) e messaggio d'errore nella lingua del talent
    function talentMediaDelete(mediaIds) {
        var ids = Array.isArray(mediaIds) ? mediaIds : [mediaIds];
        var fallite = 0, bloccataPrinc = false;
        var chain = Promise.resolve();
        ids.forEach(function (mediaId) {
            chain = chain.then(function () {
                return fetch('/crm_toagency/actions/talent-media-delete.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ uuid: UUID, t: TOKEN, media_id: mediaId })
                })
                .then(function (r) { return r.json(); })
                .then(function (d) {
                    if (d && d.ok) {
                        albumsData[currentAlbum] = (albumsData[currentAlbum] || []).filter(function (m) { return m.id !== mediaId; });
                    } else if (d && d.error === 'is_principale') { bloccataPrinc = true; }
                    else { fallite++; console.warn('[tse] delete', mediaId, d && d.error); }
                })
                .catch(function () { fallite++; });
            });
        });
        chain.then(function () {
            renderAlbum(currentAlbum);
            if (bloccataPrinc) tseNotice(STR.noDelPrinc || 'Questa è la foto che vedono i clienti: prima scegline un\'altra.');
            else if (fallite) tseNotice(STR.delError || 'Errore durante l\'eliminazione, riprova.');
        });
    }

    // FIX 2026-09-22 marco (Fase 2) — sezione Hostess & Eventi
    var _tseEvMinore = false;
    function _tseIsHostess() { var g = $('f-ruoli'); var cb = g ? g.querySelector('input[value="hostess"]') : null; return !!(cb && cb.checked); }
    function _tseEvRefresh() {
        var sec = $('tse-ev-section'); if (!sec) return;
        var host = _tseIsHostess();
        var cta = $('tse-ev-cta'), body = $('tse-ev-hostess'), nf = $('tse-ev-nofoto');
        if (cta) cta.hidden = host || _tseEvMinore;
        if (body) body.hidden = !host || _tseEvMinore;
        if (nf) nf.hidden = !host || ((albumsData.eventi || []).length > 0);
    }
    window.talentAddHostess = function () {
        var g = $('f-ruoli'); var cb = g ? g.querySelector('input[value="hostess"]') : null;
        if (cb && !cb.checked) { cb.checked = true; cb.dispatchEvent(new Event('change', { bubbles: true })); }
        _tseEvRefresh();
        var sec = $('tse-ev-section'); if (sec) sec.scrollIntoView({ behavior: 'smooth', block: 'start' });
    };
    window.talentOpenEventi = function () {
        if (ALBUMS.indexOf('eventi') < 0) return;
        renderAlbum('eventi');
        var fs = $('tse-foto-section'); if (fs) fs.scrollIntoView({ behavior: 'smooth', block: 'start' });
    };
    function talentSetStile(mediaId, valore) {
        fetch(cfg.apiSetCover || '/crm_toagency/actions/talent-media-set-cover.php', {
            method: 'POST', headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ uuid: UUID, t: TOKEN, media_id: mediaId, target: 'stile', valore: valore })
        })
        .then(function (r) { return r.json(); })
        .then(function (d) {
            if (d && d.ok) {
                (albumsData.eventi || []).forEach(function (m) { if (m.id === mediaId) { m.stile = valore; m.is_cover = 0; } });
                renderAlbum(currentAlbum);
            } else { tseNotice(STR.delError || 'Errore, riprova.'); }
        })
        .catch(function () { tseNotice(STR.delError || 'Errore di rete, riprova.'); });
    }

    // FIX 2026-09-22 marco (CRM - EVENTS DATABASE) — foto principale / copertina eventi scelta dal talent
    function talentSetCover(mediaId, target) {
        fetch(cfg.apiSetCover || '/crm_toagency/actions/talent-media-set-cover.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ uuid: UUID, t: TOKEN, media_id: mediaId, target: target })
        })
        .then(function (r) { return r.json(); })
        .then(function (d) {
            if (d && d.ok) {
                var list = albumsData[currentAlbum] || [];
                var chosen = list.filter(function (m) { return m.id === mediaId; })[0];
                if (target === 'principale') {
                    ALBUMS.forEach(function (a) { (albumsData[a] || []).forEach(function (m) { m.principale = !!(chosen && m.url === chosen.url); }); });
                    mediaInfo.ha_principale = true; mediaInfo.principale_in_album = true;
                    tseNotice(STR.princOk || 'Fatto: questa è ora la foto che vedono i clienti.');
                } else {
                    var stSel = (chosen && chosen.stile === 'sportivo') ? 'sportivo' : 'elegante';
                    list.forEach(function (m) { var st = (m.stile === 'sportivo') ? 'sportivo' : 'elegante'; if (st === stSel) m.is_cover = (m.id === mediaId) ? 1 : 0; });
                }
                renderAlbum(currentAlbum);
            } else if (d && d.error === 'not_approved_yet') {
                tseNotice(STR.princPending || 'Questa foto è ancora in verifica.');
            } else {
                tseNotice(STR.delError || 'Errore, riprova.');
            }
        })
        .catch(function () { tseNotice(STR.delError || 'Errore di rete, riprova.'); });
    }

    // FIX 2026-06-28 marco — sposta foto tra album
    function talentMediaMove(mediaId, targetAlbum) {
        fetch('/crm_toagency/actions/talent-media-move.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ uuid: UUID, t: TOKEN, media_id: mediaId, target_album: targetAlbum })
        })
        .then(function (r) { return r.json(); })
        .then(function (d) {
            if (d.ok) {
                // Sposta dalla cache locale e aggiorna entrambi gli album
                var item = (albumsData[currentAlbum] || []).find(function (m) { return m.id === mediaId; });
                if (item) {
                    albumsData[currentAlbum] = albumsData[currentAlbum].filter(function (m) { return m.id !== mediaId; });
                    if (!albumsData[targetAlbum]) albumsData[targetAlbum] = [];
                    albumsData[targetAlbum].push(item);
                }
                renderAlbum(currentAlbum);
            } else {
                tseNotice('Errore durante lo spostamento: ' + (d.error || '?'));
            }
        })
        .catch(function () { tseNotice('Errore di rete, riprova.'); });
    }

    // FIX 2026-07-10 marco — drag&drop riordino foto (SortableJS lazy da CDN, salva su media-ordine-save.php)
    var _tseSortInst = null;
    var _tseSortLoading = false;
    var API_MEDIA_ORDER = (API_MEDIA_LS || '/crm_toagency/actions/talent-media-list.php').replace('talent-media-list.php', 'media-ordine-save.php');
    function _tseSaveOrder(album) {
        var grid = $('tse-album-grid'); if (!grid) return;
        var ids = Array.prototype.map.call(grid.querySelectorAll('.tse-album-thumb[data-id]'), function (el) {
            return parseInt(el.getAttribute('data-id'), 10);
        }).filter(function (n) { return n > 0; });
        if (!ids.length) return;
        // riallinea la cache locale al nuovo ordine (così un re-render non "torna indietro")
        var byId = {}; (albumsData[album] || []).forEach(function (m) { byId[m.id] = m; });
        albumsData[album] = ids.map(function (id) { return byId[id]; }).filter(Boolean);
        var body = new URLSearchParams();
        body.append('uuid', UUID); body.append('t', TOKEN);
        body.append('tipo', 'talent'); body.append('ids', JSON.stringify(ids));
        fetch(API_MEDIA_ORDER, { method: 'POST', body: body })
            .then(function (r) { return r.json(); })
            .then(function (d) { if (!d || !d.ok) console.warn('[tse] ordine non salvato', d); })
            .catch(function () { /* silenzioso: l'ordine a schermo resta comunque */ });
    }
    function _tseInitSort(grid, album) {
        if (!grid) return;
        if (typeof Sortable === 'undefined') {
            if (!_tseSortLoading) {
                _tseSortLoading = true;
                var s = document.createElement('script');
                s.src = 'https://cdnjs.cloudflare.com/ajax/libs/Sortable/1.15.0/Sortable.min.js';
                s.onload = function () { _tseSortLoading = false; _tseInitSort($('tse-album-grid'), currentAlbum); };
                s.onerror = function () { _tseSortLoading = false; /* niente drag: degrada, resta tutto usabile */ };
                document.head.appendChild(s);
            }
            return;
        }
        if (_tseSortInst) { try { _tseSortInst.destroy(); } catch (e) {} _tseSortInst = null; }
        _tseSortInst = Sortable.create(grid, {
            animation: 150,
            draggable: '.tse-album-thumb',
            filter: '.tse-thumb-actions',     // i bottoni elimina/sposta non avviano il drag
            preventOnFilter: false,           // FIX 2026-09-22 marco — CAUSA "non riesco a cancellare le foto" su telefono: col default (true) Sortable blocca il tocco sui bottoni e il click non parte
            delay: 150, delayOnTouchOnly: true, // su touch serve una pressione, così lo scroll resta libero
            onEnd: function () { _tseSaveOrder(currentAlbum); }
        });
    }

    // FIX 2026-06-28 marco — lightbox anteprima foto (click su thumbnail)
    function talentShowLightbox(url) {
        var lb = $('tse-lb');
        var lbImg = $('tse-lb-img');
        if (!lb || !lbImg) { window.open(url, '_blank', 'noopener'); return; }
        lbImg.src = url;
        lb.style.display = 'flex';
    }
    // Chiudi lightbox con ESC
    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') { var lb = $('tse-lb'); if (lb) lb.style.display = 'none'; }
    });

    function escapeHtml(s) {
        return String(s).replace(/[&<>"']/g, function (c) {
            return { '&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;' }[c];
        });
    }
    function escapeAttr(s) { return escapeHtml(s); }

    // FIX 2026-09-23 marco ticket-239: messaggi del caricamento video nelle 4 lingue. I testi arrivano dal PHP (STR.video, via $_t);
    // il server manda solo il codice d'errore (res.error). Se STR.video manca, restano i testi italiani di riserva.
    var VSTR = STR.video || {};
    function tseVideoT(key, fallback) { return VSTR[key] || fallback || ''; }
    function tseVideoErr(res, key) {
        var code = (res && res.error) || '';
        var E = VSTR.err || {};
        var map = { too_big_server: 'too_big', invalid_mime: 'invalid_file', not_a_video: 'invalid_file', invalid_token: 'invalid_link', not_found: 'invalid_link', deleted: 'invalid_link', method_not_allowed: 'invalid_link' };
        var key = map[code] || code;
        if (code === 'cap_raggiunto') {
            var msg = String((res && res.message) || '');
            var n = (msg.match(/\d+/) || [''])[0];
            var tpl = E[/total/i.test(msg) ? 'cap_tot' : 'cap_album'] || '';
            if (tpl) {
                var out = tpl.replace('{n}', n);
                // ticket #864: sezione piena (Video dettagli) ma il talent ha la sezione Creator → suggerisco di usarla
                var cr = videoSez && videoSez.creator;
                if (key === 'det' && cr && cr.abilitato && cr.limite && VLSTR2.capCreator) out += VLSTR2.capCreator.replace('{max}', cr.limite);
                return out;
            }
        }
        if (E[key]) return E[key];
        return (VSTR.generic || (res && res.message) || 'Errore upload') + (code ? ' (' + code + ')' : '');
    }
    function tseWaVideoLink() {
        var nome = (talentNome + ' ' + talentCognome).trim();
        var msg = 'Ciao, sono ' + (nome || 'un talent') + ', vi invio il mio video di presentazione per la scheda TOAgency';
        return 'https://wa.me/393518468516?text=' + encodeURIComponent(msg);
    }
    // FIX 2026-10-02 marco #451: due box video con lo stesso codice. key vuota = video di presentazione (ids tse-video-*);
    // key 'det' = «Video dettagli» (ids tse-videodet-*, album_tipo video_dettaglio, solo ruolo model).
    function tseVidEl(key, name) { return $((key === 'det' ? 'tse-videodet-' : key === 'dan' ? 'tse-videodan-' : 'tse-video-') + name); }
    function tseVideoShowHeavy(key) {
        var h = tseVidEl(key, 'heavy'); if (h) h.style.display = 'block';
        var wa = tseVidEl(key, 'wa'); if (wa) wa.href = tseWaVideoLink();
    }
    // Il box «Video dettagli» si vede solo se tra i ruoli c'e' «model» (stessa regola dell'album Dettagli).
    function _tseVideoDetRefresh() {
        // #1036: video di danza solo a chi balla o fa spettacolo
        var sd = $('tse-videodan-section'), gd = $('f-ruoli');
        if (sd) sd.style.display = (gd && gd.querySelector('input[value="dancer"]:checked, input[value="spettacolo"]:checked')) ? 'block' : 'none';
        var fc = $('tse-fs-consenso'); // #1067
        if (fc) fc.style.display = (gd && gd.querySelector('input[value="spettacolo"]:checked')) ? 'block' : 'none';
        var s = $('tse-videodet-section'); if (!s) return;
        var g = $('f-ruoli'); var cb = g ? g.querySelector('input[value="model"]') : null;
        s.style.display = (cb && cb.checked) ? 'block' : 'none';
    }
    // ─── FIX 2026-11-17 marco (CRM Pagina pubblica talent) — «La tua pagina pubblica» nella card di stato ───
    // d.pagina_pubblica = {url} dal CRM (link fisso toagency.it/p/nome-CODICE/lingua) solo per schede pubbliche e maggiorenni; altrimenti la riga resta nascosta.
    var PPSTR = STR.paginaPubblica || {};
    function renderPaginaPubblica(pp) {
        var box = $('tse-pagepub'); if (!box) return;
        var url = pp && typeof pp.url === 'string' && /^https:\/\/toagency\.it\/p\//.test(pp.url) ? pp.url : '';
        if (!url || !PPSTR.titolo) { box.hidden = true; box.innerHTML = ''; return; }
        box.innerHTML = '<div class="tse-pp-title">' + escapeHtml(PPSTR.titolo) + '</div>' +
            '<div class="tse-pp-text">' + escapeHtml(PPSTR.testo || '') + '</div>' +
            '<div class="tse-pp-row"><input type="text" class="tse-pp-url" readonly value="' + escapeHtml(url) + '" onclick="this.select()">' +
            '<button type="button" class="tse-pp-btn tse-pp-copy">' + escapeHtml(PPSTR.copia || '') + '</button>' +
            '<a class="tse-pp-btn" href="' + escapeHtml(url) + '" target="_blank" rel="noopener">' + escapeHtml(PPSTR.apri || '') + '</a></div>';
        var btn = box.querySelector('.tse-pp-copy'), inp = box.querySelector('.tse-pp-url');
        btn.addEventListener('click', function () {
            function ok() { btn.textContent = PPSTR.copiato || ''; setTimeout(function () { btn.textContent = PPSTR.copia || ''; }, 2000); }
            function fallback() { try { inp.focus(); inp.select(); document.execCommand('copy'); ok(); } catch (e) { /* il link resta selezionato */ } }
            if (navigator.clipboard && navigator.clipboard.writeText) navigator.clipboard.writeText(url).then(ok, fallback); else fallback();
        });
        box.hidden = false;
    }
    // ─── ticket #864 (09/11/2026) — contatore «Video caricati: X su Y» per ogni box video ───
    // Dati: video_sezioni di talent-self-edit-load.php {generale:{album,limite,n,creator}, creator:{limite,n,abilitato}, dettaglio:{album,limite,n}, totale}.
    // Il limite è quello vero del CRM (lo stesso dell'upload): nel tema non c'è nessun numero scritto a mano. Se il CRM non manda il campo, i contatori restano nascosti.
    var VLSTR2 = STR.videoLimiti || {};
    var videoSez = null;
    function vlFill(tpl, n, max) { return String(tpl || '').replace('{n}', n).replace('{max}', max); }
    function vlBox(id, sez, creator) {
        var el = $(id); if (!el) return;
        var max = sez ? parseInt(sez.limite, 10) : 0;
        if (!sez || !(max > 0) || sez.n === undefined || sez.n === null || !VLSTR2.cnt) { el.style.display = 'none'; el.innerHTML = ''; return; }
        var n = parseInt(sez.n, 10) || 0, pieno = n >= max;
        el.className = 'tse-vlim' + (pieno ? ' pieno' : '');
        var html = '<span class="tse-vlim-n">' + escapeHtml(vlFill(VLSTR2.cnt, n, max)) + '</span>' + (pieno && VLSTR2.pieno ? ' · ' + escapeHtml(VLSTR2.pieno) : '');
        if (creator && VLSTR2.creator) html += '<span class="tse-vlim-cr">' + escapeHtml(vlFill(VLSTR2.creator, n, max)) + '</span>';
        el.innerHTML = html; el.style.display = 'block';
    }
    function renderVideoLimiti(vs) {
        videoSez = (vs && typeof vs === 'object') ? vs : null;
        vlBox('tse-video-lim', videoSez && videoSez.generale, !!(videoSez && videoSez.generale && videoSez.generale.creator));
        vlBox('tse-videodet-lim', videoSez && videoSez.dettaglio, false);
    }
    // ─── ticket #1237 (14/12/2026) — guida self-tape attori ───
    // Dati: selftape_attori di talent-self-edit-load.php {url, album, testo_breve, titolo}; null = il talent non e' attore: non si mostra niente.
    // Il riquadro si disegna in tutti i punti segnati con .tse-selftape-slot (sezione video + scheda ruolo Attore, quest'ultima creata da talent-profilo-ruolo.js,
    // che richiama window.tseSelftapeRender quando la sezione arriva). Testi: STR.selftape (mappa lingue del template).
    var _selftape = null;
    function paintSelftape() {
        var S = STR.selftape || {};
        var ok = !!(_selftape && /^(https?:\/\/|\/)/i.test(String(_selftape.url || '')) && S.regola);
        var slots = document.querySelectorAll('.tse-selftape-slot');
        for (var i = 0; i < slots.length; i++) {
            var box = slots[i];
            if (!ok) { box.innerHTML = ''; box.style.display = 'none'; continue; }
            box.innerHTML = '<div class="tse-selftape">'
                + '<div class="tse-selftape-t">🎬 ' + escapeHtml(_selftape.titolo || S.titolo || '') + '</div>'
                + '<div class="tse-selftape-r">' + escapeHtml(S.regola) + '</div>'
                + '<ol><li>' + escapeHtml(S.r1 || '') + '</li><li>' + escapeHtml(S.r2 || '') + '</li><li>' + escapeHtml(S.r3 || '') + '</li></ol>'
                + '<a class="tse-selftape-btn" href="' + escapeHtml(_selftape.url) + '" target="_blank" rel="noopener">' + escapeHtml(S.bottone || '') + '</a>'
                + '</div>';
            box.style.display = 'block';
        }
    }
    function renderSelftape(sel) { _selftape = (sel && typeof sel === 'object') ? sel : null; paintSelftape(); }
    window.tseSelftapeRender = paintSelftape;
    // ─── ticket #836 (05/11/2026) — elenco dei video già caricati ───
    // Dati: video_elenco di talent-self-edit-load.php {totale, online, rev, no, voci:[{id, album_nome, url, stato, doppio, data, mb}]}.
    // L'url è firmato e vale 1 ora: l'elenco si ricarica ad ogni apertura e dopo ogni upload.
    // #1262: conferme e avvisi DENTRO la pagina (nei browser delle app confirm()/alert() possono non comparire)
    function tseDialog(msg, yes, onYes) {
        var old = document.getElementById('tse-dlg'); if (old) old.remove();
        var ov = document.createElement('div'); ov.id = 'tse-dlg'; ov.className = 'tse-dlg';
        var box = document.createElement('div'); box.className = 'tse-dlg-box'; box.setAttribute('role', 'alertdialog');
        var p = document.createElement('p'); p.textContent = msg; box.appendChild(p);
        var row = document.createElement('div'); row.className = 'tse-dlg-row';
        function btn(label, cls, fn) {
            var b = document.createElement('button'); b.type = 'button'; b.className = 'tse-dlg-btn ' + cls; b.textContent = label;
            b.addEventListener('click', function (e) { e.stopPropagation(); ov.remove(); if (fn) fn(); });
            row.appendChild(b);
        }
        if (onYes) { btn(STR.delNo || 'Annulla', '', null); btn(yes, 'danger', onYes); } else { btn('OK', 'ok', null); }
        box.appendChild(row); ov.appendChild(box); document.body.appendChild(ov);
    }
    function tseNotice(msg) { tseDialog(msg); }
    // #1041: il link firmato «Elimina il mio profilo» arriva dal CRM (elimina_url); senza link la voce resta nascosta
    function mostraElimina(d) {
        var w = document.getElementById('tse-elimina-wrap'), a = document.getElementById('tse-elimina');
        if (!w || !a || !d || !d.elimina_url) return;
        a.href = d.elimina_url; w.hidden = false;
    }
    // #1262: il talent toglie da solo un video caricato per sbaglio (voci[].id = talent_media.id)
    function velDelete(mediaId, btn) {
        tseDialog(velT('delConf', 'Eliminare questo video? Non si può annullare.'), STR.delYes || 'Sì, elimina', function () {
            btn.disabled = true;
            var ko = function () { btn.disabled = false; tseNotice(velT('delErr', 'Errore, riprova.')); };
            fetch('/crm_toagency/actions/talent-media-delete.php', {
                method: 'POST', headers: { 'Content-Type': 'application/json' }, credentials: 'same-origin',
                body: JSON.stringify({ uuid: UUID, t: TOKEN, media_id: mediaId })
            })
            .then(function (r) { return r.json(); })
            .then(function (d) { if (d && d.ok) reloadVideoElenco(); else ko(); })
            .catch(ko);
        });
    }
    function velT(key, fallback) { var V = STR.videoElenco || {}; return V[key] || fallback || ''; }
    function velN(tpl, n) { return String(tpl).replace('{n}', n); }
    function renderVideoElenco(ve) {
        var box = $('tse-video-elenco'), sum = $('tse-vel-summary'), grid = $('tse-vel-grid');
        if (!box || !sum || !grid) return;
        var voci = (ve && ve.voci && ve.voci.length) ? ve.voci : [];
        grid.innerHTML = ''; sum.textContent = '';
        if (!voci.length) { box.style.display = 'none'; return; }
        var tot = voci.length, cnt = { online: 0, rev: 0, no: 0 };
        voci.forEach(function (v) { if (cnt[v.stato] !== undefined) cnt[v.stato]++; });
        var parts = [];
        if (cnt.online) parts.push(velN(velT('online', '{n} online'), cnt.online));
        if (cnt.rev)    parts.push(velN(velT('rev', '{n} in revisione'), cnt.rev));
        if (cnt.no)     parts.push(cnt.no === 1 ? velT('no1', '1 non usato') : velN(velT('no', '{n} non usati'), cnt.no));
        var head = tot === 1 ? velT('tot1', 'Hai 1 video') : velN(velT('tot', 'Hai {n} video'), tot);
        sum.textContent = head + (parts.length ? ': ' + parts.join(', ') : '');
        var stLabel = { online: velT('stOnline', 'Online'), rev: velT('stRev', 'In revisione'), no: velT('stNo', 'Non usato') };
        voci.forEach(function (v) {
            var item = document.createElement('div'); item.className = 'tse-vel-item';
            var vid = document.createElement('video');
            vid.muted = true; vid.setAttribute('muted', '');
            vid.setAttribute('playsinline', ''); vid.setAttribute('webkit-playsinline', '');
            vid.controls = true; vid.preload = 'metadata';
            vid.src = String(v.url || '') + '#t=0.1'; // #t=0.1: senza, su iPhone/Safari resta un riquadro vuoto
            vid.addEventListener('error', function () {
                var np = document.createElement('div'); np.className = 'tse-vel-nopreview';
                np.textContent = velT('noPrev', 'Anteprima non disponibile su questo telefono: il video è comunque salvato');
                if (vid.parentNode) vid.parentNode.replaceChild(np, vid);
            });
            item.appendChild(vid);
            var meta = document.createElement('div'); meta.className = 'tse-vel-meta';
            var st = (v.stato === 'online' || v.stato === 'rev') ? v.stato : 'no';
            var pill = document.createElement('span'); pill.className = 'tse-vel-pill ' + st; pill.textContent = stLabel[st];
            meta.appendChild(pill);
            if (v.doppio) { var dp = document.createElement('span'); dp.className = 'tse-vel-pill doppio'; dp.textContent = velT('doppio', 'Possibile doppione'); meta.appendChild(dp); }
            item.appendChild(meta);
            var capTxt = [v.album_nome, v.data, (v.mb !== undefined && v.mb !== null && v.mb !== '') ? (v.mb + ' MB') : ''].filter(function (x) { return x; }).join(' · ');
            if (capTxt) { var cap = document.createElement('div'); cap.className = 'tse-vel-cap'; cap.textContent = capTxt; item.appendChild(cap); }
            if (v.id) {
                var del = document.createElement('button'); del.type = 'button'; del.className = 'tse-vel-del'; del.textContent = STR.delLabel || 'Elimina';
                del.addEventListener('click', function () { velDelete(v.id, del); });
                item.appendChild(del);
            }
            grid.appendChild(item);
        });
        box.style.display = 'block';
    }
    function reloadVideoElenco() {
        if (!UUID || !TOKEN) return;
        fetch(API_LOAD + '?uuid=' + encodeURIComponent(UUID) + '&t=' + encodeURIComponent(TOKEN) + '&lang=' + encodeURIComponent(cfg.lang || 'it') + '&_=' + Date.now(), { credentials: 'same-origin' })
            .then(function (r) { return r.json(); })
            .then(function (d) { if (d && d.success) { renderVideoElenco(d.video_elenco); renderVideoLimiti(d.video_sezioni); renderPaginaPubblica(d.pagina_pubblica); mostraElimina(d); } })
            .catch(function () { /* l'elenco resta com'è */ });
    }
    window.talentVideoChosen = function (input, key) {
        var f = (input.files && input.files[0]) ? input.files[0] : null;
        if (key === 'det') videoFileDet = f; else if (key === 'dan') videoFileDan = f; else videoFile = f;
        var fn = tseVidEl(key, 'fname'); if (fn) fn.textContent = f ? f.name : '—';
        var st = tseVidEl(key, 'status'); if (st) { st.textContent = ''; st.className = 'tse-upload-status'; }
        var h = tseVidEl(key, 'heavy');
        // FIX 2026-10-02 marco ticket-442: il peso si controlla DOPO la riduzione nel browser (talentVideoGo), non alla scelta del file
        if (h) h.style.display = 'none';
    };
    window.talentVideoGo = function (key) {
        var det = (key === 'det');
        var file = det ? videoFileDet : (key === 'dan' ? videoFileDan : videoFile);
        var st = tseVidEl(key, 'status'), legal = tseVidEl(key, 'legal');
        if (!file) { st.textContent = tseVideoT('chooseFirst', 'Scegli prima un video'); st.className = 'tse-upload-status err'; return; }
        if (!legal || !legal.checked) { st.textContent = (window.toaDich && window.toaDich.errore) || tseVideoT('consent', 'Spunta il consenso per caricare'); st.className = 'tse-upload-status err'; return; }
        var btn = tseVidEl(key, 'go'); if (btn) btn.disabled = true;
        st.textContent = tseVideoT('loading', 'Caricamento…'); st.className = 'tse-upload-status loading';
        // FIX 2026-10-02 marco ticket-442: prima di inviare riduco il video NEL BROWSER (assets/toa-video-reduce.js: MP4 H.264, max 720 px, ~1,5 Mbit/s).
        // Se il browser non puo' la riduzione, toaVideoRiduci restituisce l'originale e decide il tetto di peso (30 MB).
        var daInviare = window.toaVideoRiduci
            ? window.toaVideoRiduci(file, function (t) { st.textContent = t; }, tseVideoT('reducing', 'Riduco il video… {p}% (resta su questa pagina)'))
            : Promise.resolve(file);
        daInviare.then(function (vf) {
            if (vf.size > 30 * 1024 * 1024) return { ok: false, error: 'too_big' }; // mostra 'tooBig' + guida per accorciare (gestito sotto)
            st.textContent = tseVideoT('loading', 'Caricamento…'); st.className = 'tse-upload-status loading';
            var fd = new FormData();
            fd.append('uuid', UUID); fd.append('t', TOKEN); fd.append('video', vf);
            fd.append('dichiarazione_legale', '1'); fd.append('context', 'self_edit'); if (window.toaDich) window.toaDich.aggiungi(fd);
            if (det) fd.append('album_tipo', 'video_dettaglio'); // FIX 2026-10-02 marco #451
            if (key === 'dan') fd.append('album_tipo', 'video_danza'); // #1036
            return fetch(API_VIDEO, { method: 'POST', body: fd, credentials: 'same-origin' })
                .then(function (r) { var http = r.status; return r.json().catch(function () { return { ok: false, error: (http === 413 ? 'too_big' : 'network') }; }); });
        })
            .then(function (res) {
                if (res.ok) {
                    var mb = (String(res.message || '').match(/\(([\d.,]+) MB\)/) || [])[1];
                    st.textContent = '✓ ' + tseVideoT('okBase', 'Video caricato') + (mb ? ' (' + mb + ' MB).' : '.') + (res.pending_review ? tseVideoT('okPending', ' In attesa di approvazione dello staff.') : '');
                    st.className = 'tse-upload-status ok';
                    if (det) videoFileDet = null; else if (key === 'dan') videoFileDan = null; else videoFile = null;
                    var fn = tseVidEl(key, 'fname'); if (fn) fn.textContent = '—';
                    var vi = tseVidEl(key, 'input'); if (vi) vi.value = '';
                    var h = tseVidEl(key, 'heavy'); if (h) h.style.display = 'none';
                    reloadVideoElenco(); // ticket #836: aggiorna l'elenco dopo un upload riuscito
                } else {
                    st.textContent = '✗ ' + (res.error === 'network' ? tseVideoT('network', 'Errore di rete') : tseVideoErr(res, key));
                    st.className = 'tse-upload-status err';
                    if (res.error === 'too_big' || res.error === 'too_big_server') tseVideoShowHeavy(key);
                }
            })
            .catch(function () { st.textContent = '✗ ' + tseVideoT('network', 'Errore di rete'); st.className = 'tse-upload-status err'; })
            .finally(function () { var b = tseVidEl(key, 'go'); if (b) b.disabled = false; });
    };

    document.addEventListener('DOMContentLoaded', function () { initChipMax('f-etnia'); });
    // 2026-08-08 TEMA — ridisegna livello+certificazioni quando il talent spunta/despunta una lingua
    document.addEventListener('DOMContentLoaded', function () {
        var lb = $('f-lingue');
        if (lb) lb.addEventListener('change', renderLingueDettaglio);
    });
    // 2026-08-08 TEMA — Paese di residenza: cambia Italia/estero, e la città estero scrive nel campo nascosto reale
    document.addEventListener('DOMContentLoaded', function () {
        var paeseSel = $('f-paese_residenza');
        if (paeseSel) paeseSel.addEventListener('change', syncPaeseUI);
        var esteroInput = $('f-comune_estero_visible');
        var hidden = $('f-comune_residenza');
        if (esteroInput && hidden) {
            esteroInput.addEventListener('input', function () {
                esteroInput.dataset.userEdited = '1';
                hidden.value = esteroInput.value.trim();
            });
        }
    });
    document.addEventListener('DOMContentLoaded', loadStatusCard);
})();
