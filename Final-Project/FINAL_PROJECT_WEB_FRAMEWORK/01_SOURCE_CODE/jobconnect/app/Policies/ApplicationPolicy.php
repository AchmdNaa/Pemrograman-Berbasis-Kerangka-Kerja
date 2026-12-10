<?php

namespace App\Policies;

use App\Models\Application;
use App\Models\User;

/** Mencegah IDOR: pengguna tidak bisa membuka lamaran milik orang lain dengan mengganti ID di URL. */
class ApplicationPolicy
{
    private function ownsPosting(User $user, Application $application): bool
    {
        return $user->isCompany() && $application->jobPosting()->where('company_id', $user->company?->id)->exists();
    }

    private function ownsApplication(User $user, Application $application): bool
    {
        return $user->isSeeker() && $application->seeker_profile_id === $user->seekerProfile?->id;
    }

    public function view(User $user, Application $application): bool
    {
        return $user->isAdmin() || $this->ownsApplication($user, $application) || $this->ownsPosting($user, $application);
    }

    public function updateStatus(User $user, Application $application): bool
    {
        return $this->ownsPosting($user, $application);
    }

    public function withdraw(User $user, Application $application): bool
    {
        return $this->ownsApplication($user, $application);
    }

    public function downloadCv(User $user, Application $application): bool
    {
        return $this->view($user, $application);
    }
}
