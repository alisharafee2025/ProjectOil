<?php

namespace App\Http\Controllers;

use App\Models\Car;
use Illuminate\Http\Request;

class CarController extends Controller
{
    /**
     * عرض جميع السيارات
     */
    public function index()
    {
        return Car::with(['branch', 'customer'])->get();
    }

    /**
     * إنشاء سيارة جديدة
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'branch_id'         => 'required|exists:branches,id',
            'customer_id'       => 'nullable|exists:users,id',
            'brand'             => 'required|string|max:50',
            'model'             => 'required|string|max:50',
            'plate_number'      => 'required|string|max:20|unique:cars,plate_number',
            'manufacture_year'  => 'required|integer|min:1980|max:' . date('Y'),
            'car_type'          => 'required|in:sedan,suv,truck,van,luxury,sports',
            'engine_capacity'   => 'nullable|string|max:20',
            'odometer_reading'  => 'nullable|integer',
            'last_service_date' => 'nullable|date',
            'notes'             => 'nullable|string',
        ]);

        return Car::create($data);
    }

    /**
     * عرض سيارة واحدة
     */
    public function show(Car $car)
    {
        return $car->load(['branch', 'customer', 'serviceOrders']);
    }

    /**
     * تحديث بيانات السيارة
     */
    public function update(Request $request, Car $car)
    {
        $data = $request->validate([
            'branch_id'         => 'sometimes|exists:branches,id',
            'customer_id'       => 'nullable|exists:users,id',
            'brand'             => 'sometimes|string|max:50',
            'model'             => 'sometimes|string|max:50',
            'plate_number'      => 'sometimes|string|max:20|unique:cars,plate_number,' . $car->id,
            'manufacture_year'  => 'sometimes|integer|min:1980|max:' . date('Y'),
            'car_type'          => 'sometimes|in:sedan,suv,truck,van,luxury,sports',
            'engine_capacity'   => 'nullable|string|max:20',
            'odometer_reading'  => 'nullable|integer',
            'last_service_date' => 'nullable|date',
            'notes'             => 'nullable|string',
        ]);

        $car->update($data);

        return $car;
    }

    /**
     * حذف السيارة
     */
    public function destroy(Car $car)
    {
        $car->delete();

        return response()->json([
            'message' => 'تم حذف السيارة بنجاح'
        ]);
    }
}