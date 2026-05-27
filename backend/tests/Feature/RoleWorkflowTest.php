<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\Student;
use App\Models\School;
use Illuminate\Foundation\Testing\RefreshDatabase;

class RoleWorkflowTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        // Seed database dependencies (Districts and Schools)
        $this->seed(\Database\Seeders\DistrictSeeder::class);
        $this->seed(\Database\Seeders\SchoolSeeder::class);
    }

    private function createStaff($role, $schoolId = 1)
    {
        return User::create([
            'name' => 'Test ' . ucfirst($role),
            'email' => $role . '@school.com',
            'password' => bcrypt('password'),
            'role' => $role,
            'school_id' => $schoolId,
            'is_active' => 1
        ]);
    }

    private function createStudent($schoolId = 1)
    {
        return Student::create([
            'unique_id' => 'SCH-ST-' . rand(1000, 9999),
            'school_id' => $schoolId,
            'full_name' => 'John Doe',
            'date_of_birth' => '2015-05-15',
            'gender' => 'male',
            'class_grade' => '5',
            'is_active' => 1,
            'created_by' => 1
        ]);
    }

    public function test_admin_has_full_access(): void
    {
        $admin = $this->createStaff('school_admin');
        $student = $this->createStudent(1);

        $response = $this->actingAs($admin)->get('/admin/dashboard');
        $response->assertOk();

        $response = $this->actingAs($admin)->get('/admin/students/create');
        $response->assertOk();

        $response = $this->actingAs($admin)->get("/admin/students/{$student->id}");
        $response->assertOk();

        $response = $this->actingAs($admin)->get("/admin/students/{$student->id}/health/create");
        $response->assertOk();

        $response = $this->actingAs($admin)->get("/admin/students/{$student->id}/academic/create");
        $response->assertOk();

        $response = $this->actingAs($admin)->get("/admin/students/{$student->id}/remarks/create");
        $response->assertOk();
    }

    public function test_health_partner_only_accesses_health_records(): void
    {
        $hp = $this->createStaff('health_partner');
        $student = $this->createStudent(1);

        // Dashboard is accessible
        $response = $this->actingAs($hp)->get('/admin/dashboard');
        $response->assertOk();

        // Register student is forbidden
        $response = $this->actingAs($hp)->get('/admin/students/create');
        $response->assertStatus(403);

        // Student detail is accessible
        $response = $this->actingAs($hp)->get("/admin/students/{$student->id}");
        $response->assertOk();

        // Health record entry is accessible
        $response = $this->actingAs($hp)->get("/admin/students/{$student->id}/health/create");
        $response->assertOk();

        // Academic and Remarks entry are forbidden
        $response = $this->actingAs($hp)->get("/admin/students/{$student->id}/academic/create");
        $response->assertStatus(403);

        $response = $this->actingAs($hp)->get("/admin/students/{$student->id}/remarks/create");
        $response->assertStatus(403);
    }

    public function test_teacher_accesses_records_but_not_student_registration(): void
    {
        $teacher = $this->createStaff('teacher');
        $student = $this->createStudent(1);

        // Dashboard is accessible
        $response = $this->actingAs($teacher)->get('/admin/dashboard');
        $response->assertOk();

        // Register student is forbidden
        $response = $this->actingAs($teacher)->get('/admin/students/create');
        $response->assertStatus(403);

        // Student detail is accessible
        $response = $this->actingAs($teacher)->get("/admin/students/{$student->id}");
        $response->assertOk();

        // Health, Academic, and Remarks entries are all accessible
        $response = $this->actingAs($teacher)->get("/admin/students/{$student->id}/health/create");
        $response->assertOk();

        $response = $this->actingAs($teacher)->get("/admin/students/{$student->id}/academic/create");
        $response->assertOk();

        $response = $this->actingAs($teacher)->get("/admin/students/{$student->id}/remarks/create");
        $response->assertOk();
    }

    public function test_school_scope_isolation_prevents_cross_school_access(): void
    {
        $adminSchool1 = $this->createStaff('school_admin', 1);
        $studentSchool2 = $this->createStudent(2); // Student belongs to School 2

        // Admin from School 1 tries to access Student from School 2 -> should get 403
        $response = $this->actingAs($adminSchool1)->get("/admin/students/{$studentSchool2->id}");
        $response->assertStatus(403);

        $response = $this->actingAs($adminSchool1)->get("/admin/students/{$studentSchool2->id}/health/create");
        $response->assertStatus(403);
    }
}
