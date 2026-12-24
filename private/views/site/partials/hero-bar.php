<?php
/** Slim bar under the homepage slider: headline, starting price and the two ways to enquire. Var: $h1 (bool) */
use App\Controllers\SiteController;

$price = SiteController::price();
$tag = !empty($h1) ? 'h1' : 'p';
?>
<section class="hero-bar" aria-label="Book a Jawai safari">
  <div class="container hero-bar-inner">
    <div class="hero-bar-text">
      <<?= $tag ?> class="hero-bar-title"><?= e(setting('hero_title')) ?></<?= $tag ?>>
      <p><?php if ($price !== ''): ?><strong>From <?= e($price) ?> per jeep</strong><span class="hero-bar-dot" aria-hidden="true"> · </span><?php endif; ?><span class="hero-bar-note"><?= e(setting('quickbar_text')) ?></span></p>
    </div>
    <div class="hero-bar-actions">
      <a class="btn btn-primary" href="#booking">Check your date</a>
      <?php if (whatsapp_link()): ?><a class="btn btn-outline" href="<?= e(whatsapp_link()) ?>" target="_blank" rel="noopener"><?= icon('whatsapp', 18) ?> WhatsApp us</a><?php endif; ?>
    </div>
  </div>
</section>
