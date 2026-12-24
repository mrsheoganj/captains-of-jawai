<div class="form-success" data-form-success role="status" hidden>
  <h3></h3><p></p><p class="mono" data-code></p>
  <?php if (whatsapp_link()): ?><a class="btn btn-whatsapp" href="<?= e(whatsapp_link()) ?>" target="_blank" rel="noopener" data-wa-after><?= icon('whatsapp', 18) ?> Continue on WhatsApp</a><?php endif; ?>
</div>
