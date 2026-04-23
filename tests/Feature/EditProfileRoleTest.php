<?php

namespace Tests\Feature;

use App\Http\Controllers\Admin\Dokter_Controller;
use App\Http\Controllers\Admin\Pemilik_Controller;
use App\Http\Controllers\Admin\Perawat_Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Tests\TestCase;

class EditProfileRoleTest extends TestCase
{

    protected function setUp(): void
    {
        parent::setUp();
        $this->createTestingTables();
    }

    protected function createTestingTables(): void
    {
        Schema::dropIfExists('dokter');
        Schema::dropIfExists('perawat');
        Schema::dropIfExists('pemilik');
        Schema::dropIfExists('user');

        Schema::create('user', function (Blueprint $table) {
            $table->increments('iduser');
            $table->string('nama');
            $table->string('email')->unique();
            $table->string('password')->nullable();
            $table->timestamp('created_at')->nullable();
            $table->timestamp('updated_at')->nullable();
            $table->timestamp('deleted_at')->nullable();
            $table->integer('deleted_by')->nullable();
        });

        Schema::create('dokter', function (Blueprint $table) {
            $table->increments('iddokter');
            $table->integer('iduser');
            $table->string('no_hp');
            $table->string('jenis_kelamin', 1);
            $table->string('bidang_dokter');
            $table->string('alamat');
            $table->timestamp('deleted_at')->nullable();
            $table->integer('deleted_by')->nullable();
        });

        Schema::create('perawat', function (Blueprint $table) {
            $table->increments('idperawat');
            $table->integer('iduser');
            $table->string('no_hp');
            $table->string('jenis_kelamin', 1);
            $table->string('pendidikan');
            $table->string('alamat');
            $table->timestamp('deleted_at')->nullable();
            $table->integer('deleted_by')->nullable();
        });

        Schema::create('pemilik', function (Blueprint $table) {
            $table->increments('idpemilik');
            $table->integer('iduser');
            $table->string('no_wa');
            $table->string('alamat');
            $table->timestamp('created_at')->nullable();
            $table->timestamp('updated_at')->nullable();
            $table->timestamp('deleted_at')->nullable();
            $table->integer('deleted_by')->nullable();
        });
    }

    // ===== ROLE: DOKTER =====
    public function test_edit_profil_dokter_berhasil(): void
    {
        $iduser = DB::table('user')->insertGetId([
            'nama' => 'dokter lama',
            'email' => 'dokter.lama@example.com',
            'password' => 'secret',
        ]);

        DB::table('dokter')->insert([
            'iduser' => $iduser,
            'no_hp' => '081234567890',
            'jenis_kelamin' => 'L',
            'bidang_dokter' => 'Bedah',
            'alamat' => 'Alamat Lama',
        ]);

        $request = Request::create('/dummy', 'PUT', [
            'nama' => 'dOkteR barU',
            'email' => 'dokter.baru@example.com',
            'no_hp' => '081234567899',
            'jenis_kelamin' => 'P',
            'bidang_dokter' => 'Penyakit Dalam',
            'alamat' => 'Alamat Dokter Baru',
        ]);

        $response = (new Dokter_Controller())->save_dokter($request, $iduser);

        $this->assertSame(route('Admin.Dokter.daftar-dokter'), $response->getTargetUrl());
        $this->assertDatabaseHas('user', [
            'iduser' => $iduser,
            'nama' => 'Dokter Baru',
            'email' => 'dokter.baru@example.com',
        ]);
        $this->assertDatabaseHas('dokter', [
            'iduser' => $iduser,
            'no_hp' => '081234567899',
            'jenis_kelamin' => 'P',
            'bidang_dokter' => 'Penyakit Dalam',
            'alamat' => 'Alamat Dokter Baru',
        ]);
    }

    public function test_validasi_edit_dokter_gagal_jika_email_sudah_digunakan(): void
    {
        $iduser = DB::table('user')->insertGetId([
            'nama' => 'Dokter Satu',
            'email' => 'dokter.satu@example.com',
            'password' => 'secret',
        ]);

        DB::table('user')->insert([
            'nama' => 'User Lain',
            'email' => 'duplikat@example.com',
            'password' => 'secret',
        ]);

        DB::table('dokter')->insert([
            'iduser' => $iduser,
            'no_hp' => '081200000001',
            'jenis_kelamin' => 'L',
            'bidang_dokter' => 'Umum',
            'alamat' => 'Alamat Awal',
        ]);

        $request = Request::create('/dummy', 'PUT', [
            'nama' => 'Dokter Satu',
            'email' => 'duplikat@example.com',
            'no_hp' => '081200000001',
            'jenis_kelamin' => 'L',
            'bidang_dokter' => 'Umum',
            'alamat' => 'Alamat Awal',
        ]);

        $this->expectException(\Illuminate\Validation\ValidationException::class);
        (new Dokter_Controller())->save_dokter($request, $iduser);
    }

    // ===== ROLE: PERAWAT =====
    public function test_edit_profil_perawat_berhasil(): void
    {
        $iduser = DB::table('user')->insertGetId([
            'nama' => 'perawat lama',
            'email' => 'perawat.lama@example.com',
            'password' => 'secret',
        ]);

        DB::table('perawat')->insert([
            'iduser' => $iduser,
            'no_hp' => '081211111111',
            'jenis_kelamin' => 'L',
            'pendidikan' => 'D3',
            'alamat' => 'Alamat Lama',
        ]);

        $request = Request::create('/dummy', 'PUT', [
            'nama' => 'peRawaT baru',
            'email' => 'perawat.baru@example.com',
            'no_hp' => '081299999999',
            'jenis_kelamin' => 'P',
            'pendidikan' => 'S1 Keperawatan',
            'alamat' => 'Alamat Perawat Baru',
        ]);

        $response = (new Perawat_Controller())->save_perawat($request, $iduser);

        $this->assertSame(route('Admin.Perawat.daftar-perawat'), $response->getTargetUrl());
        $this->assertDatabaseHas('user', [
            'iduser' => $iduser,
            'nama' => 'Perawat Baru',
            'email' => 'perawat.baru@example.com',
        ]);
        $this->assertDatabaseHas('perawat', [
            'iduser' => $iduser,
            'no_hp' => '081299999999',
            'jenis_kelamin' => 'P',
            'pendidikan' => 'S1 Keperawatan',
            'alamat' => 'Alamat Perawat Baru',
        ]);
    }

    public function test_validasi_edit_perawat_gagal_jika_no_hp_tidak_valid(): void
    {
        $iduser = DB::table('user')->insertGetId([
            'nama' => 'Perawat Satu',
            'email' => 'perawat.satu@example.com',
            'password' => 'secret',
        ]);

        DB::table('perawat')->insert([
            'iduser' => $iduser,
            'no_hp' => '081233333333',
            'jenis_kelamin' => 'P',
            'pendidikan' => 'D3',
            'alamat' => 'Alamat Awal',
        ]);

        $request = Request::create('/dummy', 'PUT', [
            'nama' => 'Perawat Satu',
            'email' => 'perawat.satu@example.com',
            'no_hp' => 'abc123',
            'jenis_kelamin' => 'P',
            'pendidikan' => 'D3',
            'alamat' => 'Alamat Awal',
        ]);

        $this->expectException(\Illuminate\Validation\ValidationException::class);
        (new Perawat_Controller())->save_perawat($request, $iduser);
    }

    // ===== ROLE: PEMILIK =====
    public function test_edit_profil_pemilik_berhasil(): void
    {
        $iduser = DB::table('user')->insertGetId([
            'nama' => 'pemilik lama',
            'email' => 'pemilik.lama@example.com',
            'password' => 'secret',
        ]);

        DB::table('pemilik')->insert([
            'iduser' => $iduser,
            'no_wa' => '081300000000',
            'alamat' => 'Alamat Lama',
        ]);

        $request = Request::create('/dummy', 'PUT', [
            'nama' => 'peMILI k baru',
            'email' => 'pemilik.baru@example.com',
            'no_wa' => '081377777777',
            'alamat' => 'Alamat Pemilik Baru',
        ]);

        $response = (new Pemilik_Controller())->save_pemilik($request, $iduser);

        $this->assertSame(route('Admin.Pemilik.daftar-pemilik'), $response->getTargetUrl());
        $this->assertDatabaseHas('user', [
            'iduser' => $iduser,
            'nama' => 'Pemili K Baru',
            'email' => 'pemilik.baru@example.com',
        ]);
        $this->assertDatabaseHas('pemilik', [
            'iduser' => $iduser,
            'no_wa' => '081377777777',
            'alamat' => 'Alamat Pemilik Baru',
        ]);
    }

    public function test_validasi_edit_pemilik_gagal_jika_alamat_kosong(): void
    {
        $iduser = DB::table('user')->insertGetId([
            'nama' => 'Pemilik Satu',
            'email' => 'pemilik.satu@example.com',
            'password' => 'secret',
        ]);

        DB::table('pemilik')->insert([
            'iduser' => $iduser,
            'no_wa' => '081344444444',
            'alamat' => 'Alamat Awal',
        ]);

        $request = Request::create('/dummy', 'PUT', [
            'nama' => 'Pemilik Satu',
            'email' => 'pemilik.satu@example.com',
            'no_wa' => '081344444444',
            'alamat' => '',
        ]);

        $this->expectException(\Illuminate\Validation\ValidationException::class);
        (new Pemilik_Controller())->save_pemilik($request, $iduser);
    }

    // ===== LINTAS ROLE =====
    public function test_format_nama_diterapkan_pada_semua_role(): void
    {
        $dokterUser = DB::table('user')->insertGetId([
            'nama' => 'Dokter Lama',
            'email' => 'dokter.format@example.com',
            'password' => 'secret',
        ]);
        DB::table('dokter')->insert([
            'iduser' => $dokterUser,
            'no_hp' => '081255555551',
            'jenis_kelamin' => 'L',
            'bidang_dokter' => 'Umum',
            'alamat' => 'Alamat',
        ]);

        $perawatUser = DB::table('user')->insertGetId([
            'nama' => 'Perawat Lama',
            'email' => 'perawat.format@example.com',
            'password' => 'secret',
        ]);
        DB::table('perawat')->insert([
            'iduser' => $perawatUser,
            'no_hp' => '081255555552',
            'jenis_kelamin' => 'P',
            'pendidikan' => 'D3',
            'alamat' => 'Alamat',
        ]);

        $pemilikUser = DB::table('user')->insertGetId([
            'nama' => 'Pemilik Lama',
            'email' => 'pemilik.format@example.com',
            'password' => 'secret',
        ]);
        DB::table('pemilik')->insert([
            'iduser' => $pemilikUser,
            'no_wa' => '081255555553',
            'alamat' => 'Alamat',
        ]);

        (new Dokter_Controller())->save_dokter(Request::create('/dummy', 'PUT', [
            'nama' => '   dOkteR   foRMat   ',
            'email' => 'dokter.format@example.com',
            'no_hp' => '081255555551',
            'jenis_kelamin' => 'L',
            'bidang_dokter' => 'Umum',
            'alamat' => 'Alamat',
        ]), $dokterUser);

        (new Perawat_Controller())->save_perawat(Request::create('/dummy', 'PUT', [
            'nama' => '   perAWAT   foRMat   ',
            'email' => 'perawat.format@example.com',
            'no_hp' => '081255555552',
            'jenis_kelamin' => 'P',
            'pendidikan' => 'D3',
            'alamat' => 'Alamat',
        ]), $perawatUser);

        (new Pemilik_Controller())->save_pemilik(Request::create('/dummy', 'PUT', [
            'nama' => '   peMilik   foRMat   ',
            'email' => 'pemilik.format@example.com',
            'no_wa' => '081255555553',
            'alamat' => 'Alamat Pemilik',
        ]), $pemilikUser);

        $this->assertDatabaseHas('user', ['iduser' => $dokterUser, 'nama' => 'Dokter Format']);
        $this->assertDatabaseHas('user', ['iduser' => $perawatUser, 'nama' => 'Perawat Format']);
        $this->assertDatabaseHas('user', ['iduser' => $pemilikUser, 'nama' => 'Pemilik Format']);
    }
}
