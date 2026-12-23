/* toa-dichiarazione.js — ticket #771: testo unico sui diritti di foto e video, letto dal CRM con la sua versione.
   Caselle marcate con data-toa-dich="it|en|fr|es". Se il testo non arriva resta quello della pagina e la versione
   non si manda: il caricamento non si blocca mai per questo. */
(function () {
    'use strict';
    var api = window.toaDich = {
        versione: '',
        errore: '',
        aggiungi: function (fd) { if (api.versione) fd.append('dichiarazione_legale_version', api.versione); }
    };
    var caselle = document.querySelectorAll('input[type="checkbox"][data-toa-dich]');
    if (!caselle.length || !window.fetch) return;
    var lang = caselle[0].getAttribute('data-toa-dich') || 'it';

    fetch('/crm_toagency/actions/dichiarazione-media.php?lang=' + encodeURIComponent(lang), { credentials: 'same-origin' })
        .then(function (r) { return r.ok ? r.json() : null; })
        .then(function (d) {
            if (!d || !d.ok || !d.versione || !d.casella) return;
            Array.prototype.forEach.call(caselle, function (cb) {
                var label = cb.closest('label');
                var span = label && label.querySelector('span');
                if (!span) return;
                span.textContent = d.casella;
                if (cb.checked) { // una spunta data sul testo vecchio non vale per il nuovo
                    cb.checked = false;
                    cb.dispatchEvent(new Event('change', { bubbles: true }));
                }
                var titolo = document.createElement('div');
                titolo.textContent = d.titolo || '';
                titolo.style.cssText = 'font-weight:700;font-size:13px;margin:10px 0 6px;';
                var nota = document.createElement('div');
                nota.textContent = d.nota || '';
                nota.style.cssText = 'font-size:12px;opacity:.75;line-height:1.45;margin:4px 0 10px;';
                label.parentNode.insertBefore(titolo, label);
                label.parentNode.insertBefore(nota, label.nextSibling);
            });
            api.versione = d.versione;
            api.errore = d.errore || '';
        })
        .catch(function () {});
})();
