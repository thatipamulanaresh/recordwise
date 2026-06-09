<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\Student;
use App\Models\School;
use Illuminate\Foundation\Testing\RefreshDatabase;

class StudentCreationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        // Seed required data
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
            'is_active' => 1,
        ]);
    }

    /** @test */
    public function admin_can_create_student_successfully()
    {
        $admin = $this->createStaff('school_admin');
        $school = School::first();

        $payload = [
            'full_name' => 'Jane Doe',
            'date_of_birth' => '2010-04-12',
            'gender' => 'female',
            'class_grade' => '4',
            // optional fields omitted
        ];

        $response = $this->actingAs($admin)
            ->post(route('admin.students.store'), $payload);

        $response->assertRedirect();
        $this->assertDatabaseHas('students', [
            'full_name' => 'Jane Doe',
            'school_id' => $admin->school_id,
        ]);

        $student = Student::where('full_name', 'Jane Doe')->first();
        $this->assertNotNull($student);
        // Verify unique_id format DIST-SCH-YEAR-####
        $this->assertMatchesRegularExpression('/^[A-Z]{4}-[A-Z]{3}-\d{4}-\d{4}$/', $student->unique_id);
    }

    /** @test */
    public function student_creation_requires_required_fields()
    {
        $admin = $this->createStaff('school_admin');
        $payload = [];

        $response = $this->actingAs($admin)
            ->post(route('admin.students.store'), $payload);

        $response->assertSessionHasErrors([
            'full_name',
            'date_of_birth',
            'gender',
            'class_grade',
        ]);
    }

    /** @test */
    public function non_admin_cannot_access_student_creation_routes()
    {
        $teacher = $this->createStaff('teacher');
        // GET create page
        $getResponse = $this->actingAs($teacher)->get(route('admin.students.create'));
        $getResponse->assertStatus(403);

        // POST store
        $payload = [
            'full_name' => 'John Doe',
            'date_of_birth' => '2012-01-01',
            'gender' => 'male',
            'class_grade' => '3',
        ];
        $postResponse = $this->actingAs($teacher)->post(route('admin.students.store'), $payload);
        $postResponse->assertStatus(403);
    }
}
?>
