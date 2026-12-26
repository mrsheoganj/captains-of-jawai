<?php
/** Homepage guest reviews (approved only): a slider that moves by itself and by hand. Vars: $testimonials, $reviewStats */
use App\Core\View;

if (!\App\Core\Settings::bool('testimonials_enabled')) {
    return;
}
$reviews = $testimonials ?? [];
$stats = $reviewStats ?? ['total' => 0, 'rated' => 0, 'average' => 0];
?>
<section class="section reviews-home" id="reviews" aria-labelledby="reviews-title">
  <div class="container">
    <div class="section-head section-head-center reveal"><div>
      <span class="kicker">Guest reviews</span>
      <h2 class="display-2" id="reviews-title">What our guests say</h2>
      <?php if ($stats['rated'] > 1): ?><p class="rv-total"><b><?= e(number_format($stats['average'], 1)) ?></b> <span class="rv-stars" aria-hidden="true">★</span> out of 5, from <?= (int) $stats['rated'] ?> guest reviews</p><?php endif; ?></div>
    </div>
    <?php if ($reviews): ?>
    <div class="rv-slider" data-reviews data-seconds="<?= max(0, min(60, (int) setting('reviews_seconds'))) ?>" data-few="<?= min(3, count($reviews)) ?>">
      <div class="rv-track" data-rv-track tabindex="0" role="group" aria-label="Guest reviews">
        <?php foreach ($reviews as $r): ?><?= View::partial('site/partials/review-card', ['r' => $r]) ?><?php endforeach; ?>
      </div>
      <div class="rv-controls" data-rv-controls hidden>
        <button type="button" class="rv-btn" data-rv-prev aria-label="Previous review"><?= icon('chevron-left', 22) ?></button>
        <div class="rv-dots" data-rv-dots></div>
        <button type="button" class="rv-btn" data-rv-next aria-label="Next review"><?= icon('chevron-right', 22) ?></button>
        <button type="button" class="rv-pause" data-rv-pause hidden>Pause</button>
      </div>
    </div>
    <?php else: ?>
    <p class="lead-muted center">Been on safari with us? We would love to hear about it.</p>
    <?php endif; ?>
    <div class="center reviews-cta">
      <?php if ($reviews): ?><a class="btn btn-primary" href="/reviews/">Read all reviews</a><?php endif; ?>
      <a class="btn btn-outline" href="/write-a-review/"><?= icon('star', 16) ?> Write a review</a>
    </div>
  </div>
</section>
