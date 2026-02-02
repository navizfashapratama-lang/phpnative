<?php
session_start();
require 'function.php';

// cek cookie 
if( isset($_COOKIE['id']) && isset($_COOKIE['key']) ) {
    $id = $_COOKIE['id'];
    $key = $_COOKIE['key'];

    // ambil username berdasarkan id
    $result = mysqli_query($conn, "SELECT username FROM user WHERE id = $id");
    $row = mysqli_fetch_assoc($result);

    // cek cookie dan username
    if( $key === hash('sha256', $row['username']) ) {
        $_SESSION['login'] = true;
    }
}

// Jika sudah login, redirect ke index
if (isset($_SESSION["login"])) {
    header("Location: index.php");
    exit;
}

if (isset($_POST["login"])) {
    $username = $_POST["username"];
    $password = $_POST["password"];

    $result = mysqli_query($conn, "SELECT * FROM user WHERE username = '$username'");

    if (mysqli_num_rows($result) === 1) {
        $row = mysqli_fetch_assoc($result);
        if (password_verify($password, $row["password"])) {

            // remember me
            if( isset($_POST['remember']) ) {
                setcookie('id', $row['id'], time()+3600);
                setcookie('key', hash('sha256', $row['username']), time()+3600);
            }

            $_SESSION["login"] = true;
            header("Location: index.php");
            exit;
        } else {
            $error = "Password salah!";
        }
    } else {
        $error = "Username tidak ditemukan!";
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
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: 'Poppins', sans-serif;
        }

        body {
            background: linear-gradient(to right, #667eea, #764ba2);
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .login-container {
            background-color: #fff;
            padding: 40px 30px;
            border-radius: 15px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.2);
            width: 350px;
            transition: transform 0.3s;
        }

        .login-container:hover {
            transform: translateY(-5px);
        }

        h1 {
            text-align: center;
            margin-bottom: 25px;
            color: #333;
        }

        form ul {
            list-style: none;
        }

        form li {
            margin-bottom: 20px;
            display: flex;
            flex-direction: column;
        }

        label {
            margin-bottom: 5px;
            color: #555;
            font-weight: 500;
        }

        input[type="text"],
        input[type="password"] {
            padding: 10px 15px;
            border: 1px solid #ccc;
            border-radius: 8px;
            font-size: 16px;
            transition: all 0.3s;
        }

        input[type="text"]:focus,
        input[type="password"]:focus {
            border-color: #764ba2;
            box-shadow: 0 0 5px rgba(118,75,162,0.5);
            outline: none;
        }

        input[type="checkbox"] {
            width: auto;
            margin-right: 8px;
        }

        button {
            background: #764ba2;
            color: #fff;
            padding: 12px;
            border: none;
            border-radius: 10px;
            font-size: 16px;
            cursor: pointer;
            transition: all 0.3s;
        }

        button:hover {
            background: #667eea;
            transform: translateY(-3px);
        }

        .error {
            color: #e74c3c;
            font-style: italic;
            text-align: center;
            margin-bottom: 15px;
        }

        .register-link {
            text-align: center;
            margin-top: 15px;
            font-size: 14px;
            color: #555;
        }

        .register-link a {
            color: #764ba2;
            font-weight: 600;
            text-decoration: none;
            transition: 0.3s;
        }

        .register-link a:hover {
            color: #667eea;
            text-decoration: underline;
        }

        @media(max-width: 400px){
            .login-container {
                width: 90%;
                padding: 30px 20px;
            }
        }
    </style>

</head>
<body>

    <div class="login-container">
        <h1>Login</h1>

        <?php if(isset($error)) : ?>
            <div class="error"><?= $error; ?></div>
        <?php endif; ?>

        <form action="" method="POST">
            <ul>
                <li>
                    <label for="username">Username :</label>
                    <input type="text" name="username" id="username" required>
                </li>

                <li>
                    <label for="password">Password :</label>
                    <input type="password" name="password" id="password" required>
                </li>

                <li style="flex-direction: row; align-items: center;">
                    <input type="checkbox" name="remember" id="remember">
                    <label for="remember">Remember me</label>
                </li>

                <li>
                    <button type="submit" name="login">Login</button>
                </li>
            </ul>
        </form>

        <div class="register-link">
            Belum punya akun? <a href="registrasi.php">Daftar di sini</a>
        </div>


</body>
</html>
