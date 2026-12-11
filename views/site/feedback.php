<?php
ob_start();
?>
<div class="card card--narrow">
  <?php require __DIR__ . '/../partials/flashes.php'; ?>
  <form method="post" action="<?= e(url('/feedback')) ?>"><?= csrf_field() ?>
    <div class="form-row">
      <div class="form-field"><label for="fb-first">First name</label><input id="fb-first" name="firstname" type="text" maxlength="30" value="<?= e(old('firstname')) ?>" required></div>
      <div class="form-field"><label for="fb-last">Last name</label><input id="fb-last" name="lastname" type="text" maxlength="30" value="<?= e(old('lastname')) ?>" required></div>
    </div>
    <div class="form-row">
      <div class="form-field"><label for="fb-email">Email</label><input id="fb-email" name="email" type="email" maxlength="250" value="<?= e(old('email')) ?>" required></div>
      <div class="form-field"><label for="fb-phone">Phone</label><input id="fb-phone" name="phone_number" type="text" maxlength="20" value="<?= e(old('phone_number')) ?>" required></div>
    </div>
    <div class="form-field"><label for="fb-subject">Subject</label><input id="fb-subject" name="subject_name" type="text" maxlength="350" value="<?= e(old('subject_name')) ?>" required></div>
    <div class="form-field"><label for="fb-note">Message</label><textarea id="fb-note" name="note" maxlength="1000" required><?= e(old('note')) ?></textarea></div>
    <div class="form-actions"><button class="btn" type="submit">Send</button></div>
  </form>
</div>
<?php
$slot = (string) ob_get_clean();
echo page_hero("We'd love to hear from you", 'Send Us', 'Feedback', 'full', $slot);
