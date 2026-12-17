<?php
/**
 * Safari prices, exact timings, meeting point and the festive offer banner. Everything is set in
 * Settings → Enquiry Form; any value left blank is simply not shown.
 */
use App\Core\Settings;

$money = static function (string $key): string {
    $n = (int) preg_replace('/\D+/', '', (string) setting($key));
    return $n > 0 ? '₹' . number_format($n) : '';
};
$cards = [];
foreach ([['Morning safari', 'price_morning', 'safari_timing_morning', 'sun'], ['Evening safari', 'price_evening', 'safari_timing_evening', 'clock']] as [$label, $pk, $tk, $ic]) {
    $price = $money($pk);
    $timing = trim((string) setting($tk));
    if ($price !== '' || $timing !== '') {
        $cards[] = compact('label', 'price', 'timing', 'ic');
    }
}
$meeting = trim((string) setting('meeting_point'));
$until = trim((string) setting('offer_until'));
$offerOn = Settings::bool('offer_enabled') && trim((string) setting('offer_text')) !== ''
    && ($until === '' || !preg_match('/^\d{4}-\d{2}-\d{2}$/', $until) || date('Y-m-d') <= $until);
if (!$cards && $meeting === '' && !$offerOn) {
    return;
}
?>
<section class="price-strip" aria-label="Safari prices and offer">
  <div class="container">
    <?php if ($offerOn): ?>
    <div class="offer-banner">
      <span class="offer-tag"><?= e(setting('offer_title') ?: 'Offer') ?></span>
      <p><?= e(setting('offer_text')) ?></p>
      <a class="btn btn-primary btn-sm" href="/book-a-safari/">Claim the offer</a>
    </div>
    <?php endif; ?>
    <?php if ($cards): ?>
    <div class="price-grid">
      <?php foreach ($cards as $c): ?>
      <div class="price-card">
        <span class="mono"><?= e($c['label']) ?></span>
        <?php if ($c['price'] !== ''): ?><strong class="price-amount"><small>From</small> <?= e($c['price']) ?> <small>per jeep</small></strong><?php endif; ?>
        <?php if ($c['timing'] !== ''): ?><span class="price-meta"><?= icon($c['ic'], 16) ?> <?= e($c['timing']) ?></span><?php endif; ?>
      </div>
      <?php endforeach; ?>
      <?php if ($meeting !== ''): ?>
      <div class="price-card price-meet"><span class="mono">Meeting point</span><span class="price-meta"><?= icon('map-pin', 16) ?> <?= e($meeting) ?></span></div>
      <?php endif; ?>
    </div>
    <?php elseif ($meeting !== ''): ?>
    <p class="price-meta"><?= icon('map-pin', 16) ?> Meeting point: <?= e($meeting) ?></p>
    <?php endif; ?>
  </div>
</section>
