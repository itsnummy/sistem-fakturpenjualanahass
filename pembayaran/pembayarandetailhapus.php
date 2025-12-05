<?php
include '../koneksi.php';

if (isset($_GET['IDPembayaran']) && isset($_GET['KodeItem'])) {
    $IDPembayaran = mysqli_real_escape_string($conn, $_GET['IDPembayaran']);
    $KodeItem = mysqli_real_escape_string($conn, $_GET['KodeItem']);
    
    $result = mysqli_query($conn, "DELETE FROM detail_pembayaran WHERE IDPembayaran = '$IDPembayaran' AND KodeItem = '$KodeItem' LIMIT 1");

    if ($result) {
        $query = "SELECT SUM(jumlah) AS total FROM detail_pembayaran WHERE IDPembayaran = '$IDPembayaran'";
        $totalResult = mysqli_query($conn, $query);
        
        if ($totalResult) {
            $row = mysqli_fetch_assoc($totalResult);
            $jumlah_rpBaru = $row['total'] ?? 0;

            $updateResult = mysqli_query($conn, "UPDATE pembayaran SET Total_Tagihan = '$jumlah_rpBaru' WHERE IDPembayaran = '$IDPembayaran'");

            if ($updateResult) {
                header("Location: pembayarandetail-lihat.php?IDPembayaran=$IDPembayaran");
                exit();
            } else {
                echo "Error updating total price: " . mysqli_error($conn);
            }
        } else {
            echo "Error calculating new total: " . mysqli_error($conn);
        }
    } else {
        echo "Error deleting item: " . mysqli_error($conn);
    }
} else {
    echo "Invalid parameters.";
}
?>
