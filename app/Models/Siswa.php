<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Siswa extends Model {
  protected $table = 'siswa';

  protected $fillable = [
    'nis',
    'nama_lengkap',
    'jenis_kelamin',
    'tempat_lahir',
    'tanggal_lahir',
    'agama',
    'alamat',
    'kontak',
    'photo',
    'nama_ayah',
    'pekerjaan_ayah',
    'kontak_ayah',
    'nama_ibu',
    'pekerjaan_ibu',
    'kontak_ibu',
    'nama_wali_murid',
    'kontak_wali',
    'alamat_orangtua',
    'alamat_wali',
    'status_master',
    'status_reason',
    'status_effective_date',
  ];

  protected $casts = [
    'tanggal_lahir' => 'date',
    'status_effective_date' => 'date',
  ];

  public const STATUS = ['aktif', 'pindahan_masuk', 'mengundurkan_diri', 'mutasi_keluar'];
}
