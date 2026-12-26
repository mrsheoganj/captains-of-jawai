<?php
/** Page opened from the "new review" email. Vars: $r (?array), $link, $do, $done */
use App\Core\Auth;

$state = ['pending' => 'Waiting for approval', 'published' => 'On the website', 'draft' => 'Hidden'][$r['status'] ?? ''] ?? '';
$buttons = $r ? array_filter(['approve' => $r['status'] !== 'published' ? 'Approve and show' : '', 'hide' => $r['status'] !== 'draft' ? ($r['status'] === 'published' ? 'Hide from website' : 'Hide') : '']) : [];
if ($do === 'hide') {
    $buttons = array_reverse($buttons, true);
}
?>
<!doctype html>
<html lang="en"><head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex, nofollow"><title>Guest review · <?= e(setting('site_name')) ?></title>
<link rel="icon" href="<?= e(favicon_url()) ?>">
<style>
*{box-sizing:border-box}body{margin:0;background:#F1F4F2;color:#17201C;font:17px/1.6 'Segoe UI',system-ui,-apple-system,Roboto,Arial,sans-serif}
main{max-width:560px;margin:0 auto;padding:28px 16px 48px}.brand{display:flex;align-items:center;gap:12px;font:600 1.15rem Georgia,serif;margin-bottom:20px}.brand img{width:44px;height:44px}
.card{background:#fff;border:1px solid #E3E8E5;border-radius:12px;padding:24px}h1{font:600 1.5rem/1.3 Georgia,serif;margin:0 0 4px}.muted{color:#5E6863;font-size:.94rem;margin:0}
.stars{color:#B97F12;font-size:1.5rem;letter-spacing:3px;margin:14px 0 6px}.text{margin:0 0 18px;overflow-wrap:anywhere}.state{display:inline-block;background:#ECEFED;border-radius:99px;padding:3px 12px;font-size:.86rem;margin-top:14px}
.ok{background:#E4F1E9;border:1px solid #B9DBC7;color:#1D4D33;border-radius:10px;padding:12px 16px;margin:0 0 16px;font-weight:600}
form{display:grid;gap:10px;margin:20px 0 0}button{font:600 1.05rem inherit;font-family:inherit;min-height:54px;border-radius:8px;border:1px solid #CBD3CF;background:#fff;color:#17201C;cursor:pointer}button.main{background:#2F6B4A;border-color:#2F6B4A;color:#fff}button.main.hide{background:#46524D;border-color:#46524D}button:focus-visible,a:focus-visible{outline:3px solid #B4532A;outline-offset:2px}
.links{display:flex;flex-wrap:wrap;gap:8px 20px;margin-top:18px;font-size:.96rem}a{color:#94421F}
</style></head><body><main>
<div class="brand"><img src="<?= e(brand_logo_url()) ?>" alt=""><?= e(setting('site_name')) ?></div>
<?php if (!$r): ?>
<div class="card"><h1>This link does not work any more</h1><p>The review was deleted, or the link has expired. You can manage every review after signing in.</p>
<div class="links"><a href="/<?= e(Auth::CRM_PATH) ?>/reviews">Open reviews</a></div></div>
<?php else: ?>
<?php if ($done === 'approve' && $r['status'] === 'published'): ?><p class="ok" role="status">Approved. The review is now on your website.</p>
<?php elseif ($done === 'hide' && $r['status'] === 'draft'): ?><p class="ok" role="status">Hidden. The review is not on your website.</p><?php endif; ?>
<div class="card">
  <h1><?= e($r['author']) ?></h1>
  <p class="muted"><?= e(implode(' · ', array_filter([$r['origin'], $r['visit'] ? 'Safari: ' . $r['visit'] : '', $r['created_at'] ? fmt_date($r['created_at']) : '']))) ?></p>
  <?php if ($r['rating']): ?><div class="stars" role="img" aria-label="<?= (int) $r['rating'] ?> out of 5 stars"><?= str_repeat('★', (int) $r['rating']) . str_repeat('☆', 5 - (int) $r['rating']) ?></div><?php endif; ?>
  <p class="text"><?= nl2br(e($r['quote'])) ?></p>
  <span class="state"><?= e($state) ?></span>
  <form method="post" action="/review-approval/">
    <?php foreach ($link as $k => $v): ?><input type="hidden" name="<?= e($k) ?>" value="<?= e((string) $v) ?>"><?php endforeach; ?>
    <?php foreach ($buttons as $k => $label): ?><button type="submit" name="action" value="<?= e($k) ?>"<?= $done === '' && $k === $do ? ' class="main ' . e($k) . '"' : '' ?>><?= e($label) ?></button><?php endforeach; ?>
  </form>
</div>
<div class="links"><a href="/<?= e(Auth::CRM_PATH) ?>/reviews/<?= (int) $r['id'] ?>/edit">Edit or delete (sign in)</a><a href="/reviews/">See the reviews page</a></div>
<?php endif; ?>
</main></body></html>
