<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Guru extends Model {
  protected $table = 'guru';

  protected $fillable = [
    'nip',
    'nama_lengkap',
    'tempat_lahir',
    'tanggal_lahir',
    'jenis_kelamin',
    'alamat',
    'kontak',
    'photo',
    'status_master',
    'status_reason',
    'status_effective_date',
  ];

  protected $casts = [
    'tanggal_lahir' => 'date',
    'status_effective_date' => 'date',
  ];

  public const STATUS = ['aktif', 'berhenti', 'pensiun'];
}
