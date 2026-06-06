<?php require APP_ROOT . '/views/partials/header.php'; ?>
<div class="layout">
<?php require APP_ROOT . '/views/partials/sidebar.php'; ?>
<main class="main">
<?php require APP_ROOT . '/views/partials/navbar.php'; ?>
<section class="content">
<?php require APP_ROOT . '/views/partials/alerts.php'; ?>
<form class="card" method="post" enctype="multipart/form-data" action="<?= e(route_url('doctor/prescriptions/create')) ?>">
<?= CSRF::field() ?>
<label>Appointment<select name="appointment_id" required><?php foreach($appointments as $a): ?><option value="<?= e($a['id']) ?>"><?= e(($a['patient_name'] ?? 'Patient') . ' - ' . $a['appointment_date'] . ' ' . substr($a['appointment_time'],0,5)) ?></option><?php endforeach; ?></select></label>
<label>Diagnosis<textarea name="diagnosis" required></textarea></label>
<label>Medications<textarea name="medications" required></textarea></label>
<label>Notes<textarea name="notes"></textarea></label>
<label>Prescription file<input class="input" type="file" name="prescription_file" accept="application/pdf"></label>
<button class="btn">Save prescription</button>
</form>
</section>
</main>
</div>
<?php require APP_ROOT . '/views/partials/footer.php'; ?>
