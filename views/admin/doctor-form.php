<?php require APP_ROOT . '/views/partials/header.php'; ?>
<div class="layout">
<?php require APP_ROOT . '/views/partials/sidebar.php'; ?>
<main class="main">
<?php require APP_ROOT . '/views/partials/navbar.php'; ?>
<section class="content">
<?php require APP_ROOT . '/views/partials/alerts.php'; ?><form class="card" method="post" enctype="multipart/form-data" action="<?= e(route_url($doctor ? 'admin/doctors/edit' : 'admin/doctors/create')) ?>">
<?= CSRF::field() ?><?php if($doctor): ?><input type="hidden" name="id" value="<?= e($doctor['id']) ?>"><?php endif; ?>
<label>Name<input class="input" name="name" required value="<?= e($doctor['name'] ?? '') ?>"></label>
<label>Email<input class="input" type="email" name="email" required value="<?= e($doctor['email'] ?? '') ?>"></label>
<?php if(!$doctor): ?><label>Password<input class="input" type="password" name="password" required></label><?php endif; ?>
<label>Phone<input class="input" name="phone" value="<?= e($doctor['phone'] ?? '') ?>"></label>
<label>Specialization<select name="specialization_id"><?php foreach($specializations as $s): ?><option value="<?= e($s['id']) ?>" <?= isset($doctor['specialization_id']) && $doctor['specialization_id']==$s['id']?'selected':'' ?>><?= e($s['name']) ?></option><?php endforeach; ?></select></label>
<label>Consultation fee<input class="input" type="number" step="0.01" name="consultation_fee" value="<?= e($doctor['consultation_fee'] ?? '0') ?>"></label>
<label>Available days</label>
<div class="card">
<?php $selectedDays = array_map('trim', explode(',', $doctor['available_days'] ?? 'Sun,Mon,Tue,Wed,Thu')); ?>
<?php foreach(['Sun','Mon','Tue','Wed','Thu','Fri','Sat'] as $day): ?>
  <label><input type="checkbox" name="available_days[]" value="<?= e($day) ?>" <?= in_array($day, $selectedDays, true)?'checked':'' ?>> <?= e($day) ?></label>
<?php endforeach; ?>
</div>
<label>Bio<textarea name="bio"><?= e($doctor['bio'] ?? '') ?></textarea></label>
<label>Photo<input class="input" type="file" name="photo" accept="image/jpeg,image/png" data-image-preview="doctor-photo-preview"></label>
<div class="image-preview">
  <img id="doctor-photo-preview" src="<?= !empty($doctor['avatar']) ? e(url('public/uploads/doctor_photos/' . $doctor['avatar'])) : '' ?>" alt="Doctor photo preview" <?= empty($doctor['avatar']) ? 'hidden' : '' ?>>
</div>
<button class="btn">Save</button>
</form></section>
</main>
</div>
<?php require APP_ROOT . '/views/partials/footer.php'; ?>
