<?php

namespace App\Models;

use CodeIgniter\Model;

class SupplierModel extends Model
{
    protected $table            = 'supplier';
    protected $primaryKey       = 'id_supplier';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = ['nama_supplier', 'telepon', 'alamat'];

    protected $validationRules = [
        'nama_supplier' => 'required|min_length[3]|max_length[100]',
    ];
}

