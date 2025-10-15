<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Mail\OtpMail;
use App\User;
use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;

final class TwoFAController extends Controller
{
    public function resendOtp(Request $request): JsonResponse
    {
        $userId = session('auth.otp_id');

        $user = User::query()->find($userId ?? null);

        if (!$user) {
            return response()->json(['message' => 'User not found.'], 404);
        }

        if ($user->otp_expiry && now()->lessThanOrEqualTo($user->otp_expiry)) {
            return response()->json([
                'message' => 'OTP has been sent before. Please check your email and spam folders.',
            ], 429);
        }

        $otp = random_int(100000, 999999);
        $otpExpiry = now()->addMinutes(5);

        try {
            $user->update([
                'otp' => $otp,
                'otp_expiry' => $otpExpiry,
            ]);

            Mail::to($user->email)->send(new OtpMail($otp, $user->name, $user->email));

        } catch (Exception $e) {
            return response()->json(['message' => 'Failed to send OTP. Please try again later.'], 500);
        }

        // Respond with success message and the new expiry time
        return response()->json([
            'message' => 'OTP has been resent. Please check your email.',
            'new_otp_expiry' => $otpExpiry->toDateTimeString() // Make sure to format this as needed
        ]);
    }

    public function showOtpForm()
    {
        $userId = session('auth.otp_id');

        $user = User::query()->find($userId ?? null);

        if (!$user) {
            abort(403, 'Unauthorized action.');
        }

        return view('auth.otp', [
            'otpExpiry' => $user ? $user->otp_expiry : null
        ]);
    }

    public function verifyOtp(Request $request)
    {
        $userId = session('auth.otp_id');

        $user = User::query()->find($userId ?? null);

        if ($user && $user->otp === $request->get('otp') && $user->otp_expiry > now()) {
            session()->forget(['auth.otp_id', 'auth.otp_pending']);

            Auth::login($user);

            return redirect()->intended('/admin');
        }

        return back()->withErrors(['otp' => 'OTP is invalid or expired.']);
    }
}
