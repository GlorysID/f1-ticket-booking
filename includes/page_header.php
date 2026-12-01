<?php
$heading = $heading ?? '';
$subtitle = $subtitle ?? '';
$searchPlaceholder = $searchPlaceholder ?? 'Cari data...';
?>
<div class="bg-white border-b border-gray-200 p-6 shadow-sm header-slide">
  <div class="flex justify-between items-center gap-6">
    <div>
      <h2 class="text-3xl font-bold text-gray-900"><?= e($heading) ?></h2>
      <p class="text-gray-500 text-sm mt-1"><?= e($subtitle) ?></p>
    </div>
    <form method="get" class="flex items-center gap-3">
      <input
        type="text"
        name="q"
        value="<?= e($_GET['q'] ?? '') ?>"
        placeholder="<?= e($searchPlaceholder) ?>"
        class="px-4 py-2 bg-gray-100 rounded-lg text-sm text-gray-700 placeholder-gray-500 focus:outline-none focus:bg-white focus:border focus:border-red-500 w-64 transition"
      />
      <button type="submit" class="rounded-lg bg-red-600 px-4 py-2 text-sm font-semibold text-white hover:bg-red-700 transition">Cari</button>
    </form>
  </div>
</div>
