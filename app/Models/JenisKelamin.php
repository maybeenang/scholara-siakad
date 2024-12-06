<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JenisKelamin extends Model
{
    protected $table = 'jenis_kelamin';

    public function user()
    {
        return $this->hasMany(User::class);
    }
}
