<?php if ($msg = flash_get('flash_success')): ?><div class="alert success"><?= e($msg) ?></div><?php endif; ?>
<?php if ($msg = flash_get('flash_error')): ?><div class="alert error"><?= e($msg) ?></div><?php endif; ?>
