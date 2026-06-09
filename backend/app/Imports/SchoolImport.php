<?php
namespace App\Imports;

use App\Models\School;
use App\Models\UploadHistory;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class SchoolImport implements ToModel, WithHeadingRow
{
    protected $uploadId;

    public function __construct(int $uploadId)
    {
        $this->uploadId = $uploadId;
    }

    public function model(array $row)
    {
        $school = School::create([
            'name' => $row['name'],
            'code' => $row['code'],
            'address' => $row['address'] ?? null,
            'principal_name' => $row['principal_name'] ?? null,
            'phone' => $row['phone'] ?? null,
        ]);

        UploadHistory::where('id', $this->uploadId)->increment('success_count');
        return $school;
    }
}
