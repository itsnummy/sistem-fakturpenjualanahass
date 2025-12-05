<?php
ob_start();
session_start(); 
include '../koneksi.php';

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

    // Pastikan koneksi berhasil
    if (!$conn) {
        die("Koneksi gagal: " . mysqli_connect_error());
    }

    // Query untuk menyimpan data
    $query = "INSERT INTO pembayaran VALUES ('$IDPembayaran','$Nomor_Polisi','$IDMekanik','$Work_Order','$Paket_Service','$KM_Service','$KM_Selesai','$Waktu_MasukService','$Waktu_SelesaiService','$Saran','$TotalHarga_SukuCadang','$Pajak_SukuCadang','$TotalHarga_Jasa','$Pajak_Jasa','$Tanggal_Pembayaran','$Metode_Pembayaran','$Total_Tagihan')";
    
    if (mysqli_query($conn, $query)) {
        $_SESSION['message'] = 'Data berhasil ditambah!'; 
        header("Location: pembayaranlihat.php");
        exit(); // Pastikan script berhenti setelah header()
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
ob_end_flush();
?>

<html>
<head>
<style>
  body {
    font-family: Arial, sans-serif;
    background: linear-gradient(135deg, #a1c4fd, #c2e9fb, #fbc2eb);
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
}

form {
    margin: 20px auto;
    width: 80%;
    background-color: rgba(255, 255, 255, 0.95);
    padding: 25px;
    border-radius: 8px;
    box-shadow: 0 4px 12px rgba(25, 35, 82, 0.35);
    border-top: 3px solid #192352;
    border-bottom: 3px solid #fbc2eb;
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
    background-color: #f0e9fb;
}

input[type="text"],
input[type="number"] {
    padding: 10px;
    width: 100%;
    box-sizing: border-box;
    border: 1px solid #a1c4fd;
    border-radius: 5px;
    transition: all 0.3s ease;
}

input[type="text"]:focus,
input[type="number"]:focus {
    border-color: #fbc2eb;
    outline: none;
    box-shadow: 0 0 8px rgba(251, 194, 235, 0.6);
}

input[type="submit"],
.batal {
    padding: 10px 22px;
    background-color: #192352;
    color: #fff;
    border: none;
    cursor: pointer;
    border-radius: 5px;
    font-weight: 600;
    letter-spacing: 0.5px;
    transition: all 0.3s ease;
}

input[type="submit"]:hover,
.batal:hover {
    background-color: #304080;
    transform: translateY(-2px);
    box-shadow: 0 4px 10px rgba(25, 35, 82, 0.4);
}

/* Tombol Edit, Hapus, Kembali */
.edit,
.hapus,
.kembali {
    padding: 8px 12px;
    text-decoration: none;
    border-radius: 4px;
    display: inline-block;
    font-weight: 500;
    transition: all 0.3s ease;
    margin: 0 3px;
}

.edit {
    background-color: #304080;
    color: #fff;
}

.hapus {
    background-color: #304080;
    color: #fff;
}

.edit:hover,
.hapus:hover {
    background-color: #5060c0;
    transform: translateY(-2px);
    box-shadow: 0 3px 8px rgba(25, 35, 82, 0.3);
}

/* Tombol Kembali */
.kembali {
    background-color: #e3ecff;
    color: #192352;
    border: 1px solid #192352;
}

.kembali:hover {
    background-color: #d9e1f9;
    color: #192352;
    transform: translateY(-2px);
    box-shadow: 0 3px 8px rgba(25, 35, 82, 0.2);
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


</style>
</head>
<body>
    <h3> AHASS 6703 BEKASI </h3>
    <form action="" method="post" onsubmit="return confirm('Apakah Anda yakin ingin menyimpan data?');">
    <h3>FORM TAMBAH PEMBAYARAN</h3>
    <a class="kembali" href="pembayaranlihat.php">Kembali</a>
    <div class="form-container">
        <!-- Left Column -->
        <div class="column">
            <table>
            <tr>
                <td>ID Pembayaran</td>
                <td><input type="text" name="IDPembayaran"></td>
            </tr>
            <tr>
                <td>Pelanggan</td>
                <td>
                    <select name="Nomor_Polisi" required>
                        <option value="">--Pilih--</option>
                        <?php
                        $query = mysqli_query($conn, "SELECT * 
                                                    FROM kendaraan k
                                                    JOIN pelanggan p ON p.IDPelanggan = k.IDPelanggan");
                        while ($data = mysqli_fetch_array($query)) {
                            echo "<option value='" . $data['Nomor_Polisi'] . "'>" . $data['Nama_Pelanggan']. "</option>";
                        }
                        ?>
                    </select>
                </td>
            </tr>

            <tr>
                <td>Mekanik</td>
                <td>
                    <select name="IDMekanik" required>
                        <option value="">--Pilih--</option>
                        <?php
                        $query = mysqli_query($conn, "SELECT * FROM mekanik");
                        while ($data = mysqli_fetch_array($query)) {
                            echo "<option value='" . $data['IDMekanik'] . "'>" . $data['Nama_Mekanik'] . "</option>";
                        }
                        ?>
                    </select>
                </td>
            </tr>
            <tr><td>Work Order</td><td><input type="text" name="Work_Order"></td></tr>
            <tr><td>Paket Service</td><td><input type="text" name="Paket_Service"></td></tr>
            <tr><td>KM Masuk</td><td><input type="number" name="KM_Service"></td></tr>
            <tr><td>KM Selesai</td><td><input type="number" name="KM_Selesai"></td></tr>
            <tr><td>Waktu Masuk</td><td><input type="datetime" name="Waktu_MasukService"></td></tr>
            <tr><td>Waktu Selesai</td><td><input type="datetime" name="Waktu_SelesaiService"></td></tr>
            </table>
            </div>
            
            <div class="column">
            <table>
            <tr><td>Saran</td><td><input type="text" name="Saran"></td></tr>
            <tr><td>Total Harga Suku Cadang (Rp)</td><td><input type="number" name="TotalHarga_SukuCadang"></td></tr>
            <tr><td>Pajak Suku Cadang (Rp)</td><td><input type="number" name="Pajak_SukuCadang"></td></tr>
            <tr><td>Total Harga Jasa (Rp)</td><td><input type="number" name="TotalHarga_Jasa"></td></tr>
            <tr><td>Pajak Jasa (Rp)</td><td><input type="number" name="Pajak_Jasa"></td></tr>
            <tr><td>Tanggal</td><td><input type="date" name="Tanggal_Pembayaran"></td></tr>
            <tr><td>Metode Pembayaran</td><td><select name="Metode_Pembayaran"><option value="">--Pilih--</option><option value="Tunai">Tunai</option><option value="Transfer">Transfer</option></select></td></tr>
            <tr><td>Total Tagihan (Rp)</td><td><input type="number" name="Total_Tagihan"></td></tr>
            <tr>
            <td><input type="reset" class="batal" value="Batal" onclick="return confirm('Apakah Anda yakin ingin membatalkan?');"></td>
            <td><input type="submit" name="proses" value="Simpan"> </td>
            </tr>
            </table>
            </div>
    </form>
</body>
</html>
