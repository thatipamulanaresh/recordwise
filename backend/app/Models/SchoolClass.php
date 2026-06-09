<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SchoolClass extends Model
{
    protected $table = 'classes';

    protected $fillable = [
        'school_id',
        'name',
        'code',
        'class_teacher_id',
    ];

    /**
     * The school this class belongs to.
     */
    public function school(): BelongsTo
    {
        return $this->belongsTo(School::class);
    }

    /**
     * Sections belonging to this class.
     */
    public function sections(): HasMany
    {
        return $this->hasMany(Section::class, 'class_id');
    }

    /**
     * Subjects assigned to this class via pivot.
     */
    public function subjects(): HasMany
    {
        return $this->hasMany(ClassSubject::class, 'class_id');
    }
}
?>
