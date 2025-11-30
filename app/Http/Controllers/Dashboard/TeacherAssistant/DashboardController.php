<?php

namespace App\Http\Controllers\Dashboard\TeacherAssistant;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        return view('dashboard.ta.index');
    }
}
