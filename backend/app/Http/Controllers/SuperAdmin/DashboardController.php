<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Show the Super Admin dashboard (placeholder UI).
     */
    public function index(Request $request): View
    {
        return view('superadmin.dashboard');
    }
}
?>
