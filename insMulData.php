<?php
include "koneksi.php";

$sql = "INSERT INTO produk (id, nama_produk, harga, stok, deskripsi, foto)
        VALUES (2, 'Aglonema RoDudAnjamani', 65000, 8, null, 'aglonemaRoDudAnjanami.jpg');";

$sql .= "INSERT INTO produk (id, nama_produk, harga, stok, deskripsi, foto)
        VALUES (3, 'Aglonema Venus', 75000, 5, '-', 'aglonemaVensus.jpg');";

if ($conn->multi_query($sql) === TRUE) {
    echo "Beberapa data berhasil ditambahkan!";
} else {
    echo "Error: " . $sql. "<br>" . $conn->error;
}

$conn->close();
?>
