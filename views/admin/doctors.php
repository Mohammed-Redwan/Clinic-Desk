<?php require APP_ROOT . '/views/partials/header.php'; ?>
<div class="layout">
<?php require APP_ROOT . '/views/partials/sidebar.php'; ?>
<main class="main">
<?php require APP_ROOT . '/views/partials/navbar.php'; ?>
<section class="content">
<?php require APP_ROOT . '/views/partials/alerts.php'; ?><div class="card"><a class="btn success" href="<?= e(route_url('admin/doctors/create')) ?>">Add doctor</a></div>
<table class="table"><tr><th>Photo</th><th>Name</th><th>Email</th><th>Specialization</th><th>Fee</th><th>Days</th><th>Actions</th></tr><?php foreach($doctors as $d): ?><tr><td><?php if(!empty($d['avatar'])): ?><img class="avatar-thumb" src="<?= e(url('public/uploads/doctor_photos/' . $d['avatar'])) ?>" alt="<?= e($d['name']) ?>"><?php endif; ?></td><td><?= e($d['name']) ?></td><td><?= e($d['email']) ?></td><td><?= e($d['specialization']) ?></td><td><?= e($d['consultation_fee']) ?></td><td><?= e($d['available_days']) ?></td><td><a class="btn secondary" href="<?= e(route_url('admin/doctors/edit',['id'=>$d['id']])) ?>">Edit</a></td></tr><?php endforeach; ?></table>
<?php render_pagination($paginator); ?>
</section>
</main>
</div>
<?php require APP_ROOT . '/views/partials/footer.php'; ?>
