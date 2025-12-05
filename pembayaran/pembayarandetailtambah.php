<?php
ob_start();
session_start();
include '../koneksi.php';

// Proses form sebelum output HTML
if (isset($_POST['proses'])) {
    $IDPembayaran = $_POST['IDPembayaran'];
    $KodeItem = $_POST['KodeItem'];
    $Jumlah = $_POST['Jumlah'];
    $Total_Harga = $_POST['Total_Harga'];

    $query_total = "SELECT Total_Tagihan FROM pembayaran WHERE IDPembayaran = '$IDPembayaran'";
    $result_total = mysqli_query($conn, $query_total);
    $row_total = mysqli_fetch_assoc($result_total);
    $total_sebelumnya = $row_total['Total_Tagihan'];

    $query_insert = "INSERT INTO detail_pembayaran VALUES('$IDPembayaran','$KodeItem','$Jumlah','$Total_Harga')";
    $result_insert = mysqli_query($conn, $query_insert);

    if ($result_insert) {
        $total = $total_sebelumnya + $Total_Harga;
        $query_update_total = "UPDATE pembayaran SET Total_Tagihan='$total' WHERE IDPembayaran = '$IDPembayaran'";
        mysqli_query($conn, $query_update_total);
        $_SESSION['message'] = 'Detail berhasil ditambah!'; 
        header("Location: pembayarandetail-lihat.php?IDPembayaran=$IDPembayaran");
        exit;
    } else {
        echo "Gagal menyimpan detail pembayaran.";
    }
}

// Ambil data pembayaran
if (isset($_GET['IDPembayaran'])) {
    $IDPembayaran = $_GET['IDPembayaran'];
    $query = mysqli_query($conn, "SELECT * FROM pembayaran WHERE IDPembayaran = '$IDPembayaran'");
    $data = mysqli_fetch_array($query);

    $IDPembayaran_display = $data['IDPembayaran'];
    $tanggal_pembayaran_formatted = date("d-m-Y", strtotime($data['Tanggal_Pembayaran']));
    $Nama_Pelanggan_display = $data['Nomor_Polisi'];
    $Nama_Mekanik_display = $data['IDMekanik'];
    $Metode_Pembayaran_display = $data['Metode_Pembayaran'];
    $Work_Order_display = $data['Work_Order'];
    $Paket_Service_display = $data['Paket_Service'];
    $KM_Service_display = $data['KM_Service'];
    $Waktu_MasukService_display = $data['Waktu_MasukService'];
    $Waktu_SelesaiService_display = $data['Waktu_SelesaiService'];
    $KM_Selesai_display = $data['KM_Selesai'];
    $Saran_display = $data['Saran'];
    $TotalHarga_SukuCadang_display = $data['TotalHarga_SukuCadang'];
    $Pajak_SukuCadang_display = $data['Pajak_SukuCadang'];
    $TotalHarga_Jasa_display = $data['TotalHarga_Jasa'];
    $Pajak_Jasa_display = $data['Pajak_Jasa'];
    $Total_Tagihan_display = $data['Total_Tagihan'];
} else {
    die("Nota pembayaran tidak ditemukan.");
}
ob_end_flush();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Detail Pembayaran - <?php echo htmlspecialchars($IDPembayaran_display); ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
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

        input[type="submit"],


        input[type="submit"]:hover,
        .batal:hover {
            background-color: #304080;
            transform: translateY(-2px);
            box-shadow: 0 4px 10px rgba(25, 35, 82, 0.4);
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

            .btn {
            padding: 10px 22px;
            background-color:rgb(100, 27, 159);
            color: #fff;
            border: none;
            cursor: pointer;
            border-radius: 7px;
            font-weight: bold;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-block;
            min-width: 100px;
            text-align: center;
        }

        .btn:hover {
            background-color: #304080;
            transform: translateY(-2px);
            box-shadow: 0 4px 10px rgba(25, 35, 82, 0.4);
        }

        .btn-wrapper {
            display: flex;
            justify-content: flex-end;
            gap: 15px;
            margin-top: 20px;
        }

        .header-with-back {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 40px;
        }
      
        .kembali:hover {
            background-color: #d8e5ff;
            transform: translateY(-1px);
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

<h3>DETAIL PEMBAYARAN: <?php echo htmlspecialchars($IDPembayaran_display); ?></h3>

<form method="post" action="">
    <input type="hidden" name="IDPembayaran" value="<?php echo htmlspecialchars($IDPembayaran_display); ?>">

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

    <div class="header-with-back">
    <a href="pembayarandetail-lihat.php?IDPembayaran=<?php echo urlencode($IDPembayaran_display); ?>" class="kembali">Kembali</a>
    </div>
    <h3>TAMBAH DETAIL PEMBAYARAN</h3>
    <hr>

    <div class="form-element">
        <label class="form-label">DESKRIPSI</label>
        <select class="form-control" name="KodeItem" required>
         <option selected disabled>----Pilih Item----</option>
         <?php
            $query_item = mysqli_query($conn, "SELECT * FROM item");
            while ($data_item = mysqli_fetch_array($query_item)) {
                $harga_format = $data_item['Harga_Satuan'] / 100;
                echo "<option value='".htmlspecialchars($data_item['KodeItem'])."' data-harga='".htmlspecialchars($data_item['Harga_Satuan'])."'>".htmlspecialchars($data_item['KodeItem'])." - ".htmlspecialchars($data_item['Nama_Item'])." - Rp ".number_format($harga_format, 2, ',', '.')."</option>";
            }
            ?>
        </select>
    </div>

    <div class="form-element">
        <label class="form-label">JUMLAH</label>
        <input type="number" name="Jumlah" class="form-control" required>
    </div>

    <div class="form-element">
        <label class="form-label">TOTAL HARGA</label>
        <input type="number" name="Total_Harga" class="form-control" readonly>
    </div>

    <div class="btn-wrapper">
    <button type="submit" name="proses" class="btn">Simpan Detail</button>
    </div>
</form>

<script>
    var selectItem = document.querySelector("select[name='KodeItem']");
    var inputJumlah = document.querySelector("input[name='Jumlah']");
    var inputTotal = document.querySelector("input[name='Total_Harga']");

    function hitungTotal() {
        var hargaSatuan = parseFloat(selectItem.options[selectItem.selectedIndex]?.getAttribute("data-harga")) || 0;
        var jumlah = parseInt(inputJumlah.value) || 0;
        var total = hargaSatuan * jumlah;
        inputTotal.value = total;
    }

    selectItem.addEventListener("change", hitungTotal);
    inputJumlah.addEventListener("input", hitungTotal);
</script>

</body>
</html>
