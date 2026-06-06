<?php require APP_ROOT . '/views/partials/header.php'; ?>
<div class="login-page">
  <form class="login-card" method="post" action="<?= e(route_url('auth/login')) ?>">
    <?= CSRF::field() ?>
    <h1>ClinicDesk</h1>
    <p>Sign in to your clinic dashboard.</p>
    <?php require APP_ROOT . '/views/partials/alerts.php'; ?>
    <label>Email<input class="input" type="email" name="email" required></label>
    <label>Password<input class="input" type="password" name="password" required></label>
    <button class="btn" type="submit">Login</button>
    <p><small>Default admin: admin@clinic.local / Admin@1234</small></p>
  </form>
</div>
<?php require APP_ROOT . '/views/partials/footer.php'; ?>
