<?php

namespace App\Models;

use CodeIgniter\Model;

class MatakuliahModel extends Model
{
    protected $table = 'matakuliah';
    protected $primaryKey = 'id';

    protected $useAutoIncrement = true;
    protected $allowedFields = ['kode_mk', 'nama_mk', 'semester', 'sks'];
    protected $useTimestamps = false;
    protected $returnType = 'object';

    public function getMatakuliahPaginated($perPage = 10)
    {
        return $this->paginate($perPage, 'matakuliah');
    }

    public function getTotalMatakuliah()
    {
        return $this->countAll();
    }

    public function getMatakuliah($id = null)
    {
        if ($id === null) {
            return $this->findAll();
        }

        return $this->where(['id' => $id])->first();
    }
}