<?php require APP_ROOT . '/views/partials/header.php'; ?>
<div class="layout">
<?php require APP_ROOT . '/views/partials/sidebar.php'; ?>
<main class="main">
<?php require APP_ROOT . '/views/partials/navbar.php'; ?>
<section class="content">
<?php require APP_ROOT . '/views/partials/alerts.php'; ?>
<div class="card">
  <form class="filters" method="get">
    <input type="hidden" name="page" value="users">
    <label>Search<input class="input" name="search" value="<?= e($_GET['search'] ?? '') ?>"></label>
    <label>Role<select name="role"><option value="">All</option><?php foreach(['admin','doctor','patient'] as $role): ?><option value="<?= e($role) ?>" <?= ($_GET['role'] ?? '')===$role?'selected':'' ?>><?= e($role) ?></option><?php endforeach; ?></select></label>
    <button class="btn">Search</button>
    <a class="btn success" href="<?= e(route_url('admin/users/create')) ?>">Add user</a>
  </form>
</div>
<table class="table"><tr><th>Name</th><th>Email</th><th>Role</th><th>Status</th><th>Actions</th></tr>
<?php foreach ($users as $u): ?>
<tr>
  <td><?= e($u['name']) ?></td><td><?= e($u['email']) ?></td><td><?= e($u['role']) ?></td><td><?= $u['is_active']?'Active':'Inactive' ?></td>
  <td class="actions">
    <a class="btn secondary" href="<?= e(route_url('admin/users/edit',['id'=>$u['id']])) ?>">Edit</a>
    <form method="post" action="<?= e(route_url('admin/users/toggle')) ?>">
      <?= CSRF::field() ?><input type="hidden" name="id" value="<?= e($u['id']) ?>">
      <button class="btn warning" data-confirm="Change account status?">Toggle</button>
    </form>
  </td>
</tr>
<?php endforeach; ?>
</table>
<?php render_pagination($paginator); ?>
</section>
</main>
</div>
<?php require APP_ROOT . '/views/partials/footer.php'; ?>
