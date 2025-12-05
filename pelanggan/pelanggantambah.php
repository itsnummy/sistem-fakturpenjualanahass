<html>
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

</style>
<h3> AHASS 6703 BEKASI </h3>

<form action="" method="post" onsubmit="return confirm('Apakah Anda yakin ingin menyimpan data?');">
    <h3>FORM TAMBAH PELANGGAN</h3>
    <a class="kembali" href="pelangganlihat.php">Kembali</a>
    <table>
        <tr>
            <td>ID</td>
            <td> <input type="number" name="IDPelanggan"> </td>
        </tr>
        <tr>
            <td>Nama</td>
            <td> <input type="text" name="Nama_Pelanggan"> </td>
        </tr>

        <tr>
            <td>NPWP</td>
            <td> <input type="text" name="NPWP"> </td>
        </tr>

        <tr>
            <td>No Telepon</td>
            <td> <input type="number" name="NoTelepon"> </td>
        </tr>

        <tr>
            <td>Alamat</td>
            <td> <input type="text" name="Alamat"> </td>
        </tr>

        <tr>
            <td><input type="reset" class="batal" value="Batal" onclick="return confirm('Apakah Anda yakin ingin membatalkan?');"></td>
            <td><input type="submit" name="proses" value="Simpan"> </td>
        </tr>
    </table>
</form>
</html>

<?php
session_start(); // Memulai session

if (isset($_POST['proses'])){
    include '../koneksi.php';
  
    $IDPelanggan= $_POST['IDPelanggan'];
    $Nama_Pelanggan = $_POST['Nama_Pelanggan'];
    $NPWP= $_POST['NPWP'];
    $NoTelepon= $_POST['NoTelepon'];
    $Alamat= $_POST['Alamat'];
    
    mysqli_query($conn, "INSERT INTO pelanggan VALUES('$IDPelanggan','$Nama_Pelanggan','$NPWP', '$NoTelepon', '$Alamat')");
    
    // Menyimpan pesan notifikasi ke session
    $_SESSION['message'] = 'Data berhasil disimpan!';
    
    // Mengalihkan ke halaman pelangganlihat.php
    header("location:pelangganlihat.php");
    exit(); // Pastikan untuk menghentikan eksekusi script setelah redirect
}
?>