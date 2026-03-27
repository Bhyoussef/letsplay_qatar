<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Http\Requests\LoginRequest;
use App\Http\Requests\RegisterRequest;
use App\Http\Requests\SendOtpRequest;
use App\Http\Requests\ForgotPasswordRequest;
use App\Models\Otp;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class AuthController extends Controller
{
    public function verifyToken(Request $request): JsonResponse
    {
        return response()->json(['success' => true, 'data' => $request->user()]);
    }

    public function sendOtp(SendOtpRequest $request): JsonResponse
    {
        $otp = rand(100000, 999999);

        Otp::updateOrCreate(
            ['phone' => $request->phone, 'type' => $request->type],
            [
                'otp'        => $otp,
                'expires_at' => Carbon::now()->addMinutes(10),
                'used'       => false,
            ]
        );

        // TODO: Integrate SMS provider to send $otp to $request->phone

        return response()->json(['success' => true, 'message' => 'OTP sent successfully']);
    }

    public function login(LoginRequest $request): JsonResponse
    {
        $user = User::where('phone', $request->phone)->first();

        if (! $user || ! Hash::check($request->password, $user->password)) {
            return response()->json(['success' => false, 'message' => 'Invalid credentials'], 401);
        }

        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'success' => true,
            'token'   => $token,
            'user'    => $user,
        ]);
    }

    public function register(RegisterRequest $request): JsonResponse
    {
        $otp = Otp::where('phone', $request->phone)
            ->where('type', 'register')
            ->where('otp', $request->otp)
            ->where('used', false)
            ->where('expires_at', '>', now())
            ->first();

        if (! $otp) {
            return response()->json(['success' => false, 'message' => 'Invalid or expired OTP'], 422);
        }

        $user = User::create([
            'first_name' => $request->first_name,
            'last_name'  => $request->last_name,
            'phone'      => $request->phone,
            'email'      => $request->email,
            'password'   => Hash::make($request->password),
            'gender'     => $request->gender ?? 'male',
            'phone_verified_at' => now(),
        ]);

        $otp->update(['used' => true]);

        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'success' => true,
            'token'   => $token,
            'user'    => $user,
        ], 201);
    }

    public function forgotPassword(ForgotPasswordRequest $request): JsonResponse
    {
        $otp = Otp::where('phone', $request->phone)
            ->where('type', 'forgot_password')
            ->where('otp', $request->otp)
            ->where('used', false)
            ->where('expires_at', '>', now())
            ->first();

        if (! $otp) {
            return response()->json(['success' => false, 'message' => 'Invalid or expired OTP'], 422);
        }

        $user = User::where('phone', $request->phone)->firstOrFail();
        $user->update(['password' => Hash::make($request->new_password)]);
        $otp->update(['used' => true]);

        return response()->json(['success' => true, 'message' => 'Password updated successfully']);
    }

    public function logout(Request $request): JsonResponse
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json(['success' => true, 'message' => 'Logged out successfully']);
    }
}
