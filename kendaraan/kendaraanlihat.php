<?php
session_start(); // Memulai session

// Cek apakah ada pesan notifikasi
if (isset($_SESSION['message'])) {
    echo "<script>alert('" . $_SESSION['message'] . "');</script>";
    unset($_SESSION['message']); // Hapus pesan setelah ditampilkan
}
?>
<html>
<style>
body {
    font-family: 'Poppins', sans-serif;
    background: linear-gradient(to right, rgba(62, 85, 179, 0.8), rgba(255, 202, 236, 0.9), rgba(165, 196, 231, 0.8));
    margin: 0;
    padding: 0;
}

h3 {
    color: #192352;
    text-align: center;
    margin-top: 20px;
    text-shadow: 1px 1px 2px rgba(255, 202, 236, 0.3);
}

form {
    margin: 20px auto;
    width: 80%;
    background-color: rgba(255, 255, 255, 0.9);
    padding: 20px;
    border-radius: 8px;
    box-shadow: 0 4px 10px rgba(25, 35, 82, 0.3);
    border-top: 3px solid #3e55b3;
    border-bottom: 3px solid #ffcaec;
}

table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 20px;
    border-radius: 5px;
    overflow: hidden;
}

table td {
    padding: 10px;
    border: 1px solid #d8e0f3;
}

table th {
    padding: 12px 10px;
    background-color: #192352;
    color: #fff;
    border: 1px solid #1c2a5f;
}

table tr:nth-child(even) {
    background-color: #e9f0ff;
}

table tr:nth-child(odd) {
    background-color: #f9f0f7;
}

input[type="text"] {
    padding: 8px;
    width: 100%;
    box-sizing: border-box;
    border: 1px solid #a5c4e7;
    border-radius: 4px;
    transition: border 0.3s;
}

input[type="text"]:focus {
    border: 1px solid #ffcaec;
    outline: none;
    box-shadow: 0 0 4px rgba(255, 202, 236, 0.5);
}

input[type="submit"] {
    padding: 10px 22px;
    background-color: #192352;
    color: #fff;
    border: none;
    cursor: pointer;
    border-radius: 5px;
    transition: all 0.3s;
}

input[type="submit"]:hover {
    background-color: #3e55b3;
    transform: translateY(-2px);
    box-shadow: 0 4px 8px rgba(25, 35, 82, 0.3);
}

.Ubah, .hapus {
    padding: 7.5px 12px;
    background-color: rgba(255, 202, 236, 0.8);
    color: #192352;
    border: 1px solid #192352;
    text-decoration: none;
    border-radius: 4px;
    display: inline-block;
    transition: all 0.2s;
}

.Ubah:hover, .hapus:hover {
    background-color: #a5c4e7;
    transform: translateY(-1px);
    box-shadow: 0 2px 5px rgba(25, 35, 82, 0.2);
}

.kembali {
    background-color: #e3ecff;
    color: #192352;
    border: 1px solid #192352;
    text-decoration: none;
    padding: 8px 14px;
    border-radius: 4px;
    transition: all 0.2s;
}

.tambah {
    background-color: #192352;
    color: rgb(248, 248, 248);
    border: none;
    padding: 8px 14px;
    text-decoration: none;
    border-radius: 4px;
    transition: all 0.2s;
    display: inline-block;
}

.tambah:hover {
    background-color: #3e55b3;
    color: #ffffff;
    transform: translateY(-1px);
    box-shadow: 0 3px 6px rgba(25, 35, 82, 0.3);
}

.kembali:hover {
    background-color: #d8e5ff;
    transform: translateY(-1px);
}

.pagination {
    margin-top: 25px;
    text-align: center;
}

.pagination a {
    display: inline-block;
    padding: 6px 12px;
    background-color: #192352;
    color: #fff;
    text-decoration: none;
    border-radius: 4px;
    font-size: 14px;
    margin-right: 5px;
    transition: all 0.2s;
}

.pagination a:hover {
    background-color: #3e55b3;
    transform: translateY(-1px);
}

.pagination a.current {
    background-color: #3e55b3;
    box-shadow: 0 2px 4px rgba(25, 35, 82, 0.4);
}

</style>
<h3> AHASS 6703 BEKASI </h3>
<form>

<h3>TABEL KENDARAAN</h3>
<a class="kembali" href="../dashboard.php">Kembali</a> 
<a class="tambah" href="kendaraantambah.php">Tambah Kendaraan </a>

<table border="1" align="center" width="100%">
    <tr bgcolor="green">
        <th>Nomor Polisi</th>
        <th>Pelanggan</th>
        <th>Tahun</th>
        <th>Model</th>
        <th>Nomor KPB</th>
        <th>Aksi</th>
    </tr>
    <tr>
        <?php
            include '../koneksi.php';
            $limit = 10; // Jumlah baris per halaman
            $page = isset($_GET['page']) ? $_GET['page'] : 1;
            $start = ($page - 1) * $limit;
        
            $query = mysqli_query($conn, "SELECT * FROM kendaraan k
                                            JOIN pelanggan p ON k.IDPelanggan = p.IDPelanggan LIMIT $start, $limit");
            while ($data=mysqli_fetch_array($query)){
                ?>
                <tr>
                    <td><?php echo $data['Nomor_Polisi'] ;?></td>
                    <td><?php echo $data['Nama_Pelanggan'] ;?></td>
                    <td><?php echo $data['Tahun'] ;?></td>
                    <td><?php echo $data['Model'] ;?></td>
                    <td><?php echo $data['Nomor_KPB'] ;?></td>
                    <td>
                    <a class="Ubah" href="kendaraanubah.php?Nomor_Polisi=<?php echo $data['Nomor_Polisi'];?>" >Ubah</a> |
                    <a class="hapus" href="kendaraanhapus.php?Nomor_Polisi=<?php echo $data['Nomor_Polisi']; ?>" onclick="return confirm('yakin hapus?')">Hapus</a>				
                    </td>
                </tr>
                </tr>
        <?php } ?>

</table>

        <div class="pagination">
            <?php
            $query_total = mysqli_query($conn, "SELECT COUNT(*) as total FROM kendaraan");
            $data_total = mysqli_fetch_assoc($query_total);
            $total_pages = ceil($data_total['total'] / $limit);

            if ($page > 1) {
                echo '<a href="?page=' . ($page - 1) . '">Back</a>';
            }

            for ($i = 1; $i <= $total_pages; $i++) {
                if ($i == $page) {
                    echo '<a href="?page=' . $i . '" class="current">' . $i . '</a>';
                } else {
                    echo '<a href="?page=' . $i . '">' . $i . '</a>';
                }
            }

            if ($page < $total_pages) {
                echo '<a href="?page=' . ($page + 1) . '">Next</a>';
            }
            ?>
        </div>
</form>
</html>
