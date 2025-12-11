<?php
session_start();
include 'koneksi.php';


$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    $query = "SELECT * FROM user WHERE email = ?";
    $stmt = $koneksi->prepare($query);
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();

       
        if (password_verify($password, $user['password']) || $user['password'] === md5($password)) {

            $_SESSION['user_id'] = $user['id_user'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['email'] = $user['email'];
            $_SESSION['user_type'] = $user['user_type'];

            // Jika admin → ke dashboard
            if ($user['user_type'] === 'admin') {
                header("Location: admin_dashboard/dashboard.php");
            } else {
                header("Location: home.php");
            }
            exit();
        } else {
            $error = "⚠️ Password salah!";
        }
    } else {
        $error = "⚠️ Email tidak ditemukan!";
    }
}


?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <style>
       

/* ==== GLOBAL ==== */
body {
    margin: 0;
    padding: 0;
    font-family: 'Poppins', sans-serif;
    background: #eef1f5;
    display: flex;
    justify-content: center;
    align-items: center;
    height: 100vh;
}

/* ==== WRAPPER LOGIN ==== */
.login {
    width: 380px;
    background: #ffffff;
    padding: 30px 25px;
    border-radius: 15px;
    box-shadow: 0 10px 28px rgba(0, 0, 0, 0.12);
}

/* ==== FORM CONTAINER ==== */
.form-container {
    width: 100%;
}

/* ==== TITLE ==== */
.form-container h2 {
    margin: 0 0 5px 0;
    font-size: 28px;
    font-weight: 600;
}

.form-container p {
    font-size: 13px;
    color: #666;
    margin-bottom: 22px;
}

.form-container p a {
    color: #2563eb;
    text-decoration: none;
}

.form-container p a:hover {
    text-decoration: underline;
}

/* ==== INPUTS ==== */
.form-group {
    display: flex;
    flex-direction: column;
}

.form-group input {
    width: 100%;
    padding: 12px;
    margin-bottom: 12px;
    border-radius: 8px;
    border: 1px solid #d6d6d6;
    font-size: 14px;
    transition: 0.3s ease;
}

.form-group input:focus {
    border-color: #2563eb;
    box-shadow: 0 0 5px rgba(37, 99, 235, 0.35);
    outline: none;
}

/* ==== BUTTON ==== */
.form-group input[type="submit"] {
    background: #2563eb;
    color: #ffffff;
    font-weight: 600;
    border: none;
    cursor: pointer;
    margin-top: 5px;
    transition: 0.2s ease;
}

.form-group input[type="submit"]:hover {
    background: #1d4ed8;
    transform: translateY(-2px);
}



    </style>
</head>
<body>
    <div class="login">
        
        <div class="form-container">
            <form action="" method="POST">
                <h2>Login</h2>
                <p>Belum Punya Akun?? <a href="register.php">Register</a></p>

                <div class="form-group">
                    <input type="email" id="email" name="email" required placeholder="Email">
                    <input type="password" id="password" name="password" required placeholder="Password">
                    <input type="submit" value="Login">
                </div>
            </form>

        </div>
    </div>

    <script>
        document.querySelector('form').addEventListener('submit', function(e) {
            const email = document.getElementById('email').value.trim();
            const password = document.getElementById('password').value.trim();
            
            if (!email || !password) {
                e.preventDefault();
                alert('Email dan password harus diisi');
                return false;
            }
            
            // Validasi format email sederhana
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (!emailRegex.test(email)) {
                e.preventDefault();
                alert('Format email tidak valid');
                return false;
            }
        });
    </script>
</body>
</html>