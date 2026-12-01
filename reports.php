<?php
require_once __DIR__ . '/includes/functions.php';

$currentPage = 'reports';
$pageTitle = 'Formula 1 - Laporan';

$summary = fetch_one("
    SELECT
      COUNT(*) total_orders,
      COALESCE(SUM(CASE WHEN status <> 'Cancelled' THEN total_price ELSE 0 END),0) revenue,
      COALESCE(SUM(CASE WHEN status = 'Completed' THEN total_price ELSE 0 END),0) completed_revenue,
      COALESCE(AVG(total_price),0) average_order
    FROM orders
");
$byStatus = fetch_all('SELECT status, COUNT(*) total, COALESCE(SUM(total_price),0) revenue FROM orders GROUP BY status ORDER BY total DESC');
$byTicket = fetch_all('SELECT ticket_type, SUM(quantity) total_qty, COALESCE(SUM(total_price),0) revenue FROM orders WHERE status <> "Cancelled" GROUP BY ticket_type ORDER BY revenue DESC');
$byDate = fetch_all('SELECT order_date, COUNT(*) total_orders, COALESCE(SUM(total_price),0) revenue FROM orders GROUP BY order_date ORDER BY order_date DESC LIMIT 10');

require __DIR__ . '/includes/header.php';
$heading = 'Laporan';
$subtitle = 'Analisa kinerja penjualan, status order, dan paket tiket.';
$searchPlaceholder = 'Cari laporan...';
require __DIR__ . '/includes/page_header.php';
?>
<div class="p-6 content-fade">
  <?php require __DIR__ . '/includes/alerts.php'; ?>

  <div class="grid grid-cols-4 gap-6 mb-8 stats-container">
    <div class="bg-white rounded-lg p-6 shadow card-hover"><p class="text-gray-500 text-sm mb-1">Pendapatan</p><h3 class="text-2xl font-bold text-gray-900"><?= money_idr($summary['revenue'] ?? 0) ?></h3></div>
    <div class="bg-white rounded-lg p-6 shadow card-hover"><p class="text-gray-500 text-sm mb-1">Completed</p><h3 class="text-2xl font-bold text-gray-900"><?= money_idr($summary['completed_revenue'] ?? 0) ?></h3></div>
    <div class="bg-white rounded-lg p-6 shadow card-hover"><p class="text-gray-500 text-sm mb-1">Total Order</p><h3 class="text-3xl font-bold text-gray-900"><?= number_id($summary['total_orders'] ?? 0) ?></h3></div>
    <div class="bg-white rounded-lg p-6 shadow card-hover"><p class="text-gray-500 text-sm mb-1">Rata-rata Order</p><h3 class="text-2xl font-bold text-gray-900"><?= money_idr($summary['average_order'] ?? 0) ?></h3></div>
  </div>

  <div class="grid grid-cols-2 gap-6 mb-8">
    <div class="bg-white rounded-lg p-6 shadow card-hover">
      <h4 class="text-lg font-bold text-gray-900 mb-4">Pendapatan Per Tiket</h4>
      <div class="space-y-4">
        <?php foreach ($byTicket as $row): ?>
          <div class="rounded-lg border border-gray-200 p-4">
            <div class="flex justify-between text-sm"><span class="font-semibold text-gray-900"><?= e($row['ticket_type']) ?></span><span><?= money_idr($row['revenue']) ?></span></div>
            <p class="text-xs text-gray-500 mt-1"><?= number_id($row['total_qty']) ?> tiket terjual</p>
          </div>
        <?php endforeach; ?>
        <?php if (!$byTicket): ?><p class="text-sm text-gray-500">Belum ada data tiket terjual.</p><?php endif; ?>
      </div>
    </div>
    <div class="bg-white rounded-lg p-6 shadow card-hover">
      <h4 class="text-lg font-bold text-gray-900 mb-4">Status Pesanan</h4>
      <div class="space-y-4">
        <?php foreach ($byStatus as $row): ?>
          <div class="rounded-lg border border-gray-200 p-4">
            <div class="flex justify-between text-sm"><span class="font-semibold text-gray-900"><?= e($row['status']) ?></span><span><?= number_id($row['total']) ?> order</span></div>
            <p class="text-xs text-gray-500 mt-1"><?= money_idr($row['revenue']) ?></p>
          </div>
        <?php endforeach; ?>
        <?php if (!$byStatus): ?><p class="text-sm text-gray-500">Belum ada status pesanan.</p><?php endif; ?>
      </div>
    </div>
  </div>

  <div class="bg-white rounded-lg p-6 shadow table-section card-hover">
    <h4 class="text-lg font-bold text-gray-900 mb-6">Laporan Harian</h4>
    <div class="overflow-x-auto">
      <table class="w-full">
        <thead><tr class="border-b border-gray-200"><th class="text-left py-3 px-4 text-sm font-semibold text-gray-700">Tanggal</th><th class="text-left py-3 px-4 text-sm font-semibold text-gray-700">Order</th><th class="text-left py-3 px-4 text-sm font-semibold text-gray-700">Pendapatan</th></tr></thead>
        <tbody class="divide-y divide-gray-200">
          <?php foreach ($byDate as $row): ?>
            <tr class="hover:bg-gray-50 transition table-row">
              <td class="py-4 px-4 text-sm font-medium text-gray-900"><?= e($row['order_date']) ?></td>
              <td class="py-4 px-4 text-sm text-gray-600"><?= number_id($row['total_orders']) ?></td>
              <td class="py-4 px-4 text-sm text-gray-600"><?= money_idr($row['revenue']) ?></td>
            </tr>
          <?php endforeach; ?>
          <?php if (!$byDate): ?><tr><td colspan="3" class="py-6 px-4 text-center text-sm text-gray-500">Belum ada laporan harian.</td></tr><?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
