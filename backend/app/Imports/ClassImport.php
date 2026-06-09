<?php
namespace App\Imports;

use App\Models\SchoolClass;
use App\Models\UploadHistory;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class ClassImport implements ToModel, WithHeadingRow
{
    protected $uploadId;

    public function __construct(int $uploadId)
    {
        $this->uploadId = $uploadId;
    }

    public function model(array $row)
    {
        $class = SchoolClass::create([
            'school_id' => $row['school_id'],
            'name' => $row['name'],
            'code' => $row['code'],
            'class_teacher_id' => $row['class_teacher_id'] ?? null,
        ]);

        UploadHistory::where('id', $this->uploadId)->increment('success_count');
        return $class;
    }
}
