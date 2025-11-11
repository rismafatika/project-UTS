<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
   protected $fillable = [
        'nim',
        'nama_lengkap',
        'email',
        'no_hp',
        'jurusan',
        'semester',
        'ipk',
        'status',
    ]; //
}
