<?php

namespace Tests\Feature;

use App\Http\Controllers\Admin\Pet_Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Tests\TestCase;

class RegistrasiPasienTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        $this->createTestingTables();
    }

    protected function createTestingTables(): void
    {
        Schema::dropIfExists('pet');
        Schema::dropIfExists('ras_hewan');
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

        Schema::create('ras_hewan', function (Blueprint $table) {
            $table->increments('idras_hewan');
            $table->string('nama_ras');
            $table->integer('idjenis_hewan')->nullable();
            $table->timestamp('deleted_at')->nullable();
            $table->integer('deleted_by')->nullable();
        });

        Schema::create('pet', function (Blueprint $table) {
            $table->increments('idpet');
            $table->string('nama');
            $table->date('tanggal_lahir');
            $table->string('warna_tanda', 45);
            $table->string('jenis_kelamin', 1);
            $table->integer('idpemilik');
            $table->integer('idras_hewan');
            $table->timestamp('deleted_at')->nullable();
            $table->integer('deleted_by')->nullable();
        });
    }

    protected function createPemilikAndRas(): array
    {
        $iduser = DB::table('user')->insertGetId([
            'nama' => 'Pemilik Satu',
            'email' => 'pemilik.satu@example.com',
            'password' => 'secret',
        ]);

        $idpemilik = DB::table('pemilik')->insertGetId([
            'iduser' => $iduser,
            'no_wa' => '081311111111',
            'alamat' => 'Alamat Pemilik',
        ]);

        $idrasHewan = DB::table('ras_hewan')->insertGetId([
            'nama_ras' => 'Persia',
            'idjenis_hewan' => 1,
        ]);

        return [$idpemilik, $idrasHewan];
    }

    // TEST 1: Registrasi Pasien Berhasil
    public function test_registrasi_pasien_berhasil(): void
    {
        [$idpemilik, $idrasHewan] = $this->createPemilikAndRas();

        $request = Request::create('/dummy', 'POST', [
            'nama' => 'Milo',
            'tanggal_lahir' => '2022-05-10',
            'warna_tanda' => 'Putih Coklat',
            'jenis_kelamin' => 'J',
            'idpemilik' => $idpemilik,
            'idras_hewan' => $idrasHewan,
        ]);

        $response = (new Pet_Controller())->store_pet($request);

        $this->assertSame(route('Admin.Pet.daftar-pet'), $response->getTargetUrl());
        $this->assertDatabaseHas('pet', [
            'nama' => 'Milo',
            'tanggal_lahir' => '2022-05-10',
            'warna_tanda' => 'Putih Coklat',
            'jenis_kelamin' => 'J',
            'idpemilik' => $idpemilik,
            'idras_hewan' => $idrasHewan,
        ]);
    }

    // TEST 2: Validasi Nama Terlalu Pendek
    public function test_validasi_registrasi_pasien_gagal_jika_nama_terlalu_pendek(): void
    {
        [$idpemilik, $idrasHewan] = $this->createPemilikAndRas();

        $request = Request::create('/dummy', 'POST', [
            'nama' => 'Mi',
            'tanggal_lahir' => '2022-05-10',
            'warna_tanda' => 'Putih Coklat',
            'jenis_kelamin' => 'J',
            'idpemilik' => $idpemilik,
            'idras_hewan' => $idrasHewan,
        ]);

        $this->expectException(\Illuminate\Validation\ValidationException::class);
        (new Pet_Controller())->store_pet($request);
    }

    // TEST 3: Validasi Pemilik Tidak Valid
    public function test_validasi_registrasi_pasien_gagal_jika_pemilik_tidak_valid(): void
    {
        [, $idrasHewan] = $this->createPemilikAndRas();

        $request = Request::create('/dummy', 'POST', [
            'nama' => 'Milo',
            'tanggal_lahir' => '2022-05-10',
            'warna_tanda' => 'Putih Coklat',
            'jenis_kelamin' => 'J',
            'idpemilik' => 999999,
            'idras_hewan' => $idrasHewan,
        ]);

        $this->expectException(\Illuminate\Validation\ValidationException::class);
        (new Pet_Controller())->store_pet($request);
    }

    // TEST 4: Validasi Jenis Kelamin Tidak Valid
    public function test_validasi_registrasi_pasien_gagal_jika_jenis_kelamin_bukan_j_atau_b(): void
    {
        [$idpemilik, $idrasHewan] = $this->createPemilikAndRas();

        $request = Request::create('/dummy', 'POST', [
            'nama' => 'Milo',
            'tanggal_lahir' => '2022-05-10',
            'warna_tanda' => 'Putih Coklat',
            'jenis_kelamin' => 'X',
            'idpemilik' => $idpemilik,
            'idras_hewan' => $idrasHewan,
        ]);

        $this->expectException(\Illuminate\Validation\ValidationException::class);
        (new Pet_Controller())->store_pet($request);
    }
}
