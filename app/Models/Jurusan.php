<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Jurusan extends Model
{
    protected $fillable = ['kode', 'nama'];

    public function pendaftarans()
    {
        return $this->hasMany(Pendaftaran::class);
    }
}
