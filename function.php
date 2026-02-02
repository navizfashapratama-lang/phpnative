<?php  
// ======================================================
// KONEKSI DATABASE + ERROR DEBUG
// ======================================================
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
$conn = mysqli_connect("localhost", "root", "", "pd_db");

// ======================================================
// FUNGSI QUERY
// ======================================================
function query($query) {
    global $conn;
    $result = mysqli_query($conn, $query);
    $rows = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $rows[] = $row;
    }
    return $rows;
}

// ======================================================
// GET DAFTAR JURUSAN
// ======================================================
function getJurusan() {
    global $conn;

    // Pastikan nama kolom benar! (default saya pakai nama_jurusan)
    $query = "SELECT * FROM jurusan ORDER BY nama_jurusan ASC";
    return query($query);
}

// ======================================================
// TAMBAH MAHASISWA
// ======================================================
function tambah($data) {
    global $conn;

    $nrp        = mysqli_real_escape_string($conn, htmlspecialchars($data["nrp"]));
    $nama       = mysqli_real_escape_string($conn, htmlspecialchars($data["nama"]));
    $email      = mysqli_real_escape_string($conn, htmlspecialchars($data["email"]));
    $jurusan_id = mysqli_real_escape_string($conn, htmlspecialchars($data["jurusan_id"]));

    $gambar = upload();
    if (!$gambar) return false;

    $query = "INSERT INTO mahasiswa 
              (nrp, nama, email, jurusan_id, gambar)
              VALUES ('$nrp', '$nama', '$email', '$jurusan_id', '$gambar')";

    mysqli_query($conn, $query);
    return mysqli_affected_rows($conn);
}

// ======================================================
// HAPUS MAHASISWA
// ======================================================
function hapus($id) {
    global $conn;
    mysqli_query($conn, "DELETE FROM mahasiswa WHERE id = $id");
    return mysqli_affected_rows($conn);
}

// ======================================================
// UBAH MAHASISWA
// ======================================================
function ubah($data) {
    global $conn;

    $id         = $data["id"];
    $nrp        = mysqli_real_escape_string($conn, htmlspecialchars($data["nrp"]));
    $nama       = mysqli_real_escape_string($conn, htmlspecialchars($data["nama"]));
    $email      = mysqli_real_escape_string($conn, htmlspecialchars($data["email"]));
    $jurusan_id = mysqli_real_escape_string($conn, htmlspecialchars($data["jurusan_id"]));
    $gambarLama = $data["gambarLama"];

    if ($_FILES['gambar']['error'] === 4) {
        $gambar = $gambarLama;
    } else {
        $gambar = upload();
    }

    $query = "UPDATE mahasiswa SET
                nrp = '$nrp',
                nama = '$nama',
                email = '$email',
                jurusan_id = '$jurusan_id',
                gambar = '$gambar'
              WHERE id = $id";

    mysqli_query($conn, $query);
    return mysqli_affected_rows($conn);
}

// ======================================================
// UPLOAD GAMBAR
// ======================================================
function upload() {
    $namaFile = $_FILES['gambar']['name'];
    $ukuranFile = $_FILES['gambar']['size'];
    $error = $_FILES['gambar']['error'];
    $tmpName = $_FILES['gambar']['tmp_name'];

    if ($error === 4) {
        echo "<script>alert('Pilih gambar terlebih dahulu');</script>";
        return false;
    }

    $ekstensiValid = ['jpg', 'jpeg', 'png'];
    $ekstensiFile = strtolower(pathinfo($namaFile, PATHINFO_EXTENSION));

    if (!in_array($ekstensiFile, $ekstensiValid)) {
        echo "<script>alert('Yang diupload harus gambar!');</script>";
        return false;
    }

    if ($ukuranFile > 2000000) {
        echo "<script>alert('Ukuran gambar terlalu besar!');</script>";
        return false;
    }

    $namaBaru = uniqid() . '.' . $ekstensiFile;
    move_uploaded_file($tmpName, 'img/' . $namaBaru);

    return $namaBaru;
}

// ======================================================
// CARI MAHASISWA — (JOIN jurusan supaya lebih rapi)
// ======================================================
function cari($keyword) {
    global $conn;

    $keyword = mysqli_real_escape_string($conn, $keyword);

    $query = "
        SELECT m.*, j.nama_jurusan 
        FROM mahasiswa m
        LEFT JOIN jurusan j ON m.jurusan_id = j.id
        WHERE m.nama LIKE '%$keyword%'
        OR m.nrp LIKE '%$keyword%'
        OR m.email LIKE '%$keyword%'
        OR j.nama_jurusan LIKE '%$keyword%'
        ORDER BY m.id DESC
    ";

    return query($query);
}

// ======================================================
// REGISTER USER
// ======================================================
function register($data) {
    global $conn;

    $username = strtolower(trim(mysqli_real_escape_string($conn, $data["username"])));
    $password = mysqli_real_escape_string($conn, $data['password']);
    $password2 = mysqli_real_escape_string($conn, $data['password2']);

    if ($username === "") {
        echo "<script>alert('Username tidak boleh kosong');</script>";
        return false;
    }

    if ($password !== $password2) {
        echo "<script>alert('Konfirmasi password tidak sesuai!');</script>";
        return false;
    }

    $result = mysqli_query($conn, "SELECT username FROM user WHERE username = '$username'");
    if (mysqli_fetch_assoc($result)) {
        echo "<script>alert('Username sudah terdaftar!');</script>";
        return false;
    }

    $passwordHash = password_hash($password, PASSWORD_DEFAULT);
    mysqli_query($conn, "
        INSERT INTO user (username, password)
        VALUES ('$username', '$passwordHash')
    ");

    return mysqli_affected_rows($conn);
}
?>
  