<?php
session_start();
include '../spk_saw/tools/connection.php';

/*
| Sudah Login?
*/
if(isset($_SESSION['username'])){
    header("Location: home/home.php");
    exit;
}

/*
| Proses Login
*/
$error = '';

if(isset($_POST['login'])){

    $username = $_POST['username'];
    $password = $_POST['password'];

    $stmt = mysqli_prepare(
        $conn,
        "SELECT * FROM tb_login
         WHERE username = ?"
    );

    mysqli_stmt_bind_param(
        $stmt,
        "s",
        $username
    );

    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);

    if($data = mysqli_fetch_assoc($result)){

        if($password == $data['password']){

            $_SESSION['user_id'] = $data['user_id'];
            $_SESSION['username'] = $data['username'];
            $_SESSION['nama_lengkap'] = $data['nama_lengkap'];
            $_SESSION['role'] = $data['role'];

            header("Location: home/home.php");
            exit;
        }
    }

    $error = "Username atau Password salah";
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SPK SAW Login</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">

    <style>
        body {
            margin: 0;
            padding: 0;
            background-color: #eef2f1;
            font-family: 'Segoe UI', sans-serif;
        }

        .login-page {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px 15px;
        }
        .login-box {
            width: 100%;
            max-width: 880px;
            background: white;
            border-radius: 28px;
            overflow: hidden;
            box-shadow: 0 10px 40px rgba(0,0,0,0.08);
        }
        .left-panel {
            background: linear-gradient(180deg, #0b3d2e 0%, #021b13 100%);
            color: white;
            min-height: 550px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            padding: 40px 35px;
            text-align: center;
        }
        .left-panel i {
            font-size: 70px;
            color: #f6c400;
            margin-bottom: 30px;
        }

        .left-panel h1 {
            font-size: 42px;
            font-weight: 700;
            margin-bottom: 25px;
        }

        .left-panel p {
            color: rgba(255,255,255,0.75);
            font-size: 18px;
            line-height: 1.9;
            max-width: 90%;}

        .left-panel hr {
            width: 45%;
            margin: 35px auto;
            border-color: rgba(255,255,255,0.15);
        }

        .school-name {
            color: #f6c400;
            font-weight: 600;
            font-size: 28px;
        }
        .right-panel {
            padding: 50px 40px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .right-panel h2 {
            font-size: 40px;
            font-weight: 700;
            margin-bottom: 15px;
        }
        .right-panel p {
            color: #6c757d;
            font-size: 18px;
            margin-bottom: 40px;
        }

        .form-label {
            font-weight: 600;
            margin-bottom: 10px;
            color: #4b5563;
            font-size: 18px;
        }
        .form-control,
        .form-select,
        .input-group-text {
            height: 52px;
            border-radius: 12px;
            font-size: 16px;
            background: #f8f9fa;
        }

        .input-group-text {
            border-right: none;
        }

        .form-control {
            border-left: none;
        }
        .btn-login {
            height: 52px;
            border-radius: 12px;
            font-size: 16px;
            font-weight: 600;
            background: linear-gradient(90deg, #198754, #157347);
            border: none;
            color: white;
            transition: 0.3s;
        }

        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(25,135,84,0.25);
        }
        @media (max-width: 991px) {
            .left-panel {
                display: none;
            }

            .right-panel {
                padding: 40px 30px;
            }
        }
    </style>
    </head>
    <body>

<div class="container-fluid login-page">
    <div class="login-box row g-0">

        <!-- LEFT -->
        <div class="col-lg-6 left-panel">
            <img src="../spk_saw/img/logo.png" width="70" height="70" class="mb-3">
            <h1>SPK - SAW</h1>
            <p>
                Sistem Pendukung Keputusan Pemilihan Siswa Terbaik
                Menggunakan Metode Simple Additive Weighting (SAW)
                Berbasis Web.
            </p>
            <hr>
            <div class="school-name">MTs Al-Muhajirin</div>
        </div>
        <!-- RIGHT -->
        <div class="col-lg-6 right-panel">
            <h2>Selamat Datang!</h2>
            <p>Silakan masukkan kredensial Anda untuk mengakses sistem.</p>

            <?php if (!empty($error)) : ?>
                <div class="alert alert-danger">
                    Username / Password salah!
                </div>
            <?php endif; ?>

            <form method="post">

    <div class="mb-4">
        <label class="form-label">ID Pengguna</label>
        <div class="input-group">
            <span class="input-group-text">
                <i class="bi bi-person-fill"></i>
            </span>
            <input type="text"
                   name="username"
                   class="form-control"
                   placeholder="Masukkan ID pengguna"
                   required>
        </div>
    </div>

    <div class="mb-5">
        <label class="form-label">Kata Sandi Pengguna</label>
        <div class="input-group">
            <span class="input-group-text">
                <i class="bi bi-lock-fill"></i>
            </span>
            <input type="password"
                   name="password"
                   class="form-control"
                   placeholder="Masukkan Kata Sandi Pengguna"
                   required>
        </div>
    </div>

    <button type="submit" name="login" class="btn btn-login w-100">
        Masuk ke Sistem
        <i class="bi bi-arrow-right ms-2"></i>
    </button>

</form>
</div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>