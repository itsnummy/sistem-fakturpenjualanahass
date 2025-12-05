<?php
    include '../koneksi.php';
    $query = mysqli_query($conn, "Select*from pelanggan where IDPelanggan = '$_GET[IDPelanggan]'");
    $data = mysqli_fetch_array($query);
            
?>
  <?php
session_start(); // Memulai session
if (isset($_POST['proses'])){
    include '../koneksi.php';
    $IDPelanggan = $_POST['IDPelanggan'];
    $Nama_Pelanggan = $_POST['Nama_Pelanggan'];
    $NPWP = $_POST['NPWP'];
    $NoTelepon = $_POST['NoTelepon'];
    $Alamat = $_POST['Alamat'];
    
    
    mysqli_query($conn, "UPDATE pelanggan SET Nama_Pelanggan='$Nama_Pelanggan',NPWP='$NPWP',NoTelepon='$NoTelepon',Alamat='$Alamat' WHERE IDPelanggan='$IDPelanggan'");
    // Menyimpan pesan notifikasi ke session
    $_SESSION['message'] = 'Data berhasil diubah!';
    
    // Mengalihkan ke halaman pelangganlihat.php
    header("location:pelangganlihat.php");
    exit(); // Pastikan untuk menghe
}
?>
  <html>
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
        background-color: #b8c6ff;
        color: #192352;
        transform: translateY(-2px);
        box-shadow: 0 3px 8px rgba(25, 35, 82, 0.2);
    }
</style>
<form action="" method="post" onsubmit="return confirm('Apakah Anda yakin ingin mengubah data?');">
<table>
    <h3>FORM UBAH PELANGGAN</h3>
    <a class="kembali" href="pelangganlihat.php">Kembali</a>
    <tr>
        <td>ID</td>
        <td> <input type="number" name="IDPelanggan" value="<?php echo $data['IDPelanggan'];?>" readonly> </td>
    </tr>

    <tr>
        <td> Nama </td>
        <td> <input type="text" name="Nama_Pelanggan" value="<?php echo $data['Nama_Pelanggan'];?>"> </td>
    </tr>

    <tr>
        <td>NPWP</td>
        <td> <input type="text" name="NPWP" value="<?php echo $data['NPWP'];?>"> </td>
    </tr>

    <tr>
        <td>No Telepon</td>
        <td> <input type="number" name="NoTelepon" value="<?php echo $data['NoTelepon'];?>"> </td>
    </tr>
    
    <tr>
        <td>Alamat</td>
        <td> <input type="text" name="Alamat" value="<?php echo $data['Alamat'];?>"> </td>
    </tr>

    <tr>
    <td><input type="reset" class="batal" value="Batal" onclick="return confirm('Apakah Anda yakin ingin membatalkan?');"></td>
            <td><input type="submit" name="proses" value="Ubah"> </td>
</tr>
</form>
</table>

</html>
