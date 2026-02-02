<?php
require 'function.php';

$limit  = 5;
$page   = max(1, (int)($_GET['page'] ?? 1));
$offset = ($page - 1) * $limit;
$keyword = $_GET['keyword'] ?? '';

$where = "";
if ($keyword != '') {
    $where = "
        WHERE m.nama LIKE '%$keyword%' OR
              m.nrp LIKE '%$keyword%' OR
              m.email LIKE '%$keyword%' OR
              j.nama_jurusan LIKE '%$keyword%'
    ";
}

$totalData = query("
    SELECT COUNT(*) total
    FROM mahasiswa m
    JOIN jurusan j ON m.jurusan_id=j.id
    $where
")[0]['total'];

$mahasiswa = query("
    SELECT m.*, j.nama_jurusan
    FROM mahasiswa m
    JOIN jurusan j ON m.jurusan_id=j.id
    $where
    ORDER BY m.id DESC
    LIMIT $limit OFFSET $offset
");

$totalHalaman = ceil($totalData / $limit);
$noAwal = $offset + 1;
?>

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

<?php if($mahasiswa): ?>
<?php $i=$noAwal; foreach($mahasiswa as $row): ?>
<tr>
<td><?= $i++; ?></td>

<td class="aksi">
    <a href="ubah.php?id=<?= $row['id']; ?>" class="btn btn-edit">✏️ Ubah</a>
    <a href="hapus.php?id=<?= $row['id']; ?>"
       class="btn btn-hapus"
       onclick="return confirm('Yakin ingin menghapus data?')">
       🗑 Hapus
    </a>
</td>

<td>
<?php if ($row['gambar'] && file_exists('img/'.$row['gambar'])): ?>
<img src="img/<?= $row['gambar']; ?>">
<?php else: ?>-<?php endif; ?>
</td>

<td><?= htmlspecialchars($row['nama']); ?></td>
<td><?= htmlspecialchars($row['nrp']); ?></td>
<td><?= htmlspecialchars($row['email']); ?></td>
<td><?= htmlspecialchars($row['nama_jurusan']); ?></td>
</tr>
<?php endforeach; ?>
<?php else: ?>
<tr>
<td colspan="7">Data tidak ditemukan</td>
</tr>
<?php endif; ?>
</table>

<div class="pagination">
<?php for($p=1;$p<=$totalHalaman;$p++): ?>
<a href="javascript:void(0)"
   onclick="loadPage(<?= $p ?>)"
   class="<?= $p==$page?'active':'' ?>">
<?= $p ?>
</a>
<?php endfor; ?>
</div>
