<?php

namespace App\Http\Controllers;

use App\Models\OrderService;
use Illuminate\Http\Request;

class OrderServiceController extends Controller
{
    /**
     * عرض جميع خدمات الطلبات
     */
    public function index()
    {
        return OrderService::with(['order', 'service'])->get();
    }

    /**
     * إضافة خدمة إلى طلب
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'order_id'   => 'required|exists:orders,id',
            'service_id' => 'required|exists:services,id',
            'quantity'   => 'required|integer|min:1',
            'unit_price' => 'required|numeric|min:0',
            'notes'      => 'nullable|string',
        ]);

        return OrderService::create($data);
    }

    /**
     * عرض خدمة واحدة داخل الطلب
     */
    public function show(OrderService $orderService)
    {
        return $orderService->load(['order', 'service']);
    }

    /**
     * تحديث خدمة الطلب
     */
    public function update(Request $request, OrderService $orderService)
    {
        $data = $request->validate([
            'quantity'   => 'sometimes|integer|min:1',
            'unit_price' => 'sometimes|numeric|min:0',
            'notes'      => 'nullable|string',
        ]);

        $orderService->update($data);

        return $orderService->fresh();
    }

    /**
     * حذف خدمة من الطلب
     */
    public function destroy(OrderService $orderService)
    {
        $orderService->delete();

        return response()->json([
            'message' => 'تم حذف الخدمة من الطلب بنجاح'
        ]);
    }
}