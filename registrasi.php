<?php
require 'function.php';

if ( isset($_POST["register"]) ) {

    if ( register($_POST) > 0 ) {
        echo "<script>
                alert('User baru berhasil ditambahkan!');
                document.location.href = 'login.php';
              </script>";
        exit;
    } else {
        echo mysqli_error($conn);
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Halaman Registrasi</title>

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: 'Poppins', sans-serif;
        }

        body {
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            background: linear-gradient(to right, #667eea, #764ba2);
        }

        h1 {
            text-align: center;
            margin-bottom: 20px;
            color: #333;
        }

        form {
            background-color: #fff;
            padding: 30px 40px;
            border-radius: 15px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.2);
            width: 350px;
            animation: fadeIn 0.4s ease-in-out;
        }

        @keyframes fadeIn {
            from {opacity: 0; transform: translateY(20px);}
            to {opacity: 1; transform: translateY(0);}
        }

        ul { list-style: none; }
        li { margin-bottom: 20px; }

        label {
            display: block;
            font-weight: 500;
            margin-bottom: 8px;
            color: #555;
        }

        input[type="text"],
        input[type="password"] {
            width: 100%;
            padding: 12px;
            border: 1px solid #ccc;
            border-radius: 8px;
            transition: all 0.3s ease;
            font-size: 16px;
        }

        input:focus {
            border-color: #764ba2;
            box-shadow: 0 0 8px rgba(118,75,162,0.3);
            outline: none;
        }

        button {
            width: 100%;
            padding: 12px;
            border: none;
            border-radius: 8px;
            background: #764ba2;
            color: #fff;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        button:hover {
            background: #667eea;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        }

        /* link kembali ke login */
        .back-login {
            text-align: center;
            margin-top: 15px;
            font-size: 14px;
            color: #555;
        }

        .back-login a {
            color: #764ba2;
            font-weight: 600;
            text-decoration: none;
            transition: 0.3s ease;
        }

        .back-login a:hover {
            color: #667eea;
            text-decoration: underline;
        }

        @media(max-width: 400px) {
            form {
                width: 90%;
                padding: 25px;
            }
        }
    </style>

</head>
<body>

    <form action="" method="post">
        <h1>Registrasi Akun</h1>

        <ul>
            <li>
                <label for="username">Username :</label>
                <input type="text" name="username" id="username" required>
            </li>

            <li>
                <label for="password">Password :</label>
                <input type="password" name="password" id="password" required>
            </li>

            <li>
                <label for="password2">Konfirmasi Password :</label>
                <input type="password" name="password2" id="password2" required>
            </li>

            <li>
                <button type="submit" name="register">Register!</button>
            </li>
        </ul>

        <div class="back-login">
            Sudah punya akun? <a href="login.php">Kembali ke Login</a>
        </div>

    </form>

</body>
</html>
  