<?php
namespace App\Http\Controllers;

use App\Models\OtpCode;
use Illuminate\Http\Request;

class OtpCodeController extends Controller
{
    /** إرسال OTP */
    public function store(Request $request)
    {
        $data = $request->validate([
            'phone_number' => 'required|string|max:20',
            'email' => 'nullable|email',
            'otp_type' => 'required|in:registration,login,password_reset,phone_verification,email_verification,transaction_verification',
            'user_id' => 'nullable|exists:users,id',
            'customer_id' => 'nullable|exists:customers,id',
        ]);

        $otp = OtpCode::create([
            ...$data,
            'code' => rand(100000, 999999),
            'expires_at' => now()->addMinutes(5),
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        // هنا ترسل SMS أو Email
        // Notification / SMS Service

        return response()->json([
            'message' => 'OTP sent successfully',
            'expires_at' => $otp->expires_at,
        ]);
    }

    /** التحقق من OTP */
    public function verify(Request $request)
    {
        $data = $request->validate([
            'phone_number' => 'required|string',
            'otp_type' => 'required|string',
            'code' => 'required|string',
        ]);

        $otp = OtpCode::where('phone_number', $data['phone_number'])
            ->where('otp_type', $data['otp_type'])
            ->where('status', 'pending')
            ->latest()
            ->first();

        if (!$otp) {
            return response()->json(['message' => 'OTP not found'], 404);
        }

        if ($otp->isExpired()) {
            $otp->markExpired();
            return response()->json(['message' => 'OTP expired'], 422);
        }

        if (!$otp->canAttempt()) {
            return response()->json(['message' => 'Maximum attempts reached'], 423);
        }

        if ($otp->code !== $data['code']) {
            $otp->incrementAttempts();
            return response()->json(['message' => 'Invalid OTP'], 422);
        }

        $otp->markVerified();

        return response()->json([
            'message' => 'OTP verified successfully',
        ]);
    }
}