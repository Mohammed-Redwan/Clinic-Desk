<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e(APP_NAME) ?> | <?= e($pageTitle ?? 'Dashboard') ?></title>
  <?php if (is_file(APP_ROOT . '/public/assets/adminlte/css/adminlte.min.css')): ?>
  <link rel="stylesheet" href="<?= e(url('public/assets/adminlte/css/adminlte.min.css')) ?>">
  <?php endif; ?>
  <link rel="stylesheet" href="<?= e(url('public/assets/css/app.css')) ?>">
</head>
<body>
