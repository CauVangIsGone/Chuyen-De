<?php echo page_hero('Almost there', 'Your', 'Cart', 'strip'); ?>
<section class="page-body">
  <div class="container">
    <div class="card card--wide card--overlap">
      <?php require __DIR__ . '/../partials/flashes.php'; ?>
<?php if ($lines === []): ?>
      <p class="empty-note">Your cart is empty.</p>
      <div class="form-actions"><a class="btn" href="<?= e(url('/menu')) ?>">Browse the menu</a></div>
<?php else: ?>
      <div class="table-scroll">
        <table class="table">
          <thead><tr><th></th><th>Product</th><th class="num">Qty</th><th class="num">Price</th><th class="num">Total</th><th></th></tr></thead>
          <tbody>
<?php foreach ($lines as $line): $p = $line['product']; ?>
            <tr>
              <td><img class="table__thumb" src="<?= e($p['thumbnail']) ?>" alt=""></td>
              <td><a href="<?= e(url('/product/' . (int) $p['id'])) ?>"><?= e($p['title']) ?></a></td>
              <td class="num"><?= e($line['num']) ?></td>
              <td class="num"><?= e(money((int) $p['discount'])) ?></td>
              <td class="num"><?= e(money((int) $line['total'])) ?></td>
              <td>
                <form method="post" action="<?= e(url('/cart/remove')) ?><?= csrf_field() ?>">
                  <input type="hidden" name="id" value="<?= e((int) $p['id']) ?>">
                  <button class="btn-link-danger" type="submit">Remove</button>
                </form>
              </td>
            </tr>
<?php endforeach; ?>
          </tbody>
        </table>
      </div>
      <div class="form-actions">
        <p class="total">Total: <strong><?= e(money((int) $total)) ?></strong></p>
        <a class="btn" href="<?= e(url('/checkout')) ?>">Checkout</a>
      </div>
<?php endif; ?>
    </div>
  </div>
</section>
