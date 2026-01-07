<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class InvoiceController extends Controller
{
    /**
     * عرض جميع الفواتير
     */
    public function index()
    {
        return Invoice::with(['order', 'customer'])->latest()->get();
    }

    /**
     * إنشاء فاتورة
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'order_id'        => 'required|exists:orders,id',
            'customer_id'     => 'required|exists:customers,id',
            'subtotal'        => 'required|numeric|min:0',
            'tax_rate'        => 'nullable|numeric|min:0',
            'discount_amount' => 'nullable|numeric|min:0',
            'issue_date'      => 'nullable|date',
            'due_date'        => 'nullable|date',
            'payment_terms'   => 'nullable|string|max:100',
            'notes'           => 'nullable|string',
        ]);

        $data['invoice_number'] = 'INV-' . strtoupper(Str::random(8));

        $data['tax_rate'] = $data['tax_rate'] ?? 0.15;
        $data['tax_amount'] = $data['subtotal'] * $data['tax_rate'];

        $data['total_amount'] =
            $data['subtotal'] +
            $data['tax_amount'] -
            ($data['discount_amount'] ?? 0);

        $data['due_amount'] = $data['total_amount'];

        return Invoice::create($data);
    }

    /**
     * عرض فاتورة
     */
    public function show(Invoice $invoice)
    {
        return $invoice->load(['order', 'customer']);
    }

    /**
     * تسجيل الدفع
     */
    public function pay(Request $request, Invoice $invoice)
    {
        $data = $request->validate([
            'paid_amount'    => 'required|numeric|min:0',
            'payment_method' => 'required|in:cash,card,bank_transfer,wallet,online',
        ]);

        $invoice->paid_amount += $data['paid_amount'];
        $invoice->due_amount  = max(0, $invoice->total_amount - $invoice->paid_amount);
        $invoice->payment_method = $data['payment_method'];

        if ($invoice->due_amount == 0) {
            $invoice->status = 'paid';
        }

        $invoice->save();

        return $invoice;
    }

    /**
     * حذف الفاتورة
     */
    public function destroy(Invoice $invoice)
    {
        $invoice->delete();

        return response()->json(['message' => 'تم حذف الفاتورة']);
    }
}