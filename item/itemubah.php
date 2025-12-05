<?php
    include '../koneksi.php';
    $query = mysqli_query($conn, "Select*from item where KodeItem = '$_GET[KodeItem]'");
    $data = mysqli_fetch_array($query);
            
?>
  <?php
session_start(); // Memulai session
if (isset($_POST['proses'])){
    include '../koneksi.php';
    $KodeItem = $_POST['KodeItem'];
    $Nama_Item = $_POST['Nama_Item'];
    $JenisItem = $_POST['JenisItem'];
    $Satuan = $_POST['Satuan'];
    $Harga_Satuan = $_POST['Harga_Satuan'];
    $Diskon = $_POST['Diskon'];
    $Pajak = $_POST['Pajak'];
    
    
    mysqli_query($conn, "UPDATE item SET Nama_Item='$Nama_Item',JenisItem='$JenisItem', Satuan='$Satuan', Harga_Satuan='$Harga_Satuan', Diskon='$Diskon', Pajak='$Pajak' WHERE KodeItem='$KodeItem'");
    // Menyimpan pesan notifikasi ke session
    $_SESSION['message'] = 'Data berhasil diubah!';
    
    // Mengalihkan ke halaman pelangganlihat.php
    header("location:itemlihat.php");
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
    <h3>FORM UBAH ITEM</h3>
    <a class="kembali" href="itemlihat.php">Kembali</a>
    <tr>
        <td> Kode Item </td>
        <td> <input type="text" name="KodeItem" value="<?php echo $data['KodeItem'];?>" readonly> </td>
    </tr>

    <tr>
        <td> Nama Item </td>
        <td> <input type="text" name="Nama_Item" value="<?php echo $data['Nama_Item'];?>"> </td>
    </tr>

    <tr>
        <td> Jenis (Jasa/Suku Cadang) </td>
        <td> <input type="text" name="JenisItem" value="<?php echo $data['JenisItem'];?>"> </td>
    </tr>

    <tr>
        <td> Satuan </td>
        <td> <input type="text" name="Satuan" value="<?php echo $data['Satuan'];?>"> </td>
    </tr>

    <tr>
        <td> Harga Satuan (Rp) </td>
        <td> <input type="number" name="Harga_Satuan" value="<?php echo $data['Harga_Satuan'];?>"> </td>
    </tr>

    <tr>
        <td> Diskon (Rp) </td>
        <td> <input type="number" name="Diskon" value="<?php echo $data['Diskon'];?>"> </td>
    </tr>

    <tr>
        <td> Pajak (Rp) </td>
        <td> <input type="number" name="Pajak" value="<?php echo $data['Pajak'];?>"> </td>
    </tr>
    
    <tr>
    <td><input type="reset" class="batal" value="Batal" onclick="return confirm('Apakah Anda yakin ingin membatalkan?');"></td>
    <td><input type="submit" name="proses" value="Ubah"> </td>
    </tr>
</form>
</table>

</html>

