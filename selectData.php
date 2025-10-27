<?php
include "koneksi.php";

$sql = "SELECT * FROM produk";
$hasil = $conn->query($sql);

if ($hasil->num_rows > 0) {
    while($row = $hasil->fetch_assoc()) {
        echo $row["id"] . ". " . $row["nama_produk"] . " - Rp " , $row["harga"] . "<br>";
    }
} else {
    echo "Jumlah record: o (Belum ada data)";
}

$conn->close();
?>
