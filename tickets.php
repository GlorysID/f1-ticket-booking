<?php
require_once __DIR__ . '/includes/functions.php';

$currentPage = 'tickets';
$pageTitle = 'Formula 1 - Tiket';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    $id = (int) ($_POST['ticket_id'] ?? 0);
    $name = trim($_POST['ticket_name'] ?? '');
    $category = $_POST['category'] ?? 'VIP';
    $price = (float) ($_POST['price'] ?? 0);
    $available = (int) ($_POST['available'] ?? 0);
    $eventDate = $_POST['event_date'] ?? date('Y-m-d');
    $description = trim($_POST['description'] ?? '');

    if (!db_ready()) {
        set_flash('error', 'Database belum tersambung.');
    } elseif ($action === 'delete' && $id > 0) {
        execute_query('DELETE FROM tickets WHERE id = ?', 'i', [$id]);
        set_flash('success', 'Data tiket berhasil dihapus.');
    } elseif ($name === '' || $price <= 0 || $available < 0) {
        set_flash('error', 'Nama, harga, dan ketersediaan tiket wajib diisi dengan benar.');
    } elseif ($action === 'update' && $id > 0) {
        execute_query(
            'UPDATE tickets SET ticket_name = ?, category = ?, price = ?, available = ?, event_date = ?, description = ? WHERE id = ?',
            'ssdissi',
            [$name, $category, $price, $available, $eventDate, $description, $id]
        );
        set_flash('success', 'Data tiket berhasil diperbarui.');
    } else {
        execute_query(
            'INSERT INTO tickets (ticket_name, category, price, available, event_date, description) VALUES (?, ?, ?, ?, ?, ?)',
            'ssdiss',
            [$name, $category, $price, $available, $eventDate, $description]
        );
        set_flash('success', 'Data tiket berhasil ditambahkan.');
    }

    redirect('tickets.php');
}

$q = trim($_GET['q'] ?? '');
$editId = (int) ($_GET['edit'] ?? 0);
$where = $q !== '' ? 'WHERE ticket_name LIKE ? OR category LIKE ?' : '';
$tickets = $q !== ''
    ? fetch_all("SELECT * FROM tickets $where ORDER BY event_date DESC", 'ss', ["%$q%", "%$q%"])
    : fetch_all('SELECT * FROM tickets ORDER BY event_date DESC');
$edit = $editId > 0 ? fetch_one('SELECT * FROM tickets WHERE id = ?', 'i', [$editId]) : [];
$stats = fetch_one('SELECT COUNT(*) total_packages, COALESCE(SUM(available),0) total_available, COALESCE(SUM(price * available),0) inventory_value FROM tickets');

require __DIR__ . '/includes/header.php';
$heading = 'Manajemen Tiket';
$subtitle = 'Kelola paket tiket F1 langsung dari database MySQL.';
$searchPlaceholder = 'Cari paket tiket...';
require __DIR__ . '/includes/page_header.php';
?>
<div class="p-6 content-fade">
  <?php require __DIR__ . '/includes/alerts.php'; ?>

  <div class="grid grid-cols-3 gap-6 mb-8">
    <div class="bg-white rounded-lg p-6 shadow card-hover">
      <p class="text-gray-500 text-sm mb-1">Total Paket</p>
      <h3 class="text-3xl font-bold text-gray-900"><?= number_id($stats['total_packages'] ?? 0) ?></h3>
    </div>
    <div class="bg-white rounded-lg p-6 shadow card-hover">
      <p class="text-gray-500 text-sm mb-1">Stok Tersedia</p>
      <h3 class="text-3xl font-bold text-gray-900"><?= number_id($stats['total_available'] ?? 0) ?></h3>
    </div>
    <div class="bg-white rounded-lg p-6 shadow card-hover">
      <p class="text-gray-500 text-sm mb-1">Nilai Inventori</p>
      <h3 class="text-2xl font-bold text-gray-900"><?= money_idr($stats['inventory_value'] ?? 0) ?></h3>
    </div>
  </div>

  <div class="bg-white rounded-lg p-6 shadow mb-8 card-hover">
    <div class="flex items-center justify-between mb-6">
      <div>
        <h4 class="text-xl font-bold text-gray-900"><?= $edit ? 'Edit Tiket' : 'Tambah Tiket' ?></h4>
        <p class="text-gray-500 text-sm mt-1">Gunakan ID dari tombol edit untuk memperbarui atau menghapus data.</p>
      </div>
      <?php if ($edit): ?><a href="tickets.php" class="text-sm font-semibold text-red-600">Batal edit</a><?php endif; ?>
    </div>
    <form method="post" class="grid gap-6 md:grid-cols-2">
      <input type="hidden" name="ticket_id" value="<?= e((string)($edit['id'] ?? '')) ?>" />
      <div>
        <label class="block text-sm font-medium text-gray-700 mb-2">Nama Paket</label>
        <input type="text" name="ticket_name" value="<?= e($edit['ticket_name'] ?? '') ?>" placeholder="Contoh: VIP Weekend" class="w-full rounded-lg border border-gray-200 px-4 py-3 text-sm focus:border-red-500 focus:outline-none" required />
      </div>
      <div>
        <label class="block text-sm font-medium text-gray-700 mb-2">Kategori</label>
        <select name="category" class="w-full rounded-lg border border-gray-200 px-4 py-3 text-sm focus:border-red-500 focus:outline-none">
          <?php foreach (['VIP', 'Grandstand', 'General Admission'] as $category): ?>
            <option value="<?= e($category) ?>" <?= selected($edit['category'] ?? '', $category) ?>><?= e($category) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div>
        <label class="block text-sm font-medium text-gray-700 mb-2">Harga</label>
        <input type="number" name="price" value="<?= e((string)($edit['price'] ?? '')) ?>" placeholder="Harga tiket" class="w-full rounded-lg border border-gray-200 px-4 py-3 text-sm focus:border-red-500 focus:outline-none" required />
      </div>
      <div>
        <label class="block text-sm font-medium text-gray-700 mb-2">Ketersediaan</label>
        <input type="number" name="available" value="<?= e((string)($edit['available'] ?? '')) ?>" placeholder="Jumlah tersedia" class="w-full rounded-lg border border-gray-200 px-4 py-3 text-sm focus:border-red-500 focus:outline-none" required />
      </div>
      <div>
        <label class="block text-sm font-medium text-gray-700 mb-2">Tanggal Event</label>
        <input type="date" name="event_date" value="<?= e($edit['event_date'] ?? date('Y-m-d')) ?>" class="w-full rounded-lg border border-gray-200 px-4 py-3 text-sm focus:border-red-500 focus:outline-none" required />
      </div>
      <div class="md:col-span-2">
        <label class="block text-sm font-medium text-gray-700 mb-2">Deskripsi</label>
        <textarea name="description" rows="3" class="w-full rounded-lg border border-gray-200 px-4 py-3 text-sm focus:border-red-500 focus:outline-none"><?= e($edit['description'] ?? '') ?></textarea>
      </div>
      <div class="md:col-span-2 flex flex-wrap gap-3 justify-end">
        <button type="submit" name="action" value="<?= $edit ? 'update' : 'create' ?>" class="rounded-lg bg-red-600 px-5 py-3 text-sm font-semibold text-white hover:bg-red-700 transition"><?= $edit ? 'Update Tiket' : 'Simpan Tiket' ?></button>
        <?php if ($edit): ?>
          <button type="submit" name="action" value="delete" onclick="return confirm('Hapus tiket ini?')" class="rounded-lg border border-red-200 bg-red-50 px-5 py-3 text-sm font-semibold text-red-700 hover:bg-red-100 transition">Hapus Tiket</button>
        <?php endif; ?>
      </div>
    </form>
  </div>

  <div class="bg-white rounded-lg p-6 shadow table-section card-hover">
    <div class="flex justify-between items-center mb-6">
      <h4 class="text-lg font-bold text-gray-900">Daftar Paket Tiket</h4>
    </div>
    <div class="overflow-x-auto">
      <table class="w-full">
        <thead>
          <tr class="border-b border-gray-200">
            <th class="text-left py-3 px-4 text-sm font-semibold text-gray-700">Paket</th>
            <th class="text-left py-3 px-4 text-sm font-semibold text-gray-700">Kategori</th>
            <th class="text-left py-3 px-4 text-sm font-semibold text-gray-700">Harga</th>
            <th class="text-left py-3 px-4 text-sm font-semibold text-gray-700">Stok</th>
            <th class="text-left py-3 px-4 text-sm font-semibold text-gray-700">Event</th>
            <th class="text-left py-3 px-4 text-sm font-semibold text-gray-700">Aksi</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-gray-200">
          <?php foreach ($tickets as $ticket): ?>
            <tr class="hover:bg-gray-50 transition table-row">
              <td class="py-4 px-4 text-sm font-medium text-gray-900"><?= e($ticket['ticket_name']) ?></td>
              <td class="py-4 px-4 text-sm text-gray-600"><?= e($ticket['category']) ?></td>
              <td class="py-4 px-4 text-sm text-gray-600"><?= money_idr($ticket['price']) ?></td>
              <td class="py-4 px-4 text-sm text-gray-600"><?= number_id($ticket['available']) ?></td>
              <td class="py-4 px-4 text-sm text-gray-600"><?= e($ticket['event_date']) ?></td>
              <td class="py-4 px-4 text-sm"><a class="font-semibold text-red-600" href="tickets.php?edit=<?= (int)$ticket['id'] ?>">Edit</a></td>
            </tr>
          <?php endforeach; ?>
          <?php if (!$tickets): ?>
            <tr><td colspan="6" class="py-6 px-4 text-center text-sm text-gray-500">Belum ada data tiket.</td></tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
