<?php
/**
 * Konfigurasi koneksi database MySQL.
 *
 * Isi sesuai konfigurasi server Anda sebelum digunakan.
 * Jangan commit kredensial database ke repository publik.
 */

$host = 'localhost';
$dbname = 'nama_database';
$username = 'root';
$password = '';

try {
    $pdo = new PDO(
        "mysql:host={$host};dbname={$dbname};charset=utf8mb4",
        $username,
        $password,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]
    );
} catch (PDOException $e) {
    // Untuk production, jangan tampilkan detail exception ke pengguna.
    die('Koneksi database gagal.');
}
