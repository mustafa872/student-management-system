<?php

namespace App\Http\Controllers;

use App\Services\StudentStatisticsService;

class AdminDashboardController extends Controller
{
    public function index(StudentStatisticsService $statistics)
    {
        return view('admin.dashboard', [
            'totalStudents' => $statistics->getTotalStudents(),
            'firstStageStudents' => $statistics->getFirstStageStudents(),
        ]);
    }
}
