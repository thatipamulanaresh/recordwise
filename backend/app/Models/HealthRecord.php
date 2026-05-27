<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class HealthRecord extends Model
{
    protected $fillable = [
        'student_id',
        'hospital_visit_date',
        'height_cm',
        'weight_kg',
        'bmi',
        'vision_left',
        'vision_right',
        'hearing_left',
        'hearing_right',
        'dental_status',
        'blood_group',
        'medical_notes',
        'entered_by',
    ];

    protected function casts(): array
    {
        return [
            'hospital_visit_date' => 'date',
            'height_cm' => 'float',
            'weight_kg' => 'float',
            'bmi' => 'float',
        ];
    }

    protected static function boot(): void
    {
        parent::boot();

        static::saving(function (HealthRecord $record) {
            if ($record->height_cm && $record->weight_kg && $record->height_cm > 0) {
                $heightInMeters = $record->height_cm / 100.0;
                $record->bmi = round($record->weight_kg / ($heightInMeters * $heightInMeters), 1);
            } else {
                $record->bmi = null;
            }
        });
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    public function enteredBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'entered_by');
    }
}
