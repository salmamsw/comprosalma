<?php
// save_profile.php

// Mulai session (untuk notifikasi sukses/error)
session_start();

// Ambil data dari form
$full_name = $_POST['full_name'] ?? '';
$email = $_POST['email'] ?? '';
$bio = $_POST['bio'] ?? '';

// Validasi sederhana
if (empty($full_name) || empty($email)) {
    $_SESSION['error'] = "Nama dan Email wajib diisi!";
    header("Location: profile.html");
    exit();
}

// --- SIMULASI PENYIMPANAN KE DATABASE ---
// Di sini Anda akan menulis kode untuk menyimpan ke MySQL, dll.
// Contoh (belum konek database, hanya simulasi):
file_put_contents('profile_data.txt', json_encode([
    'full_name' => $full_name,
    'email' => $email,
    'bio' => $bio
], JSON_PRETTY_PRINT)); // JSON_PRETTY_PRINT agar mudah dibaca

$_SESSION['success'] = "Profile berhasil disimpan!";
header("Location: profile.html");
exit();
?>