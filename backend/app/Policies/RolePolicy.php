<?php

namespace App\Policies;

use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class RolePolicy
{
    use HandlesAuthorization;

    /**
     * Determine if the user can view any resource.
     */
    public function viewAny(User $user): bool
    {
        return $user->isAdmin() || $user->isHealthPartner() || $user->isTeacher();
    }

    /**
     * Determine if the user can view a specific resource.
     */
    public function view(User $user, $model): bool
    {
        // Admins can view everything
        if ($user->isAdmin()) {
            return true;
        }

        // Health partners can view health related models only
        if ($user->isHealthPartner()) {
            $class = get_class($model);
            return in_array($class, [
                \App\Models\HealthRecord::class,
                \App\Models\Student::class,
                \App\Models\AssessmentForm::class,
            ]);
        }

        // Teachers can view students and academic related data
        if ($user->isTeacher()) {
            $class = get_class($model);
            return in_array($class, [
                \App\Models\Student::class,
                \App\Models\AcademicRecord::class,
                \App\Models\RemarkAchievement::class,
            ]);
        }

        return false;
    }

    /**
     * Determine if the user can create a resource.
     */
    public function create(User $user): bool
    {
        return $user->isAdmin();
    }

    /**
     * Determine if the user can update a resource.
     */
    public function update(User $user, $model): bool
    {
        // Only admins may update most resources
        if ($user->isAdmin()) {
            return true;
        }

        // Health partners may update health records they created
        if ($user->isHealthPartner() && method_exists($model, 'created_by')) {
            return $model->created_by === $user->id;
        }

        // Teachers may update academic records and remarks they entered
        if ($user->isTeacher() && method_exists($model, 'entered_by')) {
            return $model->entered_by === $user->id;
        }

        return false;
    }

    /**
     * Determine if the user can delete a resource.
     */
    public function delete(User $user, $model): bool
    {
        // Only admins can delete
        return $user->isAdmin();
    }
}
