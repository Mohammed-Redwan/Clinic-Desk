<?php require APP_ROOT . '/views/partials/header.php'; ?>
<div class="layout">
<?php require APP_ROOT . '/views/partials/sidebar.php'; ?>
<main class="main">
<?php require APP_ROOT . '/views/partials/navbar.php'; ?>
<section class="content">
<?php require APP_ROOT . '/views/partials/alerts.php'; ?>
<form class="card" method="post" action="<?= e(route_url('patient/book')) ?>">
<?= CSRF::field() ?>
<label>Doctor
  <select name="doctor_id" required>
    <?php foreach($doctors as $d): ?><option value="<?= e($d['id']) ?>"><?= e($d['name']) ?> - <?= e($d['specialization']) ?> (<?= e($d['available_days']) ?>)</option><?php endforeach; ?>
  </select>
</label>
<p class="muted">Choose a date that matches the doctor's available days shown beside their name.</p>
<label>Date<input class="input" type="date" name="appointment_date" min="<?= e(date('Y-m-d')) ?>" required></label>
<label>Time
  <select name="appointment_time" required>
    <?php foreach($slots as $slot): ?><option value="<?= e($slot) ?>"><?= e($slot) ?></option><?php endforeach; ?>
  </select>
</label>
<label>Reason<textarea name="reason" maxlength="255"></textarea></label>
<button class="btn">Book appointment</button>
</form>
</section>
</main>
</div>
<?php require APP_ROOT . '/views/partials/footer.php'; ?>
