<?php
// Halaman Kedua: produk.php
// Menampilkan daftar produk berdasarkan kategori yang dipilih di halaman pertama

// Menghubungkan ke database melalui file koneksi.php
include "koneksi.php";

// Ambil CategoryID dari URL (dikirim lewat link di index.php)
// Contoh URL: produk.php?id=4, maka $categoryId = 4
$categoryId = $_GET['id'];

// Query untuk mengambil nama kategori berdasarkan CategoryID
// Digunakan untuk ditampilkan sebagai judul halaman
$queryKategori = "SELECT CategoryName FROM categories WHERE CategoryID = '$categoryId'";

// Jalankan query kategori
$resultKategori = mysqli_query($koneksi, $queryKategori);

// Ambil 1 baris hasil query kategori, simpan ke $kategori
$kategori = mysqli_fetch_assoc($resultKategori);

// Query untuk mengambil semua produk yang CategoryID-nya sesuai
// Hanya ambil kolom yang diperlukan: ProductID, ProductName, UnitPrice
$queryProduk = "SELECT ProductID, ProductName, UnitPrice FROM products WHERE CategoryID = '$categoryId'";

// Jalankan query produk
$resultProduk = mysqli_query($koneksi, $queryProduk);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Daftar Produk - <?php echo $kategori['CategoryName']; ?></title>
</head>
<body>
    <h1>Daftar Produk Kategori: <?php echo $kategori['CategoryName']; ?></h1>

    <table border="1" cellpadding="8">
        <tr>
            <th>Product ID</th>
            <th>Product Name</th>
            <th>Unit Price</th>
        </tr>

        <?php
        // Looping: ambil data produk satu per satu dari $resultProduk
        while ($row = mysqli_fetch_assoc($resultProduk)) {
        ?>
        <tr>
            <td><?php echo $row['ProductID']; ?></td>
            <td>
                <!-- Nama produk dibuat link, ProductID dikirim lewat URL ke detail.php -->
                <a href="detail.php?id=<?php echo $row['ProductID']; ?>">
                    <?php echo $row['ProductName']; ?>
                </a>
            </td>
            <td><?php echo $row['UnitPrice']; ?></td>
        </tr>
        <?php
        }
        ?>
    </table>
    <br>

    <a href="index.php">Kembali ke Daftar Kategori</a>

</body>
</html>