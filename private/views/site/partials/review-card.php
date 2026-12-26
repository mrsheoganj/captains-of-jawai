<?php
/** One guest review. Vars: $r (testimonials row), $showReply (bool) */
$words = preg_split('/\s+/u', trim((string) $r['author'])) ?: [''];
$initials = mb_strtoupper(mb_substr($words[0], 0, 1) . (count($words) > 1 ? mb_substr((string) end($words), 0, 1) : ''));
$when = $r['visit'] ? 'Safari: ' . $r['visit'] : fmt_date($r['created_at'] ?? '', 'F Y');
$meta = array_filter([$when, $r['source'] && $r['source'] !== 'Website' ? 'via ' . $r['source'] : '']);
?>
<article class="rv-card" id="review-<?= (int) $r['id'] ?>">
  <?php if ($r['rating']): ?><div class="rv-stars" role="img" aria-label="<?= (int) $r['rating'] ?> out of 5 stars"><?= str_repeat('★', (int) $r['rating']) ?><i><?= str_repeat('★', 5 - (int) $r['rating']) ?></i></div><?php endif; ?>
  <div class="rv-text" data-rv-text><p><?= nl2br(e(trim((string) $r['quote']))) ?></p></div>
  <button class="rv-more" type="button" data-rv-more aria-expanded="false" hidden>Read more</button>
  <?php if (!empty($showReply) && trim((string) ($r['reply'] ?? '')) !== ''): ?>
  <div class="rv-reply"><strong>Reply from <?= e(setting('site_name')) ?></strong><p><?= nl2br(e(trim((string) $r['reply']))) ?></p></div>
  <?php endif; ?>
  <footer class="rv-who">
    <span class="rv-avatar" aria-hidden="true"><?= e($initials) ?></span>
    <span><strong><?= e($r['author']) ?></strong><?php if ($r['origin']): ?><small><?= e($r['origin']) ?></small><?php endif; ?><?php if ($meta): ?><small class="rv-meta"><?= e(implode(' · ', $meta)) ?></small><?php endif; ?></span>
  </footer>
</article>
