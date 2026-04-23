<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Create role table
        Schema::create('role', function (Blueprint $table) {
            $table->id('idrole');
            $table->string('nama_role', 100)->nullable();
        });

        // Create user table (extend laravel users)
        if (!Schema::hasTable('user')) {
            Schema::create('user', function (Blueprint $table) {
                $table->id('iduser');
                $table->string('name');
                $table->string('email')->unique();
                $table->timestamp('email_verified_at')->nullable();
                $table->string('password');
                $table->rememberToken();
                $table->timestamps();
            });
        }

        // Create role_user table
        Schema::create('role_user', function (Blueprint $table) {
            $table->id('idrole_user');
            $table->unsignedBigInteger('iduser');
            $table->unsignedBigInteger('idrole');
            $table->tinyInteger('status')->default(1);
            
            $table->foreign('iduser')->references('iduser')->on('user');
            $table->foreign('idrole')->references('idrole')->on('role');
        });

        // Create jenis_hewan table
        Schema::create('jenis_hewan', function (Blueprint $table) {
            $table->id('idjenis_hewan');
            $table->string('nama_jenis_hewan', 100)->nullable();
            $table->softDeletes();
            $table->unsignedBigInteger('deleted_by')->nullable();
        });

        // Create ras_hewan table
        Schema::create('ras_hewan', function (Blueprint $table) {
            $table->id('idras_hewan');
            $table->string('nama_ras', 100)->nullable();
            $table->unsignedBigInteger('idjenis_hewan');
            $table->softDeletes();
            $table->unsignedBigInteger('deleted_by')->nullable();
            
            $table->foreign('idjenis_hewan')->references('idjenis_hewan')->on('jenis_hewan');
        });

        // Create pemilik table
        Schema::create('pemilik', function (Blueprint $table) {
            $table->id('idpemilik');
            $table->string('no_wa', 45)->nullable();
            $table->string('alamat', 100)->nullable();
            $table->unsignedBigInteger('iduser');
            $table->softDeletes();
            $table->unsignedBigInteger('deleted_by')->nullable();
            
            $table->foreign('iduser')->references('iduser')->on('user');
        });

        // Create pet table
        Schema::create('pet', function (Blueprint $table) {
            $table->id('idpet');
            $table->string('nama', 100)->nullable();
            $table->date('tanggal_lahir')->nullable();
            $table->string('warna_tanda', 45)->nullable();
            $table->char('jenis_kelamin', 1)->nullable();
            $table->unsignedBigInteger('idpemilik');
            $table->unsignedBigInteger('idras_hewan');
            $table->timestamp('created_at')->nullable();
            $table->timestamp('updated_at')->nullable();
            $table->softDeletes();
            $table->unsignedBigInteger('deleted_by')->nullable();
            
            $table->foreign('idpemilik')->references('idpemilik')->on('pemilik');
            $table->foreign('idras_hewan')->references('idras_hewan')->on('ras_hewan');
        });

        // Create temu_dokter table
        Schema::create('temu_dokter', function (Blueprint $table) {
            $table->id('idreservasi_dokter');
            $table->integer('no_urut')->nullable();
            $table->timestamp('waktu_daftar')->nullable();
            $table->char('status', 1)->default('W');
            $table->unsignedBigInteger('idpet');
            $table->unsignedBigInteger('idrole_user');
            $table->timestamp('created_at')->nullable();
            $table->timestamp('updated_at')->nullable();
            $table->softDeletes();
            $table->unsignedBigInteger('deleted_by')->nullable();
            
            $table->foreign('idpet')->references('idpet')->on('pet')->restrictOnDelete();
            $table->foreign('idrole_user')->references('idrole_user')->on('role_user')->restrictOnDelete();
        });

        // Create kategori table
        Schema::create('kategori', function (Blueprint $table) {
            $table->id('idkategori');
            $table->string('nama_kategori', 100)->nullable();
            $table->softDeletes();
            $table->unsignedBigInteger('deleted_by')->nullable();
        });

        // Create kategori_klinis table
        Schema::create('kategori_klinis', function (Blueprint $table) {
            $table->id('idkategori_klinis');
            $table->string('nama_kategori_klinis', 50)->nullable();
            $table->softDeletes();
            $table->unsignedBigInteger('deleted_by')->nullable();
        });

        // Create kode_tindakan_terapi table
        Schema::create('kode_tindakan_terapi', function (Blueprint $table) {
            $table->id('idkode_tindakan_terapi');
            $table->string('kode', 5)->nullable();
            $table->string('deskripsi_tindakan_terapi', 1000)->nullable();
            $table->unsignedBigInteger('idkategori');
            $table->unsignedBigInteger('idkategori_klinis');
            $table->softDeletes();
            $table->unsignedBigInteger('deleted_by')->nullable();
            
            $table->foreign('idkategori')->references('idkategori')->on('kategori');
            $table->foreign('idkategori_klinis')->references('idkategori_klinis')->on('kategori_klinis');
        });

        // Create rekam_medis table
        Schema::create('rekam_medis', function (Blueprint $table) {
            $table->id('idrekam_medis');
            $table->timestamp('created_at')->nullable();
            $table->string('anamnesa', 1000)->nullable();
            $table->string('temuan_klinis', 1000)->nullable();
            $table->string('diagnosa', 1000)->nullable();
            $table->unsignedBigInteger('dokter_pemeriksa');
            $table->unsignedBigInteger('idreservasi_dokter')->nullable();
            $table->softDeletes();
            $table->unsignedBigInteger('deleted_by')->nullable();
            
            $table->foreign('dokter_pemeriksa')->references('idrole_user')->on('role_user');
            $table->foreign('idreservasi_dokter')->references('idreservasi_dokter')->on('temu_dokter');
        });

        // Create detail_rekam_medis table
        Schema::create('detail_rekam_medis', function (Blueprint $table) {
            $table->id('iddetail_rekam_medis');
            $table->unsignedBigInteger('idrekam_medis');
            $table->unsignedBigInteger('idkode_tindakan_terapi');
            $table->string('detail', 1000)->nullable();
            $table->softDeletes();
            $table->unsignedBigInteger('deleted_by')->nullable();
            
            $table->foreign('idrekam_medis')->references('idrekam_medis')->on('rekam_medis');
            $table->foreign('idkode_tindakan_terapi')->references('idkode_tindakan_terapi')->on('kode_tindakan_terapi');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('detail_rekam_medis');
        Schema::dropIfExists('rekam_medis');
        Schema::dropIfExists('kode_tindakan_terapi');
        Schema::dropIfExists('kategori_klinis');
        Schema::dropIfExists('kategori');
        Schema::dropIfExists('temu_dokter');
        Schema::dropIfExists('pet');
        Schema::dropIfExists('pemilik');
        Schema::dropIfExists('ras_hewan');
        Schema::dropIfExists('jenis_hewan');
        Schema::dropIfExists('role_user');
        Schema::dropIfExists('role');
        Schema::dropIfExists('user');
    }
};
