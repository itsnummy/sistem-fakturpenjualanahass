<?php
session_start();
include '../koneksi.php';

// Ambil IDPembayaran dari parameter URL
if (!isset($_GET['IDPembayaran'])) {
    die("ID Pembayaran tidak ditemukan.");
}

$IDPembayaran = $_GET['IDPembayaran'];

// Query untuk mengambil data pembayaran dengan JOIN ke tabel terkait
$query_pembayaran = "
    SELECT * FROM pembayaran p 
                                        JOIN kendaraan k ON p.Nomor_Polisi = k.Nomor_Polisi
                                        JOIN pelanggan c ON c.IDPelanggan = k.IDPelanggan
                                        JOIN mekanik m ON p.IDMekanik = m.IDMekanik
";

$result_pembayaran = mysqli_query($conn, $query_pembayaran);
if (!$result_pembayaran || mysqli_num_rows($result_pembayaran) == 0) {
    die("Data pembayaran tidak ditemukan.");
}

$data_pembayaran = mysqli_fetch_assoc($result_pembayaran);

// Query untuk mengambil detail pembayaran (items)
$query_detail = "
    SELECT * FROM detail_pembayaran dp JOIN item i ON  dp.KodeItem = i.KodeItem JOIN pembayaran p ON p.IDPembayaran = dp.IDPembayaran JOIN mekanik m ON m.IDMekanik = p.IDMekanik JOIN kendaraan k ON k.Nomor_Polisi = p.Nomor_Polisi JOIN pelanggan pl ON pl.IDPelanggan = k.IDPelanggan
   
";

$result_detail = mysqli_query($conn, $query_detail);
$detail_items = [];
if ($result_detail) {
    while ($row = mysqli_fetch_assoc($result_detail)) {
        $detail_items[] = $row;
    }
}

// Fungsi untuk format angka Indonesia
function formatRupiah($angka) {
    return number_format($angka, 2, ',', '.');
}

// Fungsi untuk format tanggal Indonesia
function formatTanggalIndonesia($tanggal) {
    return date('d/m/Y', strtotime($tanggal));
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title> - <?php echo $data_pembayaran['IDPembayaran']; ?></title>
    <style>
        @media print {
            body { margin: 0; }
            .no-print { display: none !important; }
            .page-break { page-break-after: always; }
        }

        @page {
            size: Letter landscape;
            margin: 10mm;
        }

        body {
            font-family: 'Courier New', monospace;
            font-size: 12px;
            line-height: 1.2;
            margin: 10px;
            color: #000;
        }

        .invoice-container {
            width: 279.4mm; /* Letter width */
            min-height: 215.9mm; /* Letter height */
            margin: 0 auto;
            padding: 15mm 20mm;
            background: white;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }

        .header {
            border-bottom: 2px solid #000;
            padding-bottom: 10px;
            margin-bottom: 15px;
        }

        .company-info {
            float: left;
            width: 50%;
        }

        .invoice-info {
            float: right;
            width: 45%;
            text-align: right;
        }

        .company-name {
            font-weight: bold;
            font-size: 16px;
            margin-bottom: 5px;
        }

        .invoice-title {
            font-weight: bold;
            font-size: 14px;
            margin-bottom: 5px;
        }

        .clearfix::after {
            content: "";
            display: table;
            clear: both;
        }

        .customer-info {
            margin: 20px 0;
        }

        .customer-left {
            float: left;
            width: 50%;
        }

        .customer-right {
            float: right;
            width: 45%;
        }

        .info-row {
            margin-bottom: 3px;
        }

        .label {
            display: inline-block;
            width: 120px;
            vertical-align: top;
        }

        .vehicle-info {
            margin: 20px 0;
            border-top: 1px solid #ccc;
            padding-top: 10px;
        }

        .service-details {
            margin: 15px 0;
        }

        .items-table {
            width: 100%;
            border-collapse: collapse;
            margin: 15px 0;
        }

        .items-table th,
        .items-table td {
            border: 1px solid #000;
            padding: 5px;
            text-align: left;
        }

        .items-table th {
            background-color: #f0f0f0;
            font-weight: bold;
            text-align: center;
        }

        .text-center { text-align: center; }
        .text-right { text-align: right; }

        .totals {
            margin-top: 15px;
            float: right;
            width: 300px;
        }

        .total-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 5px;
            padding: 2px 0;
        }

        .total-label {
            font-weight: bold;
        }

        .grand-total {
            border-top: 2px solid #000;
            padding-top: 5px;
            font-weight: bold;
            font-size: 14px;
        }

        .footer-notes {
            margin-top: 30px;
            font-size: 10px;
            clear: both;
        }

        .print-buttons {
            text-align: center;
            margin: 20px 0;
        }

        .btn {
            padding: 10px 20px;
            margin: 0 10px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 14px;
        }

        .btn-print {
            background-color: #4CAF50;
            color: white;
        }

        .btn-pdf {
            background-color: #2196F3;
            color: white;
        }

        .btn-back {
            background-color: #f44336;
            color: white;
        }

        .service-time {
            margin: 10px 0;
        }
    </style>
</head>
<body>

<div class="print-buttons no-print">
    <button class="btn btn-print" onclick="window.print()">🖨️ Print</button>
    <button class="btn btn-pdf" onclick="generatePDF()">📄 Download PDF</button>
    <a class="btn btn-back" href="pembayarandetail-lihat.php">← Kembali</a>
</div>

<div class="invoice-container">
    <!-- Header -->
    <div class="header clearfix">
        <div class="company-info">
            <div class="company-name">Catur Group - AHASS 6703 BEKASI</div>
            <div>Bekasi</div>
            <div>Tel.</div>
            <div>NPWP: 02.270.867.1-407.000</div>
            <div class="info-row">
                <span class="label">Pelanggan</span>: <?php echo $data_pembayaran['IDPelanggan']; ?> <?php echo strtoupper($data_pembayaran['Nama_Pelanggan'] ?? ''); ?>
            </div>
            <div class="info-row">
                <span class="label">NPWP</span>: <?php echo $data_pembayaran['NPWP'] ?? ''; ?>
            </div>
            <div class="info-row">
                <span class="label">Telepon/HP</span>: <?php echo $data_pembayaran['NoTelepon'] ?? ''; ?>
            </div>
            <div class="info-row">
                <span class="label">Alamat</span>: <?php echo strtoupper($data_pembayaran['Alamat'] ?? ''); ?>
            </div>
        </div>
        
        <div class="invoice-info">
            <div class="invoice-title">FAKTUR PENJUALAN / INVOICE</div>
            <div><?php echo $data_pembayaran['IDPembayaran']; ?></div>
            <div><?php echo formatTanggalIndonesia($data_pembayaran['Tanggal_Pembayaran']); ?></div>
        </div>
    </div>

    <!-- Vehicle Information -->
    <div class="vehicle-info clearfix">
        <div class="customer-left">
            <div class="info-row">
                <span class="label">Model</span>: <?php echo strtoupper($data_pembayaran['Model'] ?? ''); ?>
            </div>
            <div class="info-row">
                <span class="label">KM Service</span>: <?php echo $data_pembayaran['KM_Service']; ?>
            </div>
            <div class="info-row">
                <span class="label">Paket Service</span>: <?php echo $data_pembayaran['Paket_Service']; ?>
            </div>
            <div class="info-row">
                <span class="label">Nomor KPB</span>: <?php echo $data_pembayaran['Nomor_KPB']; ?>
            </div>
        </div>
        
        <div class="customer-right">
            <div class="info-row">
                <span class="label">Nomor Polisi</span>: <?php echo $data_pembayaran['Nomor_Polisi']; ?>
            </div>
            <div class="info-row">
                <span class="label">Nomor Rangka</span>: 
            </div>
            <div class="info-row">
                <span class="label">Nomor Mesin</span>: <?php echo $data_pembayaran['Nomor_Mesin'] ?? ''; ?>
            </div>
            <div class="info-row">
                <span class="label">Tahun</span>: <?php echo $data_pembayaran['Tahun'] ?? ''; ?>
            </div>
        </div>
    </div>

    <!-- Work Order and Mechanic Info -->
    <div class="service-details clearfix">
        <div class="customer-left">
            <div class="info-row">
                <span class="label">Work Order#</span>: <?php echo $data_pembayaran['Work_Order']; ?>
            </div>
            <div class="info-row">
                <span class="label">Mekanik</span>: <?php echo strtoupper($data_pembayaran['Nama_Mekanik'] ?? $data_pembayaran['IDMekanik']); ?>
            </div>
        </div>
        <div class="customer-right">
            <div class="info-row">
                <span class="label">Pembayaran</span>: <?php echo $data_pembayaran['Metode_Pembayaran']; ?>
            </div>
        </div>
    </div>

    <!-- Items Table -->
    <table class="items-table">
        <thead>
            <tr>
                <th width="40%">Kode/Deskripsi Suku Cadang/Bahan</th>
                <th width="8%">Atribut</th>
                <th width="8%">Jumlah</th>
                <th width="8%">Satuan</th>
                <th width="12%">Harga Satuan</th>
                <th width="8%">Diskon</th>
                <th width="8%">Pajak</th>
                <th width="12%">Total Harga</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            $totalSukuCadang = 0;
            $totalJasa = 0;
            
            // Tampilkan items suku cadang
            foreach ($detail_items as $item): 
                if ($item['JenisItem'] == 'Suku Cadang' || $item['JenisItem'] == 'Part'):
                    $totalSukuCadang += $item['Total_Harga'];
            ?>
            <tr>
                <td><?php echo $item['KodeItem'] . ' ' . strtoupper($item['Nama_Item']); ?></td>
                <td class="text-center"><?php echo $item['JenisItem']; ?></td>
                <td class="text-center"><?php echo $item['Jumlah']; ?></td>
                <td class="text-center"><?php echo $item['Satuan'] ?? 'PCS'; ?></td>
                <td class="text-right">
                    <?php 
                    $hargaSatuan = $item['Harga_Satuan'] ?? ($item['Total_Harga'] / $item['Jumlah']);
                    echo number_format($hargaSatuan / 100, 2, ',', '.'); 
                    ?>
                </td>
                <td class="text-right">
                    <?php echo number_format(($item['Diskon'] ) / 100, 2, ',', '.'); ?>
                </td>
                <td class="text-right">
                    <?php echo number_format(($item['Pajak']) / 100, 2, ',', '.'); ?>
                </td>
                <td class="text-right">
                    <?php echo number_format($item['Total_Harga'], 2, ',', '.'); ?>
                </td>
            </tr>
            <?php 
                endif;
            endforeach; 
            ?>
            <tr>
                <td colspan="7" style="text-align: right; font-weight: bold;">Total</td>
                <td class="text-right" style="font-weight: bold;"><?php echo formatRupiah($totalSukuCadang); ?></td>
            </tr>
        </tbody>
    </table>

    <!-- Service Items Table -->
    <table class="items-table">
        <thead>
            <tr>
                <th width="40%">Kode/Deskripsi Jasa</th>
                <th width="8%">Atribut</th>
                <th width="8%">Jumlah</th>
                <th width="8%">Satuan</th>
                <th width="12%">Harga Satuan</th>
                <th width="8%">Diskon</th>
                <th width="8%">Pajak</th>
                <th width="12%">Total Harga</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            // Tampilkan items jasa
            foreach ($detail_items as $item): 
                if ($item['JenisItem'] == 'Jasa' || $item['JenisItem'] == 'Service'):
                    $totalJasa += $item['Total_Harga'];
            ?>
            <tr>
                <td><?php echo $item['KodeItem'] . ' ' . strtoupper($item['Nama_Item']); ?></td>
                <td class="text-center"><?php echo $item['JenisItem']; ?></td>
                <td class="text-center"><?php echo $item['Jumlah']; ?></td>
                <td class="text-center"><?php echo $item['Satuan'] ?? 'UNIT'; ?></td>
               <td class="text-right">
                    <?php 
                    $hargaSatuan = $item['Harga_Satuan'] ?? ($item['Total_Harga'] / $item['Jumlah']);
                    echo number_format($hargaSatuan / 100, 2, ',', '.'); 
                    ?>
                </td>
                <td class="text-right">
                    <?php echo number_format(($item['Diskon'] ) / 100, 2, ',', '.'); ?>
                </td>
                <td class="text-right">
                    <?php echo number_format(($item['Pajak']) / 100, 2, ',', '.'); ?>
                </td>
                <td class="text-right">
                    <?php echo number_format($item['Total_Harga'], 2, ',', '.'); ?>
                </td>
            </tr>
            <?php 
                endif;
            endforeach; 
            ?>
            <tr>
                <td colspan="7" style="text-align: right; font-weight: bold;">Total</td>
                <td class="text-right" style="font-weight: bold;"><?php echo formatRupiah($totalJasa); ?></td>
            </tr>
        </tbody>
    </table>

    <!-- Service Time Info -->
    <div class="service-time">
        <div class="info-row">
            <span class="label">Masuk Service</span>: <?php echo formatTanggalIndonesia($data_pembayaran['Tanggal_Pembayaran']) . ' ' . $data_pembayaran['Waktu_MasukService']; ?>
            <span style="margin-left: 50px;">Selesai Service</span>: <?php echo formatTanggalIndonesia($data_pembayaran['Tanggal_Pembayaran']) . ' ' . $data_pembayaran['Waktu_SelesaiService']; ?>
        </div>
        <div class="info-row">
            <span class="label">Kembali pd km</span>: <?php echo $data_pembayaran['KM_Selesai']; ?>
        </div>
        <div class="info-row">
            <span class="label">Saran</span>: <?php echo $data_pembayaran['Saran']; ?>
        </div>
    </div>

    <!-- Totals Section -->
    <div class="totals">
        <div class="total-row">
            <span>Total Suku Cadang/Bahan:</span>
            <span><?php echo formatRupiah($data_pembayaran['TotalHarga_SukuCadang']); ?></span>
        </div>
        <div class="total-row">
            <span>Total Jasa:</span>
            <span><?php echo formatRupiah($data_pembayaran['TotalHarga_Jasa']); ?></span>
        </div>
        <div class="total-row">
            <span>Down Payment:</span>
            <span>0,00</span>
        </div>
        <div class="total-row grand-total">
            <span class="total-label">Total Tagihan:</span>
            <span class="total-label"><?php echo formatRupiah($data_pembayaran['Total_Tagihan']); ?></span>
        </div>
    </div>

    <!-- Footer Notes -->
    <div class="footer-notes">
        <p>* Apabila dalam waktu 7 (tujuh) hari kendaraan tidak diambil kami tidak bertanggung jawab lagi atas kondisi kendaraan</p>
        <p>* Kami memberi kuasa kepada Catur Group untuk mengerjakan pekerjaan sesuai dengan isi dari perintah kerja bengkel ini</p>
        <p>* Kami menyetujui bahwa kendaraan tersebut di luar tanggal Catur Group</p>
        <p>* Total harga sudah termasuk pajak</p>
        <br>
        <div style="text-align: right;">
            <p>Cetakan ke #1</p>
        </div>
    </div>
</div>

<script>
// Function to generate PDF
function generatePDF() {
    // Hide print buttons
    var printButtons = document.querySelector('.print-buttons');
    printButtons.style.display = 'none';
    
    // Print the page (user can save as PDF)
    window.print();
    
    // Show print buttons again after print dialog
    setTimeout(function() {
        printButtons.style.display = 'block';
    }, 1000);
}

// Auto-adjust font size for better printing
window.addEventListener('beforeprint', function() {
    document.body.style.fontSize = '11px';
});

window.addEventListener('afterprint', function() {
    document.body.style.fontSize = '12px';
});
</script>

</body>
</html>