<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'school_id',
        'district_id',
        'is_active',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
            'is_active' => 'integer',
        ];
    }

    public function school(): BelongsTo
    {
        return $this->belongsTo(School::class);
    }

    public function district(): BelongsTo
    {
        return $this->belongsTo(District::class);
    }

    public function isSuperAdmin(): bool
    {
        return $this->role === 'super_admin';
    }

    public function isSchoolAdmin(): bool
    {
        return $this->role === 'school_admin';
    }

    public function isDistrictOfficer(): bool
    {
        return $this->role === 'district_officer';
    }

    public function isAdmin(): bool
    {
        return in_array($this->role, ['school_admin', 'admin', 'super_admin']);
    }

    public function isHealthPartner(): bool
    {
        return $this->role === 'health_partner';
    }

    public function getDisplayRoleAttribute(): string
    {
        // Map internal role identifiers to human‑readable titles
        $map = [
            'school_admin'   => 'Admin',
            'health_partner' => 'Health Partner',
            'teacher'        => 'Teacher',
            'super_admin'    => 'Super Admin',
            'district_officer'=> 'District Officer',
        ];
        return $map[$this->role] ?? ucfirst($this->role);
    }
    public function isTeacher(): bool
    {
        return $this->role === 'teacher';
    }
}
