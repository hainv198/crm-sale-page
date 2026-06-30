<?php

namespace App\Http\Controllers;

use App\Models\Certificate;

class CertificateController extends Controller
{
    /**
     * Verify a certificate.
     */
    public function verify(string $id)
    {
        $certificate = Certificate::with(['customer', 'course'])->find($id);

        return view('public.certificate_verify', compact('certificate'));
    }
}
