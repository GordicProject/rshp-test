Pengujian ini dilakukan untuk memastikan bahwa fitur Rekam Medis dan Detail Rekam Medis pada sistem dapat berjalan dengan baik sesuai fungsinya. Pengujian meliputi proses penyimpanan data rekam medis pasien berdasarkan janji temu yang telah dijadwalkan, serta pengelolaan detail rekam medis berupa tindakan dan terapi yang diberikan. Sistem diuji untuk memastikan bahwa data rekam medis dapat diperbarui ke dalam database ketika data yang dimasukkan valid, serta perubahan tersimpan dengan benar pada tabel rekam_medis dan relasi ke tabel temu_dokter serta role_user. Selain itu, pengujian juga dilakukan untuk memastikan bahwa sistem dapat menolak input yang tidak valid, seperti dokter pemeriksa yang tidak terdaftar, kode tindakan yang tidak ada, dan data wajib yang kosong. Pengujian juga mencakup pengecekan mekanisme soft delete untuk kebutuhan audit, filtering data berdasarkan dokter pemeriksa, dan verifikasi relasi antar tabel. Dengan pengujian ini diharapkan sistem dapat menangani proses rekam medis dan validasi data secara tepat, saya melakukan pengujian pada fitur rekam medis karena fitur ini berhubungan langsung dengan pencatatan klinis pasien dan kelengkapan dokumentasi medis pada setiap kunjungan yang relevan dengan quality assurance klinis.

Membuat file pengujian menggunakan perintah Artisan:
php artisan make:test RekamMedisTest

Sistem akan membuat file pengujian pada folder berikut:
tests/Feature/RekamMedisTest.php

Membuka file RekamMedisTest.php, kemudian menambahkan kode pengujian untuk fitur Rekam Medis dan Detail Rekam Medis ke dalam sistem.

Membuat beberapa fungsi pengujian yang meliputi:

Proses penyimpanan data rekam medis untuk skenario valid (positif).
Proses penomoran independen detail rekam medis untuk satu rekam medis (multiple detail).
Proses validasi input untuk skenario tidak valid (negatif) seperti:
anamnesa kosong,
dokter pemeriksa kosong,
dokter pemeriksa tidak terdaftar,
kode tindakan terapi tidak terdaftar.
Proses penyimpanan multiple detail rekam medis untuk satu rekam medis.
Proses soft delete rekam medis beserta pencatatan deleted_by.
Proses soft delete detail rekam medis.
Pengecekan data rekam medis aktif pada daftar serta memastikan data yang dihapus tidak ditampilkan.
Pengecekan filter data rekam medis berdasarkan dokter pemeriksa.
Pengecekan verifikasi relasi rekam medis dengan janji temu dan dokter.

Menjalankan pengujian khusus untuk file tersebut menggunakan perintah:
php artisan test tests/Feature/RekamMedisTest.php --stop-on-failure

(Opsional) Menjalankan seluruh test case dalam project menggunakan perintah berikut:
php artisan test

Sistem kemudian akan menjalankan seluruh test case yang telah dibuat dan menampilkan hasil pengujian berupa status berhasil (pass) atau gagal (fail) pada terminal.
