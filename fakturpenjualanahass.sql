-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jun 09, 2025 at 11:07 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `fakturpenjualanahass`
--

-- --------------------------------------------------------

--
-- Table structure for table `detail_pembayaran`
--

CREATE TABLE `detail_pembayaran` (
  `IDPembayaran` varchar(15) NOT NULL,
  `KodeItem` varchar(15) NOT NULL,
  `Jumlah` int(5) NOT NULL,
  `Total_Harga` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `detail_pembayaran`
--

INSERT INTO `detail_pembayaran` (`IDPembayaran`, `KodeItem`, `Jumlah`, `Total_Harga`) VALUES
('1618071421', '082322MAK0LN1', 1, 41000),
('1618071421', '91372KPH900', 2, 30000),
('1618071421', 'PL-NF125TR', 1, 75000);

-- --------------------------------------------------------

--
-- Table structure for table `item`
--

CREATE TABLE `item` (
  `KodeItem` varchar(15) NOT NULL,
  `Nama_Item` varchar(50) DEFAULT NULL,
  `JenisItem` varchar(15) NOT NULL,
  `Satuan` varchar(5) DEFAULT NULL,
  `Harga_Satuan` int(11) NOT NULL,
  `Diskon` int(11) NOT NULL,
  `Pajak` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `item`
--

INSERT INTO `item` (`KodeItem`, `Nama_Item`, `JenisItem`, `Satuan`, `Harga_Satuan`, `Diskon`, `Pajak`) VALUES
('082322MAK0LN1', 'OLI MPX1 10W30 SL 0,8L IDE', 'Suku Cadang', 'BTL', 3727273, 0, 372727),
('91372KPH900', 'O-RING, TAPP ADJ', 'Suku Cadang', 'PCS', 1363636, 0, 272727),
('PL-NF125TR', 'SERVICE LENGKAP NEW SUPRA X 125 TR', 'Jasa', 'UNIT', 6818182, 0, 681818),
('SA012025', 'SERVICE LENGKAP NMAX 2019', 'Jasa', 'UNIT', 12000000, 0, 1200000);

-- --------------------------------------------------------

--
-- Table structure for table `kendaraan`
--

CREATE TABLE `kendaraan` (
  `Nomor_Polisi` varchar(10) NOT NULL,
  `IDPelanggan` varchar(10) NOT NULL,
  `Nomor_Rangka` varchar(20) DEFAULT NULL,
  `Nomor_Mesin` varchar(15) DEFAULT NULL,
  `Tahun` year(4) DEFAULT NULL,
  `Model` varchar(50) DEFAULT NULL,
  `Nomor_KPB` varchar(5) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `kendaraan`
--

INSERT INTO `kendaraan` (`Nomor_Polisi`, `IDPelanggan`, `Nomor_Rangka`, `Nomor_Mesin`, `Tahun`, `Model`, `Nomor_KPB`) VALUES
('B-000-Y', '32872312', '7654345', '765456', '2019', 'Supra', '005'),
('B-3780-BKL', '213000002', '', '1200400', '2023', 'HONDA VARIO 125 BLACK', '005'),
('B-4456-BIA', '214000003', '', '45679000', '2019', 'YAMAHA NMAX SILVER', '009'),
('B-6780-KUS', '212070591', '', 'JB91E1930756', '2009', 'HONDA>CUB>SUPRA>NF 125TR(NEWSUPRAX125TR)', '004'),
('H-444-HA', '1323010', '732821', '7321', '2081', 'Scoopy', '009');

-- --------------------------------------------------------

--
-- Table structure for table `mekanik`
--

CREATE TABLE `mekanik` (
  `IDMekanik` char(4) NOT NULL,
  `Nama_Mekanik` varchar(6) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `mekanik`
--

INSERT INTO `mekanik` (`IDMekanik`, `Nama_Mekanik`) VALUES
('1001', 'Cibul'),
('1002', 'Khanum'),
('1003', 'Mamat'),
('1004', 'MURDAN'),
('1005', 'Yaya');

-- --------------------------------------------------------

--
-- Table structure for table `pelanggan`
--

CREATE TABLE `pelanggan` (
  `IDPelanggan` varchar(10) NOT NULL,
  `Nama_Pelanggan` varchar(20) NOT NULL,
  `NPWP` varchar(20) DEFAULT NULL,
  `NoTelepon` varchar(20) DEFAULT NULL,
  `Alamat` varchar(30) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pelanggan`
--

INSERT INTO `pelanggan` (`IDPelanggan`, `Nama_Pelanggan`, `NPWP`, `NoTelepon`, `Alamat`) VALUES
('1323010', 'Oyen', '7328.23328.393', '08757291633', 'London'),
('212070591', 'LENNY MARLINA', '02.270.867.1-407.000', '081314929975', 'TELAGA MAS BB9/29'),
('213000002', 'Attar', '895.686.6758', '081289867869', 'Taman Royal 3'),
('214000003', 'Rini NurAini', NULL, '081324628977', 'Kotabumi'),
('32872312', 'Kaki', '265156.298391.2312', '0876865223', 'Dubai');

-- --------------------------------------------------------

--
-- Table structure for table `pembayaran`
--

CREATE TABLE `pembayaran` (
  `IDPembayaran` varchar(15) NOT NULL,
  `Nomor_Polisi` varchar(10) NOT NULL,
  `IDMekanik` char(4) NOT NULL,
  `Tanggal_Pembayaran` date NOT NULL,
  `Metode_Pembayaran` varchar(10) DEFAULT NULL,
  `Work_Order` varchar(10) DEFAULT NULL,
  `Paket_Service` varchar(5) DEFAULT NULL,
  `KM_Service` int(5) DEFAULT NULL,
  `Waktu_MasukService` time NOT NULL,
  `Waktu_SelesaiService` time NOT NULL,
  `KM_Selesai` int(5) DEFAULT NULL,
  `Saran` varchar(10) DEFAULT NULL,
  `TotalHarga_SukuCadang` int(11) NOT NULL,
  `Pajak_SukuCadang` int(11) NOT NULL,
  `TotalHarga_Jasa` int(11) NOT NULL,
  `Pajak_Jasa` int(11) NOT NULL,
  `Total_Tagihan` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pembayaran`
--

INSERT INTO `pembayaran` (`IDPembayaran`, `Nomor_Polisi`, `IDMekanik`, `Tanggal_Pembayaran`, `Metode_Pembayaran`, `Work_Order`, `Paket_Service`, `KM_Service`, `Waktu_MasukService`, `Waktu_SelesaiService`, `KM_Selesai`, `Saran`, `TotalHarga_SukuCadang`, `Pajak_SukuCadang`, `TotalHarga_Jasa`, `Pajak_Jasa`, `Total_Tagihan`) VALUES
('1618071421', 'B-6780-KUS', '1004', '2018-07-16', 'Tunai', '918071392', '', 0, '15:14:15', '15:14:20', 0, 'OK', 71000, 6454, 75000, 6818, 146000),
('20005ABCD', 'B-3780-BKL', '1001', '2024-12-01', 'Transfer', '', '', 2000, '10:49:30', '11:49:30', 2000, 'Aman', 50000, 5000, 38500, 0, 935),
('20006EFGH', 'B-4456-BIA', '1003', '2024-10-31', 'Tunai', '', '', 1765, '15:50:23', '10:50:23', 1756, '', 100000, 10000, 120000, 12000, 0),
('726t7612', 'B-000-Y', '1004', '2025-03-12', 'Tunai', '90', '91', 0, '10:51:47', '12:51:47', 67500, '6750', 690000, 6900, 444000, 4000, 1144900),
('RUEDGVEDG8922', 'B-6780-KUS', '1004', '2025-05-21', 'Transfer', '098', '99', 789, '09:53:35', '10:53:35', 790, 'Nice', 50000, 0, 40000, 0, 90000);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `detail_pembayaran`
--
ALTER TABLE `detail_pembayaran`
  ADD PRIMARY KEY (`IDPembayaran`,`KodeItem`),
  ADD KEY `KodeITEM` (`KodeItem`);

--
-- Indexes for table `item`
--
ALTER TABLE `item`
  ADD PRIMARY KEY (`KodeItem`);

--
-- Indexes for table `kendaraan`
--
ALTER TABLE `kendaraan`
  ADD PRIMARY KEY (`Nomor_Polisi`),
  ADD KEY `IDPelanggan` (`IDPelanggan`);

--
-- Indexes for table `mekanik`
--
ALTER TABLE `mekanik`
  ADD PRIMARY KEY (`IDMekanik`);

--
-- Indexes for table `pelanggan`
--
ALTER TABLE `pelanggan`
  ADD PRIMARY KEY (`IDPelanggan`);

--
-- Indexes for table `pembayaran`
--
ALTER TABLE `pembayaran`
  ADD PRIMARY KEY (`IDPembayaran`),
  ADD KEY `No_Polisi` (`Nomor_Polisi`),
  ADD KEY `IDMekanik` (`IDMekanik`);

--
-- Constraints for dumped tables
--

--
-- Constraints for table `detail_pembayaran`
--
ALTER TABLE `detail_pembayaran`
  ADD CONSTRAINT `detail_pembayaran_ibfk_1` FOREIGN KEY (`IDPembayaran`) REFERENCES `pembayaran` (`IDPembayaran`),
  ADD CONSTRAINT `detail_pembayaran_ibfk_2` FOREIGN KEY (`KodeItem`) REFERENCES `item` (`KodeItem`);

--
-- Constraints for table `kendaraan`
--
ALTER TABLE `kendaraan`
  ADD CONSTRAINT `kendaraan_ibfk_1` FOREIGN KEY (`IDPelanggan`) REFERENCES `pelanggan` (`IDPelanggan`);

--
-- Constraints for table `pembayaran`
--
ALTER TABLE `pembayaran`
  ADD CONSTRAINT `pembayaran_ibfk_1` FOREIGN KEY (`Nomor_Polisi`) REFERENCES `kendaraan` (`Nomor_Polisi`),
  ADD CONSTRAINT `pembayaran_ibfk_2` FOREIGN KEY (`IDMekanik`) REFERENCES `mekanik` (`IDMekanik`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
