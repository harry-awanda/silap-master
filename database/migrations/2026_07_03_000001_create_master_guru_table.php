<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
  public function up(): void {
    Schema::create('guru', function (Blueprint $table) {
      $table->id();
      $table->string('nip', 50)->unique();
      $table->string('nama_lengkap');
      $table->string('tempat_lahir')->nullable();
      $table->date('tanggal_lahir')->nullable();
      $table->string('jenis_kelamin')->nullable();
      $table->text('alamat')->nullable();
      $table->string('kontak')->nullable();
      $table->string('photo')->nullable();
      $table->string('status_master', 40)->default('aktif')->index();
      $table->string('status_reason')->nullable();
      $table->date('status_effective_date')->nullable();
      $table->timestamps();
    });
  }

  public function down(): void {
    Schema::dropIfExists('guru');
  }
};
