<?php
session_start();
if (!isset($_SESSION["login"])) {
    header("Location: login.php");
    exit;
}

require 'function.php';

$notif = null;

/* =======================
   TAMBAH JURUSAN
======================= */
if (isset($_POST["submit"])) {
    $nama = htmlspecialchars($_POST["nama"]);
    mysqli_query($conn, "INSERT INTO jurusan (nama_jurusan) VALUES ('$nama')");

    $notif = mysqli_affected_rows($conn) > 0
        ? ['type'=>'success','msg'=>'Jurusan berhasil ditambahkan!']
        : ['type'=>'error','msg'=>'Gagal menambahkan jurusan!'];
}

/* =======================
   EDIT JURUSAN (CEK FK)
======================= */
if (isset($_POST['edit_submit'])) {
    $id   = (int)$_POST['id'];
    $nama = htmlspecialchars($_POST['nama']);

    $cek = query("SELECT COUNT(*) total FROM mahasiswa WHERE jurusan_id=$id")[0]['total'];

    if ($cek > 0) {
        $notif = [
            'type'=>'error',
            'msg'=>'Jurusan tidak bisa diedit karena sudah digunakan mahasiswa!'
        ];
    } else {
        mysqli_query($conn, "UPDATE jurusan SET nama_jurusan='$nama' WHERE id=$id");
        $notif = ['type'=>'success','msg'=>'Jurusan berhasil diubah!'];
    }
}

/* =======================
   HAPUS JURUSAN (CEK FK)
======================= */
if (isset($_GET['hapus'])) {
    $id = (int)$_GET['hapus'];

    $cek = query("SELECT COUNT(*) total FROM mahasiswa WHERE jurusan_id=$id")[0]['total'];

    if ($cek > 0) {
        $notif = [
            'type'=>'error',
            'msg'=>'Jurusan tidak bisa dihapus karena masih digunakan mahasiswa!'
        ];
    } else {
        mysqli_query($conn, "DELETE FROM jurusan WHERE id=$id");
        $notif = ['type'=>'success','msg'=>'Jurusan berhasil dihapus!'];
    }
}

/* =======================
   DATA
======================= */
$jurusanData = query("SELECT * FROM jurusan ORDER BY id DESC");

$editData = null;
$editBlocked = false;

if (isset($_GET['edit'])) {
    $id = (int)$_GET['edit'];
    $editData = query("SELECT * FROM jurusan WHERE id=$id")[0] ?? null;

    if ($editData) {
        $cek = query("SELECT COUNT(*) total FROM mahasiswa WHERE jurusan_id=$id")[0]['total'];
        if ($cek > 0) {
            $editBlocked = true;
            $notif = [
                'type'=>'error',
                'msg'=>'Jurusan ini sudah dipakai mahasiswa dan tidak bisa diedit!'
            ];
            $editData = null;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Kelola Jurusan</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">

<style>
*{box-sizing:border-box;font-family:'Poppins',sans-serif}

/* ========== ANIMASI DASAR ========== */
@keyframes fadeUp{
    from{opacity:0;transform:translateY(20px)}
    to{opacity:1;transform:translateY(0)}
}
@keyframes pulse{
    0%{transform:scale(1)}
    50%{transform:scale(1.05)}
    100%{transform:scale(1)}
}

body{
    background:linear-gradient(135deg,#7b4397,#9b59b6);
    min-height:100vh;
    padding:15px;
}

/* CARD */
.card{
    max-width:700px;
    margin:15px auto;
    background:#fff;
    padding:25px;
    border-radius:15px;
    box-shadow:0 8px 20px rgba(0,0,0,.1);
    animation:fadeUp .6s ease;
    transition:.3s;
}
.card:hover{
    transform:translateY(-3px);
}
h2{text-align:center;margin-bottom:20px}

/* FORM */
input,button{
    width:100%;
    padding:12px;
    margin-bottom:15px;
    border-radius:8px;
    border:1px solid #ccc;
}
button{
    background:#7b4397;
    color:#fff;
    border:none;
    cursor:pointer;
    transition:.3s;
}
button:hover{
    background:#5f347a;
    animation:pulse .4s;
}
button:disabled{
    background:#aaa;
    cursor:not-allowed;
}

/* TABLE */
.table-wrapper{overflow-x:auto}
table{
    width:100%;
    border-collapse:collapse;
}
th,td{
    padding:12px;
    text-align:center;
}
th{
    background:#7b4397;
    color:#fff;
}
tr{
    transition:.25s;
}
tr:nth-child(even){background:#f9f9f9}
tr:hover{
    background:#efe6f7;
    transform:scale(1.01);
}

/* BUTTON AKSI */
a.edit{
    background:#2575fc;
    color:#fff;
    padding:6px 12px;
    border-radius:6px;
    text-decoration:none;
    transition:.25s;
}
a.edit:hover{
    transform:translateY(-2px);
}
a.edit.disabled{
    background:#aaa;
    pointer-events:none;
}
a.hapus{
    background:#ff4b4b;
    color:#fff;
    padding:6px 12px;
    border-radius:6px;
    text-decoration:none;
    transition:.25s;
}
a.hapus:hover{
    transform:translateY(-2px);
}

/* BACK BUTTON */
.back-wrap{text-align:center;margin-top:20px}
.back-btn{
    display:inline-block;
    padding:10px 18px;
    background:#7b4397;
    color:#fff;
    border-radius:8px;
    text-decoration:none;
    font-weight:500;
    transition:.3s;
}
.back-btn:hover{
    background:#5f347a;
    transform:translateY(-2px);
}

/* NOTIF */
.notif{
    position:fixed;
    top:20px;
    right:20px;
    padding:15px 20px;
    border-radius:10px;
    color:#fff;
    opacity:0;
    transform:translateY(-20px);
    transition:.4s;
    z-index:999;
}
.notif.show{
    opacity:1;
    transform:translateY(0);
}
.notif.success{background:#7b4397}
.notif.error{background:#e74c3c}
</style>
</head>

<body>

<div class="card">
<h2><?= $editData ? 'Edit Jurusan' : 'Tambah Jurusan' ?></h2>

<form method="post">
<input type="hidden" name="id" value="<?= $editData['id'] ?? '' ?>">
<input type="text" name="nama" required
value="<?= $editData['nama_jurusan'] ?? '' ?>"
<?= $editBlocked ? 'disabled' : '' ?>>
<button name="<?= $editData ? 'edit_submit' : 'submit' ?>" <?= $editBlocked ? 'disabled' : '' ?>>
<?= $editData ? 'Simpan Perubahan' : 'Tambah Jurusan' ?>
</button>
</form>
</div>

<div class="card">
<h2>Daftar Jurusan</h2>

<div class="table-wrapper">
<table>
<tr>
<th>No</th>
<th>Nama Jurusan</th>
<th>Aksi</th>
</tr>

<?php $i=1; foreach($jurusanData as $j):
$dipakai = query("SELECT COUNT(*) total FROM mahasiswa WHERE jurusan_id={$j['id']}")[0]['total'] > 0;
?>
<tr>
<td><?= $i++ ?></td>
<td><?= htmlspecialchars($j['nama_jurusan']) ?></td>
<td>
<a class="edit <?= $dipakai?'disabled':'' ?>" href="?edit=<?= $j['id'] ?>">Edit</a>
<a class="hapus" href="?hapus=<?= $j['id'] ?>"
onclick="return confirm('Yakin hapus jurusan ini?')">Hapus</a>
</td>
</tr>
<?php endforeach ?>
</table>
</div>

<div class="back-wrap">
    <a href="index.php" class="back-btn">← Kembali ke Beranda</a>
</div>

</div>

<?php if($notif): ?>
<div class="notif <?= $notif['type'] ?>" id="notif"><?= $notif['msg'] ?></div>
<script>
setTimeout(()=>notif.classList.add('show'),100);
setTimeout(()=>notif.classList.remove('show'),4000);
</script>
<?php endif ?>

</body>
</html>
