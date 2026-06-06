<div class="topbar">
  <div><strong><?= e($pageTitle ?? 'Dashboard') ?></strong></div>
  <div><?= e(Auth::user()['name'] ?? '') ?> · <?= e(Auth::role()) ?> · <a href="<?= e(route_url('profile')) ?>">Profile</a> · <a href="<?= e(route_url('auth/logout')) ?>">Logout</a></div>
</div>
