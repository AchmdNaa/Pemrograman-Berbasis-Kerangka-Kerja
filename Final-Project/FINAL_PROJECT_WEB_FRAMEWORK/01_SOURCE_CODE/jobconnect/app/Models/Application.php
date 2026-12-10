<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Application extends Model
{
    public const STATUSES = [
        'dikirim'    => 'Dikirim',
        'diproses'   => 'Diproses',
        'wawancara'  => 'Wawancara',
        'diterima'   => 'Diterima',
        'ditolak'    => 'Ditolak',
        'dibatalkan' => 'Dibatalkan',
    ];

    public const COLORS = [
        'dikirim'    => 'secondary',
        'diproses'   => 'info',
        'wawancara'  => 'warning',
        'diterima'   => 'success',
        'ditolak'    => 'danger',
        'dibatalkan' => 'dark',
    ];

    /** Alur status (PRD A8): Dikirim → Diproses → Wawancara → Diterima / Ditolak. */
    public const TRANSITIONS = [
        'dikirim'    => ['diproses', 'ditolak'],
        'diproses'   => ['wawancara', 'diterima', 'ditolak'],
        'wawancara'  => ['diterima', 'ditolak'],
        'diterima'   => [],
        'ditolak'    => [],
        'dibatalkan' => [],
    ];

    protected $fillable = [
        'code', 'seeker_profile_id', 'job_posting_id', 'status', 'applied_at', 'cover_letter', 'note',
        'cv_path', 'cv_original_name', 'interview_at', 'interview_location',
    ];

    protected function casts(): array
    {
        return ['applied_at' => 'datetime', 'interview_at' => 'datetime'];
    }

    public function seeker(): BelongsTo
    {
        return $this->belongsTo(SeekerProfile::class, 'seeker_profile_id');
    }

    public function jobPosting(): BelongsTo
    {
        return $this->belongsTo(JobPosting::class);
    }

    public function histories(): HasMany
    {
        return $this->hasMany(ApplicationStatusHistory::class)->orderBy('created_at')->orderBy('id');
    }

    public function statusLabel(): string
    {
        return self::STATUSES[$this->status] ?? $this->status;
    }

    public function statusColor(): string
    {
        return self::COLORS[$this->status] ?? 'secondary';
    }

    public function nextStatuses(): array
    {
        return self::TRANSITIONS[$this->status] ?? [];
    }

    public function canWithdraw(): bool
    {
        return in_array($this->status, ['dikirim', 'diproses', 'wawancara'], true);
    }

    public static function generateCode(): string
    {
        do {
            $code = 'JC-' . now()->format('ymd') . '-' . strtoupper(substr(bin2hex(random_bytes(3)), 0, 5));
        } while (self::where('code', $code)->exists());

        return $code;
    }
}
