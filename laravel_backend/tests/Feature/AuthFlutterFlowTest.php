<?php

namespace Tests\Feature;

use App\Models\Otp;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Laravel\Sanctum\PersonalAccessToken;
use Tests\TestCase;

class AuthFlutterFlowTest extends TestCase
{
    use RefreshDatabase;

    public function test_flutter_signup_flow_persists_user_marks_otp_used_and_returns_token(): void
    {
        $phone = '+97450123456';
        $password = 'password123';

        // Step 1 (Flutter): request OTP
        $this->postJson('/api/sendotp', [
            'phone' => $phone,
            'type' => 'register',
        ])->assertOk();

        $otpRow = Otp::where('phone', $phone)->where('type', 'register')->first();
        $this->assertNotNull($otpRow);
        $this->assertFalse((bool) $otpRow->used);
        $this->assertNotNull($otpRow->expires_at);

        // Step 2 (Flutter): signup with OTP
        $response = $this->postJson('/api/signup', [
            'first_name' => 'Flutter',
            'last_name' => 'Tester',
            'phone' => $phone,
            'otp' => $otpRow->otp,
            'email' => 'flutter.signup@example.com',
            'password' => $password,
            'gender' => 'male',
        ])->assertCreated()
            ->assertJsonStructure(['success', 'token', 'user']);

        $user = User::where('phone', $phone)->first();
        $this->assertNotNull($user);
        $this->assertTrue(Hash::check($password, (string) $user->password));
        $this->assertNotNull($user->phone_verified_at);

        $otpRow->refresh();
        $this->assertTrue((bool) $otpRow->used);

        // Ensure token returned is valid Sanctum token
        $plainTextToken = $response->json('token');
        $this->assertNotEmpty($plainTextToken);
        [$tokenId] = explode('|', $plainTextToken);
        $this->assertNotNull(PersonalAccessToken::find($tokenId));
    }

    public function test_flutter_signin_flow_returns_token_for_valid_credentials_and_401_for_invalid(): void
    {
        $user = User::create([
            'first_name' => 'Login',
            'last_name' => 'User',
            'phone' => '+97450999999',
            'email' => 'flutter.signin@example.com',
            'password' => Hash::make('secret123'),
            'gender' => 'female',
            'phone_verified_at' => now(),
        ]);

        // Valid signin (Flutter /signin)
        $valid = $this->postJson('/api/signin', [
            'phone' => $user->phone,
            'password' => 'secret123',
        ])->assertOk()
            ->assertJsonStructure(['success', 'token', 'user']);

        $token = $valid->json('token');
        $this->assertNotEmpty($token);

        // Invalid signin must fail
        $this->postJson('/api/signin', [
            'phone' => $user->phone,
            'password' => 'wrong-password',
        ])->assertStatus(401);
    }
}

