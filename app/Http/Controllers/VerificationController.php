<?php

namespace App\Http\Controllers;

use App\Models\Certificate;
use Illuminate\Http\Request;

class VerificationController extends Controller
{
    public function index()
    {
        return view('verify', ['certificate' => null, 'searched' => false]);
    }

    public function verify(Request $request)
    {
        $request->validate(['certificate_number' => ['required', 'string']]);

        return redirect()->route('verify.show', [
            'certificate_number' => trim($request->certificate_number),
        ]);
    }

    public function show(string $certificate_number)
    {
        $certificate = Certificate::with(['course', 'user'])
            ->where('certificate_number', $certificate_number)
            ->first();

        return view('verify', [
            'certificate' => $certificate,
            'searched' => true,
        ]);
    }

    public function print(string $certificate_number)
    {
        $certificate = Certificate::where('certificate_number', $certificate_number)
            ->where('status', 'valid')
            ->firstOrFail();

        return view('certificates.print', compact('certificate'));
    }
}
