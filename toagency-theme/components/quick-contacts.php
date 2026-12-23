<?php
/**
 * Component: Quick Contacts
 * Usage: toa_component('quick-contacts')
 *        toa_component('quick-contacts', array('qc_talent' => true))  // pagine di talent/studenti: solo casting (ticket 950)
 */
?>
<div class="quick-contacts">
<?php if (!empty($qc_talent)): ?>
  <a href="https://wa.me/393518468516" target="_blank" rel="noopener" onclick="toaTrackContact('whatsapp','quick-contacts')">WhatsApp</a>
  <a href="mailto:internship@toagency.it" onclick="toaTrackContact('email','quick-contacts')">Email</a>
<?php else: ?>
  <a href="tel:+393517899225" onclick="toaTrackContact('phone','quick-contacts')"><?php echo _ht(array('it'=>'Chiama','en'=>'Call','fr'=>'Appeler','es'=>'Llamar')); ?></a>
  <a href="https://wa.me/393517899225" target="_blank" rel="noopener" onclick="toaTrackContact('whatsapp','quick-contacts')">WhatsApp</a>
  <a href="mailto:business@toagency.it" onclick="toaTrackContact('email','quick-contacts')">Email</a>
  <a href="<?php echo esc_url((function_exists('toa_mg_url') ? toa_mg_url('/talent-database/') : '') ?: 'https://toagency.it/talent-database/'); ?>" target="_blank" rel="noopener" onclick="toaTrackContact('database','quick-contacts')">Database</a>
<?php endif; ?>
</div>
<script>
/* Tracciamento click contatti - evento unico gtag + dataLayer + fbq (guardato per non ridefinire) */
window.toaTrackContact = window.toaTrackContact || function(channel, location){
  try {
    if (typeof gtag === 'function') {
      gtag('event', 'contact_click', {contact_channel: channel, contact_location: location || ''});
    }
    window.dataLayer = window.dataLayer || [];
    window.dataLayer.push({event: 'contact_click', contact_channel: channel, contact_location: location || ''});
    if (typeof fbq === 'function') { fbq('trackCustom', 'ContactClick', {channel: channel, location: location || ''}); }
  } catch(e){}
};
</script>
