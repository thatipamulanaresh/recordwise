<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\UploadHistory;
use Illuminate\Http\Request;
use Illuminate\View\View;

class UploadHistoryController extends Controller
{
    /**
     * Display a paginated list of upload histories.
     */
    public function index(): View
    {
        $histories = UploadHistory::orderBy('created_at', 'desc')->paginate(20);
        return view('superadmin.uploads.index', compact('histories'));
    }
}
?>
