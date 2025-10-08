<?php

namespace App\Models;

use CodeIgniter\Model;

class NeracaModel extends Model
{
    protected $table = 'koperasi_bersama';
    protected $primaryKey = 'id_rek';
    protected $allowedFields = [
        'kode_rek', 'nama_rek',
        'debit_awal', 'kredit_awal',
        'mutasi_debit', 'mutasi_kredit',
        'sisa_debit', 'sisa_kredit'
    ];

    public function getRek($id = false)
    {
        if ($id === false) {
            return $this->findAll();
        }
        return $this->where(['id_rek' => $id])->first();
    }

    public function findData($cari){
        return $this->table('Neraca')->like('nama_rek',$cari);
    }
}
