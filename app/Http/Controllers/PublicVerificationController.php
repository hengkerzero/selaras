<?php

namespace App\Http\Controllers;

use App\Models\MutationRequest;
use App\Support\SelarasFormatter;
use Illuminate\Http\Response;
use Illuminate\View\View;

class PublicVerificationController extends Controller
{
    public function show(string $trackingCode): View|Response
    {
        $code = strtoupper(trim($trackingCode));

        $mutationRequest = MutationRequest::query()
            ->with(['user', 'vehicle', 'originOffice', 'helperOffice', 'destOffice', 'logs'])
            ->where('tracking_code', $code)
            ->first();

        if (! $mutationRequest) {
            return response()->view('public.verify-not-found', [
                'trackingCode' => $code,
            ], 404);
        }

        return view('public.verify', [
            'mutationRequest' => $mutationRequest,
            'maskedNik' => SelarasFormatter::maskNik($mutationRequest->user?->nik),
        ]);
    }
}
