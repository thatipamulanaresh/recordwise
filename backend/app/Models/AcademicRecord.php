<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AcademicRecord extends Model
{
    protected $fillable = [
        'student_id',
        'academic_year',
        'term',
        'subject',
        'marks_scored',
        'marks_total',
        'grade',
        'attendance_days',
        'total_school_days',
        'teacher_comment',
        'entered_by',
    ];

    protected function casts(): array
    {
        return [
            'term' => 'integer',
            'marks_scored' => 'float',
            'marks_total' => 'float',
            'attendance_days' => 'integer',
            'total_school_days' => 'integer',
        ];
    }

    protected static function boot(): void
    {
        parent::boot();

        static::saving(function (AcademicRecord $record) {
            if ($record->marks_total && $record->marks_total > 0) {
                $percentage = ($record->marks_scored / $record->marks_total) * 100.0;
                
                if ($percentage >= 90.0) {
                    $record->grade = 'A+';
                } elseif ($percentage >= 80.0) {
                    $record->grade = 'A';
                } elseif ($percentage >= 65.0) {
                    $record->grade = 'B';
                } elseif ($percentage >= 50.0) {
                    $record->grade = 'C';
                } elseif ($percentage >= 35.0) {
                    $record->grade = 'D';
                } else {
                    $record->grade = 'F';
                }
            } else {
                $record->grade = 'F';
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
