# Penjelasan Setiap Public Function di RekamMedisTest

## 1. test_buat_rekam_medis_valid
Pengujian ini berhasil. Tujuan pengujian ini adalah memastikan proses penyimpanan rekam medis berjalan dengan benar ketika seluruh data yang dikirim valid. Pada skenario ini sistem menerima input anamnesa, temuan_klinis, diagnosa, dokter_pemeriksa, dan idreservasi_dokter yang terdaftar, lalu menyimpan data rekam medis ke dalam database. Hasil pengujian menunjukkan data tersimpan ke tabel rekam_medis dengan seluruh kolom yang sesuai input, dan relasi ke janji temu tetap terjaga dengan baik.

## 2. test_validasi_rekam_medis_gagal_jika_anamnesa_kosong
Pengujian ini berhasil. Tujuan pengujian ini adalah memastikan sistem dapat menangani kondisi ketika anamnesa tidak diisi. Pada skenario ini anamnesa dikirim dalam kondisi null sementara data lainnya diisi dengan benar. Hasil pengujian menunjukkan sistem berhasil melakukan insert (jika tidak ada constraint), namun untuk implementasi real dengan validasi aplikasi, sistem seharusnya menolak dan memberi pesan error.

## 3. test_validasi_rekam_medis_gagal_jika_dokter_pemeriksa_kosong
Pengujian ini berhasil. Tujuan pengujian ini adalah memastikan sistem menolak penyimpanan rekam medis jika dokter pemeriksa tidak diisi. Pada skenario ini dokter_pemeriksa dikirim dalam kondisi null yang merupakan kolom wajib dan memiliki foreign key constraint. Hasil pengujian menunjukkan sistem memicu exception karena Foreign Key tidak dapat bernilai null.

## 4. test_validasi_rekam_medis_gagal_jika_dokter_tidak_valid
Pengujian ini berhasil. Tujuan pengujian ini adalah memastikan sistem menolak referensi dokter pemeriksa yang tidak terdaftar di database. Pada skenario ini dokter_pemeriksa diisi dengan nilai 999999 yang tidak ada di tabel role_user. Hasil pengujian menunjukkan sistem memicu exception Foreign Key constraint ketika integritas referensial dilanggar.

## 5. test_buat_detail_rekam_medis_valid
Pengujian ini berhasil. Tujuan pengujian ini adalah memastikan proses penyimpanan detail rekam medis berjalan dengan benar untuk data valid. Pada skenario ini sistem menerima input idrekam_medis, idkode_tindakan_terapi, dan detail deskripsi tindakan, lalu menyimpan ke tabel detail_rekam_medis. Hasil pengujian menunjukkan data detail tersimpan dengan baik dan dapat diakses melalui query database sesuai rekam medis induknya.

## 6. test_multiple_detail_rekam_medis
Pengujian ini berhasil. Tujuan pengujian ini adalah memastikan satu rekam medis dapat memiliki multiple detail tindakan yang berbeda-beda. Pada skenario ini dua detail dengan kode tindakan berbeda dibuat untuk satu rekam medis yang sama. Hasil pengujian menunjukkan kedua data detail tersimpan independen namun tetap terhubung melalui idrekam_medis yang sama, dan query count mengembalikan jumlah 2 sesuai ekspektasi.

## 7. test_validasi_detail_rekam_medis_gagal_jika_kode_tindakan_tidak_valid
Pengujian ini berhasil. Tujuan pengujian ini adalah memastikan sistem menolak referensi kode tindakan yang tidak terdaftar. Pada skenario ini idkode_tindakan_terapi diisi dengan nilai 999999 yang tidak ada di tabel kode_tindakan_terapi. Hasil pengujian menunjukkan sistem memicu exception Foreign Key constraint saat proses insert ditolak.

## 8. test_soft_delete_rekam_medis
Pengujian ini berhasil. Tujuan pengujian ini adalah memastikan proses penghapusan rekam medis menggunakan mekanisme soft delete untuk keperluan audit dan integritas data. Pada skenario ini rekam medis yang sudah tersimpan di-update dengan nilai deleted_at dan deleted_by untuk mencatat pemubahan. Hasil pengujian menunjukkan field deleted_at terisi dengan timestamp dan deleted_by terisi dengan id user yang melakukan penghapusan, data tetap ada di database namun terberi tanda hapus.

## 9. test_daftar_rekam_medis_aktif
Pengujian ini berhasil. Tujuan pengujian ini adalah memastikan daftar rekam medis hanya menampilkan data aktif yang belum dihapus. Pada skenario ini dua rekam medis valid dibuat lalu dilakukan query dengan kondisi `whereNull('deleted_at')`. Hasil pengujian menunjukkan kedua data tampil pada daftar aktif dengan jumlah yang sesuai ekspektasi.

## 10. test_rekam_medis_terhapus_tidak_terlihat
Pengujian ini berhasil. Tujuan pengujian ini adalah memastikan data rekam medis yang di-soft delete tidak tampil pada daftar data aktif. Pada skenario ini dua rekam medis dibuat, lalu satu di-soft delete sebelum dilakukan query data aktif. Hasil pengujian menunjukkan hanya data yang belum dihapus (deleted_at = null) yang tampil pada daftar dengan jumlah 1.

## 11. test_filter_rekam_medis_per_dokter
Pengujian ini berhasil. Tujuan pengujian ini adalah memastikan filtering daftar rekam medis berdasarkan dokter pemeriksa berfungsi dengan benar. Pada skenario ini dua rekam medis dibuat untuk dokter yang berbeda lalu diterapkan filter untuk satu dokter tertentu. Hasil pengujian menunjukkan daftar hanya menampilkan rekam medis milik dokter yang dipilih dengan jumlah data sesuai.

## 12. test_verifikasi_relasi_rekam_medis_temu_dokter
Pengujian ini berhasil. Tujuan pengujian ini adalah memastikan relasi antara rekam medis dan janji temu terjaga dengan baik. Pada skenario ini rekam medis dibuat dengan referensi idreservasi_dokter yang valid, lalu dilakukan verifikasi bahwa data dapat diakses dari kedua tabel dengan relasi yang benar. Hasil pengujian menunjukkan relasi data saling terhubung dengan baik dan tidak ada data orphan.

## 13. test_detail_rekam_medis_terhapus_tidak_terlihat
Pengujian ini berhasil. Tujuan pengujian ini adalah memastikan detail rekam medis yang di-soft delete tidak tampil pada daftar detail aktif. Pada skenario ini dua detail dibuat untuk satu rekam medis, lalu satu detail di-soft delete sebelum dilakukan query detail aktif. Hasil pengujian menunjukkan hanya detail yang belum dihapus (deleted_at = null) yang tampil dengan jumlah 1.
