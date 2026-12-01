<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('pendaftarans', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->unique()->constrained()->cascadeOnDelete(); // 1 akun = 1 pendaftaran
            $t->foreignId('jurusan_id')->constrained()->restrictOnDelete();
            $t->string('no_daftar', 20)->nullable()->unique();
            $t->string('nama_lengkap', 100);
            $t->char('nisn', 10);
            $t->enum('jenis_kelamin', ['L', 'P']);
            $t->string('tempat_lahir', 50);
            $t->date('tanggal_lahir');
            $t->text('alamat');
            $t->string('asal_sekolah', 100);
            $t->string('nama_ortu', 100);
            $t->string('no_hp', 15);
            $t->string('status', 30)->default('Menunggu Verifikasi');
            $t->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pendaftarans');
    }
};
