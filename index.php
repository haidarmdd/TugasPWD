<?php
// Halaman Pertama: index.php
// Menampilkan daftar kategori. Setiap kategori bisa diklik menuju halaman kedua (produk.php)

// Menghubungkan ke database melalui file koneksi.php
include "koneksi.php";

// Query untuk mengambil semua data kategori (ID dan nama) dari tabel categories
$query = "SELECT CategoryID, CategoryName FROM categories";

// Menjalankan query ke database, hasilnya disimpan di $result
$result = mysqli_query($koneksi, $query);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Daftar Kategori - Northwind</title>
</head>
<body>
    <h1>Daftar Kategori Produk</h1>

    <table border="1" cellpadding="8">
        <tr>
            <th>ID Kategori</th>
            <th>Nama Kategori</th>
        </tr>

        <?php
        // Looping: ambil data satu per satu dari $result, simpan ke $row
        // Setiap baris $row berisi 1 kategori
        while ($row = mysqli_fetch_assoc($result)) {
        ?>
        <tr>
            <td><?php echo $row['CategoryID']; ?></td>
            <td>
                <!-- Nama kategori dibuat link, CategoryID dikirim lewat URL ke produk.php -->
                <a href="produk.php?id=<?php echo $row['CategoryID']; ?>">
                    <?php echo $row['CategoryName']; ?>
                </a>
            </td>
        </tr>
        <?php
        }
        ?>
    </table>

</body>
</html>