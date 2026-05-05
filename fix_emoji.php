<?php
$files = [
    __DIR__ . '/resources/views/admin/dashboard.blade.php',
    __DIR__ . '/resources/views/customer/dashboard.blade.php',
    __DIR__ . '/resources/views/owner/dashboard.blade.php',
];
foreach ($files as $f) {
    $c = file_get_contents($f);
    // Remove non-ASCII sequences that appear before known Indonesian menu words (mojibake emoji)
    $c = preg_replace('/[^\x00-\x7F]+(?=\s*(Kelola|Chat|Profil|Halaman|Keluar|Panel|Laporan|History|Dashboard|Tempat|Booking|Akomodasi|Profile|Ringkasan|Tentang|Login|Admin|Owner|Pesan|Riwayat|Penginapan|Alat|Supplier))/u', '', $c);
    file_put_contents($f, $c);
    echo "Fixed: " . basename($f) . "\n";
}
echo "All done\n";
