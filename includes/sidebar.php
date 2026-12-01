<?php
$navItems = [
    ['key' => 'dashboard', 'href' => 'index.php', 'label' => 'Dashboard'],
    ['key' => 'tickets', 'href' => 'tickets.php', 'label' => 'Tiket'],
    ['key' => 'customers', 'href' => 'customers.php', 'label' => 'Pembeli'],
    ['key' => 'orders', 'href' => 'orders.php', 'label' => 'Pesan'],
    ['key' => 'reports', 'href' => 'reports.php', 'label' => 'Laporan'],
];
?>
<aside class="w-64 gradient-dark text-white p-6 shadow-lg sidebar-slide">
  <div class="mb-8 flex items-center gap-3 logo-float">
    <img src="OIP-removebg-preview.png" alt="F1 Logo" class="h-10 w-auto" />
    <div>
      <h1 class="text-xl font-bold">FORMULA 1</h1>
      <p class="text-xs text-gray-400">Tiket Booking</p>
    </div>
  </div>

  <nav class="space-y-4">
    <?php foreach ($navItems as $item): ?>
      <a href="<?= e($item['href']) ?>" class="flex items-center gap-3 px-4 py-3 rounded-lg transition btn-hover <?= active_class($item['key'], $currentPage) ?>">
        <span class="w-2 h-2 rounded-full bg-current opacity-80"></span>
        <span><?= e($item['label']) ?></span>
      </a>
    <?php endforeach; ?>
  </nav>

  <div class="mt-12 p-4 bg-red-600 bg-opacity-20 border border-red-500 rounded-lg">
    <p class="text-xs text-gray-300 mb-2">Status Database</p>
    <p class="text-2xl font-bold text-red-400 mb-3"><?= db_ready() ? 'Online' : 'Setup' ?></p>
    <div class="w-full bg-gray-700 rounded-full h-2">
      <div class="bg-red-600 h-2 rounded-full" style="width: <?= db_ready() ? '100' : '35' ?>%"></div>
    </div>
    <p class="text-xs text-gray-400 mt-2">
      <?= db_ready() ? 'Data dibaca langsung dari MySQL.' : 'Import database.sql lalu cek config/database.php.' ?>
    </p>
  </div>
</aside>
