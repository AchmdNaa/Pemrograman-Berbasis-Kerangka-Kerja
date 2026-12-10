<?php

namespace App\Services;

use App\Models\Application;
use App\Models\JobPosting;
use App\Models\SeekerProfile;
use App\Models\User;
use App\Models\UserNotification;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

/**
 * Logika bisnis lamaran (A8). Setiap perubahan dilakukan dalam satu transaksi:
 * update lamaran → catat riwayat status → kirim notifikasi.
 */
class ApplicationService
{
    public function submit(SeekerProfile $seeker, JobPosting $posting, array $data): Application
    {
        return DB::transaction(function () use ($seeker, $posting, $data) {
            // Kunci baris lowongan agar pengecekan dan insert tidak balapan (race condition)
            $posting = JobPosting::with('company')->lockForUpdate()->findOrFail($posting->id);

            if (! $posting->isAcceptingApplications()) {
                throw ValidationException::withMessages(['vacancy' => 'Lowongan ini sudah tidak menerima lamaran.']);
            }
            if ($posting->applications()->where('seeker_profile_id', $seeker->id)->exists()) {
                throw ValidationException::withMessages(['vacancy' => 'Anda sudah melamar lowongan ini.']);
            }

            $application = $posting->applications()->create([
                'code' => Application::generateCode(), 'seeker_profile_id' => $seeker->id, 'status' => 'dikirim', 'applied_at' => now(),
                'cover_letter' => $data['cover_letter'] ?? null, 'cv_path' => $data['cv_path'], 'cv_original_name' => $data['cv_original_name'] ?? null,
            ]);
            $application->histories()->create(['status' => 'dikirim', 'note' => 'Lamaran dikirim oleh pelamar.', 'changed_by' => $seeker->user_id]);

            $name = $seeker->user->name;
            UserNotification::send($posting->company->user_id, 'Lamaran baru masuk', "{$name} melamar posisi {$posting->title}.",
                route('company.applications.show', $application, false), 'application');
            UserNotification::send($seeker->user_id, 'Lamaran terkirim',
                "Lamaran Anda untuk {$posting->title} di {$posting->company->name} berhasil dikirim (kode {$application->code}).",
                route('seeker.applications.show', $application, false), 'success');

            return $application;
        });
    }

    public function changeStatus(Application $application, string $status, User $by, ?string $note = null, array $interview = []): Application
    {
        if (! in_array($status, $application->nextStatuses(), true)) {
            throw ValidationException::withMessages(['status' => 'Perubahan status tersebut tidak diizinkan.']);
        }

        return DB::transaction(function () use ($application, $status, $by, $note, $interview) {
            $application->status = $status;
            $application->note = $note ?: $application->note;
            if ($status === 'wawancara') {
                $application->interview_at = $interview['interview_at'] ?? null;
                $application->interview_location = $interview['interview_location'] ?? null;
            }
            $application->save();
            $application->histories()->create(['status' => $status, 'note' => $note, 'changed_by' => $by->id]);

            $posting = $application->jobPosting()->with('company')->first();
            $message = "Status lamaran Anda untuk {$posting->title} di {$posting->company->name} kini: {$application->statusLabel()}.";
            if ($status === 'wawancara' && $application->interview_at) {
                $message .= ' Jadwal wawancara: ' . $application->interview_at->translatedFormat('d F Y H:i') . ' WIB.';
            }
            UserNotification::send($application->seeker->user_id, 'Status lamaran diperbarui', $message,
                route('seeker.applications.show', $application, false),
                match ($status) { 'diterima' => 'success', 'ditolak' => 'danger', default => 'info' });

            return $application;
        });
    }

    public function withdraw(Application $application, User $seeker): Application
    {
        if (! $application->canWithdraw()) {
            throw ValidationException::withMessages(['status' => 'Lamaran ini tidak dapat dibatalkan lagi.']);
        }

        return DB::transaction(function () use ($application, $seeker) {
            $application->update(['status' => 'dibatalkan']);
            $application->histories()->create(['status' => 'dibatalkan', 'note' => 'Lamaran dibatalkan oleh pelamar.', 'changed_by' => $seeker->id]);

            $posting = $application->jobPosting()->with('company')->first();
            UserNotification::send($posting->company->user_id, 'Lamaran dibatalkan', "{$seeker->name} membatalkan lamaran untuk posisi {$posting->title}.",
                route('company.applications.show', $application, false), 'warning');

            return $application;
        });
    }
}
