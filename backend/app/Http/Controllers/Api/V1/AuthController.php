<?php

namespace App\Http\Controllers\Api\V1;

use App\Enums\Role;
use App\Http\Controllers\Controller;
use App\Http\Resources\UserResource;
use App\Models\Device;
use App\Models\User;
use App\Services\OtpService;
use App\Support\Phone;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    public function __construct(private OtpService $otp) {}

    /** Step 1 for caregivers: send a one-time code by SMS. */
    public function requestOtp(Request $request): JsonResponse
    {
        $phone = $this->phone($request);
        $this->otp->send($phone);

        return response()->json([
            'message' => __('auth.otp_sent'),
            'expires_in' => config('caregiver.otp.ttl_minutes') * 60,
            'resend_after' => config('caregiver.otp.resend_after_seconds'),
        ]);
    }

    /** Step 2 for caregivers: check the code, create the account on first sign-in, return a device token. */
    public function verifyOtp(Request $request): JsonResponse
    {
        $phone = $this->phone($request);
        $data = $request->validate([
            'code' => ['required', 'string', 'max:10'],
            'device_name' => ['required', 'string', 'max:100'],
            'platform' => ['nullable', Rule::in(['android', 'ios', 'web'])],
            'push_token' => ['nullable', 'string', 'max:512'],
            'locale' => ['nullable', Rule::in(config('caregiver.locales'))],
        ]);

        $this->otp->verify($phone, $data['code']);

        $user = User::where('phone', $phone)->first();
        if ($user && ! $user->hasRole(Role::Caregiver->value)) {
            throw ValidationException::withMessages(['phone' => __('auth.not_caregiver')]);
        }

        $isNew = $user === null;
        $user = DB::transaction(function () use ($user, $phone, $data) {
            if (! $user) {
                $user = User::create([
                    'name' => $phone,
                    'phone' => $phone,
                    'locale' => $data['locale'] ?? app()->getLocale(),
                    'is_active' => true,
                ]);
                $user->assignRole(Role::Caregiver->value);
                $user->caregiverProfile()->create();
            }
            $user->forceFill(['phone_verified_at' => $user->phone_verified_at ?? now(), 'last_login_at' => now()])->save();

            return $user;
        });

        $this->assertActive($user);

        return response()->json($this->issueToken($user, $data), $isNew ? 201 : 200);
    }

    /** Email and password sign-in for staff and (later) employer users of the API. */
    public function login(Request $request): JsonResponse
    {
        $data = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
            'device_name' => ['required', 'string', 'max:100'],
        ]);

        $user = User::where('email', $data['email'])->first();
        if (! $user || ! $user->password || ! Hash::check($data['password'], $user->password)) {
            throw ValidationException::withMessages(['email' => __('auth.failed')]);
        }
        $this->assertActive($user);
        $user->forceFill(['last_login_at' => now()])->save();

        return response()->json($this->issueToken($user, $data));
    }

    public function logout(Request $request): JsonResponse
    {
        $token = $request->user()->currentAccessToken();
        Device::where('personal_access_token_id', $token->id)->delete();
        $token->delete();

        return response()->json(null, 204);
    }

    public function me(Request $request): UserResource
    {
        return new UserResource($request->user());
    }

    public function updateMe(Request $request): UserResource
    {
        $data = $request->validate([
            'name' => ['sometimes', 'string', 'max:120'],
            'locale' => ['sometimes', Rule::in(config('caregiver.locales'))],
        ]);
        $request->user()->update($data);

        return new UserResource($request->user());
    }

    /** Register or refresh the push token for the current device. */
    public function registerDevice(Request $request): JsonResponse
    {
        $data = $request->validate([
            'push_token' => ['required', 'string', 'max:512'],
            'platform' => ['required', Rule::in(['android', 'ios', 'web'])],
        ]);
        $token = $request->user()->currentAccessToken();

        Device::updateOrCreate(
            ['user_id' => $request->user()->id, 'personal_access_token_id' => $token->id],
            ['name' => $token->name, 'platform' => $data['platform'], 'push_token' => $data['push_token'], 'last_seen_at' => now()],
        );

        return response()->json(null, 204);
    }

    private function phone(Request $request): string
    {
        $request->validate(['phone' => ['required', 'string', 'max:20']]);
        $phone = Phone::normalize($request->input('phone'));
        if (! $phone) {
            throw ValidationException::withMessages(['phone' => __('auth.invalid_phone')]);
        }

        return $phone;
    }

    private function assertActive(User $user): void
    {
        if (! $user->is_active) {
            throw ValidationException::withMessages(['account' => __('auth.inactive')]);
        }
    }

    /** One token per device, so a lost phone can be signed out on its own. */
    private function issueToken(User $user, array $data): array
    {
        $token = $user->createToken($data['device_name']);

        $user->devices()->create([
            'name' => $data['device_name'],
            'platform' => $data['platform'] ?? null,
            'push_token' => $data['push_token'] ?? null,
            'personal_access_token_id' => $token->accessToken->id,
            'last_seen_at' => now(),
        ]);

        return [
            'token' => $token->plainTextToken,
            'token_type' => 'Bearer',
            'user' => new UserResource($user),
        ];
    }
}
