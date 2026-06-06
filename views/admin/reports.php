<?php require APP_ROOT . '/views/partials/header.php'; ?>
<div class="layout">
<?php require APP_ROOT . '/views/partials/sidebar.php'; ?>
<main class="main">
<?php require APP_ROOT . '/views/partials/navbar.php'; ?>
<section class="content">
<?php require APP_ROOT . '/views/partials/alerts.php'; ?>
<div class="card">
  <form class="filters" method="get">
    <input type="hidden" name="page" value="reports">
    <input type="hidden" name="action" value="appointments">
    <label>From<input class="input" type="date" name="from" required value="<?= e($_GET['from'] ?? '') ?>"></label>
    <label>To<input class="input" type="date" name="to" required value="<?= e($_GET['to'] ?? '') ?>"></label>
    <label>Doctor<select name="doctor_id"><option value="">All</option><?php foreach($doctors as $d): ?><option value="<?= e($d['id']) ?>" <?= ($_GET['doctor_id'] ?? '')==$d['id']?'selected':'' ?>><?= e($d['name']) ?></option><?php endforeach; ?></select></label>
    <label>Status<select name="status"><option value="">All</option><?php foreach(['pending','confirmed','completed','cancelled'] as $s): ?><option value="<?= e($s) ?>" <?= ($_GET['status'] ?? '')===$s?'selected':'' ?>><?= e($s) ?></option><?php endforeach; ?></select></label>
    <button class="btn">Generate</button>
    <?php if(!empty($appointments)): ?><button class="btn secondary" name="export" value="csv">Export CSV</button><?php endif; ?>
  </form>
</div>
<?php if(!empty($appointments)): ?>
<div class="card summary"><strong>Total:</strong> <?= e(count($appointments)) ?> <?php foreach($summary as $status => $total): ?><span class="badge <?= e($status) ?>"><?= e($status) ?>: <?= e($total) ?></span><?php endforeach; ?></div>
<?php require APP_ROOT . '/views/shared/appointments-table.php'; ?>
<?php endif; ?>
</section>
</main>
</div>
<?php require APP_ROOT . '/views/partials/footer.php'; ?>
