<?php require APP_ROOT . '/views/partials/header.php'; ?>
<div class="layout">
<?php require APP_ROOT . '/views/partials/sidebar.php'; ?>
<main class="main">
<?php require APP_ROOT . '/views/partials/navbar.php'; ?>
<section class="content">
<?php require APP_ROOT . '/views/partials/alerts.php'; ?>
<?php if($nextAppointment): ?><div class="card"><strong>Next appointment:</strong> <?= e($nextAppointment['doctor_name']) ?> on <?= e($nextAppointment['appointment_date']) ?> at <?= e(substr($nextAppointment['appointment_time'],0,5)) ?></div><?php endif; ?>
<div class="grid">
  <?php foreach ($totals as $label => $value): ?>
    <div class="card"><div><?= e(ucwords($label)) ?></div><div class="stat"><?= e($value) ?></div></div>
  <?php endforeach; ?>
</div>
<h2>Active Appointments</h2>
<?php $appointments = $activeAppointments; require APP_ROOT . '/views/shared/appointments-table.php'; ?>
<div class="actions"><a class="btn" href="<?= e(route_url('patient/book')) ?>">Book appointment</a><a class="btn secondary" href="<?= e(route_url('patient/history')) ?>">View history</a></div>
</section>
</main>
</div>
<?php require APP_ROOT . '/views/partials/footer.php'; ?>
