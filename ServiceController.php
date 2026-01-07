<?php

namespace App\Http\Controllers;

use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ServiceController extends Controller
{
    // عرض جميع الخدمات
    public function index()
    {
        return response()->json(
            Service::with('user')->latest()->get()
        );
    }

    // إنشاء خدمة جديدة
    public function store(Request $request)
    {
        $data = $request->validate([
            'name'               => 'required|string|max:100',
            'service_type'       => 'required|string|max:50',
            'base_price'         => 'required|numeric|min:0',
            'estimated_duration' => 'required|integer|min:1',
            'description'        => 'nullable|string',
            'requirements'       => 'nullable|array',
            'is_available'       => 'boolean',
            'category'           => 'nullable|string|max:50',
        ]);

        $data['user_id'] = Auth::id();

        $service = Service::create($data);

        return response()->json([
            'message' => 'Service created successfully',
            'data'    => $service
        ], 201);
    }

    // عرض خدمة واحدة
    public function show(Service $service)
    {
        return response()->json(
            $service->load('user')
        );
    }

    // تحديث خدمة
    public function update(Request $request, Service $service)
    {
        $this->authorize('update', $service);

        $data = $request->validate([
            'name'               => 'sometimes|string|max:100',
            'service_type'       => 'sometimes|string|max:50',
            'base_price'         => 'sometimes|numeric|min:0',
            'estimated_duration' => 'sometimes|integer|min:1',
            'description'        => 'nullable|string',
            'requirements'       => 'nullable|array',
            'is_available'       => 'boolean',
            'category'           => 'nullable|string|max:50',
        ]);

        $service->update($data);

        return response()->json([
            'message' => 'Service updated successfully',
            'data'    => $service
        ]);
    }

    // حذف خدمة
    public function destroy(Service $service)
    {
        $this->authorize('delete', $service);

        $service->delete();

        return response()->json([
            'message' => 'Service deleted successfully'
        ]);
    }
}