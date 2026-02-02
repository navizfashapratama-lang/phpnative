<?php
session_start();
if (!isset($_SESSION["login"])) {
    header("Location: login.php");
    exit;
}
require 'function.php';

$limit  = 5;
$page   = max(1, (int)($_GET['page'] ?? 1));
$offset = ($page - 1) * $limit;

$keyword = $_GET['keyword'] ?? '';

if ($keyword != '') {
    $totalData = query("
        SELECT COUNT(*) total
        FROM mahasiswa m
        JOIN jurusan j ON m.jurusan_id=j.id
        WHERE m.nama LIKE '%$keyword%'
           OR m.nrp LIKE '%$keyword%'
           OR m.email LIKE '%$keyword%'
           OR j.nama_jurusan LIKE '%$keyword%'
    ")[0]['total'];

    $mahasiswa = query("
        SELECT m.*, j.nama_jurusan
        FROM mahasiswa m
        JOIN jurusan j ON m.jurusan_id=j.id
        WHERE m.nama LIKE '%$keyword%'
           OR m.nrp LIKE '%$keyword%'
           OR m.email LIKE '%$keyword%'
           OR j.nama_jurusan LIKE '%$keyword%'
        ORDER BY m.id DESC
        LIMIT $limit OFFSET $offset
    ");
} else {
    $totalData = query("SELECT COUNT(*) total FROM mahasiswa")[0]['total'];

    $mahasiswa = query("
        SELECT m.*, j.nama_jurusan
        FROM mahasiswa m
        JOIN jurusan j ON m.jurusan_id=j.id
        ORDER BY m.id DESC
        LIMIT $limit OFFSET $offset
    ");
}

$totalHalaman = ceil($totalData / $limit);
$noAwal = $offset + 1;
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Data Mahasiswa</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@700&display=swap" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">

<style>

    /* ================= PRINT ONLY ================= */
@media print {

    body {
        background: #fff !important;
        animation: none !important;
    }

    /* sembunyikan yang tidak perlu */
    .sidebar,
    .header,
    .pagination,
    #keyword,
    button,
    a {
        display: none !important;
    }

    /* content jadi full */
    .content {
        margin: 0 !important;
        padding: 0 !important;
    }

    /* wrapper tabel */
    .table-wrapper {
        box-shadow: none !important;
        border-radius: 0 !important;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        font-size: 12px;
    }

    th, td {
        border: 1px solid #000;
        padding: 6px;
        color: #000;
    }

    th {
        background: #eee !important;
        color: #000 !important;
    }

    td img {
        width: 50px;
    }

    /* kolom aksi tidak perlu dicetak */
    th:nth-child(2),
    td:nth-child(2) {
        display: none;
    }
}

*{box-sizing:border-box}
body{
    margin:0;
    font-family:'Roboto',sans-serif;
    background:linear-gradient(-45deg,#1f1c2c,#928dab,#6a11cb,#2575fc);
    background-size:400% 400%;
    animation:bg 15s ease infinite;
    display:flex;
}
@keyframes bg{
    0%{background-position:0% 50%}
    50%{background-position:100% 50%}
    100%{background-position:0% 50%}
}

/* SIDEBAR */
.sidebar{
    width:240px;
    min-height:100vh;
    background:rgba(255,255,255,.12);
    backdrop-filter:blur(10px);
    padding:25px;
    position:fixed;
}
.sidebar h2{
    font-family:'Orbitron',sans-serif;
    color:#fff;
    text-align:center;
}
.sidebar a,.sidebar button{
    display:block;
    width:100%;
    padding:12px;
    margin-bottom:12px;
    border-radius:10px;
    background:rgba(255,255,255,.25);
    color:#fff;
    text-decoration:none;
    border:none;
    cursor:pointer;
    transition:.3s;
}
.sidebar a:hover,.sidebar button:hover{
    background:#6a11cb;
}

/* CONTENT */
.content{
    margin-left:240px;
    padding:30px;
    width:100%;
}
.header{
    background:#fff;
    padding:20px;
    border-radius:12px;
    box-shadow:0 5px 15px rgba(0,0,0,.2);
    margin-bottom:20px;
}
.header input{
    width:300px;
    padding:10px 14px;
    border-radius:8px;
    border:1px solid #ccc;
}

/* TABLE */
.table-wrapper{
    background:#fff;
    border-radius:12px;
    box-shadow:0 5px 20px rgba(0,0,0,.2);
    overflow-x:auto;
}
table{
    width:100%;
    border-collapse:collapse;
}
th,td{
    padding:12px;
    text-align:center;
}
th{
    background:#6a11cb;
    color:#fff;
}
tbody tr:hover{
    background:#f3eefb;
}
td img{
    width:60px;
    border-radius:6px;
}

/* ===== AKSI BUTTON KEREN ===== */
.aksi{
    display:flex;
    justify-content:center;
    gap:8px;
}
.btn{
    display:inline-flex;
    align-items:center;
    gap:6px;
    padding:6px 14px;
    border-radius:999px;
    font-size:14px;
    font-weight:500;
    text-decoration:none;
    transition:.25s;
    box-shadow:0 4px 10px rgba(0,0,0,.15);
}
.btn-edit{
    background:linear-gradient(135deg,#6a11cb,#8e2de2);
    color:#fff;
}
.btn-edit:hover{
    transform:translateY(-2px);
}
.btn-hapus{
    background:linear-gradient(135deg,#ff416c,#ff4b2b);
    color:#fff;
}
.btn-hapus:hover{
    transform:translateY(-2px);
}

/* PAGINATION */
.pagination{
    text-align:center;
    margin:20px 0;
}
.pagination a{
    padding:8px 14px;
    background:#eee;
    margin:4px;
    border-radius:6px;
    text-decoration:none;
}
.pagination a.active{
    background:#6a11cb;
    color:#fff;
}
</style>
</head>

<body>

<div class="sidebar">
    <h2>MENU</h2>
    <a href="index.php">🏠 Beranda</a>
    <a href="tambah.php">➕ Tambah Data</a>
    <a href="tambah_jurusan.php">🏷 Tambah Jurusan</a>
    <button onclick="window.print()">🖨 Cetak</button>
    <a href="logout.php" style="background:#ff4b4b">🚪 Logout</a>
</div>

<div class="content">

<div class="header">
    <h1>Data Mahasiswa</h1>
    <input type="text" id="keyword" placeholder="Cari mahasiswa / jurusan">
</div>

<div class="table-wrapper" id="table-container">

<table>
<tr>
<th>No</th>
<th>Aksi</th>
<th>Gambar</th>
<th>Nama</th>
<th>NRP</th>
<th>Email</th>
<th>Jurusan</th>
</tr>

<?php $i=$noAwal; foreach($mahasiswa as $row): ?>
<tr>
<td><?= $i++; ?></td>

<td class="aksi">
    <a href="ubah.php?id=<?= $row['id']; ?>" class="btn btn-edit">✏️ Ubah</a>
    <a href="hapus.php?id=<?= $row['id']; ?>" class="btn btn-hapus"
       onclick="return confirm('Yakin ingin menghapus data?')">🗑 Hapus</a>
</td>

<td>
<?php if ($row['gambar'] && file_exists('img/'.$row['gambar'])): ?>
<img src="img/<?= $row['gambar']; ?>">
<?php else: ?>Tidak ada<?php endif; ?>
</td>

<td><?= htmlspecialchars($row['nama']); ?></td>
<td><?= htmlspecialchars($row['nrp']); ?></td>
<td><?= htmlspecialchars($row['email']); ?></td>
<td><?= htmlspecialchars($row['nama_jurusan']); ?></td>
</tr>
<?php endforeach; ?>
</table>

<div class="pagination">
<?php for($p=1;$p<=$totalHalaman;$p++): ?>
<a href="?page=<?= $p ?>&keyword=<?= $keyword ?>" class="<?= $p==$page?'active':'' ?>">
<?= $p ?>
</a>
<?php endfor; ?>
</div>

</div>
</div>

<script>
let timer=null,controller=null;
const input=document.getElementById('keyword');
const table=document.getElementById('table-container');

input.addEventListener('keyup',()=>{
    clearTimeout(timer);
    timer=setTimeout(()=>loadPage(1,input.value),400);
});

function loadPage(page,keyword){
    if(controller) controller.abort();
    controller=new AbortController();

    fetch('ajax_cari.php?keyword='+encodeURIComponent(keyword)+'&page='+page,{
        signal:controller.signal
    })
    .then(res=>res.text())
    .then(html=>table.innerHTML=html)
    .catch(e=>{});
}
</script>

</body>
</html>
