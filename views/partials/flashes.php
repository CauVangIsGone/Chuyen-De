<?php foreach (take_flashes() as $flash): ?>
  <div class="alert alert--<?= e($flash['type'] === 'success' ? 'success' : 'error') ?>"><?= e($flash['message']) ?></div>
<?php endforeach; ?>
