<?php require APP_ROOT . '/views/partials/header.php'; ?>
<div class="layout">
<?php require APP_ROOT . '/views/partials/sidebar.php'; ?>
<main class="main">
<?php require APP_ROOT . '/views/partials/navbar.php'; ?>
<section class="content">
<?php require APP_ROOT . '/views/partials/alerts.php'; ?><form class="card" method="post" enctype="multipart/form-data" action="<?= e(route_url('profile')) ?>">
<?= CSRF::field() ?>
<label>Name<input class="input" name="name" required value="<?= e($user['name']) ?>"></label>
<label>Email<input class="input" disabled value="<?= e($user['email']) ?>"></label>
<label>Phone<input class="input" name="phone" value="<?= e($user['phone']) ?>"></label>
<label>New password<input class="input" type="password" name="password"></label>
<label>Avatar<input class="input" type="file" name="avatar"></label>
<button class="btn">Update profile</button>
</form></section>
</main>
</div>
<?php require APP_ROOT . '/views/partials/footer.php'; ?>
