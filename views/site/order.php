<?php echo page_hero('Your order', 'Order', '#' . (int) $order['id'], 'strip'); ?>
<section class="page-body">
  <div class="container">
    <div class="card card--wide card--overlap">
      <?php require __DIR__ . '/../partials/flashes.php'; ?>
      <dl class="order-meta">
        <div><dt>Name:</dt><dd><?= e($order['fullname']) ?></dd></div>
        <div><dt>Email:</dt><dd><?= e($order['email']) ?></dd></div>
        <div><dt>Phone Number:</dt><dd><?= e($order['phone_number']) ?></dd></div>
        <div><dt>Address:</dt><dd><?= e($order['address']) ?></dd></div>
<?php if (trim((string) $order['note']) !== ''): ?>
        <div><dt>Note:</dt><dd><?= e($order['note']) ?></dd></div>
<?php endif; ?>
        <div><dt>Date:</dt><dd><?= e($order['order_date']) ?></dd></div>
        <div><dt>Status:</dt><dd><?= e($order['status']) ?></dd></div>
      </dl>
      <div class="table-scroll">
        <table class="table">
          <thead><tr><th>Product</th><th class="num">Qty</th><th class="num">Price</th><th class="num">Total</th></tr></thead>
          <tbody>
<?php foreach ($lines as $line): ?>
            <tr>
              <td><?= e($line['title']) ?></td>
              <td class="num"><?= e($line['num']) ?></td>
              <td class="num"><?= e(money((int) $line['price'])) ?></td>
              <td class="num"><?= e(money((int) $line['total_money'])) ?></td>
            </tr>
<?php endforeach; ?>
          </tbody>
        </table>
      </div>
      <div class="form-actions">
        <p class="total">Total: <strong><?= e(money((int) $order['total_money'])) ?></strong></p>
        <a class="btn" href="<?= e(url('/menu')) ?>">Back to menu</a>
      </div>
    </div>
  </div>
</section>
