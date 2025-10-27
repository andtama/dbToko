<?php
include "koneksi.php";

$sql = "INSERT INTO produk (id, nama_produk, harga, stok, deskripsi, foto)
        VALUES (1, 'Aglonema Suksom', 40000, 10, '-', 'aglonemaSuksom.jpg')";

if ($conn->query($sql) === TRUE) {
    echo "Data baru berhasil ditambahkan!";
} else {
    echo "Error: " . $sql . "<br>" . $conn->error;
}

$conn->close();
?>
