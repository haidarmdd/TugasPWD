<?php
// Halaman Ketiga: detail.php
// Menampilkan detail lengkap 1 produk yang dipilih dari halaman produk.php

// Menghubungkan ke database melalui file koneksi.php
include "koneksi.php";

// Ambil ProductID dari URL (dikirim lewat link di produk.php)
// Contoh URL: detail.php?id=12, maka $productId = 12
$productId = $_GET['id'];

// Query untuk mengambil detail produk
// p.* = ambil semua kolom dari tabel products
// c.CategoryName = ambil nama kategori dari tabel categories
// LEFT JOIN = gabungkan tabel products dan categories berdasarkan CategoryID yang sama
// WHERE = filter hanya produk dengan ProductID yang sesuai
$query = "SELECT p.*, c.CategoryName
          FROM products p
          LEFT JOIN categories c ON p.CategoryID = c.CategoryID
          WHERE p.ProductID = '$productId'";

// Jalankan query
$result = mysqli_query($koneksi, $query);

// Ambil 1 baris hasil query, simpan ke $produk
$produk = mysqli_fetch_assoc($result);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Detail Produk - <?php echo $produk['ProductName']; ?></title>
</head>
<body>
    <h1>Detail Produk</h1>

    <table border="1" cellpadding="8">
        <tr>
            <th>Product ID</th>
            <td><?php echo $produk['ProductID']; ?></td>
        </tr>
        <tr>
            <th>Product Name</th>
            <td><?php echo $produk['ProductName']; ?></td>
        </tr>
        <tr>
            <th>Category</th>
            <td><?php echo $produk['CategoryName']; ?></td>
        </tr>
        <tr>
            <th>Quantity Per Unit</th>
            <td><?php echo $produk['QuantityPerUnit']; ?></td>
        </tr>
        <tr>
            <th>Unit Price</th>
            <td><?php echo $produk['UnitPrice']; ?></td>
        </tr>
        <tr>
            <th>Units In Stock</th>
            <td><?php echo $produk['UnitsInStock']; ?></td>
        </tr>
        <tr>
            <!-- Discontinued: 1 = produk sudah tidak dijual, 0 = masih dijual -->
            <th>Discontinued</th>
            <td><?php echo $produk['Discontinued'] == 1 ? "Ya" : "Tidak"; ?></td>
        </tr>
    </table>

    <br>

    <!-- Form untuk membeli produk, data dikirim ke cart.php dengan method POST -->
    <?php if ($produk['Discontinued'] == 0) { ?>
        <form action="cart.php" method="post">
            <!-- Input hidden: data produk dikirim diam-diam ke cart.php tanpa ditampilkan ke user -->
            <input type="hidden" name="product_id" value="<?php echo $produk['ProductID']; ?>">
            <input type="hidden" name="product_name" value="<?php echo $produk['ProductName']; ?>">
            <input type="hidden" name="unit_price" value="<?php echo $produk['UnitPrice']; ?>">

            <label>Jumlah Beli:</label><br>
            <!-- Input jumlah beli, minimal 1, wajib diisi -->
            <input type="number" name="quantity" value="1" min="1" required>

            <!-- Tombol beli, mengirim action=beli ke cart.php -->
            <button type="submit" name="action" value="beli">Beli</button>
        </form>
    <?php } else { ?>
        <!-- Jika produk discontinued, sembunyikan form dan tampilkan pesan -->
        <p>Produk ini sudah tidak dijual.</p>
    <?php } ?>

    <br>
    <a href="produk.php?id=<?php echo $produk['CategoryID']; ?>">Kembali ke Daftar Produk</a>

</body>
</html>