<?php
session_start();

// Hapus semua session
$_SESSION = [];
session_unset();
session_destroy();

setcookie('id', '', time() -3600 );
setcookie('key', '', time() -3600 );

// (Opsional) Hapus cookie jika ada fitur remember me
if (isset($_COOKIE['login'])) {
    setcookie('login', '', time() - 3600, '/');
}

// Redirect kembali ke halaman login
header("Location: login.php");
exit;
?>
