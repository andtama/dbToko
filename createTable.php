<?php 
include "koneksi.php";

$sql = "CREATE TABLE produk (
     id INT(11) NOT NULL AUTO_INCREMENT,
     nama_produk VARCHAR(50) NOT NULL,
     harga DOUBLE DEFAULT NULL,
     stok INT(11) DEFAULT NULL,
     deskripsi VARCHAR(200) DEFAULT NULL,
     foto VARCHAR(100) DEFAULT NULL,
     PRIMARY KEY (id)
)";

if ($conn->query($sql) === TRUE) {
    echo "Tabel 'produk' create successfully";
} else {
    echo "Error creating table: " . $conn->error;
}

$conn->close();
?>
