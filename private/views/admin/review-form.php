<?php
/** Add or edit a review. Vars: $id (?int), $row, $errors */
use App\Admin\ReviewController;
use App\Core\Reviews;
use App\Core\View;

$field = fn (string $name, string $label, string $type, array $opt = [], mixed $value = null) => View::partial('admin/partials/field', [
    'name' => $name, 'label' => $label, 'type' => $type, 'opt' => $opt, 'value' => $value ?? ($row[$name] ?? ''), 'error' => $errors[$name] ?? null, 'lists' => [],
]);
$sources = array_combine(Reviews::SOURCES, Reviews::SOURCES);
if (!empty($row['source']) && !isset($sources[$row['source']])) {
    $sources = [$row['source'] => $row['source']] + $sources;
}
$sources = ['' => 'Not shown'] + $sources;
?>
<form method="post" action="<?= e(admin_url('reviews/' . ($id ? $id . '/edit' : 'new'))) ?>" class="form" data-dirty>
  <?= csrf_field() ?>
  <div class="page-actions sticky-actions">
    <a class="btn btn-light btn-sm" href="<?= e(admin_url('reviews')) ?>"><?= icon('arrow-left', 15) ?> Reviews</a>
    <span class="spacer"></span>
    <button class="btn btn-primary" type="submit"><?= icon('check', 16) ?> Save</button>
  </div>
  <?php if (!$id): ?><div class="alert alert-info">Add only real reviews, in the guest's own words (for example from WhatsApp or Google), and with their permission.</div><?php endif; ?>
  <div class="edit-layout">
    <div class="stack">
      <section class="card">
        <?= $field('rating', 'Stars', 'select', ['choices' => ['5' => '★★★★★ 5', '4' => '★★★★ 4', '3' => '★★★ 3', '2' => '★★ 2', '1' => '★ 1', '' => 'No rating']], (string) ($row['rating'] ?? '')) ?>
        <?= $field('author', 'Guest name', 'text', ['required' => true]) ?>
        <?= $field('origin', 'Location (city / country)', 'text', ['placeholder' => 'Mumbai, India']) ?>
        <?= $field('quote', 'Review', 'textarea', ['rows' => 8, 'required' => true, 'help' => 'When you edit a guest\'s review, fix spelling only and keep the meaning.']) ?>
      </section>
      <section class="card">
        <?= $field('reply', 'Your public reply (optional)', 'textarea', ['rows' => 4, 'placeholder' => 'Thank you for visiting us…', 'help' => 'Shown under the review on the reviews page.']) ?>
      </section>
    </div>
    <aside class="stack">
      <section class="card">
        <?= $field('status', 'Status', 'select', ['choices' => ReviewController::TABS]) ?>
        <div class="field<?= isset($errors['date']) ? ' has-error' : '' ?>"><label for="f_date">Review date</label><input id="f_date" type="date" name="date" max="<?= date('Y-m-d') ?>" value="<?= e(substr((string) ($row['created_at'] ?? ''), 0, 10) ?: date('Y-m-d')) ?>"><?php if (isset($errors['date'])): ?><em class="err"><?= e($errors['date']) ?></em><?php endif; ?></div>
        <?= $field('visit', 'Safari month', 'text', ['placeholder' => 'November 2026']) ?>
        <?= $field('source', 'Where it came from', 'select', ['choices' => $sources]) ?>
        <?= $field('email', 'Guest email (never shown)', 'text') ?>
        <?= $field('sort_order', 'Order on the homepage', 'number', ['help' => 'Lower numbers come first. Reviews with the same number: newest first.']) ?>
      </section>
      <?php if ($id && ReviewController::canDelete()): ?>
      <section class="card"><button class="btn btn-danger-ghost btn-block" type="submit" form="del-form" data-confirm="Delete this review permanently?"><?= icon('trash', 15) ?> Delete review</button></section>
      <?php endif; ?>
    </aside>
  </div>
</form>
<?php if ($id && ReviewController::canDelete()): ?><form id="del-form" method="post" action="<?= e(admin_url('reviews/' . $id . '/delete')) ?>"><?= csrf_field() ?></form><?php endif; ?>
