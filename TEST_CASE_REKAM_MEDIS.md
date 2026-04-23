# Test Case Rekam Medis

| No | Test Case | Jenis | Input | Hasil yang Diharapkan |
|---|---|---|---|---|
| 1 | Simpan data rekam medis valid | Positif | Anamnesa: Hewan muntah dan tidak mau makan, Temuan Klinis: Mata berkunang-kunang tubuh lemah, Diagnosa: Gastroenteritis akut, Dokter Pemeriksa: Valid, Janji Temu: Valid | Data rekam medis berhasil disimpan ke tabel dan terhubung ke janji temu |
| 2 | Simpan detail rekam medis valid | Positif | idrekam_medis: Valid, Kode Tindakan: Vaksinasi Rabies, Detail: Vaksinasi rabies diberikan | Data detail berhasil disimpan ke tabel detail_rekam_medis |
| 3 | Validasi anamnesa kosong | Negatif | Anamnesa: kosong, Temuan Klinis: Mata berkunang-kunang, Diagnosa: Gastroenteritis, Dokter: Valid | Sistem menolak input, muncul error anamnesa wajib diisi |
| 4 | Validasi dokter pemeriksa kosong | Negatif | Anamnesa: Hewan muntah, Temuan Klinis: Mata berkunang-kunang, Diagnosa: Gastroenteritis, Dokter: kosong | Sistem menolak input, exception Foreign Key terpicu |
| 5 | Validasi dokter pemeriksa tidak terdaftar | Negatif | Anamnesa: Hewan muntah, Temuan Klinis: Mata berkunang-kunang, Diagnosa: Gastroenteritis, Dokter: 999999 | Sistem menolak input, exception Foreign Key terpicu |
| 6 | Simpan multiple detail rekam medis | Positif | idrekam_medis valid, 2 detail dengan kode tindakan berbeda | Kedua detail berhasil disimpan dan dapat diakses |
| 7 | Validasi kode tindakan tidak terdaftar | Negatif | idrekam_medis: Valid, Kode Tindakan: 999999, Detail: Tindakan tidak valid | Sistem menolak input, exception Foreign Key terpicu |
| 8 | Soft delete rekam medis | Positif | idrekam_medis: Valid, deleted_at: NOW(), deleted_by: dokter valid | Data soft delete terisi, data masih ada di database |
| 9 | Daftar rekam medis aktif | Positif | Query data whereNull(deleted_at) dengan 2 data valid | Hanya menampilkan data aktif, jumlah sesuai |
| 10 | Rekam medis terhapus tidak terlihat | Positif | Buat 2 rekam medis, soft delete 1 data, query data aktif | Hanya 1 data yang tampil pada daftar aktif |
| 11 | Filter rekam medis per dokter | Positif | 2 rekam medis untuk dokter berbeda, filter dokter 1 | Hanya rekam medis dokter 1 yang tampil |
| 12 | Verifikasi relasi rekam medis dengan janji temu | Positif | Insert rekam medis dengan idreservasi_dokter valid, query relasi | Relasi data benar dan terendali dengan baik |
| 13 | Soft delete detail rekam medis | Positif | 2 detail, soft delete 1 detail, query detail aktif | Hanya 1 detail aktif yang tersisa |
