<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PpatList extends Model
{
    protected $table = 'ppat_list';

    protected $fillable = ['nama', 'gelar', 'jenis', 'no_sk', 'kota', 'alamat', 'telp', 'email', 'aktif'];

    protected $casts = [
        'aktif' => 'boolean',
    ];
}
