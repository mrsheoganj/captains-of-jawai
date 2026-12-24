<?php
/** Small prompt inside long guides, linking to the short form below the article and to WhatsApp. */
$price = \App\Controllers\SiteController::price();
?>
<aside class="enquiry-card" aria-label="Plan your safari">
  <div>
    <strong>Planning a Jawai safari?</strong>
    <span>Private open 4x4<?= $price !== '' ? ' from ' . e($price) . ' per jeep' : '' ?>. Tell us your date and we will check it for you.</span>
  </div>
  <div class="enquiry-card-actions">
    <a class="btn btn-primary btn-sm" href="#enquire">Check your date</a>
    <?php if (whatsapp_link()): ?><a class="btn btn-outline btn-sm" href="<?= e(whatsapp_link()) ?>" target="_blank" rel="noopener"><?= icon('whatsapp', 16) ?> WhatsApp</a><?php endif; ?>
  </div>
</aside>
