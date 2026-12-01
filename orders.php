<?php
require_once __DIR__ . '/includes/functions.php';

$currentPage = 'orders';
$pageTitle = 'Formula 1 - Pesanan';

function find_customer_id(string $email): ?int
{
    $customer = fetch_one('SELECT id FROM customers WHERE email = ?', 's', [$email]);
    return isset($customer['id']) ? (int) $customer['id'] : null;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    $id = (int) ($_POST['order_id'] ?? 0);
    $orderCode = trim($_POST['order_code'] ?? '');
    $customerEmail = trim($_POST['customer_email'] ?? '');
    $ticketId = (int) ($_POST['ticket_id'] ?? 0);
    $legacyTicketType = trim($_POST['ticket_type'] ?? '');
    $legacyTotalPrice = (float) ($_POST['total_price'] ?? 0);
    $quantity = max(1, (int) ($_POST['quantity'] ?? 1));
    $status = $_POST['status'] ?? 'Pending';
    $orderDate = $_POST['order_date'] ?? date('Y-m-d');
    $notes = trim($_POST['order_notes'] ?? '');

    if (!db_ready()) {
        set_flash('error', 'Database belum tersambung.');
        redirect('orders.php');
    }

    if ($action === 'delete' && $id > 0) {
        execute_query('DELETE FROM orders WHERE id = ?', 'i', [$id]);
        set_flash('success', 'Pesanan berhasil dihapus.');
        redirect('orders.php');
    }

    $ticket = $ticketId > 0 ? fetch_one('SELECT * FROM tickets WHERE id = ?', 'i', [$ticketId]) : [];
    if (!$ticket && $legacyTicketType !== '') {
        $ticket = fetch_one('SELECT * FROM tickets WHERE ticket_name LIKE ? OR category = ? ORDER BY event_date DESC LIMIT 1', 'ss', ["%$legacyTicketType%", $legacyTicketType]);
        $ticketId = isset($ticket['id']) ? (int) $ticket['id'] : 0;
    }

    if ($orderCode === '' || !filter_var($customerEmail, FILTER_VALIDATE_EMAIL) || (!$ticket && $legacyTicketType === '')) {
        set_flash('error', 'ID pesanan, email, dan tiket wajib valid.');
        redirect('orders.php');
    }

    $customerId = find_customer_id($customerEmail);
    $ticketName = $ticket['ticket_name'] ?? $legacyTicketType;
    $totalPrice = $ticket ? (float) $ticket['price'] * $quantity : $legacyTotalPrice;

    if ($action === 'update' && $id > 0) {
        $ok = execute_query(
            'UPDATE orders SET order_code = ?, customer_id = ?, ticket_id = ?, customer_email = ?, ticket_type = ?, quantity = ?, total_price = ?, status = ?, order_date = ?, order_notes = ? WHERE id = ?',
            'siissidsssi',
            [$orderCode, $customerId, $ticketId, $customerEmail, $ticketName, $quantity, $totalPrice, $status, $orderDate, $notes, $id]
        );
        set_flash($ok ? 'success' : 'error', $ok ? 'Pesanan berhasil diperbarui.' : 'Gagal memperbarui pesanan. ID pesanan mungkin sudah dipakai.');
    } else {
        if ($ticket && (int) $ticket['available'] < $quantity) {
            set_flash('error', 'Stok tiket tidak cukup untuk jumlah pesanan.');
            redirect('orders.php');
        }

        $ok = execute_query(
            'INSERT INTO orders (order_code, customer_id, ticket_id, customer_email, ticket_type, quantity, total_price, status, order_date, order_notes) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)',
            'siissidsss',
            [$orderCode, $customerId, $ticketId, $customerEmail, $ticketName, $quantity, $totalPrice, $status, $orderDate, $notes]
        );

        if ($ok && $ticket) {
            execute_query('UPDATE tickets SET available = available - ? WHERE id = ?', 'ii', [$quantity, $ticketId]);
        }
        set_flash($ok ? 'success' : 'error', $ok ? 'Pesanan berhasil ditambahkan dan stok tiket diperbarui.' : 'Gagal menambahkan pesanan. ID pesanan mungkin sudah ada.');
    }

    redirect('orders.php');
}

$q = trim($_GET['q'] ?? '');
$editId = (int) ($_GET['edit'] ?? 0);
$orders = $q !== ''
    ? fetch_all('SELECT * FROM orders WHERE order_code LIKE ? OR customer_email LIKE ? OR ticket_type LIKE ? ORDER BY order_date DESC', 'sss', ["%$q%", "%$q%", "%$q%"])
    : fetch_all('SELECT * FROM orders ORDER BY order_date DESC');
$edit = $editId > 0 ? fetch_one('SELECT * FROM orders WHERE id = ?', 'i', [$editId]) : [];
$tickets = fetch_all('SELECT id, ticket_name, price, available FROM tickets ORDER BY event_date DESC');
$stats = fetch_one("SELECT COUNT(*) total_orders, SUM(status = 'Pending') pending_orders, SUM(status = 'Processing') processing_orders, SUM(status = 'Completed') completed_orders, COALESCE(SUM(total_price),0) revenue FROM orders");

require __DIR__ . '/includes/header.php';
$heading = 'Manajemen Pesanan';
$subtitle = 'Input pesanan, hitung total otomatis dari harga tiket, dan simpan ke MySQL.';
$searchPlaceholder = 'Cari pesanan...';
require __DIR__ . '/includes/page_header.php';
?>
<div class="p-6 content-fade">
  <?php require __DIR__ . '/includes/alerts.php'; ?>

  <div class="grid grid-cols-4 gap-6 mb-8">
    <div class="bg-white rounded-lg p-6 shadow card-hover"><p class="text-gray-500 text-sm mb-1">Total Pesanan</p><h3 class="text-3xl font-bold text-gray-900"><?= number_id($stats['total_orders'] ?? 0) ?></h3></div>
    <div class="bg-white rounded-lg p-6 shadow card-hover"><p class="text-gray-500 text-sm mb-1">Pending</p><h3 class="text-3xl font-bold text-gray-900"><?= number_id($stats['pending_orders'] ?? 0) ?></h3></div>
    <div class="bg-white rounded-lg p-6 shadow card-hover"><p class="text-gray-500 text-sm mb-1">Diproses</p><h3 class="text-3xl font-bold text-gray-900"><?= number_id($stats['processing_orders'] ?? 0) ?></h3></div>
    <div class="bg-white rounded-lg p-6 shadow card-hover"><p class="text-gray-500 text-sm mb-1">Pendapatan</p><h3 class="text-2xl font-bold text-gray-900"><?= money_idr($stats['revenue'] ?? 0) ?></h3></div>
  </div>

  <div class="bg-white rounded-lg p-6 shadow mb-8 card-hover">
    <div class="flex items-center justify-between mb-6">
      <div>
        <h4 class="text-xl font-bold text-gray-900"><?= $edit ? 'Edit Pesanan' : 'Tambah Pesanan' ?></h4>
        <p class="text-gray-500 text-sm mt-1">Total harga dihitung server dari tiket yang dipilih.</p>
      </div>
      <?php if ($edit): ?><a href="orders.php" class="text-sm font-semibold text-red-600">Batal edit</a><?php endif; ?>
    </div>
    <form method="post" class="grid gap-6 md:grid-cols-2">
      <input type="hidden" name="order_id" value="<?= e((string)($edit['id'] ?? '')) ?>" />
      <div>
        <label class="block text-sm font-medium text-gray-700 mb-2">ID Pesanan</label>
        <input type="text" name="order_code" value="<?= e($edit['order_code'] ?? ('ORD-' . date('His'))) ?>" class="w-full rounded-lg border border-gray-200 px-4 py-3 text-sm focus:border-red-500 focus:outline-none" required />
      </div>
      <div>
        <label class="block text-sm font-medium text-gray-700 mb-2">Email Pelanggan</label>
        <input type="email" name="customer_email" value="<?= e($edit['customer_email'] ?? '') ?>" class="w-full rounded-lg border border-gray-200 px-4 py-3 text-sm focus:border-red-500 focus:outline-none" required />
      </div>
      <div>
        <label class="block text-sm font-medium text-gray-700 mb-2">Tiket</label>
        <select name="ticket_id" class="w-full rounded-lg border border-gray-200 px-4 py-3 text-sm focus:border-red-500 focus:outline-none" required>
          <option value="">Pilih tiket</option>
          <?php foreach ($tickets as $ticket): ?>
            <option value="<?= (int)$ticket['id'] ?>" <?= selected((string)($edit['ticket_id'] ?? ''), (string)$ticket['id']) ?>>
              <?= e($ticket['ticket_name']) ?> - <?= money_idr($ticket['price']) ?>, stok <?= number_id($ticket['available']) ?>
            </option>
          <?php endforeach; ?>
        </select>
      </div>
      <div>
        <label class="block text-sm font-medium text-gray-700 mb-2">Jumlah</label>
        <input type="number" name="quantity" min="1" value="<?= e((string)($edit['quantity'] ?? '1')) ?>" class="w-full rounded-lg border border-gray-200 px-4 py-3 text-sm focus:border-red-500 focus:outline-none" required />
      </div>
      <div>
        <label class="block text-sm font-medium text-gray-700 mb-2">Status</label>
        <select name="status" class="w-full rounded-lg border border-gray-200 px-4 py-3 text-sm focus:border-red-500 focus:outline-none">
          <?php foreach (['Pending', 'Processing', 'Completed', 'Cancelled'] as $status): ?>
            <option value="<?= e($status) ?>" <?= selected($edit['status'] ?? '', $status) ?>><?= e($status) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div>
        <label class="block text-sm font-medium text-gray-700 mb-2">Tanggal Pesanan</label>
        <input type="date" name="order_date" value="<?= e($edit['order_date'] ?? date('Y-m-d')) ?>" class="w-full rounded-lg border border-gray-200 px-4 py-3 text-sm focus:border-red-500 focus:outline-none" required />
      </div>
      <div class="md:col-span-2">
        <label class="block text-sm font-medium text-gray-700 mb-2">Catatan</label>
        <textarea name="order_notes" rows="3" class="w-full rounded-lg border border-gray-200 px-4 py-3 text-sm focus:border-red-500 focus:outline-none"><?= e($edit['order_notes'] ?? '') ?></textarea>
      </div>
      <div class="md:col-span-2 flex flex-wrap gap-3 justify-end">
        <button type="submit" name="action" value="<?= $edit ? 'update' : 'create' ?>" class="rounded-lg bg-red-600 px-5 py-3 text-sm font-semibold text-white hover:bg-red-700 transition"><?= $edit ? 'Update Pesanan' : 'Tambahkan Pesanan' ?></button>
        <?php if ($edit): ?><button type="submit" name="action" value="delete" onclick="return confirm('Hapus pesanan ini?')" class="rounded-lg border border-red-200 bg-red-50 px-5 py-3 text-sm font-semibold text-red-700 hover:bg-red-100 transition">Hapus Pesanan</button><?php endif; ?>
      </div>
    </form>
  </div>

  <div class="bg-white rounded-lg p-6 shadow table-section card-hover">
    <h4 class="text-lg font-bold text-gray-900 mb-6">Daftar Pesanan</h4>
    <div class="overflow-x-auto">
      <table class="w-full">
        <thead><tr class="border-b border-gray-200"><th class="text-left py-3 px-4 text-sm font-semibold text-gray-700">ID</th><th class="text-left py-3 px-4 text-sm font-semibold text-gray-700">Email</th><th class="text-left py-3 px-4 text-sm font-semibold text-gray-700">Tiket</th><th class="text-left py-3 px-4 text-sm font-semibold text-gray-700">Qty</th><th class="text-left py-3 px-4 text-sm font-semibold text-gray-700">Total</th><th class="text-left py-3 px-4 text-sm font-semibold text-gray-700">Status</th><th class="text-left py-3 px-4 text-sm font-semibold text-gray-700">Aksi</th></tr></thead>
        <tbody class="divide-y divide-gray-200">
          <?php foreach ($orders as $order): ?>
            <tr class="hover:bg-gray-50 transition table-row">
              <td class="py-4 px-4 text-sm font-medium text-gray-900"><?= e($order['order_code']) ?></td>
              <td class="py-4 px-4 text-sm text-gray-600"><?= e($order['customer_email']) ?></td>
              <td class="py-4 px-4 text-sm text-gray-600"><?= e($order['ticket_type']) ?></td>
              <td class="py-4 px-4 text-sm text-gray-600"><?= number_id($order['quantity']) ?></td>
              <td class="py-4 px-4 text-sm text-gray-600"><?= money_idr($order['total_price']) ?></td>
              <td class="py-4 px-4 text-sm text-gray-600"><?= e($order['status']) ?></td>
              <td class="py-4 px-4 text-sm"><a class="font-semibold text-red-600" href="orders.php?edit=<?= (int)$order['id'] ?>">Edit</a></td>
            </tr>
          <?php endforeach; ?>
          <?php if (!$orders): ?><tr><td colspan="7" class="py-6 px-4 text-center text-sm text-gray-500">Belum ada pesanan.</td></tr><?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
