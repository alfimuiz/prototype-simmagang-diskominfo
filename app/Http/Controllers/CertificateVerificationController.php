<?php

namespace App\Http\Controllers;

use App\Models\Certificate;
use Illuminate\View\View;

class CertificateVerificationController extends Controller
{
    public function __invoke(string $token): View
    {
        return view('certificates.verify', [
            'certificate' => Certificate::query()
                ->where('verification_token', $token)
                ->first(),
        ]);
    }
}
