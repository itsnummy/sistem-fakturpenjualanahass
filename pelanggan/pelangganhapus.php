<?php
// include database connection file
include '../koneksi.php';
session_start(); // Mulai session

// Get id from URL to delete that user
if (isset($_GET['IDPelanggan'])) {
    $IDPelanggan = $_GET['IDPelanggan'];
    
    // Delete user row from table based on given id
    $result = mysqli_query($conn, "DELETE FROM pelanggan WHERE IDPelanggan='$IDPelanggan'");
    
    // Check if the deletion was successful
    if ($result) {
        $_SESSION['message'] = "Data berhasil dihapus.";  // Menyimpan pesan notifikasi
        $_SESSION['msg_type'] = "success";  // Tipe pesan (success)
    } else {
        $_SESSION['message'] = "Gagal menghapus data.";  // Menyimpan pesan notifikasi jika gagal
        $_SESSION['msg_type'] = "danger";  // Tipe pesan (danger)
    }
    
    // After delete, redirect to pelangganlihat.php
    header("Location: pelangganlihat.php");
}
?>