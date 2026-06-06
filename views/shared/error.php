<?php require APP_ROOT . '/views/partials/header.php'; ?>
<div class="login-page"><div class="login-card"><h1><?= e($pageTitle ?? 'Error') ?></h1><p><?= e($message ?? 'Something went wrong.') ?></p><a class="btn" href="<?= e(route_url('dashboard')) ?>">Back to dashboard</a></div></div>
<?php require APP_ROOT . '/views/partials/footer.php'; ?>
