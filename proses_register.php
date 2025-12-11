<?php
include 'koneksi.php';  

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    
    $email       = trim($_POST['email']);
    $username    = trim($_POST['username']);
    $password    = trim($_POST['password']);
    $konfirmasi  = trim($_POST['konfirmasi']);
    $no_telepon  = trim($_POST['no_telepon']);

    
    if ($password !== $konfirmasi) {
        echo "<script>alert('Konfirmasi password tidak sama!'); window.location='register.php';</script>";
        exit();
    }

    // Validasi format email
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo "<script>alert('Format email tidak valid!'); window.location='register.php';</script>";
        exit();
    }

   
    $cek_email = $koneksi->prepare("SELECT * FROM user WHERE email = ?");
    $cek_email->bind_param("s", $email);
    $cek_email->execute();
    $result = $cek_email->get_result();

    if ($result->num_rows > 0) {
        echo "<script>alert('Email sudah terdaftar!'); window.location='register.php';</script>";
        exit();
    }

   
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

   
    $query = $koneksi->prepare("
        INSERT INTO user (email, username, password, no_telepon, user_type)
        VALUES (?, ?, ?, ?, 'user')
    ");

    $query->bind_param("ssss", $email, $username, $hashed_password, $no_telepon);

    if ($query->execute()) {
        echo "<script>
                alert('Registrasi berhasil! Silakan login.');
                window.location = 'login.php';
              </script>";
    } else {
        echo "<script>
                alert('Registrasi gagal, terjadi kesalahan.');
                window.location='register.php';
              </script>";
    }

} else {
    
    header("Location: register.php");
    exit();
}
?>
