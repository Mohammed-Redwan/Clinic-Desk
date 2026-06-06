<?php require APP_ROOT . '/views/partials/header.php'; ?>
<div class="layout">
<?php require APP_ROOT . '/views/partials/sidebar.php'; ?>
<main class="main">
<?php require APP_ROOT . '/views/partials/navbar.php'; ?>
<section class="content">
<?php require APP_ROOT . '/views/partials/alerts.php'; ?><div class="card"><a class="btn success" href="<?= e(route_url('doctor/prescriptions/create')) ?>">Add prescription</a></div><table class="table"><tr><th>Patient</th><th>Doctor</th><th>Diagnosis</th><th>Created</th><th>File</th></tr>
<?php foreach($prescriptions as $p): ?><tr><td><?= e($p['patient_name'] ?? '') ?></td><td><?= e($p['doctor_name'] ?? '') ?></td><td><?= e($p['diagnosis'] ?? '') ?></td><td><?= e($p['created_at']) ?></td><td><?php if(!empty($p['file_path'])): ?><a class="btn secondary" href="<?= e(route_url('prescriptions/download',['id'=>$p['id']])) ?>">Download</a><?php endif; ?></td></tr><?php endforeach; ?></table></section>
</main>
</div>
<?php require APP_ROOT . '/views/partials/footer.php'; ?>
