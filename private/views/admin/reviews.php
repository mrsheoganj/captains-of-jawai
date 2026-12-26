<?php
use App\Admin\ReviewController;
use App\Core\Auth;

$canEdit = Auth::can('reviews', 'edit');
$canDelete = in_array(Auth::role(), ['super_admin', 'manager'], true);
$stars = fn ($n) => $n ? str_repeat('★', (int) $n) . str_repeat('☆', 5 - (int) $n) : '';
?>
<div class="page-actions">
  <p class="muted"><?= (int) $stats['total'] ?> on the website<?php if ($stats['rated']): ?>, average <strong><?= e(number_format($stats['average'], 1)) ?> ★</strong><?php endif; ?>. Only approved reviews are shown to visitors.</p>
  <span class="spacer"></span>
  <form class="search inline" method="get"><?= icon('search', 16) ?><input type="search" name="q" value="<?= e($q) ?>" placeholder="Search reviews" aria-label="Search reviews"></form>
  <?php if ($canEdit): ?><a class="btn btn-primary" href="<?= e(admin_url('reviews/new')) ?>"><?= icon('plus', 16) ?> Add review</a><?php endif; ?>
</div>
<details class="card review-share">
  <summary><?= icon('link', 16) ?> Links and QR code to share with guests</summary>
  <div class="review-share-in">
    <div>
      <?php foreach (['/write-a-review/' => 'Write a review (send this to guests)', '/reviews/' => 'All reviews'] as $u => $l): ?>
      <div class="field"><label><?= e($l) ?></label><div class="copy-row"><input readonly value="<?= e(abs_url($u)) ?>" aria-label="<?= e($l) ?>"><button class="btn btn-light" type="button" data-copy="<?= e(abs_url($u)) ?>"><?= icon('copy', 15) ?> <span>Copy</span></button><a class="btn btn-light" href="<?= e($u) ?>" target="_blank" rel="noopener"><?= icon('external', 15) ?> Open</a></div></div>
      <?php endforeach; ?>
      <a class="btn btn-light" target="_blank" rel="noopener" href="https://wa.me/?text=<?= e(rawurlencode('Thank you for coming on safari with ' . setting('site_name') . '! Would you share a few honest words about your experience? It takes about a minute: ' . abs_url('/write-a-review/'))) ?>"><?= icon('whatsapp', 16) ?> Send on WhatsApp</a>
    </div>
    <div class="review-qr"><img src="<?= asset('img/review-qr.png') ?>" width="150" height="150" alt="QR code that opens the write a review page"><a class="btn btn-light btn-sm" href="<?= asset('img/review-qr.png') ?>" download="captains-of-jawai-review-qr.png"><?= icon('download', 14) ?> Download to print</a></div>
  </div>
</details>
<?php if ($q !== ''): ?>
<p class="muted">Results for “<?= e($q) ?>”: <?= count($rows) ?> · <a href="<?= e(admin_url('reviews')) ?>">Clear search</a></p>
<?php else: ?>
<div class="tabs-scroll">
  <?php foreach (ReviewController::TABS as $k => $label): ?>
  <a class="tab<?= $tab === $k ? ' is-active' : '' ?>" href="?tab=<?= e($k) ?>"><?= e($label) ?> <b><?= $counts[$k] ?? 0 ?></b></a>
  <?php endforeach; ?>
</div>
<?php endif; ?>
<div class="review-list">
<?php foreach ($rows as $r): ?>
  <article class="card review-item">
    <div class="review-head">
      <div>
        <strong><?= e($r['author']) ?></strong><?php if ($r['origin']): ?> <span class="muted">· <?= e($r['origin']) ?></span><?php endif; ?>
        <?php if ($r['rating']): ?><div class="review-stars" aria-label="<?= (int) $r['rating'] ?> out of 5 stars"><?= $stars($r['rating']) ?></div><?php endif; ?>
      </div>
      <div class="muted small" style="text-align:right">
        <?= $r['created_at'] ? e(fmt_date($r['created_at'], 'j M Y, H:i')) : '' ?>
        <?php if ($q !== ''): ?><br><?= e(ReviewController::TABS[$r['status']] ?? $r['status']) ?><?php endif; ?>
        <?php if ($r['visit']): ?><br>Safari: <?= e($r['visit']) ?><?php endif; ?>
        <?php if ($r['source']): ?><br>via <?= e($r['source']) ?><?php endif; ?>
      </div>
    </div>
    <p class="review-text"><?= nl2br(e($r['quote'])) ?></p>
    <?php if (trim((string) $r['reply']) !== ''): ?><p class="review-reply"><strong>Your reply:</strong> <?= nl2br(e($r['reply'])) ?></p><?php endif; ?>
    <?php if ($r['email']): ?><p class="muted small">Email (private): <a href="mailto:<?= e($r['email']) ?>"><?= e($r['email']) ?></a></p><?php endif; ?>
    <?php if ($canEdit): ?>
    <div class="review-actions">
      <?php if ($r['status'] !== 'published'): ?>
      <form method="post" action="<?= e(admin_url('reviews/' . $r['id'] . '/approve')) ?>"><?= csrf_field() ?><button class="btn btn-primary btn-sm" type="submit"><?= icon('check', 15) ?> Approve and show</button></form>
      <?php endif; ?>
      <?php if ($r['status'] !== 'draft'): ?>
      <form method="post" action="<?= e(admin_url('reviews/' . $r['id'] . '/hide')) ?>"><?= csrf_field() ?><button class="btn btn-light btn-sm" type="submit"><?= icon('eye', 15) ?> <?= $r['status'] === 'published' ? 'Hide from website' : 'Hide' ?></button></form>
      <?php endif; ?>
      <a class="btn btn-light btn-sm" href="<?= e(admin_url('reviews/' . $r['id'] . '/edit')) ?>"><?= icon('edit', 15) ?> Edit or reply</a>
      <?php if ($canDelete): ?>
      <form method="post" action="<?= e(admin_url('reviews/' . $r['id'] . '/delete')) ?>"><?= csrf_field() ?><button class="btn btn-danger-ghost btn-sm" type="submit" data-confirm="Delete this review permanently?"><?= icon('trash', 15) ?> Delete</button></form>
      <?php endif; ?>
    </div>
    <?php endif; ?>
  </article>
<?php endforeach; ?>
<?php if (!$rows): ?><div class="card empty-state"><?= icon('star', 36) ?><p><?= $q !== '' ? 'No review matches your search.' : ($tab === 'pending' ? 'No reviews waiting. New reviews from guests appear here first.' : 'Nothing here yet.') ?></p></div><?php endif; ?>
</div>
