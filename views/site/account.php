<?php echo page_hero('Your account', 'My', 'Account', 'strip'); ?>
<section class="page-body">
  <div class="container">
    <div class="card card--wide card--overlap">
      <?php require __DIR__ . '/../partials/flashes.php'; ?>
      <h3>Update Info</h3>
      <form method="post" action="<?= e(url('/account')) ?>"><?= csrf_field() ?>
        <div class="form-field"><label for="ac-name">Name</label><input id="ac-name" name="name" type="text" maxlength="50" value="<?= e(old('name', (string) $user['name'])) ?>" required></div>
        <div class="form-field"><label for="ac-pw">Password</label><input id="ac-pw" name="password" type="password" maxlength="32" placeholder="Leave blank to keep current password"></div>
        <div class="form-row">
          <div class="form-field"><label for="ac-email">Email</label><input id="ac-email" name="email" type="email" maxlength="150" value="<?= e(old('email', (string) $user['email'])) ?>" required></div>
          <div class="form-field"><label for="ac-phone">Phone Number</label><input id="ac-phone" name="phone_number" type="text" maxlength="20" value="<?= e(old('phone_number', (string) $user['phone_number'])) ?>" required></div>
        </div>
        <div class="form-field"><label for="ac-address">Address</label><input id="ac-address" name="address" type="text" maxlength="200" value="<?= e(old('address', (string) $user['address'])) ?>" required></div>
        <div class="form-actions"><button class="btn" type="submit">Update</button></div>
      </form>
      <h3>Your Orders</h3>
<?php if ($orders === []): ?>
      <p>You have no orders yet.</p>
<?php else: ?>
      <div class="table-scroll">
        <table class="table">
          <thead><tr><th>Order ID</th><th>Address</th><th>Order Date</th><th>Status</th><th class="num">Total</th><th></th></tr></thead>
          <tbody>
<?php foreach ($orders as $o): ?>
            <tr>
              <td>#<?= e($o['id']) ?></td>
              <td><?= e($o['address']) ?></td>
              <td><?= e($o['order_date']) ?></td>
              <td><?= e($o['status']) ?></td>
              <td class="num"><?= e(money((int) $o['total_money'])) ?></td>
              <td><a href="<?= e(url('/orders/' . (int) $o['id'])) ?>">Detail</a></td>
            </tr>
<?php endforeach; ?>
          </tbody>
        </table>
      </div>
<?php endif; ?>
    </div>
  </div>
</section>
