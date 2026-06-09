<?php
namespace App\Imports;

use App\Models\Subject;
use App\Models\UploadHistory;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class SubjectImport implements ToModel, WithHeadingRow
{
    protected $uploadId;

    public function __construct(int $uploadId)
    {
        $this->uploadId = $uploadId;
    }

    public function model(array $row)
    {
        $subject = Subject::create([
            'name' => $row['name'],
            'code' => $row['code'],
            'description' => $row['description'] ?? null,
        ]);

        UploadHistory::where('id', $this->uploadId)->increment('success_count');
        return $subject;
    }
}
