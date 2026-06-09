<?php

namespace App\Imports;

use App\Models\Student;
use App\Models\UploadHistory;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class StudentImport implements ToModel, WithHeadingRow
{
    /**
     * The ID of the UploadHistory record associated with this import.
     */
    protected $uploadId;

    public function __construct(int $uploadId)
    {
        $this->uploadId = $uploadId;
    }

    /**
     * @param array $row
     * @return \Illuminate\Database\Eloquent\Model|null
     */
    public function model(array $row)
    {
        // Expected columns: unique_id, school_id, full_name, date_of_birth, gender, class_grade, section, guardian_name, guardian_email, guardian_phone, is_active
        $student = Student::create([
            'unique_id' => $row['unique_id'] ?? null,
            'school_id' => $row['school_id'] ?? null,
            'full_name' => $row['full_name'] ?? null,
            'date_of_birth' => $row['date_of_birth'] ?? null,
            'gender' => $row['gender'] ?? null,
            'class_grade' => $row['class_grade'] ?? null,
            'section' => $row['section'] ?? null,
            'guardian_name' => $row['guardian_name'] ?? null,
            'guardian_email' => $row['guardian_email'] ?? null,
            'guardian_phone' => $row['guardian_phone'] ?? null,
            'is_active' => $row['is_active'] ?? 1,
        ]);

        // Increment success count on the upload history record
        UploadHistory::where('id', $this->uploadId)->increment('success_count');
        return $student;
    }
}
?>
