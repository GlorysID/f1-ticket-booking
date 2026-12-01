<?php
require_once __DIR__ . '/includes/functions.php';

$currentPage = 'dashboard';
$pageTitle = 'Formula 1 - Dashboard Pemesanan Tiket';

$stats = fetch_one("
    SELECT
      (SELECT COUNT(*) FROM tickets) total_tickets,
      (SELECT COUNT(*) FROM customers) total_customers,
      (SELECT COUNT(*) FROM orders) total_orders,
      (SELECT COALESCE(SUM(total_price),0) FROM orders WHERE status <> 'Cancelled') total_revenue,
      (SELECT COALESCE(SUM(available),0) FROM tickets) available_tickets
");
$recentOrders = fetch_all('SELECT order_code, customer_email, ticket_type, quantity, total_price, status, order_date FROM orders ORDER BY created_at DESC LIMIT 6');
$topTickets = fetch_all('SELECT ticket_type, SUM(quantity) total_qty, SUM(total_price) revenue FROM orders WHERE status <> "Cancelled" GROUP BY ticket_type ORDER BY total_qty DESC LIMIT 4');

require __DIR__ . '/includes/header.php';
$heading = 'Ringkasan Penjualan';
$subtitle = 'Pantau performa pemesanan tiket Formula 1 dari data MySQL.';
$searchPlaceholder = 'Cari cepat...';
require __DIR__ . '/includes/page_header.php';
?>
<div class="p-6 content-fade">
  <?php require __DIR__ . '/includes/alerts.php'; ?>

  <div class="grid grid-cols-4 gap-6 mb-8 stats-container">
    <div class="bg-white rounded-lg p-6 shadow card-hover"><p class="text-gray-500 text-sm mb-1">Total Pesanan</p><h3 class="text-3xl font-bold text-gray-900"><?= number_id($stats['total_orders'] ?? 0) ?></h3><p class="text-green-600 text-xs mt-2">Dari tabel orders</p></div>
    <div class="bg-white rounded-lg p-6 shadow card-hover"><p class="text-gray-500 text-sm mb-1">Pendapatan</p><h3 class="text-2xl font-bold text-gray-900"><?= money_idr($stats['total_revenue'] ?? 0) ?></h3><p class="text-green-600 text-xs mt-2">Selain cancelled</p></div>
    <div class="bg-white rounded-lg p-6 shadow card-hover"><p class="text-gray-500 text-sm mb-1">Pembeli</p><h3 class="text-3xl font-bold text-gray-900"><?= number_id($stats['total_customers'] ?? 0) ?></h3><p class="text-gray-500 text-xs mt-2">Database pelanggan</p></div>
    <div class="bg-white rounded-lg p-6 shadow card-hover"><p class="text-gray-500 text-sm mb-1">Sisa Stok</p><h3 class="text-3xl font-bold text-gray-900"><?= number_id($stats['available_tickets'] ?? 0) ?></h3><p class="text-gray-500 text-xs mt-2">Semua paket tiket</p></div>
  </div>

  <div class="grid grid-cols-3 gap-6 mb-8">
    <div class="col-span-2 bg-white rounded-lg p-6 shadow card-hover">
      <div class="flex justify-between items-center mb-6">
        <h4 class="text-lg font-bold text-gray-900">Pesanan Terbaru</h4>
        <a href="orders.php" class="text-sm font-semibold text-red-600">Kelola</a>
      </div>
      <div class="overflow-x-auto">
        <table class="w-full">
          <thead><tr class="border-b border-gray-200"><th class="text-left py-3 px-4 text-sm font-semibold text-gray-700">Order</th><th class="text-left py-3 px-4 text-sm font-semibold text-gray-700">Pembeli</th><th class="text-left py-3 px-4 text-sm font-semibold text-gray-700">Tiket</th><th class="text-left py-3 px-4 text-sm font-semibold text-gray-700">Total</th><th class="text-left py-3 px-4 text-sm font-semibold text-gray-700">Status</th></tr></thead>
          <tbody class="divide-y divide-gray-200">
            <?php foreach ($recentOrders as $order): ?>
              <tr class="hover:bg-gray-50 transition table-row">
                <td class="py-4 px-4 text-sm font-medium text-gray-900"><?= e($order['order_code']) ?></td>
                <td class="py-4 px-4 text-sm text-gray-600"><?= e($order['customer_email']) ?></td>
                <td class="py-4 px-4 text-sm text-gray-600"><?= e($order['ticket_type']) ?></td>
                <td class="py-4 px-4 text-sm text-gray-600"><?= money_idr($order['total_price']) ?></td>
                <td class="py-4 px-4 text-sm text-gray-600"><?= e($order['status']) ?></td>
              </tr>
            <?php endforeach; ?>
            <?php if (!$recentOrders): ?><tr><td colspan="5" class="py-6 px-4 text-center text-sm text-gray-500">Belum ada pesanan.</td></tr><?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>
    <div class="bg-white rounded-lg p-6 shadow card-hover">
      <h4 class="text-lg font-bold text-gray-900 mb-4">Tiket Terlaris</h4>
      <div class="space-y-4">
        <?php foreach ($topTickets as $ticket): ?>
          <div class="rounded-lg border border-gray-200 p-4">
            <p class="text-sm font-semibold text-gray-900"><?= e($ticket['ticket_type']) ?></p>
            <p class="text-xs text-gray-500 mt-1"><?= number_id($ticket['total_qty']) ?> tiket, <?= money_idr($ticket['revenue']) ?></p>
          </div>
        <?php endforeach; ?>
        <?php if (!$topTickets): ?><p class="text-sm text-gray-500">Belum ada penjualan.</p><?php endif; ?>
      </div>
    </div>
  </div>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
