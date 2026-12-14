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
        Schema::table('users', function (Blueprint $table) {
            $table->string('foto_profil')->nullable()->after('fakultas');
            $table->string('nim_nip')->nullable()->after('foto_profil');
            $table->string('tempat_lahir')->nullable()->after('nim_nip');
            $table->date('tanggal_lahir')->nullable()->after('tempat_lahir');
            $table->string('jenis_kelamin', 20)->nullable()->after('tanggal_lahir');
            $table->string('program_studi')->nullable()->after('jenis_kelamin');
            $table->string('no_hp', 30)->nullable()->after('program_studi');
            $table->text('alamat')->nullable()->after('no_hp');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'foto_profil',
                'nim_nip',
                'tempat_lahir',
                'tanggal_lahir',
                'jenis_kelamin',
                'program_studi',
                'no_hp',
                'alamat',
            ]);
        });
    }
};
