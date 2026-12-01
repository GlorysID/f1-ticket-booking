<?php $flash = get_flash(); ?>
<?php if ($flash): ?>
  <div class="mb-6 rounded-lg <?= $flash['type'] === 'success' ? 'bg-green-50 text-green-700 border-green-200' : 'bg-red-50 text-red-700 border-red-200' ?> border px-4 py-3 text-sm">
    <?= e($flash['message']) ?>
  </div>
<?php endif; ?>

<?php if (!db_ready()): ?>
  <div class="mb-6 rounded-lg bg-yellow-50 text-yellow-800 border border-yellow-200 px-4 py-3 text-sm">
    Database belum tersambung. Buat database <strong>f1_ticket_booking</strong>, import <strong>database.sql</strong>, lalu sesuaikan user/password di <strong>config/database.php</strong>.
    <?= isset($GLOBALS['db_error']) ? 'Error: ' . e($GLOBALS['db_error']) : '' ?>
  </div>
<?php endif; ?>
