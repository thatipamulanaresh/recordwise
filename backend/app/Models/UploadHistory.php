<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\User;

class UploadHistory extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'type',
        'original_file_name',
        'total_rows',
        'success_count',
        'failed_count',
        'status',
        'error_log',
    ];

    // Optional: relationship to user
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
?>
