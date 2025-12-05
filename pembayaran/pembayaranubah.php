<?php
    ob_start(); // Memulai output buffering
    session_start(); // Adding session start
    include '../koneksi.php';
    $query = mysqli_query($conn, "SELECT * FROM pembayaran WHERE IDPembayaran = '$_GET[IDPembayaran]'");
    $data = mysqli_fetch_array($query);
?>

<html>
<head>
<style>
    body {
        font-family: Arial, sans-serif;
        background: linear-gradient(to right, rgba(62, 85, 179, 0.8), rgba(255, 202, 236, 0.9), rgba(165, 196, 231, 0.8));
        margin: 0;
        padding: 0;
        background-attachment: fixed;
    }

    h3 {
        color: #192352;
        text-align: center;
        margin-top: 25px;
        text-shadow: 1px 1px 2px rgba(161, 196, 253, 0.5);
        font-weight: bold;
        letter-spacing: 0.5px;
    }

    form {
        margin: 20px auto;
        width: 90%;
        background-color: rgba(255, 255, 255, 0.92);
        padding: 25px;
        border-radius: 8px;
        box-shadow: 0 4px 15px rgba(25, 35, 82, 0.3);
        border-top: 3px solid #192352;
        border-bottom: 3px solid #a1c4fd;
    }

    .form-container {
        display: flex;
        flex-wrap: wrap;
        margin: 0 -10px; /* Negative margin for the container */
    }

    .column {
        flex: 1;
        min-width: 300px;
        padding: 0 10px; /* Padding for the columns */
    }

    table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 20px;
        overflow: hidden;
        border-radius: 5px;
        box-shadow: 0 2px 8px rgba(25, 35, 82, 0.15);
    }

    table td {
        padding: 12px;
        border: 1px solid #d9e1f9;
    }

    table th {
        padding: 14px 10px;
        background-color: #192352;
        color: #fff;
        border: 1px solid #151e42;
        font-weight: 600;
    }

    table tr:nth-child(even) {
        background-color: #e3ecff;
    }

    table tr:nth-child(odd) {
        background-color: #f4f7ff;
    }

    table tr:hover {
        background-color: #e9f0ff;
    }

    input[type="text"],
    input[type="number"],
    input[type="date"],
    input[type="datetime"],
    select {
        padding: 10px;
        width: 100%;
        box-sizing: border-box;
        border: 1px solid #a1c4fd;
        border-radius: 5px;
        transition: all 0.3s ease;
    }

    input[type="text"]:focus,
    input[type="number"]:focus,
    input[type="date"]:focus,
    input[type="datetime"]:focus,
    select:focus {
        border-color: #5060c0;
        outline: none;
        box-shadow: 0 0 8px rgba(80, 96, 192, 0.5);
    }

    .action-buttons {
        display: flex;
        justify-content: center;
        gap: 20px;
        margin-top: 30px;
    }

    .btn {
        padding: 10px 22px;
        background-color: #192352;
        color: #fff;
        border: none;
        cursor: pointer;
        border-radius: 5px;
        font-weight: 600;
        letter-spacing: 0.5px;
        transition: all 0.3s ease;
        text-decoration: none;
        display: inline-block;
        text-align: center;
        min-width: 120px;
    }

    .btn:hover {
        background-color: #304080;
        transform: translateY(-2px);
        box-shadow: 0 4px 10px rgba(25, 35, 82, 0.4);
    }

    .btn-cancel {
        background-color: #e3ecff;
        color: #192352;
        border: 1px solid #192352;
    }

    .btn-cancel:hover {
        background-color: #b8c6ff;
        color: #192352;
    }

    .header-actions {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 20px;
    }
</style>
</head>
<body>
<form action="" method="post" onsubmit="return confirm('Apakah Anda yakin ingin mengubah data?');">
    <h3>FORM UBAH PEMBAYARAN</h3>
    
    <div class="header-actions">
        <a class="btn btn-cancel" href="pembayaranlihat.php">Kembali</a>
    </div>
    
    <div class="form-container">
        <!-- Left Column -->
        <div class="column">
            <table>
                <tr>
                    <td>ID Pembayaran</td>
                    <td><input type="text" name="IDPembayaran" value="<?php echo $data['IDPembayaran']; ?>" readonly></td>
                </tr>
                <tr>
                    <td>Pelanggan</td>
                    <td>
                        <select name="Nomor_Polisi">
                            <?php
                            $ambilkendaraan = mysqli_query($conn, "SELECT k.Nomor_Polisi, p.Nama_Pelanggan 
                                                                FROM kendaraan k 
                                                                JOIN pelanggan p ON p.IDPelanggan = k.IDPelanggan");
                            while ($kendaraan = mysqli_fetch_array($ambilkendaraan)) {
                                $selected = ($data['Nomor_Polisi'] == $kendaraan['Nomor_Polisi']) ? 'selected' : '';
                                echo "<option value='" . $kendaraan['Nomor_Polisi'] . "' $selected>" . $kendaraan['Nama_Pelanggan'] . "</option>";
                            }
                            ?>
                        </select>
                    </td>
                </tr>
                <tr>
                    <td>Mekanik</td>
                    <td>
                        <select name="IDMekanik">
                            <?php
                            $ambilmekanik = mysqli_query($conn, "SELECT * FROM mekanik");
                            while ($mekanik = mysqli_fetch_array($ambilmekanik)) {
                                $selected = ($data['IDMekanik'] == $mekanik['IDMekanik']) ? 'selected' : '';
                                echo "<option value='" . $mekanik['IDMekanik'] . "' $selected>" . $mekanik['Nama_Mekanik'] . "</option>";
                            }
                            ?>
                        </select>
                    </td>
                </tr>
                <tr>
                    <td>Work Order</td>
                    <td><input type="text" name="Work_Order" value="<?php echo $data['Work_Order']; ?>"></td>
                </tr>
                <tr>
                    <td>Paket Service</td>
                    <td><input type="text" name="Paket_Service" value="<?php echo $data['Paket_Service']; ?>"></td>
                </tr>
                <tr>
                    <td>KM Masuk</td>
                    <td><input type="number" name="KM_Service" value="<?php echo $data['KM_Service']; ?>"></td>
                </tr>
                <tr>
                    <td>KM Selesai</td>
                    <td><input type="number" name="KM_Selesai" value="<?php echo $data['KM_Selesai']; ?>"></td>
                </tr>
                <tr>
                    <td>Waktu Masuk</td>
                    <td><input type="datetime" name="Waktu_MasukService" value="<?php echo $data['Waktu_MasukService']; ?>"></td>
                </tr>
                <tr>
                    <td>Waktu Selesai</td>
                    <td><input type="datetime" name="Waktu_SelesaiService" value="<?php echo $data['Waktu_SelesaiService']; ?>"></td>
                </tr>
            </table>
        </div>
        
        <!-- Right Column -->
        <div class="column">
            <table>
                <tr>
                    <td>Saran</td>
                    <td><input type="text" name="Saran" value="<?php echo $data['Saran']; ?>"></td>
                </tr>
                <tr>
                    <td>Total Harga Suku Cadang (Rp)</td>
                    <td><input type="number" name="TotalHarga_SukuCadang" value="<?php echo $data['TotalHarga_SukuCadang']; ?>"></td>
                </tr>
                <tr>
                    <td>Pajak Suku Cadang (Rp)</td>
                    <td><input type="number" name="Pajak_SukuCadang" value="<?php echo $data['Pajak_SukuCadang']; ?>"></td>
                </tr>
                <tr>
                    <td>Total Harga Jasa (Rp)</td>
                    <td><input type="number" name="TotalHarga_Jasa" value="<?php echo $data['TotalHarga_Jasa']; ?>"></td>
                </tr>
                <tr>
                    <td>Pajak Jasa (Rp)</td>
                    <td><input type="number" name="Pajak_Jasa" value="<?php echo $data['Pajak_Jasa']; ?>"></td>
                </tr>
                <tr>
                    <td>Tanggal</td>
                    <td><input type="date" name="Tanggal_Pembayaran" value="<?php echo $data['Tanggal_Pembayaran']; ?>"></td>
                </tr>
                <tr>
                    <td>Metode Pembayaran</td>
                    <td>
                        <select name="Metode_Pembayaran">
                            <option value="" <?php if($data['Metode_Pembayaran'] == '') echo 'selected'; ?>>--Pilih--</option>
                            <option value="Tunai" <?php if($data['Metode_Pembayaran'] == 'Tunai') echo 'selected'; ?>>Tunai</option>
                            <option value="Transfer" <?php if($data['Metode_Pembayaran'] == 'Transfer') echo 'selected'; ?>>Transfer</option>
                        </select>
                    </td>
                </tr>
                <tr>
                    <td>Total Tagihan (Rp)</td>
                    <td><input type="number" name="Total_Tagihan" value="<?php echo $data['Total_Tagihan']; ?>"></td>
                </tr>
            </table>
        </div>
    </div>
    
    <div class="action-buttons">
        <input type="reset" class="btn btn-cancel" value="Batal" onclick="return confirm('Apakah Anda yakin ingin membatalkan?');">
        <input type="submit" name="proses" value="Ubah" class="btn">
    </div>
</form>
</body>
</html>

<?php
if (isset($_POST['proses'])) {
    $IDPembayaran = $_POST['IDPembayaran'];
    $Nomor_Polisi = $_POST['Nomor_Polisi'];
    $IDMekanik = $_POST['IDMekanik'];
    $Work_Order = $_POST['Work_Order'];
    $Paket_Service = $_POST['Paket_Service'];
    $KM_Service = $_POST['KM_Service'];
    $KM_Selesai = $_POST['KM_Selesai'];
    $Waktu_MasukService = $_POST['Waktu_MasukService'];
    $Waktu_SelesaiService = $_POST['Waktu_SelesaiService'];
    $Saran = $_POST['Saran'];
    $TotalHarga_SukuCadang = $_POST['TotalHarga_SukuCadang'];
    $Pajak_SukuCadang = $_POST['Pajak_SukuCadang'];
    $TotalHarga_Jasa = $_POST['TotalHarga_Jasa'];
    $Pajak_Jasa = $_POST['Pajak_Jasa'];
    $Tanggal_Pembayaran = $_POST['Tanggal_Pembayaran'];
    $Metode_Pembayaran = $_POST['Metode_Pembayaran'];
    $Total_Tagihan = $_POST['Total_Tagihan'];

    $update_query = "UPDATE pembayaran SET 
        Nomor_Polisi='$Nomor_Polisi',
        IDMekanik='$IDMekanik',
        Work_Order='$Work_Order',
        Paket_Service='$Paket_Service',
        KM_Service='$KM_Service',
        KM_Selesai='$KM_Selesai',
        Waktu_MasukService='$Waktu_MasukService',
        Waktu_SelesaiService='$Waktu_SelesaiService',
        Saran = '$Saran', 
        TotalHarga_SukuCadang = '$TotalHarga_SukuCadang',
        Pajak_SukuCadang = '$Pajak_SukuCadang',
        TotalHarga_Jasa = '$TotalHarga_Jasa',
        Pajak_Jasa = '$Pajak_Jasa',
        Tanggal_Pembayaran = '$Tanggal_Pembayaran',
        Metode_Pembayaran = '$Metode_Pembayaran',
        Total_Tagihan='$Total_Tagihan'
        WHERE IDPembayaran='$IDPembayaran'";

    if (mysqli_query($conn, $update_query)) {
        $_SESSION['message'] = 'Data berhasil diubah!'; // Added session message
        header("Location: pembayaranlihat.php");
        exit();
    } else {
        echo "Gagal memperbarui data: " . mysqli_error($conn);
    }
}
ob_end_flush(); // Mengakhiri output buffering
?>