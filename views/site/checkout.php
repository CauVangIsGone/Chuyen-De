<?php echo page_hero('Almost done', 'Check', 'Out', 'strip'); ?>
<section class="page-body">
  <div class="container">
    <div class="card card--wide card--overlap">
      <?php require __DIR__ . '/../partials/flashes.php'; ?>
      <form method="post" action="<?= e(url('/checkout')) ?>"><?= csrf_field() ?>
        <div class="checkout-grid">
          <div>
            <h3>Shipping details</h3>
            <div class="form-field"><label for="co-name">Name</label><input id="co-name" name="fullname" type="text" maxlength="50" value="<?= e(old('fullname')) ?>" required></div>
            <div class="form-field"><label for="co-email">Email</label><input id="co-email" name="email" type="email" maxlength="150" value="<?= e(old('email')) ?>" required></div>
            <div class="form-field"><label for="co-phone">Phone Number</label><input id="co-phone" name="phone_number" type="text" maxlength="20" value="<?= e(old('phone_number')) ?>" required></div>
            <div class="form-field"><label for="co-address">Address</label><input id="co-address" name="address" type="text" maxlength="200" value="<?= e(old('address')) ?>" required></div>
            <div class="form-field"><label for="co-note">Note</label><textarea id="co-note" name="note" maxlength="1000"><?= e(old('note')) ?></textarea></div>
<?php $payment = old('payment', 'cod'); ?>
            <div class="form-field">
              <label>Payment Methods</label>
              <div class="radio-group">
                <label><input type="radio" name="payment" value="cod"<?= $payment === 'cod' ? ' checked' : '' ?>> Cash on delivery</label>
                <label><input type="radio" name="payment" value="vnpay"<?= $payment === 'vnpay' ? ' checked' : '' ?>> VNPay</label>
                <label><input type="radio" name="payment" value="momo"<?= $payment === 'momo' ? ' checked' : '' ?>> MoMo</label>
              </div>
            </div>
          </div>
          <div>
            <h3>Your order</h3>
            <div class="table-scroll">
              <table class="table">
                <thead><tr><th>Product</th><th class="num">Qty</th><th class="num">Total</th></tr></thead>
                <tbody>
<?php foreach ($lines as $line): ?>
                  <tr>
                    <td><?= e($line['product']['title']) ?></td>
                    <td class="num"><?= e($line['num']) ?></td>
                    <td class="num"><?= e(money((int) $line['total'])) ?></td>
                  </tr>
<?php endforeach; ?>
                </tbody>
              </table>
            </div>
            <div class="form-actions">
              <p class="total">Total: <strong><?= e(money((int) $total)) ?></strong></p>
              <button class="btn" type="submit">Complete order</button>
            </div>
          </div>
        </div>
      </form>
    </div>
  </div>
</section>
