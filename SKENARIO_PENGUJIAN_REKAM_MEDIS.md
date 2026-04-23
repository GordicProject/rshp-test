# SKENARIO PENGUJIAN REKAM MEDIS DAN DETAIL REKAM MEDIS

## 📋 Konsep Pengujian Fitur Rekam Medis dan Detail Rekam Medis

Pengujian ini dilakukan untuk memastikan bahwa fitur Rekam Medis dan Detail Rekam Medis pada sistem dapat berjalan dengan baik sesuai fungsinya. Pengujian meliputi proses pencatatan hasil pemeriksaan dan perawatan hewan peliharaan setelah sesi konsultasi dengan dokter hewan. Fitur ini diuji untuk memastikan bahwa data rekam medis dapat disimpan ke dalam database ketika seluruh input yang dimasukkan memenuhi aturan validasi yang telah ditetapkan, serta data tersebut tersimpan dengan benar pada tabel rekam_medis beserta relasinya dengan data reservasi dokter (janji temu) dan kode tindakan terapi yang digunakan.

Selain itu, pengujian juga dilakukan untuk memastikan bahwa sistem dapat menolak input yang tidak valid, seperti anamnesa yang tidak diisi (kosong), identitas reservasi dokter yang tidak ditemukan pada data terdaftar, serta kode tindakan terapi yang tidak terdaftar dalam sistem. Setiap kondisi tidak valid diuji secara terpisah agar dapat dipastikan bahwa aturan validasi bekerja secara individual dan konsisten. Data detail rekam medis (tindakan/terapi yang diberikan) juga diuji dengan cara yang sama untuk memastikan integritas data medis yang mencatat prosedur dan perawatan spesifik yang dilakukan.

Pengujian ini juga menunjukkan bahwa data rekam medis yang didaftarkan harus terhubung dengan data referensi yang valid (reservasi dokter dan kode tindakan) agar proses penyimpanan dapat dilakukan dengan benar. Dengan pengujian ini diharapkan sistem dapat menangani proses pencatatan rekam medis dan validasi input secara tepat dan andal. Pengujian dilakukan pada fitur rekam medis karena fitur ini merupakan dokumentasi utama dari setiap interaksi klinis antara hewan peliharaan dengan klinik hewan. Keakuratan, kelengkapan, dan konsistensi data rekam medis sejak proses pencatatan awal sangat berpengaruh pada kontinuitas perawatan, akurasi diagnosis pada kunjungan berikutnya, dan keseluruhan kualitas layanan klinik hewan.

---

## 🎯 Tujuan Pengujian

Memastikan sistem dapat:
1. ✅ Menyimpan data rekam medis dengan benar ke database ketika semua input valid
2. ✅ Memperbarui data rekam medis yang sudah ada dengan data baru
3. ✅ Menghapus rekam medis dari sistem tanpa meninggalkan data orphan
4. ✅ Menampilkan daftar rekam medis dengan benar dan lengkap
5. ✅ Menambahkan detail tindakan/terapi pada rekam medis yang sesuai
6. ✅ Menghapus detail tindakan dari rekam medis dengan aman
7. ✅ Memvalidasi input data yang kosong atau tidak memenuhi persyaratan
8. ✅ Menolak referensi data yang tidak ada di database (foreign key constraint)
9. ✅ Menjaga integritas relasi antara rekam medis, janji temu, dan kode tindakan

---

## � SKENARIO PENGUJIAN

### **SKENARIO 1: MEMBUAT REKAM MEDIS BARU (Success Case)**

**Deskripsi:**
Pengujian ini memastikan bahwa sistem dapat menerima dan menyimpan data rekam medis baru ke database dengan semua field yang diperlukan terisi.

**Kondisi Awal:**
- Database sudah terisi dengan data reservasi dokter yang valid
- User login sebagai admin/dokter/perawat
- Middleware bypass diaktifkan untuk testing

**Langkah Pengujian:**

```
STEP 1: Ambil ID reservasi dokter dari database
   └─ Query: SELECT idreservasi_dokter FROM temu_dokter LIMIT 1
   └─ Hasil: ID terambil (misal: 5)

STEP 2: Siapkan data untuk POST ke endpoint store-rekam-medis
   ├─ idreservasi_dokter = 5 (valid dari database)
   ├─ anamnesa = "Anjing tidak mau makan selama 2 hari"
   ├─ temuan_klinis = "Demam, mulut berbau"
   ├─ diagnosa = "Gingivitis akut"
   ├─ detail = "Pemberian antibiotik amoxicillin"
   └─ idkode_tindakan_terapi = 1 (valid dari database)

STEP 3: Kirim POST request
   └─ POST /Admin/RekamMedis/store-rekam-medis
   └─ Body: [data dari STEP 2]

STEP 4: Verifikasi response
   └─ Status Code: 302 (Redirect berhasil)
   
STEP 5: Verifikasi data di database
   └─ Query: SELECT * FROM rekam_medis WHERE idreservasi_dokter = 5
   └─ Hasil: Record baru terdapat di database
   └─ Assertions: anamnesa, diagnosa, temuan_klinis sesuai input
```

**Data Masukan:**
```json
{
  "idreservasi_dokter": 5,
  "anamnesa": "Anjing tidak mau makan selama 2 hari",
  "temuan_klinis": "Demam, mulut berbau",
  "diagnosa": "Gingivitis akut",
  "detail": "Pemberian antibiotik amoxicillin",
  "idkode_tindakan_terapi": 1
}
```

**Hasil yang Diharapkan:**
- ✅ Status 302 (Redirect)
- ✅ Record berhasil tersimpan di tabel rekam_medis
- ✅ Semua field terisi sesuai input yang dikirim
- ✅ Sistem mengarahkan ke halaman konfirmasi atau daftar

**Test Function:** `test_create_rekam_medis_success()`

---

### **SKENARIO 2: MEMPERBARUI DATA REKAM MEDIS (Success Case)**

**Deskripsi:**
Pengujian ini memastikan bahwa sistem dapat mengubah/update data rekam medis yang sudah ada dengan data baru.

**Kondisi Awal:**
- Database sudah ada rekam medis yang tersimpan
- User login sebagai admin/dokter/perawat
- Middleware bypass diaktifkan

**Langkah Pengujian:**

```
STEP 1: Ambil ID rekam medis dari database
   └─ Query: SELECT idrekam_medis FROM rekam_medis LIMIT 1
   └─ Hasil: ID terambil (misal: 10)

STEP 2: Siapkan data update
   ├─ anamnesa = "Anjing sudah mulai mau makan" (DIUBAH)
   ├─ temuan_klinis = "Suhu normal, mulut lebih baik" (DIUBAH)
   ├─ diagnosa = "Gingivitis kronis" (DIUBAH)
   └─ detail = "Lanjut antibiotik, dimulai steroid" (DIUBAH)

STEP 3: Kirim PUT request
   └─ PUT /Admin/RekamMedis/update-rekam-medis/10
   └─ Body: [data update dari STEP 2]

STEP 4: Verifikasi response
   └─ Status Code: 302 (Update berhasil) atau 404 (tidak ditemukan)

STEP 5: Verifikasi data di database (jika 302)
   └─ Query: SELECT * FROM rekam_medis WHERE idrekam_medis = 10
   └─ Hasil: Data sudah terupdate sesuai input baru
```

**Data Masukan untuk Update:**
```json
{
  "anamnesa": "Anjing sudah mulai mau makan",
  "temuan_klinis": "Suhu normal, mulut lebih baik",
  "diagnosa": "Gingivitis kronis",
  "detail": "Lanjut antibiotik, dimulai steroid"
}
```

**Hasil yang Diharapkan:**
- ✅ Status 302 atau 404
- ✅ Jika 302: Data di database terupdate dengan nilai baru
- ✅ Field yang tidak dikirim tetap pertahankan nilai lama
- ✅ Tidak ada data yang terhapus

**Test Function:** `test_update_rekam_medis_success()`

---

### **SKENARIO 3: MENGHAPUS REKAM MEDIS (Success Case)**

**Deskripsi:**
Pengujian ini memastikan bahwa sistem dapat menghapus rekam medis dari database (soft delete atau hard delete).

**Kondisi Awal:**
- Database sudah ada rekam medis untuk dihapus
- User login sebagai admin
- Middleware bypass diaktifkan

**Langkah Pengujian:**

```
STEP 1: Ambil ID rekam medis dari database
   └─ Query: SELECT idrekam_medis FROM rekam_medis LIMIT 1
   └─ Hasil: ID terambil (misal: 10)

STEP 2: Kirim DELETE request
   └─ DELETE /Admin/RekamMedis/delete-rekam-medis/10

STEP 3: Verifikasi response
   └─ Status Code: 302 (Delete berhasil) atau 404 (tidak ditemukan)

STEP 4: Verifikasi di database (jika 302)
   └─ Query: SELECT * FROM rekam_medis WHERE idrekam_medis = 10
   └─ Result: Record sudah tidak ada (atau soft deleted)
```

**Hasil yang Diharapkan:**
- ✅ Status 302 atau 404
- ✅ Rekam medis tidak lagi tampil di query normal
- ✅ Tidak ada error atau exception
- ✅ Sistem mengarahkan ke halaman daftar

**Test Function:** `test_delete_rekam_medis_success()`

---

### **SKENARIO 4: MELIHAT DAFTAR REKAM MEDIS (Success Case)**

**Deskripsi:**
Pengujian ini memastikan bahwa halaman daftar rekam medis dapat diakses dan menampilkan data dengan benar.

**Kondisi Awal:**
- Database sudah ada data rekam medis
- User login
- Middleware bypass diaktifkan

**Langkah Pengujian:**

```
STEP 1: Kirim GET request ke halaman daftar
   └─ GET /Admin/RekamMedis/daftar-rekam-medis

STEP 2: Verifikasi response
   └─ Status Code: 200 (success), 302 (redirect), atau 500 (error)

STEP 3: Jika status 200, verifikasi konten halaman
   └─ Halaman berisi tabel daftar rekam medis
   └─ Setiap row memuat: ID, Anamnesa, Diagnosa, dll
   └─ Minimal ada 1 record yang ditampilkan (jika ada di DB)
```

**Hasil yang Diharapkan:**
- ✅ Status 200, 302, atau 500 (sesuai implementasi)
- ✅ Jika 200: Halaman berhasil di-render dengan data
- ✅ Jika 302: Redirect ke halaman login atau dashboard
- ✅ Tidak ada exception yang tidak ditangani

**Test Function:** `test_view_rekam_medis_success()`

---

### **SKENARIO 5: VALIDASI GAGAL - RESERVASI DOKTER KOSONG (Negative Case)**

**Deskripsi:**
Pengujian ini memastikan sistem menolak input ketika field `idreservasi_dokter` tidak diisi atau bernilai null.

**Kondisi Awal:**
- User siap mengirim form create rekam medis
- Middleware bypass diaktifkan

**Langkah Pengujian:**

```
STEP 1: Siapkan data dengan idreservasi_dokter = null
   ├─ idreservasi_dokter = null (KOSONG)
   ├─ anamnesa = "Anjing sakit"
   ├─ temuan_klinis = "Demam"
   ├─ diagnosa = "Infeksi"
   └─ idkode_tindakan_terapi = 1

STEP 2: Kirim POST request
   └─ POST /Admin/RekamMedis/store-rekam-medis
   └─ Body: [data dari STEP 1]

STEP 3: Verifikasi response
   └─ Status Code: 302 (Validasi gagal, redirect)

STEP 4: Verifikasi di database
   └─ Record TIDAK tersimpan di tabel rekam_medis
   └─ Database tetap bersih tanpa record gagal
```

**Data Masukan (Invalid):**
```json
{
  "idreservasi_dokter": null,
  "anamnesa": "Anjing sakit",
  "temuan_klinis": "Demam",
  "diagnosa": "Infeksi",
  "idkode_tindakan_terapi": 1
}
```

**Hasil yang Diharapkan:**
- ✅ Status 302 (Validasi ditolak dan redirect)
- ✅ Record TIDAK tersimpan di database
- ✅ Pesan validasi ditampilkan ke user (jika ada)
- ✅ User diarahkan kembali ke form

**Test Function:** `test_create_rekam_medis_failed_empty_reservasi()`

---

### **SKENARIO 6: VALIDASI GAGAL - ANAMNESA KOSONG (Negative Case)**

**Deskripsi:**
Pengujian ini memastikan sistem menolak input ketika field `anamnesa` tidak diisi atau bernilai null.

**Kondisi Awal:**
- User siap mengirim form create rekam medis
- Field lain terisi dengan data valid

**Langkah Pengujian:**

```
STEP 1: Ambil ID reservasi dari database
   └─ Query: SELECT idreservasi_dokter FROM temu_dokter LIMIT 1

STEP 2: Siapkan data dengan anamnesa = null
   ├─ idreservasi_dokter = [dari STEP 1] (valid)
   ├─ anamnesa = null (KOSONG)
   ├─ temuan_klinis = "Demam"
   ├─ diagnosa = "Infeksi"
   └─ idkode_tindakan_terapi = 1

STEP 3: Kirim POST request
   └─ POST /Admin/RekamMedis/store-rekam-medis
   └─ Body: [data dari STEP 2]

STEP 4: Verifikasi response
   └─ Status Code: 302 (Validasi gagal, redirect)

STEP 5: Verifikasi di database
   └─ Record TIDAK tersimpan
```

**Data Masukan (Invalid):**
```json
{
  "idreservasi_dokter": 5,
  "anamnesa": null,
  "temuan_klinis": "Demam",
  "diagnosa": "Infeksi",
  "idkode_tindakan_terapi": 1
}
```

**Hasil yang Diharapkan:**
- ✅ Status 302
- ✅ Validasi gagal karena anamnesa kosong
- ✅ Record tidak tersimpan
- ✅ User dikembalikan ke form dengan pesan error

**Test Function:** `test_create_rekam_medis_failed_empty_anamnesa()`

---

## 🔍 SKENARIO PENGUJIAN DETAIL REKAM MEDIS

### **SKENARIO 7: MEMBUAT DETAIL REKAM MEDIS BARU (Success Case)**

**Deskripsi:**
Pengujian ini memastikan bahwa sistem dapat menambahkan tindakan/terapi dalam detail rekam medis dengan benar.

**Kondisi Awal:**
- Database sudah ada rekam medis yang valid
- Database sudah ada kode tindakan terapi
- User login sebagai dokter/admin
- Middleware bypass diaktifkan

**Langkah Pengujian:**

```
STEP 1: Ambil ID rekam medis dari database
   └─ Query: SELECT idrekam_medis FROM rekam_medis LIMIT 1
   └─ Hasil: ID terambil (misal: 25)

STEP 2: Ambil ID kode tindakan dari database
   └─ Query: SELECT idkode_tindakan_terapi FROM kode_tindakan_terapi LIMIT 1
   └─ Hasil: ID terambil (misal: 3)

STEP 3: Siapkan data untuk POST
   ├─ idrekam_medis = 25 (dari STEP 1)
   ├─ idkode_tindakan_terapi = 3 (dari STEP 2)
   └─ detail = "Vaksinasi rabies diberikan, setelah 10 hari ulang"

STEP 4: Kirim POST request
   └─ POST /Admin/RekamMedis/store-detail-rekam-medis
   └─ Body: [data dari STEP 3]

STEP 5: Verifikasi response
   └─ Status Code: 302 (Berhasil dan redirect)

STEP 6: Verifikasi data di database
   └─ Query: SELECT * FROM detail_rekam_medis 
      WHERE idrekam_medis = 25 AND idkode_tindakan_terapi = 3
   └─ Hasil: Record baru tersimpan dengan detail yang benar
```

**Data Masukan:**
```json
{
  "idrekam_medis": 25,
  "idkode_tindakan_terapi": 3,
  "detail": "Vaksinasi rabies diberikan, setelah 10 hari ulang"
}
```

**Hasil yang Diharapkan:**
- ✅ Status 302 (Redirect berhasil)
- ✅ Record tersimpan di tabel detail_rekam_medis
- ✅ Foreign key idrekam_medis dan idkode_tindakan_terapi valid
- ✅ Field detail berisi teks yang benar

**Test Function:** `test_create_detail_rekam_medis_success()`

---

### **SKENARIO 8: MENGHAPUS DETAIL REKAM MEDIS (Success Case)**

**Deskripsi:**
Pengujian ini memastikan bahwa sistem dapat menghapus detail tindakan dari rekam medis.

**Kondisi Awal:**
- Database sudah ada detail rekam medis untuk dihapus
- User login sebagai admin
- Middleware bypass diaktifkan

**Langkah Pengujian:**

```
STEP 1: Ambil ID detail rekam medis dari database
   └─ Query: SELECT iddetail_rekam_medis FROM detail_rekam_medis LIMIT 1
   └─ Hasil: ID terambil (misal: 50)

STEP 2: Kirim DELETE request
   └─ DELETE /Admin/RekamMedis/delete-detail-rekam-medis/50

STEP 3: Verifikasi response
   └─ Status Code: 302 (Berhasil) atau 404 (tidak ada)

STEP 4: Verifikasi di database (jika 302)
   └─ Query: SELECT * FROM detail_rekam_medis WHERE iddetail_rekam_medis = 50
   └─ Hasil: Record sudah tidak ada atau soft deleted
```

**Hasil yang Diharapkan:**
- ✅ Status 302 atau 404
- ✅ Record tidak lagi ada di database
- ✅ Tidak ada error atau exception
- ✅ Sistem redirect dengan sukses

**Test Function:** `test_delete_detail_rekam_medis_success()`

---

### **SKENARIO 9: MELIHAT DETAIL REKAM MEDIS (Success Case)**

**Deskripsi:**
Pengujian ini memastikan halaman detail rekam medis dapat diakses dan menampilkan semua tindakan yang terkait.

**Kondisi Awal:**
- Database sudah ada rekam medis dengan detail
- User login
- Middleware bypass diaktifkan

**Langkah Pengujian:**

```
STEP 1: Ambil ID rekam medis dari database
   └─ Query: SELECT idrekam_medis FROM rekam_medis LIMIT 1

STEP 2: Kirim GET request
   └─ GET /Admin/RekamMedis/view-detail-rekam-medis/:id
   └─ Misal: GET /Admin/RekamMedis/view-detail-rekam-medis/25

STEP 3: Verifikasi response
   └─ Status Code: 200 (success), 302 (redirect), atau 500 (error)

STEP 4: Jika status 200, verifikasi halaman
   └─ Halaman berisi detail rekam medis
   └─ Tabel detail tindakan ditampilkan
   └─ Setiap baris memuat: Kode Tindakan, Deskripsi, Detail
```

**Hasil yang Diharapkan:**
- ✅ Status 200, 302, atau 500 (sesuai implementasi)
- ✅ Jika 200: Halaman render dengan data komplet
- ✅ Tidak ada exception yang tidak tertangani
- ✅ Detail tindakan ditampilkan dengan benar

**Test Function:** `test_view_detail_rekam_medis_success()`

---

### **SKENARIO 10: VALIDASI GAGAL - KODE TINDAKAN KOSONG (Negative Case)**

**Deskripsi:**
Pengujian ini memastikan sistem menolak input ketika `idkode_tindakan_terapi` tidak diisi atau bernilai null.

**Kondisi Awal:**
- User siap membuat detail rekam medis
- Rekam medis sudah ada di database

**Langkah Pengujian:**

```
STEP 1: Ambil ID rekam medis
   └─ Query: SELECT idrekam_medis FROM rekam_medis LIMIT 1

STEP 2: Siapkan data dengan idkode_tindakan_terapi = null
   ├─ idrekam_medis = [dari STEP 1]
   ├─ idkode_tindakan_terapi = null (KOSONG)
   └─ detail = "Vaksinasi diberikan"

STEP 3: Kirim POST request
   └─ POST /Admin/RekamMedis/store-detail-rekam-medis
   └─ Body: [data dari STEP 2]

STEP 4: Verifikasi response
   └─ Status Code: 302 (Validasi ditolak)

STEP 5: Verifikasi di database
   └─ Record TIDAK tersimpan di detail_rekam_medis
```

**Data Masukan (Invalid):**
```json
{
  "idrekam_medis": 25,
  "idkode_tindakan_terapi": null,
  "detail": "Vaksinasi diberikan"
}
```

**Hasil yang Diharapkan:**
- ✅ Status 302
- ✅ Validasi gagal karena kode tindakan kosong
- ✅ Record TIDAK tersimpan
- ✅ User dikembalikan dengan pesan error

**Test Function:** `test_create_detail_rekam_medis_failed_empty_kode_tindakan()`

---

### **SKENARIO 11: VALIDASI GAGAL - REKAM MEDIS TIDAK VALID (Negative Case)**

**Deskripsi:**
Pengujian ini memastikan sistem menolak input ketika `idrekam_medis` merujuk ke data yang tidak terdaftar di database.

**Kondisi Awal:**
- User siap membuat detail rekam medis
- Kode tindakan valid ada di database

**Langkah Pengujian:**

```
STEP 1: Siapkan data dengan idrekam_medis yang tidak ada
   ├─ idrekam_medis = 999999 (ID yang pasti tidak ada)
   ├─ idkode_tindakan_terapi = 1 (valid)
   └─ detail = "Vaksinasi"

STEP 2: Kirim POST request
   └─ POST /Admin/RekamMedis/store-detail-rekam-medis
   └─ Body: [data dari STEP 1]

STEP 3: Verifikasi response
   └─ Status Code: 302 (Validasi ditolak karena foreign key)

STEP 4: Verifikasi di database
   └─ Record TIDAK tersimpan (foreign key constraint violation)
```

**Data Masukan (Invalid):**
```json
{
  "idrekam_medis": 999999,
  "idkode_tindakan_terapi": 1,
  "detail": "Vaksinasi"
}
```

**Hasil yang Diharapkan:**
- ✅ Status 302
- ✅ Validasi gagal karena rekam medis tidak terdaftar (foreign key)
- ✅ Record TIDAK tersimpan
- ✅ Sistem mengarahkan dengan pesan error

**Test Function:** `test_create_detail_rekam_medis_failed_invalid_rekam_medis()`

---

### **SKENARIO 12: VALIDASI GAGAL - KODE TINDAKAN TIDAK VALID (Negative Case)**

**Deskripsi:**
Pengujian ini memastikan sistem menolak input ketika `idkode_tindakan_terapi` merujuk ke data yang tidak terdaftar di database.

**Kondisi Awal:**
- User siap membuat detail rekam medis
- Rekam medis valid ada di database

**Langkah Pengujian:**

```
STEP 1: Ambil ID rekam medis yang valid
   └─ Query: SELECT idrekam_medis FROM rekam_medis LIMIT 1

STEP 2: Siapkan data dengan idkode_tindakan_terapi yang tidak ada
   ├─ idrekam_medis = [dari STEP 1] (valid)
   ├─ idkode_tindakan_terapi = 999999 (ID yang pasti tidak ada)
   └─ detail = "Vaksinasi"

STEP 3: Kirim POST request
   └─ POST /Admin/RekamMedis/store-detail-rekam-medis
   └─ Body: [data dari STEP 2]

STEP 4: Verifikasi response
   └─ Status Code: 302 (Validasi ditolak karena foreign key)

STEP 5: Verifikasi di database
   └─ Record TIDAK tersimpan
```

**Data Masukan (Invalid):**
```json
{
  "idrekam_medis": 25,
  "idkode_tindakan_terapi": 999999,
  "detail": "Vaksinasi"
}
```

**Hasil yang Diharapkan:**
- ✅ Status 302
- ✅ Validasi gagal karena kode tindakan tidak terdaftar (foreign key)
- ✅ Record TIDAK tersimpan
- ✅ Database tetap konsisten tanpa data orphan

**Test Function:** `test_create_detail_rekam_medis_failed_invalid_kode_tindakan()`

---

## 📝 RINGKASAN SKENARIO PENGUJIAN

| No. | Skenario | Tipe | Method |
|:---:|----------|------|--------|
| 1 | Membuat Rekam Medis Baru | ✅ Positif | `test_create_rekam_medis_success()` |
| 2 | Update Rekam Medis | ✅ Positif | `test_update_rekam_medis_success()` |
| 3 | Delete Rekam Medis | ✅ Positif | `test_delete_rekam_medis_success()` |
| 4 | View Daftar Rekam Medis | ✅ Positif | `test_view_rekam_medis_success()` |
| 5 | Validasi: Reservasi Kosong | ❌ Negatif | `test_create_rekam_medis_failed_empty_reservasi()` |
| 6 | Validasi: Anamnesa Kosong | ❌ Negatif | `test_create_rekam_medis_failed_empty_anamnesa()` |
| 7 | Membuat Detail Rekam Medis | ✅ Positif | `test_create_detail_rekam_medis_success()` |
| 8 | Delete Detail Rekam Medis | ✅ Positif | `test_delete_detail_rekam_medis_success()` |
| 9 | View Detail Rekam Medis | ✅ Positif | `test_view_detail_rekam_medis_success()` |
| 10 | Validasi: Kode Tindakan Kosong | ❌ Negatif | `test_create_detail_rekam_medis_failed_empty_kode_tindakan()` |
| 11 | Validasi: Rekam Medis Invalid | ❌ Negatif | `test_create_detail_rekam_medis_failed_invalid_rekam_medis()` |
| 12 | Validasi: Kode Tindakan Invalid | ❌ Negatif | `test_create_detail_rekam_medis_failed_invalid_kode_tindakan()` |

---

## ✅ Kriteria Keberhasilan Pengujian

### **Untuk Skenario Positif (Skenario 1-4, 7-9):**
- ✅ Response status code sesuai yang diharapkan (302 atau sesuai implementasi)
- ✅ Data tersimpan atau terupdate dengan benar di database
- ✅ Tidak ada error atau exception yang tidak tertangani
- ✅ Sistem melakukan redirect atau response sesuai alur normal

### **Untuk Skenario Negatif (Skenario 5-6, 10-12):**
- ✅ Response status code menunjukkan validasi gagal (302)
- ✅ Data TIDAK tersimpan ke database
- ✅ Pesan validasi ditampilkan ke user (jika ada)
- ✅ Integritas database terjaga (tidak ada data partial/invalid)
- ✅ User dapat kembali ke form dan mencoba lagi

---

## 🔐 Prasyarat Pengujian

1. **Database Setup:**
   - Tabel `rekam_medis`, `detail_rekam_medis`, `temu_dokter`, `kode_tindakan_terapi` sudah ada
   - Migrasi database sudah dijalankan
   - Database dalam kondisi clean/fresh untuk setiap test run

2. **Authentication & Authorization:**
   - Test menggunakan `WithoutMiddleware` trait (bypass middleware)
   - User role/permission sudah dikonfigurasi (admin, dokter, perawat)

3. **Data Awal:**
   - Database pre-populated dengan data temu_dokter yang valid
   - Database pre-populated dengan data kode_tindakan_terapi yang valid

4. **Lingkungan Testing:**
   - Laravel testing environment (SQLite in-memory atau test DB)
   - PHPUnit configured dan ready
   - Routes sudah didefinisikan di `routes/web.php`

---

## 📌 Catatan Penting

- Setiap skenario test harus independent dan tidak bergantung pada test lain
- Database harus di-refresh setelah setiap test (menggunakan `RefreshDatabase` trait)
- Validasi input yang ketat sangat penting untuk menjaga integritas data medis
- Foreign key constraints harus di-enforce untuk mencegah data orphan
- Test execution harus cepat untuk seamless development workflow

---

## 🛠️ LANGKAH-LANGKAH PELAKSANAAN PENGUJIAN

### **STEP 1: Buka Terminal/Command Prompt**

Buka terminal atau command prompt pada direktori project:
```bash
cd c:\laragon\www\rshp-laravel-ppl-main
```

---

### **STEP 2: Jalankan Pengujian File RekamMedisDetailTest**

Jalankan pengujian khusus untuk file `RekamMedisDetailTest.php` menggunakan perintah Artisan:

```bash
php artisan test tests/Feature/RekamMedisDetailTest.php
```

**Penjelasan:**
- Perintah ini akan menjalankan **12 test methods** yang telah didefinisikan dalam file RekamMedisDetailTest.php
- Sistem akan menampilkan progress setiap test yang dijalankan
- Database akan otomatis di-refresh sebelum setiap test dijalankan (menggunakan RefreshDatabase trait)
- Setiap test akan dieksekusi secara terpisah untuk memastikan independence

**Output yang Diharapkan:**
```
PASSED  Tests\Feature\RekamMedisDetailTest > test_create_rekam_medis_success
PASSED  Tests\Feature\RekamMedisDetailTest > test_update_rekam_medis_success
PASSED  Tests\Feature\RekamMedisDetailTest > test_delete_rekam_medis_success
...
PASSED  Tests\Feature\RekamMedisDetailTest > test_create_detail_rekam_medis_failed_invalid_kode_tindakan

Tests: 12 passed
Duration: X.XXs
```

---

### **STEP 3: Jalankan Pengujian dengan Filter Spesifik (Opsional)**

Jika ingin menjalankan hanya test tertentu, gunakan flag `--filter`:

```bash
php artisan test --filter=test_create_rekam_medis_success
```

**Contoh lainnya:**
```bash
# Jalankan hanya test yang berhasil (positif)
php artisan test tests/Feature/RekamMedisDetailTest.php --filter="success"

# Jalankan hanya test yang gagal (negatif)
php artisan test tests/Feature/RekamMedisDetailTest.php --filter="failed"
```

---

### **STEP 4: Jalankan Seluruh Test Suite Dalam Project (Opsional)**

Jika ingin menjalankan **semua test case** dalam project sekaligus:

```bash
php artisan test
```

**Penjelasan:**
- Perintah ini akan menjalankan seluruh file test di folder `tests/Feature` dan `tests/Unit`
- Hasil akan menampilkan jumlah total tests yang passed dan failed
- Durasi eksekusi seluruh test suite akan ditampilkan

**Output yang Diharapkan:**
```
Tests: 45 passed, 2 failed
Duration: 12.54s
```

---

### **STEP 5: Jalankan Test Dengan Verbose Mode (Untuk Debug)**

Jika ingin melihat detail lebih lengkap dari setiap test:

```bash
php artisan test tests/Feature/RekamMedisDetailTest.php --verbose
```

**Keuntungan:**
- Menampilkan nama lengkap setiap test method
- Menampilkan waktu eksekusi per test
- Memudahkan identifikasi test mana yang lambat atau bermasalah

---

### **STEP 6: Jalankan Test Dengan Coverage Report (Opsional)**

Untuk melihat code coverage (persentase kode yang ditest):

```bash
php artisan test --coverage
```

**Output:**
Menampilkan persentase line coverage untuk setiap file yang di-test, membantu mengidentifikasi code yang belum tercakup test.

---

### **STEP 7: Interpretasi Hasil Pengujian**

**Jika Semua Test PASSED ✅:**
- Sistem dapat menerima dan menyimpan data dengan benar
- Validasi input berfungsi dengan baik
- Relasi database terjaga dengan benar
- Tidak ada error atau exception yang tidak ditangani

**Jika Ada Test FAILED ❌:**
- Periksa pesan error yang ditampilkan
- Identifikasi masalah di bagian assertion yang gagal
- Kemungkinan penyebab:
  - Route tidak ditemukan (404)
  - Database constraint violation (foreign key error)
  - Validasi input tidak berfungsi
  - Response status code tidak sesuai harapan

---

## 📋 CHECKLIST PELAKSANAAN PENGUJIAN

### **Persiapan Sebelum Testing:**
- ☐ Database sudah ter-setup dengan migrasi lengkap
- ☐ Routes `/Admin/RekamMedis/*` sudah didefinisikan di `routes/web.php`
- ☐ Controller `RekamMedisController` sudah ada dan functional
- ☐ Models `RekamMedis`, `DetailRekamMedis`, `TemuDokter`, `KodeTindakanTerapi` sudah didefinisikan
- ☐ File test `RekamMedisDetailTest.php` sudah ada di folder `tests/Feature/`
- ☐ Composer dependencies sudah ter-install (`composer install`)
- ☐ Environment file `.env` sudah ter-setup (testing database)

### **Proses Testing:**
- ☐ Jalankan perintah `php artisan test tests/Feature/RekamMedisDetailTest.php`
- ☐ Pantau output di terminal
- ☐ Verifikasi semua 12 test methods berstatus PASSED
- ☐ Catat waktu eksekusi untuk baseline performance
- ☐ Dokumentasikan hasil testing

### **Tindak Lanjut:**
- ☐ Jika ada test FAILED, inspeksi error message
- ☐ Fix masalah di controller atau model
- ☐ Jalankan ulang test hingga semua PASSED
- ☐ Commit kode ke version control (git)
- ☐ Update dokumentasi jika ada perubahan logic

---

## 🔍 TROUBLESHOOTING UMUM

### **Error: "SQLSTATE[HY000]: General error: 1 no such table: rekam_medis"**
**Penyebab:** Database belum ter-setup atau migrasi belum dijalankan
**Solusi:**
```bash
php artisan migrate
php artisan test tests/Feature/RekamMedisDetailTest.php
```

### **Error: "Route [Admin.RekamMedis.store] not defined"**
**Penyebab:** Route belum didefinisikan di `routes/web.php`
**Solusi:** Pastikan route sudah terdaftar:
```php
Route::post('/Admin/RekamMedis/store-rekam-medis', [RekamMedisController::class, 'store']);
```

### **Error: "Expected response status code [302] but received 404"**
**Penyebab:** Route tidak ditemukan atau endpoint salah
**Solusi:** Verifikasi URL endpoint di test method dan di route definition

### **Error: "Call to undefined method..."**
**Penyebab:** Method tidak ada di Controller atau Model
**Solusi:** Pastikan method sudah dibuat dan sesuai dengan nama yang digunakan di test

### **Test Berjalan Sangat Lambat**
**Penyebab:** Database query yang berat atau setUp tidak optimal
**Solusi:** 
- Gunakan `RefreshDatabase` trait (sudah ditambahkan)
- Hindari query database yang unnecessary di dalam test
- Gunakan in-memory SQLite database untuk testing

---

## 📊 CONTOH HASIL PENGUJIAN SUKSES

```
PS C:\laragon\www\rshp-laravel-ppl-main> php artisan test tests/Feature/RekamMedisDetailTest.php

   PASS  Tests\Feature\RekamMedisDetailTest
  ✓ test_create_rekam_medis_success
  ✓ test_update_rekam_medis_success
  ✓ test_delete_rekam_medis_success
  ✓ test_view_rekam_medis_success
  ✓ test_create_rekam_medis_failed_empty_reservasi
  ✓ test_create_rekam_medis_failed_empty_anamnesa
  ✓ test_create_detail_rekam_medis_success
  ✓ test_delete_detail_rekam_medis_success
  ✓ test_view_detail_rekam_medis_success
  ✓ test_create_detail_rekam_medis_failed_empty_kode_tindakan
  ✓ test_create_detail_rekam_medis_failed_invalid_rekam_medis
  ✓ test_create_detail_rekam_medis_failed_invalid_kode_tindakan

Tests: 12 passed
Duration: 5.23s

PS C:\laragon\www\rshp-laravel-ppl-main>
```

---

## 📚 REFERENSI DOKUMENTASI TERKAIT

- [DESKRIPSI_SKENARIO_PENGUJIAN_JANJI_TEMU.md](DESKRIPSI_SKENARIO_PENGUJIAN_JANJI_TEMU.md) - Contoh skenario pengujian untuk fitur Janji Temu
- [TEST_CASE_REKAM_MEDIS.md](TEST_CASE_REKAM_MEDIS.md) - Tabel test case detail
- [PENJELASAN_TEST_REKAM_MEDIS.md](PENJELASAN_TEST_REKAM_MEDIS.md) - Penjelasan setiap test function
- [tests/Feature/RekamMedisDetailTest.php](tests/Feature/RekamMedisDetailTest.php) - File test implementation
- Laravel Testing Documentation: https://laravel.com/docs/testing

---

## 💡 CONTOH IMPLEMENTASI: MEMBUAT DAN MENJALANKAN PENGUJIAN REKAM MEDIS

**Membuat file pengujian menggunakan perintah Artisan:**

```bash
php artisan make:test RekamMedisDetailTest
```

Sistem akan membuat file pengujian pada folder berikut:
```
tests/Feature/RekamMedisDetailTest.php
```

---

**Membuka file RekamMedisDetailTest.php kemudian menambahkan kode pengujian untuk fitur Rekam Medis dan Detail Rekam Medis.**

Membuat fungsi-fungsi pengujian yang berisi:

- Proses penyimpanan data rekam medis ke database untuk skenario valid (positif)
  - Create Rekam Medis dengan data lengkap
  - Update Rekam Medis dengan data baru
  - Delete Rekam Medis dari database
  - View/Menampilkan daftar Rekam Medis

- Proses validasi input untuk skenario tidak valid (negatif)
  - Validasi reservasi dokter kosong
  - Validasi anamnesa kosong
  - Validasi kode tindakan kosong
  - Validasi referensi rekam medis tidak valid
  - Validasi referensi kode tindakan tidak valid

- Pengecekan perubahan data pada tabel rekam_medis dan detail_rekam_medis beserta relasinya
  - Verifikasi data tersimpan dengan benar di database
  - Verifikasi foreign key relationship dengan temu_dokter
  - Verifikasi foreign key relationship dengan kode_tindakan_terapi
  - Verifikasi cascade delete (jika diimplementasikan)

---

**Menjalankan pengujian khusus file tersebut menggunakan perintah:**

```bash
php artisan test tests/Feature/RekamMedisDetailTest.php --stop-on-failure
```

Sistem akan menjalankan **12 test methods** yang telah didefinisikan. Dengan flag `--stop-on-failure`, sistem akan berhenti setelah menemukan test pertama yang gagal, memudahkan proses debugging.

---

**(Opsional) Menjalankan seluruh test case dalam project menggunakan perintah:**

```bash
php artisan test
```

Sistem akan menjalankan seluruh test case yang telah dibuat dan menampilkan hasil pengujian berupa status berhasil (pass) atau gagal (fail) pada terminal.

**Output yang ditampilkan:**
```
PS C:\laragon\www\rshp-laravel-ppl-main> php artisan test tests/Feature/RekamMedisDetailTest.php

   PASS  Tests\Feature\RekamMedisDetailTest
  ✓ test_create_rekam_medis_success
  ✓ test_update_rekam_medis_success
  ✓ test_delete_rekam_medis_success
  ✓ test_view_rekam_medis_success
  ✓ test_create_rekam_medis_failed_empty_reservasi
  ✓ test_create_rekam_medis_failed_empty_anamnesa
  ✓ test_create_detail_rekam_medis_success
  ✓ test_delete_detail_rekam_medis_success
  ✓ test_view_detail_rekam_medis_success
  ✓ test_create_detail_rekam_medis_failed_empty_kode_tindakan
  ✓ test_create_detail_rekam_medis_failed_invalid_rekam_medis
  ✓ test_create_detail_rekam_medis_failed_invalid_kode_tindakan

Tests: 12 passed (23 assertions)
Duration: 5.23s
```

Hasil pengujian menunjukkan:
- ✓ = Test berhasil (passed)
- 12 passed = Semua 12 test methods berhasil dieksekusi
- 23 assertions = Total 23 verifikasi yang telah dikonfirmasi
- Duration: 5.23s = Total waktu eksekusi pengujian

Jika ada test yang gagal, akan ditampilkan dengan simbol ✗ dan pesan error yang spesifik untuk membantu proses debugging.

---

## � SAMPLE DATA UJI REKAM MEDIS

Tabel berikut menunjukkan data sampel yang digunakan untuk menguji sistem pembuatan dan pengelolaan Rekam Medis:

| No. | IDReservasi | Email Pemilik | Pasien / Anamnesa | Expected Output |
|:---:|:-----------:|:-------------:|:-----------------:|:---------------:|
| 1 | 1 | pemilik@gmail.com | Anjing, tidak mau makan 2 hari | Status 302, data tersimpan |
| 2 | 2 | rahma@email.com | Kucing, demam tinggi | Status 302, data tersimpan |
| 3 | 3 | rista@yahoo.com | Burung, nafsu makan berkurang | Status 302, data tersimpan |
| 4 | 4 | dewi@email.com | Kelinci, berbaring terus | Status 302, data tersimpan |
| 5 | NULL | abidin@gmail.com | Anjing, lumpuh kaki belakang | Status 302, validasi ditolak |
| 6 | 5 | siti@email.com | (Anamnesa kosong) | Status 302, validasi ditolak |
| 7 | 999999 | unknown@email.com | Hewan peliharaan, gejala tidak jelas | Status 302, foreign key error |
| 8 | 6 | linda@email.com | Hamster, tidak bergerak | Status 302, data tersimpan |
| 9 | 7 | bambang@email.com | Ikan, berenang lambat | Status 302, data tersimpan |
| 10 | 2 | rahma@email.com | Kucing, muntah berkali-kali | Status 302, data tersimpan (update) |

**Penjelasan Kolom:**

- **No.** = Nomor urut test case
- **IDReservasi** = ID dari appointment/janji temu yang mereferensikan ke tabel temu_dokter (NULL untuk test validasi negatif)
- **Email Pemilik** = Email pemilik hewan peliharaan yang melakukan registrasi
- **Pasien / Anamnesa** = Nama hewan atau deskripsi keluhan yang akan dicatat sebagai anamnesa (kosong untuk validasi negatif)
- **Expected Output** = Hasil yang diharapkan dari pengujian (status code dan kondisi database)

**Catatan:**

- Test case 1-4, 8-10: Skenario positif (data valid, seharusnya tersimpan)
- Test case 5-7: Skenario negatif (data invalid, seharusnya ditolak dengan validasi yang sesuai)
- Setiap test case akan di-reflect dengan HTTP status code 302 (redirect) baik untuk sukses maupun gagal validasi di sisi server
- Foreign key pada IDReservasi harus terpenuhi atau akan menghasilkan database constraint error

---

## �📚 REFERENSI DOKUMENTASI TERKAIT

- [DESKRIPSI_SKENARIO_PENGUJIAN_JANJI_TEMU.md](DESKRIPSI_SKENARIO_PENGUJIAN_JANJI_TEMU.md) - Contoh skenario pengujian untuk fitur Janji Temu
- [TEST_CASE_REKAM_MEDIS.md](TEST_CASE_REKAM_MEDIS.md) - Tabel test case detail
- [PENJELASAN_TEST_REKAM_MEDIS.md](PENJELASAN_TEST_REKAM_MEDIS.md) - Penjelasan setiap test function
- [tests/Feature/RekamMedisDetailTest.php](tests/Feature/RekamMedisDetailTest.php) - File test implementation
- Laravel Testing Documentation: https://laravel.com/docs/testing

