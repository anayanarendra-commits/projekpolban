<?php

namespace App\Models;

use CodeIgniter\Model;

class ModelTempat extends Model
{
    protected $table = 'tempat';
    protected $primaryKey = 'id_tempat';

    protected $allowedFields = [
        'nama_tempat',
        'lokasi',
        'deskripsi'
    ];
}