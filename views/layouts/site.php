<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($title) ?></title>

    <link rel="shortcut icon" href="<?= e(url('images/favicon.svg')) ?>" type="image/svg+xml">
    <link rel="stylesheet" href="<?= e(asset('css/bakery.css')) ?>">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500&family=Rubik:wght@400;500;600;700&family=Shadows+Into+Light&display=swap" rel="stylesheet">
    <link rel="preload" as="image" href="<?= e(url('images/hero%20background%202.jpg')) ?>" media="(min-width: 768px)">
</head>

<body>
<?php require __DIR__ . '/../partials/site-header.php'; ?>
<?php require __DIR__ . '/../partials/flashes.php'; ?>
<?= $content ?>
<?php require __DIR__ . '/../partials/site-footer.php'; ?>
</body>
</html>
