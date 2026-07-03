<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
  public function up(): void {
    Schema::create('siswa', function (Blueprint $table) {
      $table->id();
      $table->string('nis', 30)->unique();
      $table->string('nama_lengkap', 100);
      $table->string('jenis_kelamin')->nullable();
      $table->string('tempat_lahir')->nullable();
      $table->date('tanggal_lahir')->nullable();
      $table->string('agama')->nullable();
      $table->text('alamat')->nullable();
      $table->string('kontak')->nullable();
      $table->string('photo')->nullable();
      $table->string('nama_ayah', 100)->nullable();
      $table->string('pekerjaan_ayah', 100)->nullable();
      $table->string('kontak_ayah', 30)->nullable();
      $table->string('nama_ibu', 100)->nullable();
      $table->string('pekerjaan_ibu', 100)->nullable();
      $table->string('kontak_ibu', 30)->nullable();
      $table->string('nama_wali_murid', 100)->nullable();
      $table->string('kontak_wali', 30)->nullable();
      $table->string('alamat_orangtua')->nullable();
      $table->string('alamat_wali')->nullable();
      $table->string('status_master', 40)->default('aktif')->index();
      $table->string('status_reason')->nullable();
      $table->date('status_effective_date')->nullable();
      $table->timestamps();
    });
  }

  public function down(): void {
    Schema::dropIfExists('siswa');
  }
};
