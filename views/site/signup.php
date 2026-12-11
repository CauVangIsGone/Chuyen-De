<?php
ob_start();
?>
<div class="card card--narrow">
  <?php require __DIR__ . '/../partials/flashes.php'; ?>
  <form method="post" action="<?= e(url('/signup')) ?><?= csrf_field() ?>">
    <div class="form-field"><label for="su-name">Name</label><input id="su-name" name="name" type="text" maxlength="50" value="<?= e(old('name')) ?>" required></div>
    <div class="form-field"><label for="su-pw">Password</label><input id="su-pw" name="password" type="password" maxlength="32" required></div>
    <div class="form-field"><label for="su-email">Email</label><input id="su-email" name="email" type="email" maxlength="150" value="<?= e(old('email')) ?>" required></div>
    <div class="form-field"><label for="su-phone">Phone Number</label><input id="su-phone" name="phone_number" type="text" maxlength="20" value="<?= e(old('phone_number')) ?>" required></div>
    <div class="form-field"><label for="su-address">Address</label><input id="su-address" name="address" type="text" maxlength="200" value="<?= e(old('address')) ?>" required></div>
    <div class="form-actions"><button class="btn" type="submit">Sign Up</button></div>
    <p class="form-alt">Already have an account? <a href="<?= e(url('/login')) ?>">Sign in</a></p>
  </form>
</div>
<?php
$slot = (string) ob_get_clean();
echo page_hero('Join us', 'Sign', 'Up', 'full', $slot);
