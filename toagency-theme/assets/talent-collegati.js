/* TEMA ticket #1174 (09/12/2026) — «Ci candidiamo insieme»: il talent chiede dalla sua scheda di essere collegato a partner o familiare.
   Endpoint CRM già online: /crm_toagency/actions/talent-self-edit-collegati.php (op 'stato' | 'richiedi'). La richiesta vale solo dopo il controllo dello staff. */
(function () {
    'use strict';
    var box = document.getElementById('tse-collegati');
    if (!box) return;
    var cfg = window.talentEditConfig || {};
    var UUID = cfg.uuid || '', TOKEN = cfg.token || '', LANG = cfg.lang || 'it';
    if (!UUID || !TOKEN) return; // senza link personale il riquadro resta nascosto
    var API = '/crm_toagency/actions/talent-self-edit-collegati.php';
    var S = JSON.parse(box.getAttribute('data-strings') || '{}');
    var elList = document.getElementById('tse-coll-list');
    var elPend = document.getElementById('tse-coll-pending');
    var elMsg = document.getElementById('tse-coll-msg');
    var elTipo = document.getElementById('tse-coll-tipo');
    var elAltro = document.getElementById('tse-coll-altro');
    var elBtn = document.getElementById('tse-coll-btn');

    function post(extra) {
        var body = { uuid: UUID, t: TOKEN, lang: LANG };
        for (var k in extra) body[k] = extra[k];
        return fetch(API, { method: 'POST', credentials: 'same-origin', headers: { 'Content-Type': 'application/json' }, body: JSON.stringify(body) })
            .then(function (r) { return r.json(); });
    }
    function render(d) {
        elList.textContent = '';
        (d.collegati || []).forEach(function (c) {
            var li = document.createElement('li');
            var label = (S.tipi && S.tipi[c.tipo]) || S.tipo_altro || '';
            li.textContent = label + ' ' + (c.nome || '') + (c.codice ? ' #' + c.codice : '');
            elList.appendChild(li);
        });
        elList.style.display = (d.collegati || []).length ? '' : 'none';
        var n = parseInt(d.in_attesa, 10) || 0;
        elPend.textContent = n > 0 ? (n === 1 ? S.attesa_uno : S.attesa_n.replace('{n}', n)) : '';
        elPend.style.display = n > 0 ? '' : 'none';
    }
    function showMsg(t, ok) { elMsg.textContent = t || ''; elMsg.className = 'tse-coll-msg ' + (ok ? 'is-ok' : 'is-err'); elMsg.style.display = t ? '' : 'none'; }

    elBtn.addEventListener('click', function () {
        var altro = (elAltro.value || '').trim();
        if (altro.length < 3) { showMsg(S.vuoto, false); return; }
        elBtn.disabled = true; showMsg('', true);
        post({ op: 'richiedi', altro: altro, tipo: elTipo.value }).then(function (d) {
            if (d && d.success) {
                render(d);
                showMsg(d.messaggio || '', d.esito === 'inviata');
                if (d.esito === 'inviata') elAltro.value = '';
            } else { showMsg((d && d.messaggio) || S.errore, false); }
        }).catch(function () { showMsg(S.errore, false); }).then(function () { elBtn.disabled = false; });
    });

    post({ op: 'stato' }).then(function (d) {
        if (d && d.success) { render(d); box.style.display = ''; }
    }).catch(function () {});
})();
