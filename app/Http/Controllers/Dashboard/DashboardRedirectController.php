<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardRedirectController extends Controller
{
    public function __invoke()
    {
        return match (Auth::user()->role) {
            'Super-Admin'        => to_route('super.dashboard'),
            'Teacher'            => to_route('teacher.dashboard'),
            'Teacher-Assistant'  => to_route('ta.dashboard'),
            default              => to_route('student.dashboard'),
        };
    }
}
