<?php
session_start();
if (!isset($_SESSION["login"])) {
    header("Location: login.php");
    exit;
}

require 'function.php';

// Ambil daftar jurusan dari database
$jurusanList = getJurusan();

if (isset($_POST["submit"])) {
    $_POST["gambar"] = $_FILES["gambar"];

    if (tambah($_POST) > 0) {
        echo "<script>
                alert('Data berhasil ditambahkan!');
                document.location.href = 'index.php';  
              </script>";
    } else {
        echo "<script>
                alert('Data gagal ditambahkan!');
                document.location.href = 'index.php';  
              </script>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Tambah Data Mahasiswa</title>

<style>
@import url('https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap');

* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: 'Roboto', sans-serif;
}

body {
    min-height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
    padding: 20px;
    background: linear-gradient(-45deg, #1f1c2c, #928dab, #6a11cb, #2575fc);
    background-size: 400% 400%;
    animation: gradientBG 15s ease infinite;
}

@keyframes gradientBG {
    0% {background-position: 0% 50%;}
    50% {background-position: 100% 50%;}
    100% {background-position: 0% 50%;}
}

.card {
    width: 100%;
    max-width: 430px;
    background: #fff;
    padding: 35px 30px;
    border-radius: 20px;
    box-shadow: 0 12px 35px rgba(0,0,0,0.4);
    animation: fadeIn 0.8s ease forwards;
}

@keyframes fadeIn {
    from {opacity: 0; transform: translateY(30px);}
    to   {opacity: 1; transform: translateY(0);}
}

h1 {
    text-align: center;
    font-size: 26px;
    color: #333;
    margin-bottom: 25px;
}

ul {
    list-style: none;
}

li {
    margin-bottom: 18px;
    display: flex;
    flex-direction: column;
}

label {
    font-weight: 500;
    margin-bottom: 6px;
    color: #333;
}

input[type="text"],
input[type="email"],
input[type="file"],
select {
    padding: 14px 15px;
    border-radius: 12px;
    border: 1px solid #ccc;
    background: #f8f8f8;
    font-size: 16px;
    transition: 0.3s;
}

input:focus,
select:focus {
    border-color: #6a11cb;
    background: #fff;
    box-shadow: 0 0 10px rgba(106,17,203,0.3);
    outline: none;
}

button {
    padding: 15px;
    border: none;
    width: 100%;
    border-radius: 15px;
    font-size: 17px;
    font-weight: bold;
    background: linear-gradient(90deg, #6a11cb, #2575fc);
    color: white;
    cursor: pointer;
    box-shadow: 0 5px 15px rgba(0,0,0,0.4);
    transition: 0.3s ease;
}

button:hover {
    transform: translateY(-3px);
    background: linear-gradient(90deg, #2575fc, #6a11cb);
    box-shadow: 0 10px 25px rgba(0,0,0,0.5);
}

/* FULLY RESPONSIVE MOBILE */
@media (max-width: 480px) {
    .card {
        padding: 25px;
        border-radius: 15px;
    }

    h1 {
        font-size: 22px;
        margin-bottom: 20px;
    }

    input, select, button {
        font-size: 15px;
        padding: 12px;
    }
}
</style>
</head>

<body>

<div class="card">
    <h1>Tambah Data Mahasiswa</h1>

    <form action="" method="post" enctype="multipart/form-data">
        <ul>
            <li>
                <label for="nrp">NRP</label>
                <input type="text" name="nrp" id="nrp" required>
            </li>

            <li>
                <label for="nama">Nama</label>
                <input type="text" name="nama" id="nama" required>
            </li>

            <li>
                <label for="email">Email</label>
                <input type="email" name="email" id="email" required>
            </li>

            <li>
                <label for="jurusan_id">Jurusan</label>
               <select name="jurusan_id" id="jurusan_id" required>
    <option value="">-- Pilih Jurusan --</option>

    <?php foreach($jurusanList as $j): ?>
        <option value="<?= $j['id']; ?>">
            <?= $j['nama_jurusan']; ?>
        </option>
    <?php endforeach; ?>

</select>

            </li>

            <li>
                <label for="gambar">Gambar</label>
                <input type="file" name="gambar" id="gambar" required>
            </li>

            <li>
                <button type="submit" name="submit">Tambah Data</button>
            </li>
        </ul>
    </form>
</div>

</body>
</html>
