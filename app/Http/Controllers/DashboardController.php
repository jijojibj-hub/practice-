<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Course;

class DashboardController extends Controller
{
     public function index()
    {
        $user = Auth::user();
        $courses = Course::where('created_by', $user->id)->get();

        return view('dashboard.index', compact('user', 'courses'));
    }
}
