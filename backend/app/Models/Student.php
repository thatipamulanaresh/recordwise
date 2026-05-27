<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Student extends Model
{
    protected $fillable = [
        'unique_id',
        'school_id',
        'full_name',
        'date_of_birth',
        'gender',
        'class_grade',
        'section',
        'guardian_name',
        'guardian_email',
        'guardian_phone',
        'photo_path',
        'is_active',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'date_of_birth' => 'date',
            'is_active' => 'integer',
        ];
    }

    protected static function booted(): void
    {
        // Enforce school scope for all school-level roles if authenticated
        if (auth()->check() && in_array(auth()->user()->role, ['school_admin', 'admin', 'health_partner', 'teacher'])) {
            static::addGlobalScope('school_scope', function ($builder) {
                $builder->where('school_id', auth()->user()->school_id);
            });
        }
    }

    public function school(): BelongsTo
    {
        return $this->belongsTo(School::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function healthRecords(): HasMany
    {
        return $this->hasMany(HealthRecord::class)->orderBy('hospital_visit_date', 'desc');
    }

    public function academicRecords(): HasMany
    {
        return $this->hasMany(AcademicRecord::class)->orderBy('academic_year', 'desc')->orderBy('term', 'desc');
    }

    public function remarks(): HasMany
    {
        return $this->hasMany(RemarkAchievement::class)->orderBy('date_of_event', 'desc');
    }

    public function downloads(): HasMany
    {
        return $this->hasMany(CertificateDownload::class);
    }

    public function getAttendancePercentageAttribute(): ?float
    {
        $records = $this->academicRecords;
        if ($records->isEmpty()) {
            return null;
        }

        $totalDays = $records->sum('total_school_days');
        $attendedDays = $records->sum('attendance_days');

        if ($totalDays <= 0) {
            return 0.0;
        }

        return round(($attendedDays / $totalDays) * 100, 1);
    }
}
