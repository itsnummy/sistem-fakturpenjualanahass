<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Faktur Penjualan Ahass</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #6a75ca 0%, #a066c8 100%);
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
            position: relative;
        }
        
        .login-container {
            background-color: white;
            border-radius: 8px;
            padding: 30px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
            width: 400px;
            text-align: center;
        }
        
        h1 {
            font-size: 22px;
            color: #14213d;
            margin-top: 0;
            margin-bottom: 30px;
            text-align: center;
            font-weight: bold;
        }
        
        .form-group {
            margin-bottom: 20px;
            text-align: left;
        }
        
        label {
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
            color: #14213d;
        }
        
        input {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 5px;
            box-sizing: border-box;
            background-color: #f8f9fa;
        }
        
        .login-btn {
            width: 100%;
            padding: 12px;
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
        
        .login-btn:hover {
            background-color: #a066c8 ;
            transform: translateY(-5px)
        }
        
        .forgot-password {
            display: block;
            text-align: right;
            font-size: 12px;
            color: #6a75ca;
            text-decoration: none;
            margin-top: 8px;
        }
        
        .forgot-password:hover {
            text-decoration: underline;
        }
        
        .back-btn {
            position: absolute;
            top: 20px;
            left: 20px;
            background-color:rgb(250, 248, 250);
            color: #14213d;
            border: none;
            border-radius: 5px;
            padding: 10px 15px;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            box-shadow: 0 3px 10px  #192352;
            font-weight: bold;
        }
        
        .back-btn:hover {
            background-color:rgb(239, 233, 239);
            transform: translateY(-5px);
        }
        
        .header {
            text-align: center;
            color: white;
            position: absolute;
            top: 20px;
            width: 100%;
            font-size: 24px;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <div class="header">AHASS 6703 BEKASI</div>
    
    <a href="index.php" class="back-btn">Kembali</a>
    
    <div class="login-container">
        <h1>ADMIN LOGIN</h1>
        
        <form action="dashboard.php" method="get">
            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" placeholder="example@gmail.com">
            </div>
            
            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" placeholder="Password">
                <a href="#" class="forgot-password">Lupa password?</a>
            </div>
            
            <button type="submit" class="login-btn">Login</button>
        </form>
    </div>
</body>
</html>