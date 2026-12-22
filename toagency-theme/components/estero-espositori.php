<?php
/**
 * Component: «Esponi in…» — risposte per chi espone all'estero + fiere 2027 + pagine sorelle. Ticket CRM 1231, 22/12/2026.
 * Pilota su 8 pagine hostess (6 IT + 2 ES). Nessun testo esistente viene toccato: si aggiunge solo questo blocco.
 * Va incluso DOPO seo-rete (usa la sua funzione toa_rete_url_slug).
 * Le fiere passate spariscono da sole ('ultimo giorno'); pagina o lingua senza testi = blocco non stampato.
 * Prezzi: solo Francia (scheda CRM #231, base 14/12/2026). Altri Paesi su preventivo finché Marco non fissa la base.
 */
$ee_id   = get_queried_object_id();
$ee_it   = (int) apply_filters('wpml_object_id', $ee_id, 'page', true, 'it');
$ee_slug = (string) get_post_field('post_name', $ee_it ? $ee_it : $ee_id);
$ee_lang = function_exists('toa_current_lang') ? toa_current_lang() : 'it';

// Testi: titolo + domande, per pagina (slug IT) e lingua
$ee_testi = array(
    'hostess-regno-unito' => array(
        'it' => array('Esponi nel Regno Unito?', array(
            array('Le hostess vivono già nel Regno Unito?', 'È la nostra prima scelta: per lavorare in fiera lì serve il diritto di lavoro nel Paese. Scrivici appena hai lo stand, così la ricerca parte in tempo.'),
            array('Che lingue parlano?', 'Inglese, sempre. Italiano, spagnolo, francese o altre lingue su richiesta: dicci da dove arrivano i tuoi visitatori.'),
            array('Chi gestisce contratti e compensi?', 'TOAgency. Tu hai un referente in italiano e una sola fattura, anche con più persone o più città.'),
            array('Quanto costa?', 'Su preventivo: contano città, date, ore e lingue. Se hai già un budget, indicalo: ti diciamo cosa è possibile.'),
            array('Cosa vi serve per il preventivo?', 'Fiera, date, orari, numero di persone, lingue e abbigliamento.'),
        )),
        'es' => array('¿Expones en el Reino Unido?', array(
            array('¿Las azafatas ya viven en el Reino Unido?', 'Es nuestra primera opción: para trabajar allí en una feria hace falta tener derecho a trabajar en el país. Escríbenos en cuanto tengas el stand y empezamos a buscar con tiempo.'),
            array('¿Qué idiomas hablan?', 'Inglés, siempre. Español, francés, italiano u otros idiomas si los necesitas: cuéntanos de dónde vienen tus visitantes.'),
            array('¿Quién se encarga de los contratos y de pagar al personal?', 'TOAgency. Tú tratas con un único interlocutor, en español, y recibes una sola factura.'),
            array('¿Cuánto cuesta?', 'Presupuesto a medida: depende de la ciudad, las fechas, las horas y los idiomas. Si ya tienes una cifra en mente, dínosla y vemos qué se puede hacer.'),
            array('¿Qué necesitáis para el presupuesto?', 'Feria, fechas, horario, número de personas, idiomas y vestuario.'),
        )),
    ),
    'hostess-francia' => array(
        'it' => array('Esponi in Francia?', array(
            array('Il personale vive in Francia?', 'Sì, partiamo sempre da chi vive lì. Abbiamo anche un ufficio a Parigi.'),
            array('Che lingue parlano?', 'Francese e inglese con i visitatori, italiano con il tuo team quando serve. Altre lingue su richiesta.'),
            array('Chi assume le hostess?', 'Se ne occupa TOAgency: contratti, buste paga e contributi francesi. A te arriva una sola fattura.'),
            array('Quanto costa?', 'Hostess e steward a partire da €369 a persona per 6 ore e €419 per 8 ore (+ IVA solo per clienti italiani soggetti). Costo del lavoro francese già compreso.'),
            array('Quando conviene prenotare?', 'Appena hai lo stand. Nelle settimane dei grandi saloni di Parigi i profili con più lingue finiscono per primi.'),
        )),
        'es' => array('¿Expones en Francia?', array(
            array('¿El personal vive en Francia?', 'Sí, siempre empezamos por quien ya vive allí. Además, tenemos oficina en París.'),
            array('¿Qué idiomas hablan?', 'Francés e inglés con los visitantes, y español con tu equipo cuando haga falta. Otros idiomas, si los pides.'),
            array('¿Quién contrata a las azafatas?', 'Nos encargamos nosotros: contratos, nóminas y cotizaciones francesas. Tú recibes una sola factura.'),
            array('¿Cuánto cuesta?', 'Azafatas y stewards desde 369 € por persona para 6 horas y 419 € para 8 horas (IVA solo para clientes italianos sujetos). El coste laboral francés ya está incluido.'),
            array('¿Cuándo conviene reservar?', 'En cuanto tengas el stand. En las semanas de los grandes salones de París, los perfiles con más idiomas son los primeros en agotarse.'),
        )),
    ),
    'hostess-spagna' => array(
        'it' => array('Esponi in Spagna?', array(
            array('Il personale vive in Spagna?', 'Sì, partiamo da chi vive lì. Se serve una trasferta, la trovi già nel preventivo.'),
            array('Che lingue parlano?', 'Spagnolo e inglese. Italiano, francese o catalano su richiesta.'),
            array('Chi gestisce contratti e compensi?', 'TOAgency. Un referente in italiano, una sola fattura.'),
            array('Quanto costa?', 'Su preventivo: contano città, date, ore e lingue. Durante ISE e MWC Barcellona è piena: prima scrivi, più scelta hai.'),
            array('Lavorate anche fuori da Madrid e Barcellona?', 'Sì: Valencia, Siviglia, Bilbao, Malaga e altre città.'),
        )),
    ),
    'hostess-fiere-monaco-di-baviera' => array(
        'it' => array('Esponi a Monaco di Baviera?', array(
            array('Le hostess sono del posto?', 'Cerchiamo prima chi vive in Germania. Per le fiere più grandi può arrivare personale da altri Paesi europei: la trasferta è già nel preventivo.'),
            array('Serve per forza il tedesco?', 'Dipende dai tuoi visitatori. Con buyer internazionali spesso basta l\'inglese; per il pubblico tedesco meglio almeno una persona che parla tedesco.'),
            array('Chi gestisce contratti e compensi?', 'TOAgency. Un referente in italiano, una sola fattura.'),
            array('Quanto costa?', 'Su preventivo: contano date, ore, lingue ed eventuale trasferta. Se hai già un budget, indicalo.'),
            array('Quanto prima bisogna muoversi?', 'Appena hai lo stand: nei giorni di fiera si riempiono anche gli hotel, e per chi arriva da fuori incidono sul costo.'),
        )),
    ),
    'hostess-cannes-francia' => array(
        'it' => array('Hai uno stand o un evento a Cannes?', array(
            array('Il personale è della zona?', 'Cerchiamo prima in Costa Azzurra, poi nel resto della Francia. Se serve una trasferta, la trovi già nel preventivo.'),
            array('Che lingue parlano?', 'Francese e inglese. Italiano, spagnolo o altre lingue su richiesta.'),
            array('Lavorate anche fuori dal Palais?', 'Sì: spiagge, hotel, yacht, ville e cene private. Dicci luogo e orari, anche serali.'),
            array('Quanto costa?', 'Hostess e steward a partire da €369 a persona per 6 ore e €419 per 8 ore (+ IVA solo per clienti italiani soggetti). Contratti e contributi francesi già compresi.'),
            array('Quando conviene prenotare?', 'Il prima possibile: durante MIPIM, Festival e Cannes Lions tutti cercano personale negli stessi giorni.'),
        )),
    ),
    'hostess-montecarlo' => array(
        'it' => array('Hai un evento a Montecarlo?', array(
            array('Da dove arriva il personale?', 'Cerchiamo prima tra chi vive vicino, in Costa Azzurra e nella Riviera italiana. Se serve una trasferta, la trovi già nel preventivo.'),
            array('Che lingue parlano?', 'Francese e inglese. Italiano, russo, arabo o altre lingue su richiesta.'),
            array('Per quali eventi?', 'Stand, hospitality, yacht, gala, inaugurazioni e presentazioni di marca.'),
            array('Chi gestisce contratti e compensi?', 'TOAgency. Un referente in italiano, una sola fattura.'),
            array('Quando conviene prenotare?', 'Per Gran Premio e Yacht Show il prima possibile: in quei giorni la richiesta è molto alta.'),
        )),
    ),
);
if (!isset($ee_testi[$ee_slug][$ee_lang])) return;

// nome, luogo IT, luogo ES, data IT, data ES, ultimo giorno, slug IT della pagina fiera se esiste
$ee_fiere = array(
    'hostess-regno-unito' => array(
        array('Spring Fair', 'Birmingham', 'Birmingham', '7–10 febbraio', '7–10 de febrero', '2027-02-10', ''),
        array('London Tech Week', 'Londra', 'Londres', '7–11 giugno', '7–11 de junio', '2027-06-11', ''),
        array('WTM London', 'Londra', 'Londres', '2–4 novembre', '2–4 de noviembre', '2027-11-04', 'hostess-wtm-londra'),
    ),
    'hostess-francia' => array(
        array('Maison&Objet', 'Parigi', 'París', '14–18 gennaio', '14–18 de enero', '2027-01-18', 'hostess-maison-objet-parigi'),
        array('Sirha', 'Lione', 'Lyon', '21–25 gennaio', '21–25 de enero', '2027-01-25', ''),
        array('MIPIM', 'Cannes', 'Cannes', '16–19 marzo', '16–19 de marzo', '2027-03-19', 'hostess-mipim-cannes'),
        array('Paris Air Show', 'Parigi', 'París', '14–20 giugno', '14–20 de junio', '2027-06-20', ''),
        array('VivaTech', 'Parigi', 'París', '16–19 giugno', '16–19 de junio', '2027-06-19', 'hostess-vivatech-parigi'),
        array('Maison&Objet', 'Parigi', 'París', '9–13 settembre', '9–13 de septiembre', '2027-09-13', 'hostess-maison-objet-parigi'),
    ),
    'hostess-spagna' => array(
        array('ICE', 'Barcellona', '', '18–20 gennaio', '', '2027-01-20', 'hostess-ice-barcellona'),
        array('FITUR', 'Madrid', '', '20–24 gennaio', '', '2027-01-24', ''),
        array('ISE', 'Barcellona', '', '2–5 febbraio', '', '2027-02-05', 'hostess-ise-barcellona'),
        array('MWC', 'Barcellona', '', '1–4 marzo', '', '2027-03-04', 'hostess-mwc-barcellona'),
    ),
    'hostess-fiere-monaco-di-baviera' => array(
        array('BAU', 'Messe München', '', '11–15 gennaio', '', '2027-01-15', ''),
        array('transport logistic', 'Messe München', '', '26–29 aprile', '', '2027-04-29', ''),
        array('automatica', 'Messe München', '', '22–25 giugno', '', '2027-06-25', ''),
        array('IAA Mobility', 'Messe München e centro città', '', '7–12 settembre', '', '2027-09-12', ''),
        array('EXPO REAL', 'Messe München', '', '4–6 ottobre', '', '2027-10-06', ''),
    ),
    'hostess-cannes-francia' => array(
        array('MIPIM', 'Palais des Festivals', '', '16–19 marzo', '', '2027-03-19', 'hostess-mipim-cannes'),
        array('Festival di Cannes', 'Palais des Festivals', '', '11–22 maggio', '', '2027-05-22', ''),
        array('Cannes Lions', 'Palais des Festivals', '', '21–25 giugno', '', '2027-06-25', 'hostess-cannes-lions'),
        array('Yachting Festival', 'Vieux Port e Port Canto', '', 'settembre', '', '2027-09-30', ''),
    ),
    'hostess-montecarlo' => array(
        array('Top Marques Monaco', 'Grimaldi Forum', '', '5–9 maggio', '', '2027-05-09', ''),
        array('Gran Premio di Monaco', 'Circuito cittadino', '', '3–6 giugno', '', '2027-06-06', ''),
        array('Monaco Yacht Show', 'Port Hercule', '', 'settembre', '', '2027-09-30', 'hostess-monaco-yacht-show'),
    ),
);

$ee_ui = array(
    'it' => array('f' => 'Fiere & Eventi 2027', 'q' => 'Domande Frequenti', 'c' => 'Richiedi preventivo', 'a' => 'Altre Destinazioni'),
    'es' => array('f' => 'Ferias y Eventos 2027', 'q' => 'Preguntas Frecuentes', 'c' => 'Solicitar presupuesto', 'a' => 'Otros Destinos'),
);
$ee_u = $ee_ui[$ee_lang];
$ee_es = ($ee_lang === 'es');
list($ee_h, $ee_faq) = $ee_testi[$ee_slug][$ee_lang];
$ee_url = function ($slug) use ($ee_lang) { return ($slug && function_exists('toa_rete_url_slug')) ? toa_rete_url_slug($slug, $ee_lang) : ''; };
$ee_oggi = wp_date('Y-m-d');
$ee_list = array_filter($ee_fiere[$ee_slug], function ($f) use ($ee_oggi) { return $f[5] >= $ee_oggi; });
$ee_items = array_map(function ($x) use ($ee_lang) {
    return array('q' => array($ee_lang => $x[0]), 'a' => array($ee_lang => $x[1]));
}, $ee_faq);

// Pagine sorelle: solo quelle pubblicate nella lingua corrente
$ee_sorelle = array();
foreach (array(
    'hostess-regno-unito' => array('Regno Unito', 'Reino Unido'),
    'hostess-francia' => array('Francia', 'Francia'),
    'hostess-spagna' => array('Spagna', 'España'),
    'hostess-fiere-monaco-di-baviera' => array('Monaco di Baviera', 'Múnich'),
    'hostess-cannes-francia' => array('Cannes', 'Cannes'),
    'hostess-montecarlo' => array('Montecarlo', 'Montecarlo'),
) as $ee_s => $ee_n) {
    if ($ee_s !== $ee_slug && ($ee_l = $ee_url($ee_s))) $ee_sorelle[] = array($ee_l, $ee_n[$ee_es ? 1 : 0]);
}
?>
<section class="toa-estero" aria-label="<?php echo esc_attr($ee_h); ?>">
  <style>
    .toa-estero{max-width:1100px;margin:48px auto;padding:28px 32px;border:1px solid #111;background:#fff;color:#111}
    .toa-estero__h{font-size:26px;line-height:1.2;margin:0 0 20px;color:#111}
    .toa-estero__grid{display:grid;grid-template-columns:1fr 1.3fr;gap:36px}
    .toa-estero h3{font-size:13px;letter-spacing:.08em;text-transform:uppercase;color:#555;margin:0 0 6px}
    .toa-estero__t{width:100%;border-collapse:collapse;font-size:15px}
    .toa-estero__t td{padding:11px 8px 11px 0;border-bottom:1px solid #E6E6E1;vertical-align:top}
    .toa-estero__t td:last-child{text-align:right;white-space:nowrap;padding-right:0}
    .toa-estero__t a{color:#111;font-weight:700}
    .toa-estero__t small{display:block;color:#555}
    .toa-estero .toa-faq{margin:0}
    .toa-estero .toa-faq details{padding:12px 0}
    .toa-estero .toa-faq summary{display:flex;justify-content:space-between;gap:12px;font-size:16px}
    .toa-estero__cta{display:inline-block;margin:20px 0 0;padding:12px 22px;background:#111;color:#fff;font-weight:700;text-decoration:none}
    .toa-estero__p{display:flex;flex-wrap:wrap;gap:10px;margin:6px 0 0;padding:0;list-style:none}
    .toa-estero__p a{display:inline-block;border:1px solid #111;padding:8px 14px;color:#111;text-decoration:none;font-size:14px}
    .toa-estero__p a:hover{background:#111;color:#fff}
    .toa-estero__a{margin-top:28px}
    @media(max-width:768px){.toa-estero{margin:32px 16px;padding:20px}.toa-estero__h{font-size:21px}.toa-estero__grid{grid-template-columns:1fr;gap:28px}}
  </style>
  <h2 class="toa-estero__h"><?php echo esc_html($ee_h); ?></h2>
  <div class="toa-estero__grid">
    <div>
      <?php if ($ee_list): ?>
      <h3><?php echo esc_html($ee_u['f']); ?></h3>
      <table class="toa-estero__t"><tbody>
        <?php foreach ($ee_list as $f): $ee_l = $ee_url($f[6]); ?>
        <tr><td><?php if ($ee_l): ?><a href="<?php echo esc_url($ee_l); ?>"><?php echo esc_html($f[0]); ?></a><?php else: ?><strong><?php echo esc_html($f[0]); ?></strong><?php endif; ?><small><?php echo esc_html($f[$ee_es ? 2 : 1]); ?></small></td><td><?php echo esc_html($f[$ee_es ? 4 : 3]); ?></td></tr>
        <?php endforeach; ?>
      </tbody></table>
      <?php endif; ?>
      <a class="toa-estero__cta" href="#toa-form-anchor"><?php echo esc_html($ee_u['c']); ?></a>
    </div>
    <div>
      <h3><?php echo esc_html($ee_u['q']); ?></h3>
      <?php toa_component('toa-faq', array('toafaq_items' => $ee_items)); ?>
    </div>
  </div>
  <?php if ($ee_sorelle): ?>
  <div class="toa-estero__a">
    <h3><?php echo esc_html($ee_u['a']); ?></h3>
    <ul class="toa-estero__p"><?php foreach ($ee_sorelle as $p): ?><li><a href="<?php echo esc_url($p[0]); ?>"><?php echo esc_html($p[1]); ?></a></li><?php endforeach; ?></ul>
  </div>
  <?php endif; ?>
</section>
