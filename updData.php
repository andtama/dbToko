<?php
include "koneksi.php";

$sql = "UPDATE produk SET stok = 50 WHERE id = 1";

if ($conn->query($sql) === TRUE) {
    echo "Record berhasil diupdate!<br>";
} else {
    echo "Error: " . $sql . "<br>" . $conn->error;
}

$conn->close();

include "selectData.php";
?>
