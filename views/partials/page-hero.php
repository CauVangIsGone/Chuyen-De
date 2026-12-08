<?php /** @var string $script @var string $title @var string $titleAccent @var string $variant @var string $slot */ ?>
<section class="page-hero<?= $variant === 'strip' ? ' page-hero--strip' : '' ?>">
  <div class="container">
    <p class="page-hero__script"><?= e($script) ?></p>
    <h1 class="page-hero__title"><?= e($title) ?><?php if ($titleAccent !== ''): ?> <span class="span"><?= e($titleAccent) ?></span><?php endif; ?></h1>
    <?= $slot ?>
  </div>
</section>
