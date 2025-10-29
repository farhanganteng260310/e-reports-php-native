<?php
require '../configs/connect.php';

// Buat Variable yang menampung ID
$id =  $_GET['id'];

// Buat Method untuk menghapus data
if (isset($id)) {
    // Query untuk menghapus data berdasarkan ID
    $conn->query("DELETE FROM users WHERE id = $id");
    // Pengecekan apakah data berhasil dihapus
     if (mysqli_affected_rows($conn) >0) {
        echo "<script>
                alert('data berhasil ditambahkan');
                document.location.href = 'index.php';
            </script>";
    } else {
        echo "<script>
                alert('data gagal ditambahkan');
                document.location.href = 'index.php';
            </script>";
    }
    Header("Location: user-management.php");
    exit;
}

?>