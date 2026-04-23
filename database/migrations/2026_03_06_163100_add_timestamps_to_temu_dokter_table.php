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
        if (Schema::hasTable('temu_dokter')) {
            Schema::table('temu_dokter', function (Blueprint $table) {
                if (!Schema::hasColumn('temu_dokter', 'created_at')) {
                    $table->timestamp('created_at')->nullable()->after('idrole_user');
                }
                if (!Schema::hasColumn('temu_dokter', 'updated_at')) {
                    $table->timestamp('updated_at')->nullable()->after('created_at');
                }
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('temu_dokter', function (Blueprint $table) {
            $table->dropColumn(['created_at', 'updated_at']);
        });
    }
};
