<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PaymentController extends Controller
{
    public function index()
    {
        return Payment::with([
            'order',
            'invoice',
            'customer',
            'collector',
            'branch'
        ])->latest()->get();
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'order_id'        => 'required|exists:orders,id',
            'invoice_id'      => 'nullable|exists:invoices,id',
            'customer_id'     => 'required|exists:customers,id',
            'branch_id'       => 'required|exists:branches,id',
            'amount'          => 'required|numeric|min:0.01',
            'payment_method'  => 'required',
            'payment_gateway' => 'nullable|string',
            'notes'           => 'nullable|string',
        ]);

        $data['payment_number'] = 'PAY-' . strtoupper(Str::random(10));
        $data['collected_by'] = auth()->id();
        $data['payment_status'] = 'completed';

        return Payment::create($data);
    }

    public function show(Payment $payment)
    {
        return $payment->load([
            'order',
            'invoice',
            'customer',
            'collector',
            'branch'
        ]);
    }

    public function refund(Request $request, Payment $payment)
    {
        $data = $request->validate([
            'amount' => 'required|numeric|min:0.01',
        ]);

        $payment->refunded_amount += $data['amount'];

        if ($payment->refunded_amount >= $payment->amount) {
            $payment->payment_status = 'refunded';
        } else {
            $payment->payment_status = 'partially_refunded';
        }

        $payment->save();

        return $payment;
    }
}