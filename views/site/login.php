<?php
ob_start();
?>
<div class="card card--narrow">
  <?php require __DIR__ . '/../partials/flashes.php'; ?>
  <form method="post" action="<?= e(url('/login')) ?>"><?= csrf_field() ?>
    <div class="form-field"><label for="li-name">Username</label><input id="li-name" name="name" type="text" value="<?= e(old('name')) ?>" required></div>
    <div class="form-field"><label for="li-pw">Password</label><input id="li-pw" name="password" type="password" required></div>
    <div class="form-actions"><button class="btn" type="submit">Sign In</button></div>
    <p class="form-alt">No account? <a href="<?= e(url('/signup')) ?>">Sign up</a></p>
  </form>
</div>
<?php
$slot = (string) ob_get_clean();
echo page_hero('Welcome back', 'Sign', 'In', 'full', $slot);
