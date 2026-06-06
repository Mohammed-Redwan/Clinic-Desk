<?php require APP_ROOT . '/views/partials/header.php'; ?>
<div class="layout">
<?php require APP_ROOT . '/views/partials/sidebar.php'; ?>
<main class="main">
<?php require APP_ROOT . '/views/partials/navbar.php'; ?>
<section class="content">
<?php require APP_ROOT . '/views/partials/alerts.php'; ?>
<div class="grid">
  <div class="card"><div>Appointments Today</div><div class="stat"><?= e($totals['appointments_today']) ?></div></div>
  <div class="card"><div>Prescriptions</div><div class="stat"><?= e($totals['prescriptions']) ?></div></div>
  <?php foreach($totals['roles'] as $row): ?><div class="card"><div><?= e(ucwords($row['role'])) ?></div><div class="stat"><?= e($row['total']) ?></div></div><?php endforeach; ?>
</div>
<div class="card summary">
  <strong>This Week:</strong>
  <?php foreach($totals['week_statuses'] as $row): ?><span class="badge <?= e($row['status']) ?>"><?= e($row['status']) ?>: <?= e($row['total']) ?></span><?php endforeach; ?>
</div>
<h2>Recent Appointments</h2>
<?php $appointments = $recentAppointments; require APP_ROOT . '/views/shared/appointments-table.php'; ?>
</section>
</main>
</div>
<?php require APP_ROOT . '/views/partials/footer.php'; ?>
