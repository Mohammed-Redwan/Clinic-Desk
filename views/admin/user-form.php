<?php require APP_ROOT . '/views/partials/header.php'; ?>
<div class="layout">
<?php require APP_ROOT . '/views/partials/sidebar.php'; ?>
<main class="main">
<?php require APP_ROOT . '/views/partials/navbar.php'; ?>
<section class="content">
<?php require APP_ROOT . '/views/partials/alerts.php'; ?><form class="card" method="post" action="<?= e(route_url($user ? 'admin/users/edit' : 'admin/users/create')) ?>">
  <?= CSRF::field() ?><?php if($user): ?><input type="hidden" name="id" value="<?= e($user['id']) ?>"><?php endif; ?>
  <label>Name<input class="input" name="name" required value="<?= e($user['name'] ?? '') ?>"></label>
  <label>Email<input class="input" type="email" name="email" required value="<?= e($user['email'] ?? '') ?>"></label>
  <label>Password<input class="input" type="password" name="password" <?= $user ? '' : 'required' ?>></label>
  <label>Role<select name="role"><?php foreach(['admin','doctor','patient'] as $role): ?><option value="<?= e($role) ?>" <?= ($user['role'] ?? 'patient')===$role?'selected':'' ?>><?= e($role) ?></option><?php endforeach; ?></select></label>
  <label>Phone<input class="input" name="phone" value="<?= e($user['phone'] ?? '') ?>"></label>
  <label>Active<select name="is_active"><option value="1" <?= (int)($user['is_active'] ?? 1)===1?'selected':'' ?>>Active</option><option value="0" <?= (int)($user['is_active'] ?? 1)===0?'selected':'' ?>>Inactive</option></select></label>
  <button class="btn">Save</button>
</form></section>
</main>
</div>
<?php require APP_ROOT . '/views/partials/footer.php'; ?>
