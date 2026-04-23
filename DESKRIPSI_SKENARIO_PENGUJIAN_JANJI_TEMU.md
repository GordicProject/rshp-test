Membuat file pengujian menggunakan perintah Artisan:
php artisan make:test TemuDokterTest

Sistem akan membuat file pengujian pada folder berikut:
tests/Feature/TemuDokterTest.php

Membuka file TemuDokterTest.php, kemudian menambahkan kode pengujian untuk fitur Janji Temu (Reservasi Dokter) ke dalam sistem.

Membuat beberapa fungsi pengujian yang meliputi:

Proses penyimpanan data janji temu ke database untuk skenario valid (positif).
Proses penomoran antrian otomatis untuk dokter yang sama agar nomor urut bertambah sesuai urutan pendaftaran.
Proses penomoran antrian independen untuk dokter berbeda agar masing-masing dokter memiliki urutan sendiri.
Proses validasi input untuk skenario tidak valid (negatif) seperti:
id pet kosong,
id dokter atau role_user kosong,
id pet tidak terdaftar,
id dokter atau role_user tidak terdaftar.
Proses pembatalan janji temu dengan mekanisme soft delete beserta pencatatan deleted_by.
Pengecekan data janji temu aktif pada daftar harian serta memastikan data yang dibatalkan tidak ditampilkan.
Pengecekan filter data janji temu berdasarkan dokter.
Pengecekan status default janji temu baru bernilai W (Waiting).
Pengecekan multiple janji temu dari pemilik yang sama untuk pet yang berbeda.

Menjalankan pengujian khusus untuk file tersebut menggunakan perintah:
php artisan test tests/Feature/TemuDokterTest.php --stop-on-failure

(Opsional) Menjalankan seluruh test case dalam project menggunakan perintah berikut:
php artisan test

Sistem kemudian akan menjalankan seluruh test case yang telah dibuat dan menampilkan hasil pengujian berupa status berhasil (pass) atau gagal (fail) pada terminal.