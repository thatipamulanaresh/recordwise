<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Gate;
use App\Models\User;
use App\Models\Student;
use App\Models\HealthRecord;
use App\Models\AssessmentForm;
use App\Models\AcademicRecord;
use App\Models\RemarkAchievement;
use App\Models\Subject;
use App\Policies\RolePolicy;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * The policy mappings for the application.
     *
     * @var array<class-string, class-string>
     */
    protected $policies = [
        User::class => RolePolicy::class,
        Student::class => RolePolicy::class,
        HealthRecord::class => RolePolicy::class,
        AssessmentForm::class => RolePolicy::class,
        AcademicRecord::class => RolePolicy::class,
        RemarkAchievement::class => RolePolicy::class,
        Subject::class => RolePolicy::class,
    ];

    /**
     * Register any authentication / authorization services.
     */
    public function boot(): void
    {
        foreach ($this->policies as $model => $policy) {
            Gate::policy($model, $policy);
        }
        
        // Optionally, a global before check could be added here.
        Gate::before(function (User $user, $ability) {
            // Super admins bypass all checks
            if ($user->isSuperAdmin()) {
                return true;
            }
        });
    }
}
?>
