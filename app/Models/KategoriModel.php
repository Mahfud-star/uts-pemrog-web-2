<?php

namespace App\Models;

use CodeIgniter\Model;

class KategoriModel extends Model
{
    protected $table            = 'kategori';
    protected $primaryKey       = 'id_kategori';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = ['nama_kategori'];

    protected $validationRules = [
        'nama_kategori' => 'required|min_length[2]|max_length[50]|is_unique[kategori.nama_kategori,id_kategori,{id_kategori}]',
    ];
}

