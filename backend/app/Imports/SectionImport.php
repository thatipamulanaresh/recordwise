<?php
/* app/Imports/SectionImport.php */

namespace App\Imports;

use App\Models\Section;
use App\Models\UploadHistory;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class SectionImport implements ToModel, WithHeadingRow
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
        // Expected columns: class_id, name
        $section = Section::create([
            'class_id' => $row['class_id'],
            'name'     => $row['name'],
        ]);

        // Update success count on the upload history
        UploadHistory::where('id', $this->uploadId)->increment('success_count');
        return $section;
    }
}
?>
