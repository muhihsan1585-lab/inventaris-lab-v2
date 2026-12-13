<?php

// Memulai session
session_start();

// Memastikan pengguna sudah login
if (empty($_SESSION['login'])) {
    header('Location: ../auth/login.php');
    exit;
}

// Memastikan pengguna memiliki role admin
if ($_SESSION['role'] !== 'admin') {
    header('Location: ../index.php');
    exit;
}

// Membuat token keamanan untuk logout
if (empty($_SESSION['logout_token'])) {
    $_SESSION['logout_token'] = bin2hex(random_bytes(32));
}

?>

<h1>Dashboard Admin</h1>

<p>
    Selamat datang,
    <?= htmlspecialchars($_SESSION['username']); ?>
</p>

<p>Anda login sebagai Admin.</p>

<form action="../auth/logout.php" method="POST">

    <input
        type="hidden"
        name="csrf_token"
        value="<?= htmlspecialchars($_SESSION['logout_token']); ?>">

    <button type="submit">Logout</button>

</form>