<?php
session_start();
require "../koneksi.php";
?>

<!DOCTYPE html>
<html lang="en">
<head>
        <meta charset="UTF-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Login & Register | DailyOutfit</title>
        <link rel="stylesheet" href="../bootstrap/css/bootstrap.min.css">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>

    <style>
        body {
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            font-family: "Poppins", sans-serif;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .login-container {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 25px;
            padding: 40px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.1);
            max-width: 450px;
            width: 100%;
            text-align: center;
        }

        .login-header {
            margin-bottom: 30px;
        }

        .login-header h2 {
            color: #2c3e50;
            font-weight: 700;
            margin-bottom: 10px;
        }

        .login-header p {
            color: #7f8c8d;
            font-size: 1rem;
        }

        .form-control {
            border-radius: 15px;
            border: 2px solid #e9ecef;
            padding: 12px 20px;
            font-size: 1rem;
            transition: all 0.3s ease;
        }

        .form-control:focus {
            border-color: #3498db;
            box-shadow: 0 0 0 0.2rem rgba(52, 152, 219, 0.25);
        }

        .btn {
            border-radius: 25px;
            font-weight: 600;
            padding: 12px 30px;
            font-size: 1.1rem;
            transition: all 0.3s ease;
            width: 100%;
        }

        .btn-success {
            background: linear-gradient(135deg, #27ae60 0%, #229954 100%);
            border: none;
        }

        .btn-success:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(39, 174, 96, 0.4);
        }

        .alert {
            border-radius: 15px;
            border: none;
            font-weight: 500;
        }

        .fas.fa-tshirt {
            color: #e74c3c;
            font-size: 3rem;
            margin-bottom: 15px;
        }
    </style>

    <body>
        <div class="login-container">
            <div class="login-header">
                <i class="fas fa-tshirt"></i>
                <h2>DailyOutfit</h2>
                
            </div>
            <form action="" method="post">
                <div class="mb-3">
                    <label for="username" class="form-label fw-bold">Nama Pengguna</label>
                    <input type="text" class="form-control" name="username" id="username" required>
                </div>
                <div class="mb-4">
                    <label for="password" class="form-label fw-bold">Kata Sandi</label>
                    <input type="password" class="form-control" name="password" id="password" required>
                </div>
                <div>
                    <button class="btn btn-success" type="submit" name="loginbtn">Masuk</button>
                </div>
            </form>
            <div class="mt-3">
                <p class="text-center">Belum punya akun? <a href="register.php" class="text-primary">Daftar di sini</a></p>
                <?php
                    if(isset($_POST['loginbtn'])){
                        $username = htmlspecialchars($_POST['username']);
                        $password = htmlspecialchars($_POST['password']);

                        $query = mysqli_query($con, "SELECT * FROM users WHERE
                        username='$username'");
                        $countdata = mysqli_num_rows($query);
                        $data = mysqli_fetch_array($query);

                        if($countdata>0){
                            if (password_verify($password, $data['password'])){
                                $_SESSION ['username'] = $data['username'];
                                $_SESSION ['login'] = true;
                                if($username == 'admin'){
                                    $_SESSION['role'] = 'admin';
                                    header("Location: produk.php");
                                } else {
                                    header("Location: index.php");
                                }
                        }
                        else{
                                ?>
                                <div class="alert alert-info" role="alert">
                                    Password Salah
                                </div>
                                <?php

                            }
                        }
                        else{
                            ?>
                            <div class="alert alert-info" role="alert">
                                Akun Tidak Tersedia
                            </div>
                            <?php
                        }

                    }
                    ?>
            </div>
        </div>
    </body>
    </html>
