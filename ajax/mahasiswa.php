<?php 
require '../function.php';

$keyword = $_GET["keyword"] ?? ''; // Jika tidak ada keyword, default ''

// Gunakan mysqli real_escape_string agar aman
$keyword = mysqli_real_escape_string($conn, $keyword);

$query = "SELECT * FROM mahasiswa 
           WHERE 
           nama LIKE '%$keyword%' OR
           nrp LIKE '%$keyword%' OR
           email LIKE '%$keyword%' OR
           jurusan LIKE '%$keyword%'
           ORDER BY id DESC";

$mahasiswa = query($query);
?>

<?php if (empty($mahasiswa)): ?>
    <p>Data tidak ditemukan</p>
<?php else: ?>
    <table border="1" cellpadding="10" cellspacing="0">
        <tr>
            <th>No.</th>
            <th>Aksi</th>
            <th>Gambar</th>
            <th>Nama</th>
            <th>NRP</th>
            <th>Email</th>
            <th>Jurusan</th>
        </tr>

        <?php $i = 1; ?>
        <?php foreach ($mahasiswa as $row): ?>
        <tr>
            <td><?= $i; ?></td>
            <td>
                <a href="ubah.php?id=<?= $row['id']; ?>">ubah</a> |
                <a href="hapus.php?id=<?= $row['id']; ?>" onclick="return confirm('yakin?');">hapus</a>
            </td>
            <td>
                <?php if ($row['gambar'] && file_exists('../img/' . $row['gambar'])): ?>
                    <img src="../img/<?= $row['gambar']; ?>" width="50">
                <?php else: ?>
                    <span>Tidak ada gambar</span>
                <?php endif; ?>
            </td>
            <td><?= htmlspecialchars($row['nama']); ?></td>
            <td><?= htmlspecialchars($row['nrp']); ?></td>
            <td><?= htmlspecialchars($row['email']); ?></td>
            <td><?= htmlspecialchars($row['jurusan']); ?></td>
        </tr>
        <?php $i++; ?>
        <?php endforeach; ?>
    </table>
<?php endif; ?>
