<?php
/**
 * Short enquiry: name, phone, date and guests. Used on guides and safari pages; posts to /api/enquiry.
 * Vars: $safari (title, optional), $heading, $text
 */
use App\Controllers\ApiController;
use App\Core\Settings;
use App\Core\View;

$safari = (string) ($safari ?? '');
?>
<div class="quick-enquiry" id="enquire">
  <form class="ajax-form booking-form" method="post" action="/api/enquiry" data-ajax-form novalidate>
    <?= View::partial('site/partials/form-guard') ?>
    <input type="hidden" name="booking_type" value="<?= e($safari !== '' ? $safari : ApiController::UNDECIDED) ?>">
    <input type="hidden" name="vehicle" value="<?= Settings::bool('vehicle_shared_enabled') ? '' : 'Private gypsy' ?>">
    <h2 class="quick-title"><?= e($heading ?? 'Check your safari date') ?></h2>
    <p class="quick-text"><?= e($text ?? 'Leave your number and we will reply personally, usually within 12 hours. No payment is taken online.') ?></p>
    <div class="field-row">
      <label class="field"><span>Full name *</span><input type="text" name="full_name" required autocomplete="name"></label>
      <label class="field"><span>Phone / WhatsApp *</span><input type="tel" name="phone" required autocomplete="tel" inputmode="tel" placeholder="+91"></label>
    </div>
    <div class="field-row field-row-when">
      <label class="field"><span>Date (optional)</span><input type="date" name="travel_date" min="<?= date('Y-m-d') ?>"></label>
      <label class="field"><span>Guests</span>
        <select name="adults"><?php for ($g = 1; $g <= 12; $g++): ?><option value="<?= $g ?>"<?= $g === 2 ? ' selected' : '' ?>><?= $g ?> <?= $g === 1 ? 'guest' : 'guests' ?></option><?php endfor; ?></select>
      </label>
    </div>
    <div class="form-error" data-form-error hidden></div>
    <button class="btn btn-primary btn-block" type="submit"><span>Send my request</span></button>
    <?php if ($waNum = preg_replace('/\D+/', '', (string) setting('whatsapp_number'))): ?>
    <a class="btn btn-whatsapp btn-block" href="<?= e(whatsapp_link()) ?>" target="_blank" rel="noopener" data-wa-book="<?= e($waNum) ?>"><?= icon('whatsapp', 18) ?> Or ask on WhatsApp</a>
    <?php endif; ?>
    <p class="form-note"><?= e(setting('privacy_note')) ?> <a href="/privacy-policy/">Privacy policy</a>.</p>
  </form>
  <?= View::partial('site/partials/form-success') ?>
</div>
