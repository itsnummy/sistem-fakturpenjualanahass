<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Index</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }
        
        body {
            background: linear-gradient(135deg,rgb(59, 73, 180) 0%, #a066c8 100%);
            color: white;
            min-height: 100vh;
            overflow-x: hidden;
            position: relative;
        }
        
        /* Decorative circles (silhouette effect) */
        .circle {
            position: absolute;
            border-radius: 50%;
            border: 2px solid rgba(255, 225, 52, 0.49);
            z-index: 0;
        }
        
        .circle-1 {
            width: 150px;
            height: 150px;
            top: 25%;
            left: 10%;
            animation: float 4s infinite ease-in-out;
        }
        
        .circle-2 {
            width: 100px;
            height: 100px;
            top: 65%;
            right: 15%;
            animation: float 5s infinite ease-in-out;
        }
        
        @keyframes float {
            0% { transform: translateY(0); }
            50% { transform: translateY(-20px); }
            100% { transform: translateY(0); }
        }
        
        /* Navigation */
        nav {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 1.5rem 5%;
            position: relative;
            z-index: 10;
        }
        
        .logo {
            font-size: 1.5rem;
            font-weight: 700;
            color: white;
            text-decoration: none;
        }
        
        .nav-links {
            display: flex;
            gap: 2rem;
        }
        
        .nav-links a {
            color: white;
            text-decoration: none;
            font-weight: 500;
            transition: all 0.3s ease;
        }
        
        .nav-links a:hover {
            color: #74b9ff;
        }
        
        /* Hero Section */
        .hero {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            text-align: center;
            padding: 5rem 1rem;
            position: relative;
            z-index: 1;
        }
        
        .hero h1 {
            font-size: 3rem;
            margin-bottom: 1rem;
            max-width: 800px;
        }
        
        .hero p {
            font-size: 1.1rem;
            margin-bottom: 2rem;
            max-width: 600px;
            opacity: 0.8;
        }
        
        .cta-btn {
            background-color: #192352;
            color: white;
            border: none;
            padding: 1rem 2.5rem;
            border-radius: 50px;
            font-size: 1.1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 6px 20px  #a066c8 ;
        }
        
        .cta-btn:hover {
            background-color: #a066c8 ;
            transform: translateY(-5px);
        }
        
        /* Dashboard Preview */
        .dashboard-preview {
            background-color: white;
            border-radius: 10px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
            width: 90%;
            max-width: 1200px;
            margin: 0 auto;
            overflow: hidden;
            position: relative;
            z-index: 1;
        }
        
        .dashboard-preview img {
            width: 100%;
            height: auto;
        }
        
        .consultation-btn {
            background-color: rgba(9, 132, 227, 0.8);
            color: white;
            border: none;
            padding: 0.7rem 1.5rem;
            border-radius: 50px;
            font-size: 0.9rem;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(9, 132, 227, 0.3);
            margin-bottom: 2rem;
        }
        
        .consultation-btn:hover {
            background-color: #0984e3;
        }

        .logo-container {
            margin-bottom: 2rem;
            max-width: 200px;
            animation: pulse 3s infinite ease-in-out;
        }

        .logo-container img {
            max-width: 100%;
            height: auto;
        }

        @keyframes pulse {
            0% { transform: scale(1); }
            50% { transform: scale(1.05); }
            100% { transform: scale(1); }
        }
        
        @media (max-width: 768px) {
            .hero h1 {
                font-size: 2rem;
            }
            
            .nav-links {
                display: none;
            }
            
            .login-btn {
                padding: 0.6rem 1.5rem;
            }
        }
    </style>
</head>
<body>
    <!-- Decorative elements for silhouette effect -->
    <div class="circle circle-1"></div>
    <div class="circle circle-2"></div>
    
    <!-- Navigation -->
    <nav>
        <a href="#" class="logo">PenjualanAhassKhanum</a>
        <div class="nav-links">
            <a href="#">About</a>
            <a href="#">Location</a>
            <a href="#">FAQ</a>
            <a href="#">Company</a>
        </div>
    </nav>
    
    <!-- Hero Section -->
    <section class="hero">
        <!-- Logo image instead of consultation button -->
       
        <h1>Welcome To AHASS 6703 Admin Services</h1>
        <p>Here you can Add, Update and Remove Data Easily.</p>
        <a href="login.php"><button class="cta-btn">Login Now!</button></a>
    </section>
    
    <script>
        // JavaScript to redirect to login page when login button is clicked
        document.querySelector('.cta-btn').addEventListener('click', function() {
            window.location.href = 'login.php';
        });
    </script>
</body>
</html>