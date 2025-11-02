<?php
include 'koneksi.php'; // Memasukkan file koneksi ke database

// Query untuk mengambil data produk
$query = "SELECT * FROM produk";  // Sesuaikan nama tabel Anda
$result = $conn->query($query);

// Cek jika ada data
if ($result->num_rows > 0) {
    echo '<div class="produk-container">';
    
    // Output data dari setiap baris
    while ($row = $result->fetch_assoc()) {
        echo '<div class="produk-item">';
        echo '<img src="' . $row['gambar'] . '" alt="' . $row['nama_produk'] . '" class="produk-img">'; // Gambar produk
        echo '<h3>' . $row['nama_produk'] . '</h3>'; // Nama produk
        echo '<p>' . $row['deskripsi'] . '</p>'; // Deskripsi produk
        echo '<span class="harga">Rp ' . number_format($row['harga'], 0, ',', '.') . '</span>'; // Harga produk
        echo '<a href="detailproduk.php?id=' . $row['id'] . '" class="btn-detail">Lihat Detail</a>'; // Tautan ke detail produk
        echo '</div>';
    }
    echo '</div>';
} else {
    echo 'Tidak ada produk yang ditemukan.';
}

$conn->close();  // Menutup koneksi database
?>
