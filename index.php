<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login Absensi</title>
    <link rel="stylesheet" href="style.css">  
    <style>

        
        body {
            margin: 0;
            font-family: 'Poppins', sans-serif;
            background-color: #ffe6f2;
        }
        .login-body {
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }
        .login-container {
            background-color: #fff0f5;
            padding: 40px;
            border-radius: 20px;
            text-align: center;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        h2 {
            color: #ff3399;
            margin-bottom: 25px;
        }
        input {
            display: block;
            width: 250px;
            margin: 10px auto;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 8px;
            text-align: center;
            background-color: #e6f0ff;
        }
        button {
            background-color: #ff66b2;
            color: white;
            border: none;
            padding: 10px 30px;
            border-radius: 10px;
            margin-top: 10px;
            cursor: pointer;
        }
        button:hover {
            background-color: #ff3399;
        }

        /* Popup */
        .popup {
            position: fixed;
            top: 0; left: 0; right: 0; bottom: 0;
            background-color: rgba(0, 0, 0, 0.3);
            display: flex;
            justify-content: center;
            align-items: center;
            visibility: hidden;
            opacity: 0;
            transition: all 0.3s ease;
            z-index: 9999;
        }
        .popup.show {
            visibility: visible;
            opacity: 1;
        }
        .popup-content {
            background: #fff;
            padding: 25px 40px;
            border-radius: 15px;
            text-align: center;
            box-shadow: 0 5px 15px rgba(0,0,0,0.3);
            animation: pop 0.3s ease;
        }
        @keyframes pop {
            from { transform: scale(0.8); opacity: 0; }
            to { transform: scale(1); opacity: 1; }
        }
        .popup-content h3 {
            color: #ff3366;
            font-weight: bold;
        }
        .popup-content p {
            color: #555;
        }
        .popup-content button {
            background-color: #ff66b2;
            color: white;
            border: none;
            border-radius: 8px;
            padding: 8px 20px;
            margin-top: 15px;
            cursor: pointer;
        }
        .popup-content button:hover {
            background-color: #ff3385;
        }
    </style>
</head>
<body>
    <div class="login-body">
        <div class="login-container">
            <h2>Login Absensi - 12 Rpl 2</h2>
            <form method="POST" action="proses_login.php">
                <input type="text" name="username" placeholder="Username" required>
                <input type="password" name="password" placeholder="Password" required>
                <button type="submit">Login</button>
            </form>
        </div>
    </div>

    <!-- Popup Error -->
    <div id="errorPopup" class="popup">
        <div class="popup-content">
            <h3>❌ Kata Sandi Salah</h3>
            <p>Periksa kembali username dan password kamu ya!</p>
            <button onclick="closePopup()">Oke</button>
        </div>
    </div>

    <script>
        function closePopup() {
            document.getElementById("errorPopup").classList.remove("show");
        }

        // kalau ada parameter error di URL
        const params = new URLSearchParams(window.location.search);
        if (params.get("error") === "1") {
            document.getElementById("errorPopup").classList.add("show");
        }
    </script>
</body>
</html>
