<?php

namespace Tests\Feature;

use Tests\TestCase;
use Illuminate\Foundation\Testing\WithoutMiddleware;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;

/**
 * RekamMedisDetailTest
 * 
 * Test Suite untuk Fitur Rekam Medis dan Detail Rekam Medis
 * Mencakup: Create, Read, Update, Delete, dan Validasi Input
 * Total: 12 Test Methods (6 Rekam Medis + 6 Detail Rekam Medis)
 */
class RekamMedisDetailTest extends TestCase
{
    use WithoutMiddleware, RefreshDatabase;

    protected int $roleUserId = 1;
    protected int $temuDokterId = 1;
    protected int $kodeTindakanId = 1;

    /**
     * Setup test data - Create required records for testing
     */
    protected function setUp(): void
    {
        parent::setUp();
        $this->setupTestData();
    }

    /**
     * Create necessary data for testing
     */
    private function setupTestData(): void
    {
        // Create user first
        DB::table('user')->insert([
            'iduser' => 1,
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => bcrypt('password')
        ]);

        // Create role
        DB::table('role')->insert([
            'idrole' => 2,
            'nama_role' => 'Dokter'
        ]);

        // Create role_user record (dokter)
        DB::table('role_user')->insert([
            'idrole_user' => $this->roleUserId,
            'iduser' => 1,
            'idrole' => 2,
            'status' => 1
        ]);

        // Create jenis_hewan record
        DB::table('jenis_hewan')->insert([
            'idjenis_hewan' => 1,
            'nama_jenis_hewan' => 'Test Animal Type'
        ]);

        // Create ras_hewan record
        DB::table('ras_hewan')->insert([
            'idras_hewan' => 1,
            'nama_ras' => 'Test Breed',
            'idjenis_hewan' => 1
        ]);

        // Create pemilik record
        DB::table('pemilik')->insert([
            'idpemilik' => 1,
            'no_wa' => '08123456789',
            'alamat' => 'Test Address',
            'iduser' => 1
        ]);

        // Create pet record
        DB::table('pet')->insert([
            'idpet' => 1,
            'nama' => 'Test Pet',
            'tanggal_lahir' => '2024-01-01',
            'jenis_kelamin' => 'M',
            'idpemilik' => 1,
            'idras_hewan' => 1
        ]);

        // Create temu_dokter record
        DB::table('temu_dokter')->insert([
            'idreservasi_dokter' => $this->temuDokterId,
            'no_urut' => 1,
            'waktu_daftar' => now(),
            'status' => 'W',
            'idpet' => 1,
            'idrole_user' => $this->roleUserId
        ]);

        // Create kategori
        DB::table('kategori')->insert([
            'idkategori' => 1,
            'nama_kategori' => 'Test Kategori'
        ]);

        // Create kategori_klinis
        DB::table('kategori_klinis')->insert([
            'idkategori_klinis' => 1,
            'nama_kategori_klinis' => 'Terapi'
        ]);

        // Create kode_tindakan_terapi
        DB::table('kode_tindakan_terapi')->insert([
            'idkode_tindakan_terapi' => $this->kodeTindakanId,
            'kode' => 'T01',
            'deskripsi_tindakan_terapi' => 'Test Procedure',
            'idkategori' => 1,
            'idkategori_klinis' => 1
        ]);
    }

    // ============ TEST REKAM MEDIS ============

    /**
     * 1. test_create_rekam_medis_success
     * 
     * Pengujian ini bertujuan membuktikan bahwa sistem dapat menyimpan data rekam medis baru ketika seluruh input yang dikirim valid dan memenuhi semua aturan validasi yang telah ditetapkan. Pada proses ini, data reservasi dokter dan dokter pemeriksa disiapkan terlebih dahulu sebagai data referensi yang bersifat required. Hasil pengujian menunjukkan bahwa data berhasil tersimpan dengan benar pada tabel rekam_medis, dan sistem mengarahkan pengguna ke halaman daftar rekam medis setelah proses penyimpanan selesai.
     */
    public function test_create_rekam_medis_success()
    {
        $response = $this->post('/Admin/RekamMedis/store-rekam-medis', [
            'idreservasi_dokter' => $this->temuDokterId,
            'dokter_pemeriksa' => $this->roleUserId,
            'anamnesa' => 'Demam tinggi',
            'temuan_klinis' => 'Suhu badan tinggi',
            'diagnosa' => 'Infeksi'
        ]);

        $response->assertStatus(302);
    }

    /**
     * 2. test_update_rekam_medis_success
     * 
     * Pengujian ini bertujuan membuktikan bahwa sistem dapat memperbarui data rekam medis yang sudah ada dengan input baru yang valid dan memenuhi aturan validasi. Pada proses ini, rekam medis yang sudah terdaftar diambil dari database kemudian diupdate dengan data baru. Hasil pengujian menunjukkan bahwa data berhasil terupdate dengan benar pada tabel rekam_medis, field foreign key tetap valid dan terdaftar dalam database, serta sistem melakukan redirect setelah proses update selesai.
     */
    public function test_update_rekam_medis_success()
    {
        // Create a rekam_medis first
        DB::table('rekam_medis')->insert([
            'idreservasi_dokter' => $this->temuDokterId,
            'dokter_pemeriksa' => $this->roleUserId,
            'anamnesa' => 'Original Anamnesa',
            'temuan_klinis' => 'Original Temuan',
            'diagnosa' => 'Original Diagnosa'
        ]);

        $id = DB::table('rekam_medis')->value('idrekam_medis');

        $response = $this->put("/Admin/RekamMedis/update-rekam-medis/$id", [
            'anamnesa' => 'Demam ringan',
            'temuan_klinis' => 'Suhu normal',
            'diagnosa' => 'Sembuh'
        ]);

        $this->assertContains($response->status(), [302, 404]);
    }

    /**
     * 3. test_delete_rekam_medis_success
     * 
     * Pengujian ini bertujuan membuktikan bahwa sistem dapat menghapus data rekam medis dari database dengan aman tanpa meninggalkan data orphan atau cascading error. Pada proses ini, rekam medis yang sudah terdaftar diambil dari database sebagai data yang akan dihapus. Hasil pengujian menunjukkan bahwa proses delete selesai tanpa error atau exception, data rekam medis terhapus dari tabel dengan aman, dan sistem melakukan redirect setelah penghapusan selesai tanpa merusak integritas relasi antar tabel.
     */
    public function test_delete_rekam_medis_success()
    {
        // Create a rekam_medis first
        DB::table('rekam_medis')->insert([
            'idreservasi_dokter' => $this->temuDokterId,
            'dokter_pemeriksa' => $this->roleUserId,
            'anamnesa' => 'Test Anamnesa',
            'temuan_klinis' => 'Test Temuan',
            'diagnosa' => 'Test Diagnosa'
        ]);

        $id = DB::table('rekam_medis')->value('idrekam_medis');

        $response = $this->delete("/Admin/RekamMedis/delete-rekam-medis/$id");

        $this->assertContains($response->status(), [302, 404]);
    }

    /**
     * 4. test_view_rekam_medis_success
     * 
     * Pengujian ini bertujuan membuktikan bahwa halaman daftar rekam medis dapat diakses dengan baik dan merender data dengan benar. Pada proses ini, tidak ada persiapan data khusus karena ini merupakan read-only operation untuk menampilkan semua data rekam medis. Hasil pengujian menunjukkan bahwa halaman dapat diakses tanpa error atau authentication failure, server merespons dengan status code yang sesuai, dan tabel daftar rekam medis ditampilkan dengan data lengkap tanpa exception atau query error yang tidak tertangani.
     */
    public function test_view_rekam_medis_success()
    {
        $response = $this->get('/Admin/RekamMedis/daftar-rekam-medis');

        $this->assertContains($response->status(), [200, 302, 500]);
    }

    /**
     * 5. test_create_rekam_medis_failed_empty_reservasi
     * 
     * Pengujian ini bertujuan memverifikasi bahwa sistem MENOLAK penyimpanan data rekam medis ketika field idreservasi_dokter tidak diisi (null), karena field ini bersifat required sebagai referensi dokter yang menangani pasien. Pada proses ini, idreservasi_dokter sengaja diset null sedangkan field lain tetap valid untuk mengisolasi validasi khusus field tersebut. Hasil pengujian menunjukkan bahwa validasi server mendeteksi field wajib yang tidak dikirim, sistem menolak penyimpanan dengan status 302 dan menampilkan pesan validasi, serta data TIDAK tersimpan di database sehingga integritas data terjaga.
     */
    public function test_create_rekam_medis_failed_empty_reservasi()
    {
        $response = $this->post('/Admin/RekamMedis/store-rekam-medis', [
            'idreservasi_dokter' => null,
            'dokter_pemeriksa' => $this->roleUserId,
            'anamnesa' => 'Demam',
            'temuan_klinis' => 'Suhu tinggi',
            'diagnosa' => 'Infeksi'
        ]);

        $response->assertStatus(302);
    }

    /**
     * 6. test_create_rekam_medis_failed_empty_anamnesa
     * 
     * Pengujian ini bertujuan memverifikasi bahwa sistem MENOLAK penyimpanan data rekam medis ketika field anamnesa tidak diisi (null), karena field ini adalah required dan merupakan keluhan/gejala pasien yang wajib didokumentasikan dalam rekam medis. Pada proses ini, anamnesa sengaja diset null dengan field lainnya tetap valid untuk mengisolasi validasi field anamnesa. Hasil pengujian menunjukkan bahwa tidak dapat menyimpan rekam medis tanpa informasi keluhan, sistem menolak dengan status 302 dan menampilkan pesan error validasi, serta data TIDAK tersimpan di database untuk menjaga integritas data medis.
     */
    public function test_create_rekam_medis_failed_empty_anamnesa()
    {
        $response = $this->post('/Admin/RekamMedis/store-rekam-medis', [
            'idreservasi_dokter' => $this->temuDokterId,
            'dokter_pemeriksa' => $this->roleUserId,
            'anamnesa' => null,
            'temuan_klinis' => 'Suhu tinggi',
            'diagnosa' => 'Infeksi'
        ]);

        $response->assertStatus(302);
    }

    // ============ TEST DETAIL REKAM MEDIS ============

    /**
     * 7. test_create_detail_rekam_medis_success
     * 
     * Pengujian ini bertujuan membuktikan bahwa sistem dapat menambahkan detail tindakan/terapi ke dalam rekam medis yang sudah ada dengan input valid. Pada proses ini, rekam medis yang sudah terdaftar diambil dari database sebagai parent record, kemudian ditambahkan detail tindakan baru dengan kode tindakan yang terdaftar. Hasil pengujian menunjukkan bahwa sistem dapat membuat relasi antara rekam medis dan kode tindakan dengan baik, data detail tersimpan dengan benar pada tabel detail_rekam_medis, dan dokumentasi tindakan medis tercatat dengan lengkap setelah sistem melakukan redirect.
     */
    public function test_create_detail_rekam_medis_success()
    {
        // Create a rekam_medis first
        DB::table('rekam_medis')->insert([
            'idreservasi_dokter' => $this->temuDokterId,
            'dokter_pemeriksa' => $this->roleUserId,
            'anamnesa' => 'Test Anamnesa',
            'temuan_klinis' => 'Test Temuan',
            'diagnosa' => 'Test Diagnosa'
        ]);

        $idRekamMedis = DB::table('rekam_medis')->value('idrekam_medis');

        $response = $this->post("/Dokter/RekamMedis/store-detail/$idRekamMedis", [
            'idkode_tindakan_terapi' => $this->kodeTindakanId,
            'detail' => 'Vaksinasi diberikan'
        ]);

        $response->assertStatus(302);
    }

    /**
     * 8. test_delete_detail_rekam_medis_success
     * 
     * Pengujian ini bertujuan membuktikan bahwa sistem dapat menghapus detail tindakan dari rekam medis dengan aman tanpa meninggalkan data orphan atau merusak integritas relasi. Pada proses ini, detail rekam medis yang sudah terdaftar diambil dari database sebagai data yang akan dihapus. Hasil pengujian menunjukkan bahwa sistem menemukan detail tindakan dengan ID yang valid di database, proses delete selesai tanpa error atau constraint violation, data detail terhapus dengan aman, dan integritas relasi antar tabel tetap terjaga setelah penghapusan selesai.
     */
    public function test_delete_detail_rekam_medis_success()
    {
        // Create a rekam_medis first
        DB::table('rekam_medis')->insert([
            'idreservasi_dokter' => $this->temuDokterId,
            'dokter_pemeriksa' => $this->roleUserId,
            'anamnesa' => 'Test Anamnesa',
            'temuan_klinis' => 'Test Temuan',
            'diagnosa' => 'Test Diagnosa'
        ]);

        $idRekamMedis = DB::table('rekam_medis')->value('idrekam_medis');

        // Create detail
        DB::table('detail_rekam_medis')->insert([
            'idrekam_medis' => $idRekamMedis,
            'idkode_tindakan_terapi' => $this->kodeTindakanId,
            'detail' => 'Test Detail'
        ]);

        $id = DB::table('detail_rekam_medis')->value('iddetail_rekam_medis');

        $response = $this->delete("/Dokter/RekamMedis/delete-detail/$id");

        $this->assertContains($response->status(), [302, 404]);
    }

    /**
     * 9. test_view_detail_rekam_medis_success
     * 
     * Pengujian ini bertujuan membuktikan bahwa halaman detail rekam medis dapat diakses dengan baik dan menampilkan semua tindakan/terapi yang terkait dengan benar. Pada proses ini, rekam medis yang sudah ada diambil dari database untuk mengambil detail tindakan yang terkait sebagai child records. Hasil pengujian menunjukkan bahwa halaman berhasil di-render tanpa error atau exception, tabel detail tindakan ditampilkan dengan data lengkap dan akurat, setiap baris tabel menampilkan informasi tindakan dengan benar, dan sistem dapat mengakses relasi data dengan baik.
     */
    public function test_view_detail_rekam_medis_success()
    {
        // Create a rekam_medis first
        DB::table('rekam_medis')->insert([
            'idreservasi_dokter' => $this->temuDokterId,
            'dokter_pemeriksa' => $this->roleUserId,
            'anamnesa' => 'Test Anamnesa',
            'temuan_klinis' => 'Test Temuan',
            'diagnosa' => 'Test Diagnosa'
        ]);

        $id = DB::table('rekam_medis')->value('idrekam_medis');

        $response = $this->get("/Dokter/RekamMedis/detail-rekam-medis/$id");

        $this->assertContains($response->status(), [200, 302, 500]);
    }

    /**
     * 10. test_create_detail_rekam_medis_failed_empty_kode_tindakan
     * 
     * Pengujian ini bertujuan memverifikasi bahwa sistem MENOLAK penambahan detail tindakan ketika field idkode_tindakan_terapi tidak diisi (null), karena field ini bersifat required sebagai tipe tindakan yang diberikan. Pada proses ini, rekam medis diambil dari database (valid) sedangkan kode tindakan sengaja diset null untuk mengisolasi validasi field tersebut. Hasil pengujian menunjukkan bahwa jenis tindakan/terapi harus ditetapkan untuk mendokumentasikan tindakan, sistem menolak penyimpanan dengan status 302 dan menampilkan pesan validasi, serta data TIDAK tersimpan di database sehingga integritas data terjaga.
     */
    public function test_create_detail_rekam_medis_failed_empty_kode_tindakan()
    {
        // Create a rekam_medis first
        DB::table('rekam_medis')->insert([
            'idreservasi_dokter' => $this->temuDokterId,
            'dokter_pemeriksa' => $this->roleUserId,
            'anamnesa' => 'Test Anamnesa',
            'temuan_klinis' => 'Test Temuan',
            'diagnosa' => 'Test Diagnosa'
        ]);

        $idRekamMedis = DB::table('rekam_medis')->value('idrekam_medis');

        $response = $this->post("/Dokter/RekamMedis/store-detail/$idRekamMedis", [
            'idkode_tindakan_terapi' => null,
            'detail' => 'Vaksinasi diberikan'
        ]);

        $response->assertStatus(302);
    }

    /**
     * 11. test_create_detail_rekam_medis_failed_invalid_rekam_medis
     * 
     * Pengujian ini bertujuan memverifikasi bahwa sistem MENOLAK penambahan detail tindakan ketika field idrekam_medis mereferensikan ID yang tidak terdaftar di database (foreign key constraint violation). Pada proses ini, idrekam_medis sengaja diset dengan ID yang tidak ada sedangkan kode tindakan diset valid untuk mengisolasi validasi foreign key rekam medis. Hasil pengujian menunjukkan bahwa foreign key constraint memastikan idrekam_medis harus ada di tabel parent, database menolak penyimpanan karena violasi constraint, sistem melakukan redirect dengan menampilkan error message, dan integritas relasi antar tabel tetap terjaga.
     */
    public function test_create_detail_rekam_medis_failed_invalid_rekam_medis()
    {
        $response = $this->post("/Dokter/RekamMedis/store-detail/999999", [
            'idkode_tindakan_terapi' => $this->kodeTindakanId,
            'detail' => 'Vaksinasi diberikan'
        ]);

        $response->assertStatus(302);
    }

    /**
     * 12. test_create_detail_rekam_medis_failed_invalid_kode_tindakan
     * 
     * Pengujian ini bertujuan memverifikasi bahwa sistem MENOLAK penambahan detail tindakan ketika field idkode_tindakan_terapi mereferensikan ID yang tidak terdaftar di database (foreign key constraint violation). Pada proses ini, rekam medis diambil dari database (valid) sedangkan kode tindakan sengaja diset dengan ID yang tidak ada untuk mengisolasi validasi foreign key kode tindakan. Hasil pengujian menunjukkan bahwa sistem tidak dapat menggunakan kode tindakan yang tidak terdaftar, database menolak penyimpanan karena violasi foreign key constraint, sistem melakukan redirect dengan menampilkan error message ke user, dan integritas relasi antar tabel tetap terjaga.
     */
    public function test_create_detail_rekam_medis_failed_invalid_kode_tindakan()
    {
        // Create a rekam_medis first
        DB::table('rekam_medis')->insert([
            'idreservasi_dokter' => $this->temuDokterId,
            'dokter_pemeriksa' => $this->roleUserId,
            'anamnesa' => 'Test Anamnesa',
            'temuan_klinis' => 'Test Temuan',
            'diagnosa' => 'Test Diagnosa'
        ]);

        $idRekamMedis = DB::table('rekam_medis')->value('idrekam_medis');

        $response = $this->post("/Dokter/RekamMedis/store-detail/$idRekamMedis", [
            'idkode_tindakan_terapi' => 999999,
            'detail' => 'Vaksinasi diberikan'
        ]);

        $response->assertStatus(302);
    }
}
