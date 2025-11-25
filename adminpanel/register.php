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
    <title>Register | DailyOutfit</title>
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

    .register-container {
        background: rgba(255, 255, 255, 0.95);
        border-radius: 25px;
        padding: 40px;
        box-shadow: 0 15px 35px rgba(0,0,0,0.1);
        max-width: 450px;
        width: 100%;
        text-align: center;
    }

    .register-header {
        margin-bottom: 30px;
    }

    .register-header h2 {
        color: #2c3e50;
        font-weight: 700;
        margin-bottom: 10px;
    }

    .register-header p {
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

    .btn-primary {
        background: linear-gradient(135deg, #3498db 0%, #2980b9 100%);
        border: none;
    }

    .btn-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(52, 152, 219, 0.4);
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

    .login-link {
        margin-top: 20px;
        font-size: 0.9rem;
    }

    .login-link a {
        color: #3498db;
        text-decoration: none;
    }

    .login-link a:hover {
        text-decoration: underline;
    }
</style>

<body>
    <div class="register-container">
        <div class="register-header">
            <i class="fas fa-tshirt"></i>
            <h2>DailyOutfit</h2>
            <p>Admin Registration</p>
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
            <div class="mb-4">
                <label for="confirm_password" class="form-label fw-bold">Konfirmasi KataSandi</label>
                <input type="password" class="form-control" name="confirm_password" id="confirm_password" required>
            </div>
            <div>
                <button class="btn btn-primary" type="submit" name="registerbtn">Registrasi</button>
            </div>
        </form>
        <div class="login-link">
            <p>Sudah punya akun? <a href="login.php">Login di sini</a></p>
        </div>
        <div class="mt-3">
            <?php
                if(isset($_POST['registerbtn'])){
                    $username = htmlspecialchars($_POST['username']);
                    $password = htmlspecialchars($_POST['password']);
                    $confirm_password = htmlspecialchars($_POST['confirm_password']);

                    // Check if passwords match
                    if($password !== $confirm_password){
                        ?>
                        <div class="alert alert-warning" role="alert">
                            Password tidak cocok
                        </div>
                        <?php
                    } else {
                        // Check if username already exists
                        $check_username = mysqli_query($con, "SELECT * FROM users WHERE username='$username'");
                        $count_username = mysqli_num_rows($check_username);

                        if($count_username > 0){
                            ?>
                            <div class="alert alert-warning" role="alert">
                                Username sudah digunakan
                            </div>
                            <?php
                        } else {
                            // Hash password
                            $hashed_password = password_hash($password, PASSWORD_DEFAULT);

                            // Insert new user
                            $query = mysqli_query($con, "INSERT INTO users (username, password) VALUES ('$username', '$hashed_password')");

                            if($query){
                                ?>
                                <div class="alert alert-success" role="alert">
                                    Registrasi berhasil! Silakan <a href="login.php">Masuk</a>
                                </div>
                                <?php
                            } else {
                                ?>
                                <div class="alert alert-danger" role="alert">
                                    Registrasi gagal
                                </div>
                                <?php
                            }
                        }
                    }
                }
            ?>
        </div>
    </div>
</body>
</html>
