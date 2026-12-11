<?php
ob_start();
?>
<div class="card card--narrow">
  <?php flash('success', 'Saved successfully.'); flash('error', 'Something went wrong.'); require __DIR__ . '/../partials/flashes.php'; ?>
  <form method="post" action="#"><?= csrf_field() ?>
    <div class="form-row">
      <div class="form-field"><label for="sg-first">First name</label><input id="sg-first" type="text"></div>
      <div class="form-field"><label for="sg-last">Last name</label><input id="sg-last" type="text"></div>
    </div>
    <div class="form-field"><label for="sg-email">Email</label><input id="sg-email" type="email"></div>
    <div class="form-field"><label for="sg-pw">Password</label><input id="sg-pw" type="password"></div>
    <div class="form-field">
      <label for="sg-sel">Payment</label>
      <select id="sg-sel"><option>Cash</option><option>VNPay</option></select>
    </div>
    <div class="form-field">
      <label>Gender</label>
      <div class="radio-group">
        <label><input type="radio" name="sg-g" checked> Female</label>
        <label><input type="radio" name="sg-g"> Male</label>
      </div>
    </div>
    <div class="form-field"><label for="sg-msg">Message</label><textarea id="sg-msg"></textarea></div>
    <div class="form-actions"><button class="btn" type="button">Send</button></div>
  </form>
</div>
<?php
$slot = (string) ob_get_clean();
echo page_hero("We'd love to hear from you", 'Send Us', 'Feedback', 'full', $slot);
echo page_hero('Almost there', 'Your', 'Cart', 'strip');
?>
<section class="page-body">
  <div class="container">
    <div class="card card--wide card--overlap">
      <div class="table-scroll">
        <table class="table">
          <thead><tr><th></th><th>Product</th><th class="num">Qty</th><th class="num">Price</th><th class="num">Total</th><th></th></tr></thead>
          <tbody>
            <tr>
              <td><img class="table__thumb" src="<?= e(url('images/choux%201.jpg')) ?>" alt=""></td>
              <td>Choux cream</td><td class="num">2</td><td class="num"><?= e(money(35000)) ?></td><td class="num"><?= e(money(70000)) ?></td>
              <td><button class="btn-link-danger" type="button">Remove</button></td>
            </tr>
            <tr>
              <td><img class="table__thumb" src="<?= e(url('images/eclair%201.jpg')) ?>" alt=""></td>
              <td>Eclair</td><td class="num">3</td><td class="num"><?= e(money(20000)) ?></td><td class="num"><?= e(money(60000)) ?></td>
              <td><button class="btn-link-danger" type="button">Remove</button></td>
            </tr>
          </tbody>
        </table>
      </div>
      <div class="form-actions">
        <p class="total">Total: <strong><?= e(money(130000)) ?></strong></p>
        <button class="btn" type="button">Checkout</button>
      </div>
    </div>
  </div>
</section>
