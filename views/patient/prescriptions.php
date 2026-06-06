<?php require APP_ROOT . '/views/partials/header.php'; ?>
<div class="layout">
<?php require APP_ROOT . '/views/partials/sidebar.php'; ?>
<main class="main">
<?php require APP_ROOT . '/views/partials/navbar.php'; ?>
<section class="content">
<?php require APP_ROOT . '/views/partials/alerts.php'; ?>
<table class="table"><tr><th>Doctor</th><th>Date</th><th>Diagnosis</th><th>Download PDF</th></tr>
<?php foreach($prescriptions as $p): ?><tr><td><?= e($p['doctor_name'] ?? '') ?></td><td><?= e($p['appointment_date'] ?? '') ?></td><td><?= e(strlen($p['diagnosis']) > 80 ? substr($p['diagnosis'], 0, 80) . '...' : $p['diagnosis']) ?></td><td><?php if(!empty($p['file_path'])): ?><a class="btn secondary" href="<?= e(route_url('prescriptions/download',['id'=>$p['id']])) ?>">Download</a><?php endif; ?></td></tr><?php endforeach; ?>
</table></section>
</main>
</div>
<?php require APP_ROOT . '/views/partials/footer.php'; ?>
