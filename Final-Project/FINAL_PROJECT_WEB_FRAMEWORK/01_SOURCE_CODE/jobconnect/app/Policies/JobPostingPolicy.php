<?php

namespace App\Policies;

use App\Models\JobPosting;
use App\Models\User;

class JobPostingPolicy
{
    /** Perusahaan hanya boleh mengelola lowongan miliknya sendiri. */
    public function manage(User $user, JobPosting $posting): bool
    {
        return $user->isCompany() && $posting->company_id === $user->company?->id;
    }

    /** Draf/lowongan tertutup hanya bisa dilihat pemilik dan admin. */
    public function preview(?User $user, JobPosting $posting): bool
    {
        return $user && ($user->isAdmin() || $this->manage($user, $posting));
    }
}
