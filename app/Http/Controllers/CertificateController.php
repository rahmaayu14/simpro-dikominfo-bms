<?php

namespace App\Http\Controllers;

use App\Models\ProjectRegistration;
use Illuminate\Http\Request;

class CertificateController extends Controller
{
    public function show($id)
    {
        $registration = ProjectRegistration::with(['user', 'project'])
            ->where('current_stage', 'completed')
            ->findOrFail($id);


        if (!auth()->user()->isAdmin() && auth()->id() !== $registration->user_id) {
            abort(403);
        }

        $certificateNumber = $this->generateCertificateNumber($registration);

        return view('certificate', [
            'registration' => $registration,
            'certificateNumber' => $certificateNumber,
        ]);
    }

    private function generateCertificateNumber($registration): string
    {
        $year = $registration->completed_at ? $registration->completed_at->format('Y') : now()->format('Y');
        return sprintf('CERT/%d/%d/%s', $registration->project_id, $registration->user_id, $year);
    }
}
