<?php

namespace App\Services;

use App\Models\OtpCode;
use App\Services\Sms\SmsSender;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class OtpService
{
    public function __construct(private SmsSender $sms) {}

    /** Create and send a one-time code. Throws if the previous code was sent too recently. */
    public function send(string $phone, string $purpose = 'login'): OtpCode
    {
        $cfg = config('caregiver.otp');

        $recent = OtpCode::where('phone', $phone)->where('purpose', $purpose)
            ->where('created_at', '>', now()->subSeconds($cfg['resend_after_seconds']))
            ->exists();
        if ($recent) {
            throw ValidationException::withMessages(['phone' => __('auth.otp_wait')]);
        }

        // Only one live code per phone and purpose.
        OtpCode::where('phone', $phone)->where('purpose', $purpose)->whereNull('consumed_at')
            ->update(['consumed_at' => now()]);

        $code = $cfg['test_code'] && ! app()->isProduction()
            ? (string) $cfg['test_code']
            : str_pad((string) random_int(0, 10 ** $cfg['length'] - 1), $cfg['length'], '0', STR_PAD_LEFT);

        $otp = OtpCode::create([
            'phone' => $phone,
            'purpose' => $purpose,
            'code_hash' => Hash::make($code),
            'expires_at' => now()->addMinutes($cfg['ttl_minutes']),
            'ip' => request()->ip(),
        ]);

        $this->sms->send($phone, __('auth.otp_sms', ['code' => $code, 'minutes' => $cfg['ttl_minutes']]));

        return $otp;
    }

    /** Check a code and consume it. Throws a validation error on any failure. */
    public function verify(string $phone, string $code, string $purpose = 'login'): void
    {
        $otp = OtpCode::where('phone', $phone)->where('purpose', $purpose)
            ->whereNull('consumed_at')->latest('id')->first();

        if (! $otp || $otp->expires_at->isPast()) {
            throw ValidationException::withMessages(['code' => __('auth.otp_expired')]);
        }

        if ($otp->attempts >= config('caregiver.otp.max_attempts')) {
            $otp->update(['consumed_at' => now()]);
            throw ValidationException::withMessages(['code' => __('auth.otp_too_many')]);
        }

        if (! Hash::check($code, $otp->code_hash)) {
            $otp->increment('attempts');
            throw ValidationException::withMessages(['code' => __('auth.otp_invalid')]);
        }

        $otp->update(['consumed_at' => now()]);
    }
}
