/* ticket #1067 — domande del ruolo «Artista di spettacolo» dentro la registrazione talent.
 * Testi, specialita', trasferte e fonti: tutti da actions/ruoli-catalogo.php (blocco figure_speciali), nella lingua della pagina.
 * Salvataggio: a iscrizione riuscita, con uuid + token della scheda nuova, sulla pagina CRM che gestisce consenso e specialita'. */
(function () {
    'use strict';
    var lang = (document.documentElement.getAttribute('lang') || 'it').substring(0, 2);
    var qs; try { qs = new URLSearchParams(location.search); } catch (e) { return; }
    var crew = document.getElementById('toaTalentRuoliCrew');
    var form = document.getElementById('toaTalentForm');
    if (!crew || !form) return;
    var FS = null, box = null, preso = false;
    function esc(s) { var d = document.createElement('div'); d.textContent = s == null ? '' : String(s); return d.innerHTML.replace(/"/g, '&quot;'); }
    function q(sel) { return box ? box.querySelector(sel) : null; }
    function scelto() { var i = crew.querySelector('input[value="spettacolo"]'); return !!(i && i.checked && !i.disabled); }
    function utm(k) { return (qs.get(k) || '').substring(0, 100); }
    function titolo(s) { return String(s || '').replace(/^\d+\.\s*/, ''); }
    function aggiorna() {
        if (!box) return;
        box.hidden = !scelto();
        q('.toa-fs-altro').hidden = !q('input[value="altro"]').checked;
        q('.toa-fs-bsbox').hidden = !q('input[name="fs_bs"]').checked;
        if (!q('input[name="fs_bs"]').checked) q('input[name="fs_ok"]').checked = false;
        if (!mancaConsenso()) q('.toa-fs-err').hidden = true;
    }
    function mancaConsenso() { return !!(box && scelto() && q('input[name="fs_bs"]').checked && !q('input[name="fs_ok"]').checked); }
    function disegna() {
        var T = FS.testi;
        function ck(name, v, l, tipo) { return '<label class="toa-fs-ck"><input type="' + (tipo || 'checkbox') + '" name="' + name + '"' + (v !== null ? ' value="' + esc(v) + '"' : '') + '><span>' + esc(l) + '</span></label>'; }
        box = document.createElement('div');
        box.id = 'toaFsBox'; box.hidden = true;
        box.innerHTML =
              '<div class="toa-rt-gt">' + esc(titolo(T.s2)) + '</div><p class="toa-rt-lead">' + esc(T.s2_sub) + '</p>'
            + '<div class="toa-fs-chips">' + FS.specialita.map(function (s) { return '<label class="toa-fs-chip"><input type="checkbox" name="fs_spec" value="' + esc(s.v) + '"><span>' + esc(s.l) + '</span></label>'; }).join('') + '</div>'
            + '<input type="text" class="toa-fs-txt toa-fs-altro" name="fs_altro" maxlength="200" placeholder="' + esc(T.altro_ph) + '" aria-label="' + esc(T.altro_ph) + '" hidden>'
            + ck('fs_bs', '1', T.bs)
            + '<div class="toa-fs-bsbox" hidden><strong>' + esc(T.bs_h) + '</strong><p>' + esc(T.bs_t) + '</p>' + ck('fs_ok', '1', T.bs_ok) + '</div>'
            + '<div class="toa-fs-err" role="alert" hidden>' + esc(T.err_bs) + '</div>'
            + '<div class="toa-rt-gt">' + esc(titolo(T.s3)) + '</div>' + FS.trasferte.map(function (t) { return ck('fs_tr', t.v, t.l, 'radio'); }).join('')
            + '<div class="toa-rt-gt">' + esc(T.link) + '</div><input type="url" class="toa-fs-txt" name="fs_link" maxlength="500" placeholder="https://" aria-label="' + esc(T.link) + '">'
            + (utm('utm_source') ? '' : '<div class="toa-rt-gt">' + esc(T.fonte) + '</div>' + FS.fonti.map(function (f) { return ck('fs_fonte', f.v, f.l, 'radio'); }).join(''));
        crew.parentNode.insertBefore(box, crew.nextSibling);
        box.addEventListener('change', function (e) { e.stopPropagation(); aggiorna(); });
    }
    // ?ruolo=CODICE (pagine «Artisti e performer» e annunci): ruolo gia' scelto, specialita' della pagina spuntata
    function preseleziona() {
        if (preso || !box) return;
        var voluti = (qs.get('ruolo') || '').toLowerCase().split(',');
        var cod = (FS.codici_sito || []).filter(function (c) { return c.ruolo === 'spettacolo' && voluti.indexOf(c.codice) > -1; });
        if (!cod.length && voluti.indexOf('spettacolo') < 0) { preso = true; return; }
        var inp = crew.querySelector('input[value="spettacolo"]');
        if (!inp) return; // le piastrelle arrivano dopo: ci pensa l'osservatore
        preso = true;
        if (!inp.checked) { inp.checked = true; inp.dispatchEvent(new Event('change', { bubbles: true })); }
        cod.forEach(function (c) {
            if (c.specialita) { var s = q('input[name="fs_spec"][value="' + c.specialita + '"]'); if (s) s.checked = true; }
            if (c.apre_bassa_statura) q('input[name="fs_bs"]').checked = true;
        });
        aggiorna();
    }
    function ferma(e) {
        if (!mancaConsenso()) return;
        e.preventDefault(); e.stopImmediatePropagation();
        var er = q('.toa-fs-err'); er.hidden = false; er.scrollIntoView({ behavior: 'smooth', block: 'center' });
    }
    document.addEventListener('click', function (e) { if (e.target.closest && e.target.closest('[data-go="4"]')) ferma(e); }, true);
    document.addEventListener('submit', function (e) { if (e.target === form) ferma(e); }, true);
    crew.addEventListener('change', aggiorna);
    new MutationObserver(function () { preseleziona(); aggiorna(); }).observe(crew, { childList: true, subtree: true, attributes: true, attributeFilter: ['hidden', 'disabled'] });
    fetch('/crm_toagency/actions/ruoli-catalogo.php?lang=' + lang, { credentials: 'same-origin' })
        .then(function (r) { return r.json(); })
        .then(function (j) { if (j && j.figure_speciali && j.figure_speciali.testi) { FS = j.figure_speciali; disegna(); preseleziona(); aggiorna(); } })
        .catch(function () { /* senza catalogo resta il solo ruolo: l'iscrizione non si blocca */ });

    window.TOAFigSpec = {
        utm: function (body) {
            ['utm_source', 'utm_medium', 'utm_campaign'].forEach(function (k) { if (utm(k)) body[k] = utm(k); });
            // codice della pagina «Artisti e performer» o dell'annuncio: il CRM lo salva anche se la persona si ferma al passo 1
            var voluti = (qs.get('ruolo') || '').toLowerCase().split(',');
            var cs = ((FS && FS.codici_sito) || []).map(function (c) { return c.codice; }).filter(function (k) { return voluti.indexOf(k) > -1; });
            if (cs.length) body.ruolo_sito = cs.join(',');
            return body;
        },
        invia: function (uuid, token) {
            if (!box || !scelto() || !uuid || !token) return;
            var p = new URLSearchParams();
            box.querySelectorAll('input[name="fs_spec"]:checked').forEach(function (c) { p.append('specialita[]', c.value); });
            p.append('specialita_altro', q('input[value="altro"]').checked ? q('input[name="fs_altro"]').value.trim() : '');
            var tr = q('input[name="fs_tr"]:checked'); p.append('trasferte', tr ? tr.value : '');
            p.append('link_materiale', q('input[name="fs_link"]').value.trim());
            if (q('input[name="fs_bs"]').checked && q('input[name="fs_ok"]').checked) { p.append('bassa_statura', '1'); p.append('consenso_salute', '1'); }
            var fo = q('input[name="fs_fonte"]:checked'); p.append('fonte_dichiarata', fo ? fo.value : '');
            ['utm_source', 'utm_medium', 'utm_campaign'].forEach(function (k) { p.append(k, utm(k)); });
            var url = '/crm_toagency/iscrizione-figure-speciali.php?uuid=' + encodeURIComponent(uuid) + '&t=' + encodeURIComponent(token) + '&lang=' + lang;
            fetch(url, { method: 'POST', body: p, credentials: 'same-origin', keepalive: true })
                .catch(function (err) { console.warn('[figure speciali] non salvate:', err); });
        }
    };
})();
