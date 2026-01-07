<?php

namespace App\Http\Controllers;

use App\Models\Assignment;
use Illuminate\Http\Request;

class AssignmentController extends Controller
{
    /**
     * عرض جميع الإسنادات
     */
    public function index()
    {
        return Assignment::with(['order', 'technician', 'assignedBy'])->get();
    }

    /**
     * إنشاء إسناد جديد
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'order_id'        => 'required|exists:orders,id',
            'user_id'         => 'required|exists:users,id',
            'assignment_type' => 'required|in:auto,manual',
            'assigned_by'     => 'nullable|exists:users,id',
            'priority'        => 'nullable|in:low,medium,high,urgent',
            'distance_km'     => 'nullable|numeric|min:0',
            'estimated_minutes' => 'nullable|integer|min:0',
            'notes'           => 'nullable|string',
        ]);

        return Assignment::create($data);
    }

    /**
     * عرض إسناد واحد
     */
    public function show(Assignment $assignment)
    {
        return $assignment->load(['order', 'technician', 'assignedBy']);
    }

    /**
     * تحديث حالة الإسناد
     */
    public function update(Request $request, Assignment $assignment)
    {
        $data = $request->validate([
            'status' => 'sometimes|in:pending,accepted,rejected,cancelled,in_progress,completed',
            'actual_minutes' => 'nullable|integer|min:0',
            'rejection_reason' => 'nullable|string',
            'notes' => 'nullable|string',
            'started_at' => 'nullable|date',
            'completed_at' => 'nullable|date',
        ]);

        $assignment->update($data);

        return $assignment->fresh();
    }

    /**
     * حذف الإسناد
     */
    public function destroy(Assignment $assignment)
    {
        $assignment->delete();

        return response()->json([
            'message' => 'تم حذف الإسناد بنجاح'
        ]);
    }
}