<?php
/** /reviews/: every approved review. Vars: $reviews, $stats, $sort, $star, $page, $pages, $found, $seo */
use App\Core\View;

$link = function (array $change) use ($sort, $star): string {
    $q = array_filter(array_merge(['sort' => $sort === 'newest' ? '' : $sort, 'stars' => $star ?: ''], $change), fn ($v) => $v !== '' && $v !== null);
    return '/reviews/' . ($q ? '?' . http_build_query($q) : '') . '#all-reviews';
};
?>
<?= View::partial('site/partials/page-hero', ['title' => 'Guest reviews', 'kicker' => 'Reviews', 'intro' => 'What guests say about their Jawai safari with us, in their own words.', 'noMedia' => true, 'crumbs' => $seo['breadcrumbs']]) ?>
<section class="section rv-page" id="all-reviews">
  <div class="container">
    <div class="rv-summary">
      <?php if ($stats['rated']): ?>
      <div class="rv-score"><b><?= e(number_format($stats['average'], 1)) ?></b><div><span class="rv-stars" role="img" aria-label="<?= e(number_format($stats['average'], 1)) ?> out of 5 stars"><?= str_repeat('★', $full = (int) round($stats['average'])) ?><i><?= str_repeat('★', 5 - $full) ?></i></span><small><?= (int) $stats['rated'] ?> star rating<?= $stats['rated'] === 1 ? '' : 's' ?></small></div></div>
      <ul class="rv-bars">
        <?php foreach ($stats['stars'] as $n => $count): ?>
        <li><?php $row = '<span>' . $n . ' <i aria-hidden="true">★</i><span class="sr-only"> stars</span></span><span class="rv-bar"><i style="width:' . round($count / $stats['rated'] * 100) . '%"></i></span><span>' . $count . '</span>'; ?>
          <?php if ($count): ?><a href="<?= e($link(['stars' => $star === $n ? '' : $n])) ?>"<?= $star === $n ? ' aria-current="true"' : '' ?>><?= $row ?></a><?php else: ?><div><?= $row ?></div><?php endif; ?></li>
        <?php endforeach; ?>
      </ul>
      <?php endif; ?>
      <div class="rv-post">
        <h2>Been on safari with us?</h2>
        <p>Share your experience. It takes about a minute.</p>
        <a class="btn btn-primary btn-lg" href="/write-a-review/"><?= icon('star', 18) ?> Write a review</a>
      </div>
    </div>
    <?php if ($reviews): ?>
    <div class="rv-tools">
      <p><?= $star ? e($found . ' review' . ($found === 1 ? '' : 's') . ' with ' . $star . ' star' . ($star === 1 ? '' : 's')) : e($found . ' review' . ($found === 1 ? '' : 's')) ?><?php if ($star): ?> · <a href="<?= e($link(['stars' => ''])) ?>">Show all</a><?php endif; ?></p>
      <?php if ($found > 1): ?><nav aria-label="Sort reviews"><?php foreach (['newest' => 'Newest', 'highest' => 'Highest', 'lowest' => 'Lowest'] as $k => $l): ?><a href="<?= e($link(['sort' => $k === 'newest' ? '' : $k])) ?>"<?= $sort === $k ? ' aria-current="true"' : '' ?>><?= $l ?></a><?php endforeach; ?></nav><?php endif; ?>
    </div>
    <div class="rv-grid"><?php foreach ($reviews as $r): ?><?= View::partial('site/partials/review-card', ['r' => $r, 'showReply' => true]) ?><?php endforeach; ?></div>
    <?php if ($pages > 1): ?>
    <nav class="rv-pages" aria-label="Pages of reviews">
      <?php if ($page > 1): ?><a class="btn btn-outline" rel="prev" href="<?= e($link(['page' => $page > 2 ? $page - 1 : ''])) ?>">Previous</a><?php endif; ?>
      <span>Page <?= $page ?> of <?= $pages ?></span>
      <?php if ($page < $pages): ?><a class="btn btn-outline" rel="next" href="<?= e($link(['page' => $page + 1])) ?>">Next</a><?php endif; ?>
    </nav>
    <?php endif; ?>
    <?php else: ?>
    <p class="lead-muted center rv-none"><?= $star ? 'No reviews with this rating.' : 'No reviews yet. Be the first to share your Jawai safari.' ?></p>
    <?php endif; ?>
    <div class="aside-card aside-cta rv-book">
      <div><h3>Planning a Jawai safari?</h3><p>Private 4x4 safaris<?php if ($from = \App\Controllers\SiteController::price()): ?> from <?= e($from) ?> per jeep<?php endif; ?>, morning or evening.</p></div>
      <a class="btn btn-primary" href="/book-a-safari/">Book a safari</a>
    </div>
  </div>
</section>
