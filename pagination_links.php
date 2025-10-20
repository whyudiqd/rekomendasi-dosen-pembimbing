<?php
// Jangan tampilkan pagination jika hanya ada 1 halaman atau kurang
if ($total_pages <= 1) {
    return;
}
?>

<div class="mt-6 flex items-center justify-center space-x-1">
    <span class="px-4 py-2 text-sm font-semibold text-gray-700 bg-gray-200 rounded-md">
        Halaman <?= $current_page ?> dari <?= $total_pages ?>
    </span>

    <?php if ($current_page > 1): ?>
        <a href="?page=<?= $page ?>&halaman=<?= $current_page - 1 ?>" class="px-4 py-2 text-sm font-semibold text-white bg-gray-800 rounded-md hover:bg-gray-700 transition-colors">
            &laquo;
        </a>
    <?php endif; ?>

    <?php
    // Logika untuk menampilkan nomor halaman yang terbatas (misal: 1 ... 4 5 6 ... 10)
    $range = 2;
    for ($i = 1; $i <= $total_pages; $i++):
        if ($i == 1 || $i == $total_pages || ($i >= $current_page - $range && $i <= $current_page + $range)):
    ?>
        <a href="?page=<?= $page ?>&halaman=<?= $i ?>" 
           class="px-4 py-2 text-sm font-semibold rounded-md transition-colors
                  <?= ($i == $current_page) 
                      ? 'bg-blue-600 text-white' // Gaya untuk halaman aktif
                      : 'bg-gray-800 text-white hover:bg-gray-700' // Gaya untuk halaman lain
                  ?>">
            <?= $i ?>
        </a>
    <?php
        // Tambahkan elipsis (...) jika perlu
        elseif ($i == 2 || $i == $total_pages - 1):
            if (($i == 2 && $current_page - $range > 2) || ($i == $total_pages - 1 && $current_page + $range < $total_pages - 1)):
    ?>
        <span class="px-4 py-2 text-sm font-semibold text-gray-700">...</span>
    <?php
            endif;
        endif;
    endfor;
    ?>

    <?php if ($current_page < $total_pages): ?>
        <a href="?page=<?= $page ?>&halaman=<?= $current_page + 1 ?>" class="px-4 py-2 text-sm font-semibold text-white bg-gray-800 rounded-md hover:bg-gray-700 transition-colors">
            &raquo;
        </a>
    <?php endif; ?>
</div>