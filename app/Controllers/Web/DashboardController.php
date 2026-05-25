<?php

namespace App\Controllers\Web;

use App\Models\RentalModel;
use App\Models\UserModel;
use App\Models\VehicleModel;
use CodeIgniter\Controller;

class DashboardController extends Controller
{
    public function index()
    {
        $vehicleModel = new VehicleModel();
        $rentalModel  = new RentalModel();
        $userModel    = new UserModel();

        $data = [
            'total_vehicles'   => $vehicleModel->countAll(),
            'available'        => $vehicleModel->where('status', 'available')->countAllResults(),
            'rented'           => $vehicleModel->where('status', 'rented')->countAllResults(),
            'maintenance'      => $vehicleModel->where('status', 'maintenance')->countAllResults(),
            'total_rentals'    => $rentalModel->countAll(),
            'active_rentals'   => $rentalModel->where('status', 'active')->countAllResults(),
            'total_users'      => $userModel->countAll(),
            'recent_rentals'   => $rentalModel->getWithDetails(null),
        ];

        return view('dashboard/index', $data);
    }
}
