<?php
/** @var bool $ok @var ?int $orderId */
echo page_hero($ok ? 'Thank you' : 'Oops', $ok ? 'Payment' : 'Payment', $ok ? 'successful' : 'failed', 'full');
?>
<section class="page-body">
  <div class="container">
    <div class="card card--wide card--overlap">
      <div class="alert <?= $ok ? 'alert--success' : 'alert--error' ?>">
        <?= $ok ? 'Payment successful' : 'Payment failed or cancelled' ?>
      </div>
<?php if ($orderId !== null): ?>
      <p>Order number: <strong>#<?= e($orderId) ?></strong></p>
      <div class="form-actions">
        <a class="btn" href="<?= e(url('/orders/' . $orderId)) ?>">View your order</a>
      </div>
<?php endif; ?>
    </div>
  </div>
</section>
