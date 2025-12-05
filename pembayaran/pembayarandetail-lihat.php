<?php
session_start();

if (isset($_SESSION['message'])) {
    echo "<script>alert('" . $_SESSION['message'] . "');</script>";
    unset($_SESSION['message']);
}

include '../koneksi.php';

if (!isset($_GET['IDPembayaran'])) {
    $_SESSION['message'] = "Nomor Pembayaran tidak disediakan untuk melihat detail.";
    header("Location: pembayaranlihat.php");
    exit();
}

$IDPembayaran = mysqli_real_escape_string($conn, $_GET['IDPembayaran']);
$query_pembayaran = mysqli_query($conn, "SELECT
                                        n.IDPembayaran,
                                        n.Tanggal_Pembayaran,
                                        p.Nama_Pelanggan,
                                        m.Nama_Mekanik,
                                        n.Metode_Pembayaran,
                                        n.Work_Order, n.Paket_Service, n.KM_Service, n.Waktu_MasukService, n.Waktu_SelesaiService, n.KM_Selesai, n.Saran, n.TotalHarga_SukuCadang, n.Pajak_SukuCadang, n.TotalHarga_Jasa, n.Pajak_Jasa, n.Total_Tagihan
                                    FROM pembayaran n
                                    LEFT JOIN kendaraan k ON k.Nomor_Polisi = n.Nomor_Polisi
                                    LEFT JOIN pelanggan p ON k.IDPelanggan = p.IDPelanggan
                                    LEFT JOIN mekanik m ON n.IDMekanik = m.IDMekanik
                                    WHERE n.IDPembayaran = '$IDPembayaran'");

$data_pembayaran = mysqli_fetch_assoc($query_pembayaran);

if (!$data_pembayaran) {
    $_SESSION['message'] = "Pembayaran dengan nomor '$IDPembayaran' tidak ditemukan.";
    header("Location: pembayaranlihat.php");
    exit();
}

$IDPembayaran_display = $data_pembayaran['IDPembayaran'];
$tanggal_pembayaran_formatted = date('d-m-Y', strtotime($data_pembayaran['Tanggal_Pembayaran']));
$Nama_Pelanggan_display = $data_pembayaran['Nama_Pelanggan'];
$Nama_Mekanik_display = $data_pembayaran['Nama_Mekanik'];
$Metode_Pembayaran_display = $data_pembayaran['Metode_Pembayaran'];
$Work_Order_display = $data_pembayaran['Work_Order'];
$Paket_Service_display = $data_pembayaran['Paket_Service'];
$KM_Service_display = $data_pembayaran['KM_Service'];
$Waktu_MasukService_display = $data_pembayaran['Waktu_MasukService'];
$Waktu_SelesaiService_display = $data_pembayaran['Waktu_SelesaiService'];
$KM_Selesai_display = $data_pembayaran['KM_Selesai'];
$Saran_display = $data_pembayaran['Saran'];
$TotalHarga_SukuCadang_display = $data_pembayaran['TotalHarga_SukuCadang'];
$Pajak_SukuCadang_display = $data_pembayaran['Pajak_SukuCadang'];
$TotalHarga_Jasa_display = $data_pembayaran['TotalHarga_Jasa'];
$Pajak_Jasa_display = $data_pembayaran['Pajak_Jasa'];
$Total_Tagihan_display = $data_pembayaran['Total_Tagihan'];
?>
<!DOCTYPE html>
<html>
<head>
    <title>Detail Pembayaran - <?php echo htmlspecialchars($IDPembayaran_display); ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
     <style>
        /* CSS yang sudah ada */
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
            width: 90%;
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

        .form-element {
            margin-bottom: 10px;
            display: flex;
            align-items: center;
        }

        .form-label {
            display: inline-block;
            width: 120px;
            font-weight: bold;
            color: #192352;
            padding-right: 10px;
            box-sizing: border-box;
        }

        .form-control {
            padding: 8px;
            flex-grow: 1;
            box-sizing: border-box;
            border: 1px solid #a5c4e7;
            border-radius: 4px;
            background-color: #f0f4f7;
            color: #333;
            transition: border 0.3s;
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
            background-color: #ffcaec;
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
            display: inline-block;
            margin-right: 10px;
        }

        .tambah {
            background-color:rgb(100, 27, 159);
            color: white;
            border: none;
            padding: 8px 14px;
            text-decoration: none;
            border-radius: 4px;
            transition: all 0.2s;
            display: inline-block;
            margin-right: 10px;
        }

        .tambah:hover {
            background-color: #3e55b3;
            color: #ffffff;
            transform: translateY(-1px);
            box-shadow: 0 3px 6px rgba(25, 35, 82, 0.3);
        }

        .cetak {
            background-color: #f4d03f;
            color: #192352;
            border: none;
            padding: 8px 14px;
            text-decoration: none;
            border-radius: 4px;
            display: inline-block;
            transition: all 0.2s;
        }

        .cetak:hover {
            background-color: #f0c330;
            transform: translateY(-1px);
            box-shadow: 0 2px 5px rgba(25, 35, 82, 0.2);
        }


        .kembali:hover {
            background-color: #d8e5ff;
            transform: translateY(-1px);
        }

        .detail {
            padding: 7.5px 12px;
            background-color: #cde3ff;
            color: #192352;
            border: 1px solid #192352;
            text-decoration: none;
            border-radius: 4px;
            display: inline-block;
            transition: all 0.2s;
        }

        .detail:hover {
            background-color: #a5c4e7;
            transform: translateY(-1px);
            box-shadow: 0 2px 5px rgba(25, 35, 82, 0.2);
        }

        .detail-nota-container {
            margin-top: 20px;
            padding: 20px;
            background-color: rgba(255, 255, 255, 0.9);
            border-radius: 8px;
            box-shadow: 0 4px 10px rgba(25, 35, 82, 0.3);
            border-top: 3px solid #3e55b3;
            border-bottom: 3px solid #ffcaec;
        }

        .form-columns {
         display: flex;
         gap: 20px;
         flex-wrap: wrap;
        }

        .form-column {
         flex: 1;
          min-width: 300px;
        }


    </style>
</head>
<body>

<h2 style="text-align:center; margin-top: 30px;">DETAIL PEMBAYARAN: <?php echo htmlspecialchars($IDPembayaran_display); ?></h2>

<form style="margin: 20px auto; width: 90%;">
    <a class="kembali" href="pembayaranlihat.php">Kembali</a>

   <div class="detail-nota-container">
    <div class="form-columns">
        <div class="form-column">
            <?php
            $left_fields = [
                'ID' => $IDPembayaran_display,
                'Tanggal' => $tanggal_pembayaran_formatted,
                'Pelanggan' => $Nama_Pelanggan_display,
                'Mekanik' => $Nama_Mekanik_display,
                'Metode Pembayaran' => $Metode_Pembayaran_display,
                'Work Order#' => $Work_Order_display,
                'Paket Service' => $Paket_Service_display,
                'KM Service' => $KM_Service_display,
                'Masuk Service' => $Waktu_MasukService_display,
            ];

            foreach ($left_fields as $label => $value) {
                echo "<div class='form-element'><label class='form-label'>$label</label><input class='form-control' value='" . htmlspecialchars($value) . "' readonly></div>";
            }
            ?>
        </div>
        <div class="form-column">
            <?php
            $right_fields = [
                'Selesai Service' => $Waktu_SelesaiService_display,
                'KM Selesai' => $KM_Selesai_display,
                'Saran' => $Saran_display,
                'Total Harga Suku Cadang' => $TotalHarga_SukuCadang_display,
                'Pajak Suku Cadang' => $Pajak_SukuCadang_display,
                'Total Harga Jasa' => $TotalHarga_Jasa_display,
                'Pajak Jasa' => $Pajak_Jasa_display,
                'Total Tagihan' => $Total_Tagihan_display
            ];

            foreach ($right_fields as $label => $value) {
                echo "<div class='form-element'><label class='form-label'>$label</label><input class='form-control' value='" . htmlspecialchars($value) . "' readonly></div>";
            }
            ?>
        </div>
    </div>
</div>

    <h3 style="margin-top: 40px;">TABEL DETAIL PEMBAYARAN</h3>

    <div style="margin-bottom: 20px; text-align: left;">
        <a class="tambah" href="pembayarandetailtambah.php?IDPembayaran=<?php echo urlencode($IDPembayaran_display); ?>">Tambah</a>
        <a class="cetak" href="pembayarancetak.php?IDPembayaran=<?php echo urlencode($IDPembayaran_display); ?>" target="_blank">Cetak</a>
    </div>

   <table border="1" align="center">
    <thead>
        <tr>
            <th>No</th>
            <th>Deskripsi</th>
            <th>Atribut</th>
            <th>Jumlah</th>
            <th>Harga Satuan</th>
            <th>Diskon</th>
            <th>Pajak</th>
            <th>Total Harga</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
    <?php
    $index = 1;
    $jumlah_rp_total = 0;

    $query_items = mysqli_query($conn, "SELECT
                                            i.Nama_Item, i.KodeItem, i.JenisItem, DP.Jumlah, i.Harga_Satuan, i.Diskon, i.Pajak
                                        FROM pembayaran P
                                        JOIN detail_pembayaran DP ON P.IDPembayaran = DP.IDPembayaran
                                        JOIN item i ON DP.KodeItem = i.KodeItem
                                        WHERE P.IDPembayaran = '$IDPembayaran'");

    if (mysqli_num_rows($query_items) > 0) {
        while ($data_item = mysqli_fetch_assoc($query_items)) {
            $jumlah = (int)$data_item['Jumlah'];
            $harga_satuan = $data_item['Harga_Satuan'] / 100;
            $diskon = $data_item['Diskon'] / 100;
            $pajak = $data_item['Pajak'] / 100;

            // Hitung total harga item setelah diskon dan pajak
            $jumlah_total_harga = $harga_satuan * $jumlah;
            $harga_diskon = $jumlah_total_harga - $diskon;
            $harga_pajak = $harga_diskon + $pajak ;
            $KodeItem = $data_item['KodeItem'];
            $updateDetailQuery = "UPDATE detail_pembayaran 
                                SET Total_Harga = '$harga_pajak' 
                                WHERE IDPembayaran = '$IDPembayaran' AND KodeItem = '$KodeItem'";
            if (!mysqli_query($conn, $updateDetailQuery)) {
                die("Gagal menyimpan Total_Harga ke detail_pembayaran: " . mysqli_error($conn));
            }
            $jumlah_rp_total += $harga_pajak;
            

          echo "<tr>",
                 "<td>" . $index++ . "</td>",
                 "<td>" . htmlspecialchars($data_item['Nama_Item']) . "</td>",
                 "<td>" . htmlspecialchars($data_item['JenisItem']) . "</td>",
                 "<td>" . number_format($jumlah, 2, ',', '.') . "</td>",
                 "<td>" . number_format($harga_satuan, 2, ',', '.') . "</td>",
                 "<td>" . number_format($diskon, 2, ',', '.') . "</td>",
                 "<td>" . number_format($pajak, 2, ',', '.') . "</td>",
                 "<td>" . number_format($harga_pajak, 2, ',', '.') . "</td>",
                 "<td>
                    <a class='Ubah' href='pembayarandetailubah.php?IDPembayaran=$IDPembayaran&KodeItem=" . urlencode($data_item['KodeItem']) . "'>Ubah</a> |
                    <a class='hapus' href='pembayarandetailhapus.php?IDPembayaran=$IDPembayaran&KodeItem=" . urlencode($data_item['KodeItem']) . "' onclick='return confirm(\"Yakin hapus item ini?\")'>Hapus</a>
                 </td>",
                 "</tr>";
        }

        // Update total tagihan di tabel pembayaran
        $updatePembayaranTotalQuery = "UPDATE pembayaran SET Total_Tagihan = '$jumlah_rp_total' WHERE IDPembayaran = '$IDPembayaran'";
        mysqli_query($conn, $updatePembayaranTotalQuery);
    } else {
        echo '<tr><td colspan="9" style="text-align: center;">Tidak ada item untuk nota ini.</td></tr>';
    }
    ?>
    <tr>
        <td colspan="7" style="text-align: right; font-weight: bold;">TOTAL TAGIHAN : </td>
        <td colspan="2" style="font-weight: bold;">
            <?php echo number_format($jumlah_rp_total, 0, ',', '.'); ?>
        </td>
    </tr>
    </tbody>
</table>

</form>
</body>
</html>
