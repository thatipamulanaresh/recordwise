<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RemarkAchievement extends Model
{
    protected $table = 'remarks_achievements';

    protected $fillable = [
        'student_id',
        'category',
        'title',
        'description',
        'date_of_event',
        'level',
        'entered_by',
    ];

    protected function casts(): array
    {
        return [
            'date_of_event' => 'date',
        ];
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
