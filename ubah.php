<?php
require 'function.php';

// Ambil data di URL
$id = $_GET["id"];

// Query data mahasiswa
$mhs = query("SELECT * FROM mahasiswa WHERE id = $id")[0];

// AMBIL DATA JURUSAN DARI DATABASE
$jurusan = query("SELECT * FROM jurusan");

// Cek submit
if (isset($_POST["submit"])) {
    if (ubah($_POST) > 0) {
        echo "<script>
                alert('Data berhasil diubah!');
                document.location.href = 'index.php';
              </script>";
    } else {
        echo "<script>
                alert('Data gagal dirubah!');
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
<title>Ubah Data Mahasiswa</title>

<style>
@import url('https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap');

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Roboto',sans-serif;
}

body {
    background: linear-gradient(-45deg, #1f1c2c, #928dab, #6a11cb, #2575fc);
    background-size: 400% 400%;
    animation: gradientBG 15s ease infinite;
    min-height: 100vh;
    display:flex;
    justify-content:center;
    align-items:center;
    padding:20px;
}

@keyframes gradientBG {
    0% {background-position:0% 50%;}
    50% {background-position:100% 50%;}
    100% {background-position:0% 50%;}
}

.card {
    background: #ffffff;
    width: 100%;
    max-width: 430px;
    padding: 35px 30px;
    border-radius: 20px;
    box-shadow: 0 15px 35px rgba(0,0,0,0.35);
    animation: fadeIn 0.7s ease;
}

@keyframes fadeIn {
    from {opacity:0; transform:translateY(20px);}
    to {opacity:1; transform:translateY(0);}
}

h1 {
    text-align:center;
    color:#333;
    margin-bottom:25px;
    font-size:26px;
    font-weight:700;
}

ul { list-style:none; }

li { margin-bottom:18px; display:flex; flex-direction:column; }

label {
    font-weight:500;
    margin-bottom:6px;
    color:#444;
}

input[type="text"],
input[type="file"],
select {
    width:100%;
    padding:14px 15px;
    border-radius:12px;
    border:1px solid #ccc;
    font-size:15px;
    background:#f7f7f7;
    transition:0.3s;
}

input:focus, select:focus {
    border-color:#6a11cb;
    box-shadow:0 0 10px rgba(106,17,203,0.3);
    outline:none;
    background:#fff;
}

img {
    width: 100%;
    max-width: 130px;
    aspect-ratio: 1/1;
    object-fit: cover;
    border-radius: 12px;
    border: 2px solid #ddd;
    margin-bottom: 10px;
}

/* Tombol */
button {
    width:100%;
    padding:14px;
    border:none;
    border-radius:12px;
    background:linear-gradient(90deg,#6a11cb,#2575fc);
    color:white;
    font-weight:700;
    font-size:17px;
    cursor:pointer;
    transition:0.3s;
    box-shadow:0 6px 15px rgba(0,0,0,0.35);
}

button:hover {
    background:linear-gradient(90deg,#2575fc,#6a11cb);
    transform:translateY(-3px);
    box-shadow:0 12px 25px rgba(0,0,0,0.4);
}

/* Responsive khusus mobile */
@media (max-width:480px){
    .card { padding:25px; border-radius:15px; }
    h1 { font-size:22px; margin-bottom:20px; }
    input, select, button { font-size:15px; padding:12px; }
    img { max-width:110px; }
}
</style>

</head>
<body>

<div class="card">
    <h1>Ubah Data Mahasiswa</h1>

    <form action="" method="post" enctype="multipart/form-data">
        <input type="hidden" name="id" value="<?= $mhs['id']; ?>">
        <input type="hidden" name="gambarLama" value="<?= $mhs['gambar']; ?>">

        <ul>
            <li>
                <label for="nrp">NRP :</label>
                <input type="text" name="nrp" id="nrp" required value="<?= $mhs['nrp']; ?>">
            </li>

            <li>
                <label for="nama">Nama :</label>
                <input type="text" name="nama" id="nama" required value="<?= $mhs['nama']; ?>">
            </li>

            <li>
                <label for="email">Email :</label>
                <input type="text" name="email" id="email" required value="<?= $mhs['email']; ?>">
            </li>

            <li>
                <label for="jurusan_id">Jurusan :</label>
                <select name="jurusan_id" id="jurusan_id" required>
    <option value="">-- Pilih Jurusan --</option>

    <?php foreach ($jurusan as $j): ?>
        <option value="<?= $j['id']; ?>"
            <?= $j['id'] == $mhs['jurusan_id'] ? 'selected' : '' ?>>
            <?= $j['nama_jurusan']; ?>
        </option>
    <?php endforeach; ?>
</select>

            </li>

            <li>
                <label for="gambar">Gambar :</label>
                <?php if ($mhs['gambar'] && file_exists('img/' . $mhs['gambar'])): ?>
                    <img src="img/<?= $mhs['gambar']; ?>" alt="Foto Mahasiswa">
                <?php endif; ?>
                <input type="file" name="gambar" id="gambar">
            </li>

            <li>
                <button type="submit" name="submit">Ubah Data!</button>
            </li>
        </ul>
    </form>
</div>

</body>
</html>
