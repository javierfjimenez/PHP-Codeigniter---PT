<?php

namespace App\Models;

use CodeIgniter\Model;

class VehicleModel extends Model
{
    protected $table      = 'vehicles';
    protected $primaryKey = 'id';

    protected $allowedFields = ['brand', 'model', 'year', 'plate', 'color', 'daily_rate', 'status', 'description'];
    protected $useTimestamps  = true;
    protected $useSoftDeletes = true;

    protected $validationRules = [
        'brand'      => 'required|max_length[80]',
        'model'      => 'required|max_length[80]',
        'year'       => 'required|integer|greater_than[1900]',
        'plate'      => 'required|max_length[20]|is_unique[vehicles.plate,id,{id}]',
        'daily_rate' => 'required|decimal|greater_than[0]',
        'status'     => 'in_list[available,rented,maintenance]',
    ];

    public function getAvailable(): array
    {
        return $this->where('status', 'available')->findAll();
    }

    public function setStatus(int $id, string $status): bool
    {
        return $this->update($id, ['status' => $status]);
    }
}
