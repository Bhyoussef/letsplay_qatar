<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\FcmToken;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    // Store FCM Token
    public function storeToken(Request $request)
    {
        $request->validate([
            'fcm_token' => 'required|string|unique:fcm_tokens,fcm_token',
            'device_type' => 'nullable|in:android,ios'
        ]);

        // Remove old tokens for this user
        FcmToken::where('user_id', auth()->id())->delete();

        // Store new token
        FcmToken::create([
            'user_id' => auth()->id(),
            'fcm_token' => $request->fcm_token,
            'device_type' => $request->device_type ?? 'android'
        ]);

        return response()->json([
            'message' => 'Token stored successfully',
            'status' => 'success'
        ]);
    }

    // Remove FCM Token
    public function removeToken(Request $request)
    {
        $request->validate([
            'fcm_token' => 'required|string'
        ]);

        FcmToken::where('user_id', auth()->id())
                ->where('fcm_token', $request->fcm_token)
                ->delete();

        return response()->json([
            'message' => 'Token removed successfully',
            'status' => 'success'
        ]);
    }
}
