<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\CertificateResource;
use App\Models\Certificate;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class CertificateController extends Controller
{
    public function index(Request $request): AnonymousResourceCollection
    {
        return CertificateResource::collection(
            $request->user()->caregiverProfile->certificates()->with('course')->latest('issued_at')->get()
        );
    }

    /** Public check used by the website and the QR code. Shows the minimum needed to trust a certificate. */
    public function verify(string $code): JsonResponse
    {
        $certificate = Certificate::with(['course', 'caregiverProfile'])->where('code', strtoupper($code))->first();
        abort_unless($certificate, 404);

        return response()->json(['data' => [
            'code' => $certificate->code,
            'status' => $certificate->status(),
            'holder_name' => $certificate->caregiverProfile->full_name_en,
            'course' => $certificate->course->tr('title'),
            'level' => $certificate->course->level->value,
            'issued_at' => $certificate->issued_at->toDateString(),
            'expires_at' => $certificate->expires_at?->toDateString(),
        ]]);
    }
}
