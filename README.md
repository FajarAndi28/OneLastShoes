# OneLast Shoes - Struktur PHP

Project ini adalah hasil pemecahan `index.html` menjadi beberapa component PHP.

## Struktur

- `index.php` — halaman utama dan entry point.
- `components/header.php` — header + menu.
- `components/modal.php` — modal login/register.
- `components/home.php` — section Home.
- `components/about.php` — section About.
- `components/layanan.php` — section Layanan.
- `components/paket.php` — section Paket.
- `components/testimoni.php` — section Testimoni.
- `components/footer.php` — footer/newsletter.
- `components/scripts.php` — pemanggilan JavaScript dari file asli.
- `config/database.php` — template koneksi PDO MySQL; kredensial belum diisi.

## Cara menjalankan

Karena project sekarang menggunakan PHP, jalankan melalui web server seperti XAMPP/Laragon/Apache atau PHP built-in server.

Contoh PHP built-in server:

```bash
php -S localhost:8000
```

Kemudian buka:

`http://localhost:8000/`

## Catatan

Asset CSS, JavaScript, gambar, Bootstrap, jQuery, dan vendor lain **tidak disalin ke ZIP ini** karena file-file tersebut tidak ikut tersedia pada upload `index.html`. Struktur path-nya tetap dipertahankan sesuai file asli, sehingga folder asset/vendor dari project lama dapat langsung ditempatkan ke root project ini.

Tidak ada struktur tabel MySQL atau query database yang dibuat karena tidak terdapat informasi schema/database pada `index.html` yang diberikan.
