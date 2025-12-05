<?php
// include database connection file
include '../koneksi.php';
 
// Get id from URL to delete that user
if (isset($_GET['Nomor_Polisi'])) {
    $Nomor_Polisi=$_GET['Nomor_Polisi'];
}
 
// Delete user row from table based on given id
$result = mysqli_query($conn, "DELETE FROM kendaraan WHERE Nomor_Polisi='$Nomor_Polisi'");
 
// After delete redirect to Home, so that latest user list will be displayed.
header("Location:kendaraanlihat.php");
?>