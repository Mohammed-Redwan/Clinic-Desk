<?php require APP_ROOT . '/views/partials/header.php'; ?>
<div class="layout">
<?php require APP_ROOT . '/views/partials/sidebar.php'; ?>
<main class="main">
<?php require APP_ROOT . '/views/partials/navbar.php'; ?>
<section class="content">
<?php require APP_ROOT . '/views/partials/alerts.php'; ?>
<div class="grid">
  <?php foreach ($totals as $label => $value): ?>
    <div class="card"><div><?= e(ucwords($label)) ?></div><div class="stat"><?= e($value) ?></div></div>
  <?php endforeach; ?>
</div>
<div class="card"><strong>Available days:</strong> <?= e($doctor['available_days'] ?? 'Not set') ?></div>
<h2>Today's Appointments</h2>
<?php $appointments = $todayAppointments; require APP_ROOT . '/views/shared/appointments-table.php'; ?>
<h2>Upcoming</h2>
<?php $appointments = $upcomingAppointments; require APP_ROOT . '/views/shared/appointments-table.php'; ?>
</section>
</main>
</div>
<?php require APP_ROOT . '/views/partials/footer.php'; ?>
