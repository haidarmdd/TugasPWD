<?php
// ==========================================
// CART.PHP - Halaman Shopping Cart
// ==========================================
// Halaman ini punya 2 tugas utama:
// 1. Memproses aksi user (tambah produk)
// 2. Menampilkan isi cart ke user
// ==========================================

// LANGKAH 1: Nyalakan session
// Session itu seperti "tas belanja sementara" yang disimpan di server
// Harus dipanggil PERTAMA KALI sebelum bisa pakai $_SESSION
session_start();

// LANGKAH 2: Siapkan cart jika belum ada
// Pertama kali user buka halaman ini, cart belum ada
// Jadi kita buat dulu array kosong sebagai wadahnya
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = array();
}

// ==========================================
// PROSES TAMBAH PRODUK KE CART
// ==========================================
// Bagian ini jalan kalau user klik tombol "Beli" di detail.php
// Data produk dikirim lewat POST (tersembunyi, tidak kelihatan di URL)
if (isset($_POST['action']) && $_POST['action'] == 'beli') {

    // Ambil data produk yang dikirim dari form di detail.php
    $productId   = $_POST['product_id'];     // ID produk
    $productName = $_POST['product_name'];   // Nama produk
    $unitPrice   = $_POST['unit_price'];     // Harga satuan
    $quantity    = (int) $_POST['quantity']; // Jumlah beli (dikonversi ke angka bulat)

    // Cek apakah produk ini sudah pernah ditambahkan ke cart sebelumnya
    $sudahAda = false; // Anggap belum ada dulu

    // Cek satu per satu isi cart
    // Tanda & di &$item artinya kita langsung edit data aslinya, bukan salinannya
    foreach ($_SESSION['cart'] as &$item) {
        if ($item['product_id'] == $productId) {
            // Produk sudah ada! Tambahkan jumlahnya saja, jangan duplikat
            $item['quantity'] += $quantity;
            $sudahAda = true;
            break; // Sudah ketemu, tidak perlu cek yang lain
        }
    }
    // Wajib dihapus setelah foreach pakai &
    // Kalau tidak, variabel $item bisa secara tidak sengaja mengubah data terakhir di array
    unset($item);

    // Kalau produk belum ada di cart sama sekali, tambahkan sebagai item baru
    if (!$sudahAda) {
        $_SESSION['cart'][] = array(
            'product_id'   => $productId,
            'product_name' => $productName,
            'unit_price'   => $unitPrice,
            'quantity'     => $quantity
        );
    }
}

// Variabel untuk menampung total harga semua produk di cart
$totalHarga = 0;
?>

<!DOCTYPE html>
<html>
<head>
    <title>Shopping Cart</title>
</head>
<body>
    <h1>Shopping Cart</h1>

    <?php if (count($_SESSION['cart']) == 0) { ?>
        <!-- Kalau cart kosong, tampilkan pesan ini -->
        <p>Keranjang belanja masih kosong.</p>
    <?php } else { ?>

    <!-- Kalau cart ada isinya, tampilkan tabel -->
    <table border="1" cellpadding="8">
        <tr>
            <th>Product ID</th>
            <th>Product Name</th>
            <th>Unit Price</th>
            <th>Quantity</th>
            <th>Subtotal</th>
        </tr>

        <?php
        // Tampilkan setiap produk yang ada di cart satu per satu
        foreach ($_SESSION['cart'] as $item) {

            // Hitung subtotal: harga satuan x jumlah beli
            $subtotal = $item['unit_price'] * $item['quantity'];

            // Tambahkan subtotal ini ke total harga keseluruhan
            $totalHarga += $subtotal;
        ?>
        <tr>
            <td><?php echo $item['product_id']; ?></td>
            <td><?php echo $item['product_name']; ?></td>
            <td><?php echo $item['unit_price']; ?></td>
            <td><?php echo $item['quantity']; ?></td>
            <td><?php echo $subtotal; ?></td>
        </tr>
        <?php } ?>

        <!-- Baris terakhir: tampilkan total harga semua produk -->
        <!-- colspan=4 artinya sel "Total Harga" ini menggabungkan 4 kolom sekaligus -->
        <tr>
            <th colspan="4">Total Harga</th>
            <!-- <b> dipakai biar angka total harga terlihat tebal/bold -->
            <td><b><?php echo $totalHarga; ?></b></td>
        </tr>
    </table>

    <br>
    <!-- Link untuk kembali ke halaman kategori dan tambah produk lain -->
    <a href="index.php">Tambah Produk Lain</a>

    <?php } ?>

</body>
</html>