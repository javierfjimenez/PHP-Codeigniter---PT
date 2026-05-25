<?php

namespace App\Controllers\Web;

use App\Models\RentalModel;
use App\Models\UserModel;
use App\Models\VehicleModel;
use CodeIgniter\Controller;

class WebRentalController extends Controller
{
    public function index()
    {
        $model     = new RentalModel();
        $userRole  = session()->get('user_role');
        $userId    = $userRole === 'admin' ? null : (int) session()->get('user_id');
        $rentals   = $model->getWithDetails($userId);

        return view('rentals/index', ['rentals' => $rentals]);
    }

    public function create()
    {
        $vehicleModel = new VehicleModel();
        $userModel    = new UserModel();
        $vehicles     = $vehicleModel->getAvailable();
        $users        = session()->get('user_role') === 'admin'
            ? $userModel->select('id, name, email')->findAll()
            : [];

        return view('rentals/form', [
            'vehicles'            => $vehicles,
            'users'               => $users,
            'preselected_vehicle' => $this->request->getGet('vehicle_id'),
        ]);
    }

    public function store()
    {
        $rentalModel  = new RentalModel();
        $vehicleModel = new VehicleModel();

        $vehicleId = (int) $this->request->getPost('vehicle_id');
        $startDate = $this->request->getPost('start_date');
        $endDate   = $this->request->getPost('end_date');

        $vehicle = $vehicleModel->find($vehicleId);
        if (!$vehicle || $vehicle['status'] !== 'available') {
            return redirect()->back()->with('error', 'El vehículo no está disponible.');
        }

        if ($startDate >= $endDate) {
            return redirect()->back()->with('error', 'La fecha de fin debe ser posterior al inicio.');
        }

        $userId = session()->get('user_role') === 'admin' && $this->request->getPost('user_id')
            ? (int) $this->request->getPost('user_id')
            : (int) session()->get('user_id');

        $totalCost = $rentalModel->calculateCost($startDate, $endDate, $vehicle['daily_rate']);

        $rentalModel->insert([
            'user_id'    => $userId,
            'vehicle_id' => $vehicleId,
            'start_date' => $startDate,
            'end_date'   => $endDate,
            'status'     => 'active',
            'total_cost' => $totalCost,
            'notes'      => $this->request->getPost('notes'),
        ]);

        $vehicleModel->setStatus($vehicleId, 'rented');

        return redirect()->to('/rentals')->with('success', 'Alquiler creado correctamente.');
    }

    public function returnVehicle(int $id)
    {
        $rentalModel  = new RentalModel();
        $vehicleModel = new VehicleModel();
        $rental       = $rentalModel->find($id);

        if (!$rental || $rental['status'] !== 'active') {
            return redirect()->to('/rentals')->with('error', 'Alquiler no válido.');
        }

        if (session()->get('user_role') !== 'admin' && (int) $rental['user_id'] !== (int) session()->get('user_id')) {
            return redirect()->to('/rentals')->with('error', 'Acceso denegado.');
        }

        $rentalModel->update($id, [
            'status'             => 'completed',
            'actual_return_date' => date('Y-m-d'),
        ]);

        $vehicleModel->setStatus($rental['vehicle_id'], 'available');

        return redirect()->to('/rentals')->with('success', 'Vehículo devuelto correctamente.');
    }

    public function cancel(int $id)
    {
        $rentalModel  = new RentalModel();
        $vehicleModel = new VehicleModel();
        $rental       = $rentalModel->find($id);

        if (!$rental || $rental['status'] !== 'active') {
            return redirect()->to('/rentals')->with('error', 'Alquiler no válido.');
        }

        if (session()->get('user_role') !== 'admin' && (int) $rental['user_id'] !== (int) session()->get('user_id')) {
            return redirect()->to('/rentals')->with('error', 'Acceso denegado.');
        }

        $rentalModel->update($id, ['status' => 'cancelled']);
        $vehicleModel->setStatus($rental['vehicle_id'], 'available');

        return redirect()->to('/rentals')->with('success', 'Alquiler cancelado.');
    }
}
