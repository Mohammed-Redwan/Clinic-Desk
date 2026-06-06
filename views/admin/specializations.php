<?php require APP_ROOT . '/views/partials/header.php'; ?>
<div class="layout">
<?php require APP_ROOT . '/views/partials/sidebar.php'; ?>
<main class="main">
<?php require APP_ROOT . '/views/partials/navbar.php'; ?>
<section class="content">
<?php require APP_ROOT . '/views/partials/alerts.php'; ?>
<form class="card" method="post" action="<?= e(route_url('admin/specializations/save')) ?>"><?= CSRF::field() ?><label>Name<input class="input" name="name" required></label><button class="btn">Add specialization</button></form>
<table class="table"><tr><th>Name</th><th>Action</th></tr>
<?php foreach($specializations as $s): ?><tr><td><?= e($s['name']) ?></td><td><form method="post" action="<?= e(route_url('admin/specializations/delete')) ?>"><?= CSRF::field() ?><input type="hidden" name="id" value="<?= e($s['id']) ?>"><button class="btn danger" data-confirm="Delete specialization?">Delete</button></form></td></tr><?php endforeach; ?>
</table></section>
</main>
</div>
<?php require APP_ROOT . '/views/partials/footer.php'; ?>
