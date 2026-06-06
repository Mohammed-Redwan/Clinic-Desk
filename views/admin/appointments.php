<?php require APP_ROOT . '/views/partials/header.php'; ?>
<div class="layout">
<?php require APP_ROOT . '/views/partials/sidebar.php'; ?>
<main class="main">
<?php require APP_ROOT . '/views/partials/navbar.php'; ?>
<section class="content">
<?php require APP_ROOT . '/views/partials/alerts.php'; ?>
<div class="card">
  <form class="filters" method="get">
    <input type="hidden" name="page" value="appointments">
    <input type="hidden" name="action" value="adminIndex">
    <label>Doctor<select name="doctor_id"><option value="">All</option><?php foreach($doctors as $d): ?><option value="<?= e($d['id']) ?>" <?= ($_GET['doctor_id'] ?? '')==$d['id']?'selected':'' ?>><?= e($d['name']) ?></option><?php endforeach; ?></select></label>
    <label>Patient<input class="input" name="patient_name" value="<?= e($_GET['patient_name'] ?? '') ?>"></label>
    <label>Status<select name="status"><option value="">All</option><?php foreach(['pending','confirmed','completed','cancelled'] as $s): ?><option value="<?= e($s) ?>" <?= ($_GET['status'] ?? '')===$s?'selected':'' ?>><?= e($s) ?></option><?php endforeach; ?></select></label>
    <label>From<input class="input" type="date" name="from" value="<?= e($_GET['from'] ?? '') ?>"></label>
    <label>To<input class="input" type="date" name="to" value="<?= e($_GET['to'] ?? '') ?>"></label>
    <button class="btn">Filter</button>
  </form>
</div>
<?php require APP_ROOT . '/views/shared/appointments-table.php'; ?>
</section>
</main>
</div>
<?php require APP_ROOT . '/views/partials/footer.php'; ?>
