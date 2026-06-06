<?php require APP_ROOT . '/views/partials/header.php'; ?>
<div class="layout">
<?php require APP_ROOT . '/views/partials/sidebar.php'; ?>
<main class="main">
<?php require APP_ROOT . '/views/partials/navbar.php'; ?>
<section class="content">
<?php require APP_ROOT . '/views/partials/alerts.php'; ?>
<h2>Today</h2>
<?php $appointmentsForPartial = $appointments; $appointments = $todayAppointments; $showPagination = false; require APP_ROOT . '/views/shared/appointments-table.php'; $appointments = $appointmentsForPartial; $showPagination = true; unset($appointmentsForPartial); ?>
<div class="card">
  <form class="filters" method="get">
    <input type="hidden" name="page" value="appointments">
    <input type="hidden" name="action" value="doctorSchedule">
    <label>Status<select name="status"><option value="">All</option><?php foreach(['pending','confirmed','completed','cancelled'] as $s): ?><option value="<?= e($s) ?>" <?= ($_GET['status'] ?? '')===$s?'selected':'' ?>><?= e($s) ?></option><?php endforeach; ?></select></label>
    <label>From<input class="input" type="date" name="from" value="<?= e($_GET['from'] ?? '') ?>"></label>
    <label>To<input class="input" type="date" name="to" value="<?= e($_GET['to'] ?? '') ?>"></label>
    <button class="btn">Filter</button>
  </form>
</div>
<h2>Full Schedule</h2>
<?php require APP_ROOT . '/views/shared/appointments-table.php'; ?>
</section>
</main>
</div>
<?php require APP_ROOT . '/views/partials/footer.php'; ?>
