<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Faktur Penjualan Ahass Dashboard</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }
        
        body {
            display: flex;
            min-height: 100vh;
        }
        
        .sidebar {
            width: 250px;
            background: linear-gradient(rgb(4, 26, 126), rgb(59, 73, 180), #a066c8);
            color: white;
            padding-top: 20px;
        }
        
        .logo-container {
            display: flex;
            flex-direction: column;
            align-items: center;
            margin-bottom: 30px;
        }
        
        .logo {
            width: 70px;
            height: 70px;
            background-color: white;
            border-radius: 50%;
            display: flex;
            justify-content: center;
            align-items: center;
            margin-bottom: 10px;
        }
        
        .logo img {
            width: 50px;
            height: 35px;
        }
        
        .menu-item {
            padding: 15px 20px;
            display: flex;
            align-items: center;
            transition: background-color 0.3s;
            color
        }
        
        .menu-item.active {
            background-color:  #a066c8 ;
        }
        
        .menu-item:hover {
            background-color:  #a066c8;
            cursor: pointer;
        }
        
        .menu-item i {
            margin-right: 10px;
            font-size: 18px;
            color : white;
        }
        
        .main-content {
            flex: 1;
            padding: 20px;
            background-color: #f9f9f9;
        }
        
        .header {
            display: flex;
            justify-content: space-between;
            padding: 20px;
            background-color: white;
            align-items: center;
        }
        
        .promo-text {
            font-size: 14px;
        }
        
        .user-actions {
            display: flex;
            align-items: center;
        }
        
        .notification {
            margin-right: 20px;
            font-size: 20px;
            color: #777;
        }
        
        .logout-btn {
            color: white;
            border: none;
            padding: 10px 20px;
            background-color: #192352;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
            margin-top: 10px;
            transition: all 0.3s ease;
            box-shadow: 0 6px 20px  #a066c8 ;
        }
        
        .logout-btn:hover {
            background-color: #a066c8 ;
            transform: translateY(-5px)
        }
        
        .dashboard-content {
            margin-top: 30px;
            padding: 20px;
        }
        
        .dashboard-title {
            font-size: 28px;
            margin-bottom: 10px;
            color: #333;
        }
        
        .dashboard-subtitle {
            color: #777;
            margin-bottom: 30px;
        }
        
        .action-cards {
            display: grid;
            grid-template-columns: 1fr;
            gap: 20px;
        }
        
        .card {
            background-color: white;
            border-radius: 8px;
            padding: 20px;
            display: flex;
            align-items: flex-start;
        }
        
        .card-icon {
            width: 40px;
            height: 40px;
            background-color: #f1f5f9;
            border-radius: 50%;
            display: flex;
            justify-content: center;
            align-items: center;
            margin-right: 15px;
            font-size: 20px;
            color: #2c69c9;
        }
        
        .card-content h3 {
            font-size: 18px;
            margin-bottom: 10px;
        }
        
        .card-content p {
            color: #777;
            margin-bottom: 5px;
            line-height: 1.5;
        }

        .menu-item a {
            color: white; /* Mengubah warna teks menjadi putih */
            text-decoration: none; /* Menghilangkan garis bawah */
        }

        .card-link {
            text-decoration: none;
            color: inherit;
        }

        .card-link:hover .card {
            background-color:rgb(255, 224, 246); /* Warna hover */
        }


        @media (max-width: 768px) {
            body {
                flex-direction: column;
            }
            
            .sidebar {
                width: 100%;
            }
        }
    </style>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body>
    <div class="sidebar">
        <div class="logo-container">
            <div class="logo">
                <img src="gambar.png" alt="Logo Ahass"> 
            </div>
            <div>Admin Service Center</div>
        </div>
        
        <div class="menu-item active">
            <i class="fas fa-home"></i>
            <span>Home</span>
        </div>
        
        <div class="menu-item">
            <a href="pelanggan/pelangganlihat.php">
                <i class="fas fa-user"></i>
                <span>Pelanggan</span>
            </a>
        </div>
        
        <div class="menu-item">
            <a href="kendaraan/kendaraanlihat.php">
                <i class="fas fa-motorcycle"></i>
                <span>Kendaraan</span>
            </a>
        </div>

        <div class="menu-item">
                <a href="item/itemlihat.php">
                    <!-- Different icon for Item -->
                    <i class="fas fa-box"></i> <!-- Box icon for items -->
                    <span>Item</span>
                </a>
            </div>

            <!-- Mekanik Menu -->
            <div class="menu-item">
                <a href="mekanik/mekaniklihat.php">
                    <!-- Mechanic-related icon, keeping wrench -->
                    <i class="fas fa-wrench"></i>
                    <span>Mekanik</span>
                </a>
            </div>
        
        <div class="menu-item">
            <a href="pembayaran/pembayaranlihat.php">
                <i class="fas fa-money-bill"></i>
                <span>Pembayaran</span>
            </a>
        </div>
        
        
    </div>
    
    <div class="main-content">
        <div class="header">
            <div class="promo-text">
            Jl. Perjuangan, Wisma Asri (Bekasi Utara), Bekasi, Jawa Barat, Indonesia  
            </div>
            
            <div class="user-actions">
                <div class="notification">
                    <i class="far fa-bell"></i>
                </div>
                <button class="logout-btn" onclick="window.location.href='index.php'">Log out</button>
            </div>
        </div>
        
        <div class="dashboard-content">
            <h1 class="dashboard-title">Welcome Admin, Let's Explore Data!</h1>
            <p class="dashboard-subtitle">@ahass_catur_bks</p>
            
            <a href="pelanggan/pelanggantambah.php" class="card-link">
                    <div class="card">
                        <div class="card-icon">
                            <i class="fas fa-user-plus"></i>
                        </div>
                        <div class="card-content">
                            <h3>Tambah Pelanggan</h3>
                            <p>Buat data pelanggan baru dengan informasi lengkap.</p>
                            <p>Ketika Anda membuat data pelanggan baru, mereka akan muncul di sistem service Anda!</p>
                        </div>
                    </div>
             </a>

             <a href="kendaraan/kendaraantambah.php" class="card-link">
                <div class="card">
                    <div class="card-icon">
                        <i class="fas fa-motorcycle"></i>
                    </div>
                    <div class="card-content">
                        <h3>Tambah Kendaraan</h3>
                        <p>Buat data kendaraan baru untuk pelanggan.</p>
                        <p>Ketika Anda menambahkan kendaraan baru, data akan terintegrasi dengan sistem service!</p>
                    </div>
                </div>
            </a>

            <a href="item/itemtambah.php" class="card-link">
                <div class="card">
                    <div class="card-icon">
                    <i class="fas fa-tools"></i>
                    </div>
                    <div class="card-content">
                    <h3>Tambah Item</h3>
                    <p>Buat data Item baru untuk bengkel Anda.</p>
                    <p>Ketika Anda menambahkan Item baru, mereka bisa ditugaskan untuk service kendaraan!</p>
                    </div>
                </div>
                </a>

            <a href="mekanik/mekaniktambah.php" class="card-link">
                <div class="card">
                    <div class="card-icon">
                        <i class="fas fa-user-cog"></i>
                    </div>
                    <div class="card-content">
                        <h3>Tambah Mekanik</h3>
                        <p>Buat data mekanik baru untuk bengkel Anda.</p>
                        <p>Ketika Anda menambahkan mekanik baru, mereka bisa ditugaskan untuk service kendaraan!</p>
                    </div>
                </div>
            </a>

            <a href="pembayaran/pembayarantambah.php" class="card-link">
                <div class="card">
                    <div class="card-icon">
                        <i class="fas fa-cash-register"></i>
                    </div>
                    <div class="card-content">
                        <h3>Tambah Pembayaran</h3>
                        <p>Buat data kendaraan baru untuk pelanggan.</p>
                        <p>Ketika Anda menambahkan kendaraan baru, data akan terintegrasi dengan sistem service!</p>
                    </div>
                </div>
            </a>
                

            </div>
        </div>
    </div>
</body>
</html>