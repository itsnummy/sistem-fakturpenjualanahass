<?php
// include database connection file
include '../koneksi.php';
 
// Get id from URL to delete that user
if (isset($_GET['IDMekanik'])) {
    $IDMekanik=$_GET['IDMekanik'];
}
 
// Delete user row from table based on given id
$result = mysqli_query($conn, "DELETE FROM mekanik WHERE IDMekanik='$IDMekanik'");
 
// After delete redirect to Home, so that latest user list will be displayed.
header("Location:mekaniklihat.php");
?>