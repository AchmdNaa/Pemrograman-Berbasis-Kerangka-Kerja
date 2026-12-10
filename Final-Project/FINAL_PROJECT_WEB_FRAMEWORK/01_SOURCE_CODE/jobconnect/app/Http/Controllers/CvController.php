<?php

namespace App\Http\Controllers;

use App\Models\Application;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

/**
 * CV disimpan di disk privat sehingga tidak bisa diakses lewat URL langsung.
 * File hanya dikirim setelah lolos pengecekan hak akses.
 */
class CvController extends Controller
{
    public function application(Application $application): StreamedResponse
    {
        Gate::authorize('downloadCv', $application);
        abort_unless(Storage::disk('local')->exists($application->cv_path), 404, 'File CV tidak ditemukan.');

        return Storage::disk('local')->response(
            $application->cv_path,
            $application->cv_original_name ?: "CV-{$application->code}.pdf",
            ['Content-Type' => 'application/pdf', 'X-Content-Type-Options' => 'nosniff']
        );
    }

    public function own(Request $request): StreamedResponse
    {
        $profile = $request->user()->seekerProfile;
        abort_unless($profile?->cv_path && Storage::disk('local')->exists($profile->cv_path), 404, 'Anda belum mengunggah CV.');

        return Storage::disk('local')->response($profile->cv_path, $profile->cv_original_name ?: 'CV.pdf', [
            'Content-Type' => 'application/pdf', 'X-Content-Type-Options' => 'nosniff',
        ]);
    }
}
