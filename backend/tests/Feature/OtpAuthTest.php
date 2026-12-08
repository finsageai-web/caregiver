<?php

namespace Tests\Feature;

use App\Enums\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OtpAuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_new_caregiver_signs_up_with_phone_and_otp(): void
    {
        $this->postJson('/api/v1/auth/otp/request', ['phone' => '01712345678'])
            ->assertOk()->assertJsonStructure(['message', 'expires_in', 'resend_after']);

        $response = $this->postJson('/api/v1/auth/otp/verify', [
            'phone' => '01712345678',
            'code' => '123456',
            'device_name' => 'Pixel 6',
            'platform' => 'android',
            'push_token' => 'fcm-token',
        ])->assertCreated()->assertJsonStructure(['token', 'user' => ['id', 'phone', 'roles']]);

        $user = User::where('phone', '+8801712345678')->firstOrFail();
        $this->assertTrue($user->hasRole(Role::Caregiver->value));
        $this->assertNotNull($user->caregiverProfile);
        $this->assertSame('fcm-token', $user->devices()->first()->push_token);

        $this->withToken($response->json('token'))->getJson('/api/v1/me')
            ->assertOk()->assertJsonPath('data.phone', '+8801712345678');
    }

    public function test_returning_caregiver_gets_200_and_same_account(): void
    {
        $user = User::factory()->caregiver()->create(['phone' => '+8801812345678']);

        $this->postJson('/api/v1/auth/otp/request', ['phone' => '+8801812345678'])->assertOk();
        $this->postJson('/api/v1/auth/otp/verify', ['phone' => '8801812345678', 'code' => '123456', 'device_name' => 'x'])
            ->assertOk()->assertJsonPath('user.id', $user->id);
    }

    public function test_wrong_code_is_rejected_and_locked_after_max_attempts(): void
    {
        $this->postJson('/api/v1/auth/otp/request', ['phone' => '01712345678'])->assertOk();

        for ($i = 0; $i < 5; $i++) {
            $this->postJson('/api/v1/auth/otp/verify', ['phone' => '01712345678', 'code' => '000000', 'device_name' => 'x'])
                ->assertUnprocessable()->assertJsonValidationErrors('code');
        }

        // Even the right code no longer works.
        $this->postJson('/api/v1/auth/otp/verify', ['phone' => '01712345678', 'code' => '123456', 'device_name' => 'x'])
            ->assertUnprocessable();
    }

    public function test_expired_code_is_rejected(): void
    {
        $this->postJson('/api/v1/auth/otp/request', ['phone' => '01712345678'])->assertOk();
        $this->travel(6)->minutes();

        $this->postJson('/api/v1/auth/otp/verify', ['phone' => '01712345678', 'code' => '123456', 'device_name' => 'x'])
            ->assertUnprocessable()->assertJsonValidationErrors('code');
    }

    public function test_resend_is_rate_limited(): void
    {
        $this->postJson('/api/v1/auth/otp/request', ['phone' => '01712345678'])->assertOk();
        $this->postJson('/api/v1/auth/otp/request', ['phone' => '01712345678'])->assertUnprocessable();
    }

    public function test_invalid_phone_is_rejected(): void
    {
        $this->postJson('/api/v1/auth/otp/request', ['phone' => '12345'])
            ->assertUnprocessable()->assertJsonValidationErrors('phone');
    }

    public function test_staff_phone_cannot_sign_in_as_caregiver(): void
    {
        User::factory()->role(Role::Trainer)->create(['phone' => '+8801712345678']);
        $this->postJson('/api/v1/auth/otp/request', ['phone' => '01712345678'])->assertOk();

        $this->postJson('/api/v1/auth/otp/verify', ['phone' => '01712345678', 'code' => '123456', 'device_name' => 'x'])
            ->assertUnprocessable()->assertJsonValidationErrors('phone');
    }

    public function test_messages_follow_accept_language(): void
    {
        $this->withHeader('Accept-Language', 'bn')
            ->postJson('/api/v1/auth/otp/request', ['phone' => '123'])
            ->assertJsonPath('errors.phone.0', __('auth.invalid_phone', [], 'bn'));
    }

    public function test_logout_revokes_only_current_device_token(): void
    {
        $user = User::factory()->caregiver()->create();
        $tokenA = $user->createToken('a')->plainTextToken;
        $tokenB = $user->createToken('b')->plainTextToken;

        $this->withToken($tokenA)->postJson('/api/v1/auth/logout')->assertNoContent();

        $this->assertSame(1, $user->tokens()->count());
        $this->app['auth']->forgetGuards();
        $this->withToken($tokenB)->getJson('/api/v1/me')->assertOk();
    }

    public function test_staff_login_with_email_and_password(): void
    {
        User::factory()->role(Role::Trainer)->create(['email' => 't@example.com']);

        $this->postJson('/api/v1/auth/login', ['email' => 't@example.com', 'password' => 'password', 'device_name' => 'x'])
            ->assertOk()->assertJsonPath('user.roles.0', 'trainer');
        $this->postJson('/api/v1/auth/login', ['email' => 't@example.com', 'password' => 'nope', 'device_name' => 'x'])
            ->assertUnprocessable();
    }
}
