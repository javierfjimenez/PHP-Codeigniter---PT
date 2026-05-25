<?php

namespace App\Models;

use CodeIgniter\Model;

class RentalModel extends Model
{
    protected $table      = 'rentals';
    protected $primaryKey = 'id';

    protected $allowedFields = [
        'user_id', 'vehicle_id', 'start_date', 'end_date',
        'actual_return_date', 'status', 'total_cost', 'notes',
    ];
    protected $useTimestamps = true;

    protected $validationRules = [
        'user_id'    => 'required|integer',
        'vehicle_id' => 'required|integer',
        'start_date' => 'required|valid_date',
        'end_date'   => 'required|valid_date',
    ];

    public function getWithDetails(?int $userId = null): array
    {
        $builder = $this->db->table('rentals r')
            ->select('r.*, u.name as user_name, u.email as user_email, v.brand, v.model, v.plate')
            ->join('users u', 'u.id = r.user_id')
            ->join('vehicles v', 'v.id = r.vehicle_id')
            ->orderBy('r.created_at', 'DESC');

        if ($userId !== null) {
            $builder->where('r.user_id', $userId);
        }

        return $builder->get()->getResultArray();
    }

    public function getActiveByVehicle(int $vehicleId): ?array
    {
        return $this->where('vehicle_id', $vehicleId)
            ->where('status', 'active')
            ->first();
    }

    public function calculateCost(string $startDate, string $endDate, float $dailyRate): float
    {
        $start = new \DateTime($startDate);
        $end   = new \DateTime($endDate);
        $days  = max(1, $start->diff($end)->days);

        return round($days * $dailyRate, 2);
    }
}
