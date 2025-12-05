<?php
session_start();
if (isset($_POST['proses'])) {
    include '../koneksi.php';
    $Nomor_Polisi = $_POST['Nomor_Polisi'];
    $IDPelanggan = $_POST['IDPelanggan'];
    $Nomor_Rangka = $_POST['Nomor_Rangka'];
    $Nomor_Mesin = $_POST['Nomor_Mesin'];
    $Tahun = $_POST['Tahun'];
    $Model = $_POST['Model'];
    $Nomor_KPB = $_POST['Nomor_KPB'];

    mysqli_query($conn, "UPDATE kendaraan SET 
        IDPelanggan='$IDPelanggan', 
        Nomor_Rangka='$Nomor_Rangka', 
        Nomor_Mesin='$Nomor_Mesin', 
        Tahun='$Tahun', 
        Model='$Model', 
        Nomor_KPB='$Nomor_KPB' 
        WHERE Nomor_Polisi='$Nomor_Polisi'");

    $_SESSION['message'] = 'Data berhasil diubah!';
    header("location:kendaraanlihat.php");
    exit();
}
?>
<?php
    include '../koneksi.php';
    $query = mysqli_query($conn, "SELECT * FROM kendaraan WHERE Nomor_Polisi = '$_GET[Nomor_Polisi]'");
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
        width: 80%;
        background-color: rgba(255, 255, 255, 0.92);
        padding: 25px;
        border-radius: 8px;
        box-shadow: 0 4px 15px rgba(25, 35, 82, 0.3);
        border-top: 3px solid #192352;
        border-bottom: 3px solid #a1c4fd;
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
        border-color: #5060c0;
        outline: none;
        box-shadow: 0 0 8px rgba(80, 96, 192, 0.5);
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
        background-color: #b8c6ff;
        color: #192352;
        transform: translateY(-2px);
        box-shadow: 0 3px 8px rgba(25, 35, 82, 0.2);
    }
</style>
</head>
<body>
<form action="" method="post" onsubmit="return confirm('Apakah Anda yakin ingin mengubah data?');">
<table>
    <h3>FORM UBAH KENDARAAN</h3>
    <a class="kembali" href="kendaraanlihat.php">Kembali</a>
    <tr>
        <td>Nomor Polisi</td>
        <td><input type="text" name="Nomor_Polisi" value="<?php echo $data['Nomor_Polisi']; ?>" readonly></td>
    </tr>
    <tr>
        <td>Pelanggan</td>
        <td>
            <select name="IDPelanggan">
                <option value="">--Pilih--</option>
                <?php
                $query = mysqli_query($conn, "SELECT * FROM pelanggan");
                while ($pelanggan = mysqli_fetch_array($query)) {
                    $selected = ($data['IDPelanggan'] == $pelanggan['IDPelanggan']) ? 'selected' : '';
                    echo "<option value='{$pelanggan['IDPelanggan']}' $selected>{$pelanggan['Nama_Pelanggan']}</option>";
                }
                ?>
            </select>
        </td>
    </tr>
    <tr>
        <td>No Rangka</td>
        <td><input type="number" name="Nomor_Rangka" value="<?php echo $data['Nomor_Rangka']; ?>"></td>
    </tr>
    <tr>
        <td>No Mesin</td>
        <td><input type="number" name="Nomor_Mesin" value="<?php echo $data['Nomor_Mesin']; ?>"></td>
    </tr>
    <tr>
        <td>Tahun</td>
        <td><input type="number" name="Tahun" value="<?php echo $data['Tahun']; ?>"></td>
    </tr>
    <tr>
        <td>Model</td>
        <td><input type="text" name="Model" value="<?php echo $data['Model']; ?>"></td>
    </tr>
    <tr>
        <td>No KPB</td>
        <td><input type="number" name="Nomor_KPB" value="<?php echo $data['Nomor_KPB']; ?>"></td>
    </tr>
    <tr>
        <td><input type="reset" class="batal" value="Batal" onclick="return confirm('Apakah Anda yakin ingin membatalkan?');"></td>
        <td><input type="submit" name="proses" value="Ubah"></td>
    </tr>
</table>
</body>
</form>

</html>

