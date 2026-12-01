<?php
require_once __DIR__ . '/includes/functions.php';

$currentPage = 'customers';
$pageTitle = 'Formula 1 - Pembeli';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    $id = (int) ($_POST['customer_id'] ?? 0);
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $country = trim($_POST['country'] ?? '');
    $membership = $_POST['membership'] ?? 'Regular';
    $notes = trim($_POST['notes'] ?? '');

    if (!db_ready()) {
        set_flash('error', 'Database belum tersambung.');
    } elseif ($action === 'delete' && $id > 0) {
        execute_query('DELETE FROM customers WHERE id = ?', 'i', [$id]);
        set_flash('success', 'Data pembeli berhasil dihapus.');
    } elseif ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        set_flash('error', 'Nama dan email pembeli wajib valid.');
    } elseif ($action === 'update' && $id > 0) {
        $ok = execute_query(
            'UPDATE customers SET name = ?, email = ?, phone = ?, country = ?, membership = ?, notes = ? WHERE id = ?',
            'ssssssi',
            [$name, $email, $phone, $country, $membership, $notes, $id]
        );
        set_flash($ok ? 'success' : 'error', $ok ? 'Data pembeli berhasil diperbarui.' : 'Gagal memperbarui pembeli. Pastikan email belum dipakai.');
    } else {
        $ok = execute_query(
            'INSERT INTO customers (name, email, phone, country, membership, notes) VALUES (?, ?, ?, ?, ?, ?)',
            'ssssss',
            [$name, $email, $phone, $country, $membership, $notes]
        );
        set_flash($ok ? 'success' : 'error', $ok ? 'Data pembeli berhasil ditambahkan.' : 'Gagal menambahkan pembeli. Email mungkin sudah terdaftar.');
    }

    redirect('customers.php');
}

$q = trim($_GET['q'] ?? '');
$editId = (int) ($_GET['edit'] ?? 0);
$customers = $q !== ''
    ? fetch_all('SELECT * FROM customers WHERE name LIKE ? OR email LIKE ? OR country LIKE ? ORDER BY created_at DESC', 'sss', ["%$q%", "%$q%", "%$q%"])
    : fetch_all('SELECT * FROM customers ORDER BY created_at DESC');
$edit = $editId > 0 ? fetch_one('SELECT * FROM customers WHERE id = ?', 'i', [$editId]) : [];
$stats = fetch_one("SELECT COUNT(*) total_customers, SUM(membership = 'VIP') vip_customers, SUM(membership = 'Loyalty') loyalty_customers FROM customers");

require __DIR__ . '/includes/header.php';
$heading = 'Daftar Pembeli';
$subtitle = 'Kelola database pembeli dan status pemesanan secara dinamis.';
$searchPlaceholder = 'Cari pembeli...';
require __DIR__ . '/includes/page_header.php';
?>
<div class="p-6 content-fade">
  <?php require __DIR__ . '/includes/alerts.php'; ?>

  <div class="grid grid-cols-3 gap-6 mb-8">
    <div class="bg-white rounded-lg p-6 shadow card-hover">
      <p class="text-gray-500 text-sm mb-1">Total Pembeli</p>
      <h3 class="text-3xl font-bold text-gray-900"><?= number_id($stats['total_customers'] ?? 0) ?></h3>
    </div>
    <div class="bg-white rounded-lg p-6 shadow card-hover">
      <p class="text-gray-500 text-sm mb-1">VIP</p>
      <h3 class="text-3xl font-bold text-gray-900"><?= number_id($stats['vip_customers'] ?? 0) ?></h3>
    </div>
    <div class="bg-white rounded-lg p-6 shadow card-hover">
      <p class="text-gray-500 text-sm mb-1">Loyalty</p>
      <h3 class="text-3xl font-bold text-gray-900"><?= number_id($stats['loyalty_customers'] ?? 0) ?></h3>
    </div>
  </div>

  <div class="bg-white rounded-lg p-6 shadow mb-8 card-hover">
    <div class="flex items-center justify-between mb-6">
      <div>
        <h4 class="text-xl font-bold text-gray-900"><?= $edit ? 'Edit Pembeli' : 'Tambah Pembeli' ?></h4>
        <p class="text-gray-500 text-sm mt-1">Data ini dipakai untuk relasi pesanan dan laporan pelanggan.</p>
      </div>
      <?php if ($edit): ?><a href="customers.php" class="text-sm font-semibold text-red-600">Batal edit</a><?php endif; ?>
    </div>
    <form method="post" class="grid gap-6 md:grid-cols-2">
      <input type="hidden" name="customer_id" value="<?= e((string)($edit['id'] ?? '')) ?>" />
      <div>
        <label class="block text-sm font-medium text-gray-700 mb-2">Nama Pembeli</label>
        <input type="text" name="name" value="<?= e($edit['name'] ?? '') ?>" class="w-full rounded-lg border border-gray-200 px-4 py-3 text-sm focus:border-red-500 focus:outline-none" required />
      </div>
      <div>
        <label class="block text-sm font-medium text-gray-700 mb-2">Email</label>
        <input type="email" name="email" value="<?= e($edit['email'] ?? '') ?>" class="w-full rounded-lg border border-gray-200 px-4 py-3 text-sm focus:border-red-500 focus:outline-none" required />
      </div>
      <div>
        <label class="block text-sm font-medium text-gray-700 mb-2">No. Telepon</label>
        <input type="tel" name="phone" value="<?= e($edit['phone'] ?? '') ?>" class="w-full rounded-lg border border-gray-200 px-4 py-3 text-sm focus:border-red-500 focus:outline-none" />
      </div>
      <div>
        <label class="block text-sm font-medium text-gray-700 mb-2">Negara</label>
        <input type="text" name="country" value="<?= e($edit['country'] ?? '') ?>" class="w-full rounded-lg border border-gray-200 px-4 py-3 text-sm focus:border-red-500 focus:outline-none" />
      </div>
      <div>
        <label class="block text-sm font-medium text-gray-700 mb-2">Tipe Member</label>
        <select name="membership" class="w-full rounded-lg border border-gray-200 px-4 py-3 text-sm focus:border-red-500 focus:outline-none">
          <?php foreach (['Regular', 'VIP', 'Loyalty'] as $membership): ?>
            <option value="<?= e($membership) ?>" <?= selected($edit['membership'] ?? '', $membership) ?>><?= e($membership) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="md:col-span-2">
        <label class="block text-sm font-medium text-gray-700 mb-2">Catatan</label>
        <textarea name="notes" rows="3" class="w-full rounded-lg border border-gray-200 px-4 py-3 text-sm focus:border-red-500 focus:outline-none"><?= e($edit['notes'] ?? '') ?></textarea>
      </div>
      <div class="md:col-span-2 flex flex-wrap gap-3 justify-end">
        <button type="submit" name="action" value="<?= $edit ? 'update' : 'create' ?>" class="rounded-lg bg-red-600 px-5 py-3 text-sm font-semibold text-white hover:bg-red-700 transition"><?= $edit ? 'Update Pembeli' : 'Tambah Pembeli' ?></button>
        <?php if ($edit): ?>
          <button type="submit" name="action" value="delete" onclick="return confirm('Hapus pembeli ini?')" class="rounded-lg border border-red-200 bg-red-50 px-5 py-3 text-sm font-semibold text-red-700 hover:bg-red-100 transition">Hapus Pembeli</button>
        <?php endif; ?>
      </div>
    </form>
  </div>

  <div class="bg-white rounded-lg p-6 shadow table-section card-hover">
    <h4 class="text-lg font-bold text-gray-900 mb-6">Database Pembeli</h4>
    <div class="overflow-x-auto">
      <table class="w-full">
        <thead>
          <tr class="border-b border-gray-200">
            <th class="text-left py-3 px-4 text-sm font-semibold text-gray-700">Nama</th>
            <th class="text-left py-3 px-4 text-sm font-semibold text-gray-700">Email</th>
            <th class="text-left py-3 px-4 text-sm font-semibold text-gray-700">Telepon</th>
            <th class="text-left py-3 px-4 text-sm font-semibold text-gray-700">Negara</th>
            <th class="text-left py-3 px-4 text-sm font-semibold text-gray-700">Member</th>
            <th class="text-left py-3 px-4 text-sm font-semibold text-gray-700">Aksi</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-gray-200">
          <?php foreach ($customers as $customer): ?>
            <tr class="hover:bg-gray-50 transition table-row">
              <td class="py-4 px-4 text-sm font-medium text-gray-900"><?= e($customer['name']) ?></td>
              <td class="py-4 px-4 text-sm text-gray-600"><?= e($customer['email']) ?></td>
              <td class="py-4 px-4 text-sm text-gray-600"><?= e($customer['phone']) ?></td>
              <td class="py-4 px-4 text-sm text-gray-600"><?= e($customer['country']) ?></td>
              <td class="py-4 px-4 text-sm text-gray-600"><?= e($customer['membership']) ?></td>
              <td class="py-4 px-4 text-sm"><a class="font-semibold text-red-600" href="customers.php?edit=<?= (int)$customer['id'] ?>">Edit</a></td>
            </tr>
          <?php endforeach; ?>
          <?php if (!$customers): ?>
            <tr><td colspan="6" class="py-6 px-4 text-center text-sm text-gray-500">Belum ada data pembeli.</td></tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
