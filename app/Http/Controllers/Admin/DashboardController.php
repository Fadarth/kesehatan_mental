<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Question;
use App\Models\Article; // Sesuaikan jika kamu pakai nama model lain untuk artikel/edukasi
use App\Models\ScreeningHistory;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_users' => User::where('role', 'user')->count(),
            'total_questions' => Question::count(),
            'total_articles' => Article::count(),
            'total_screenings' => ScreeningHistory::count(),
        ];

        $recentScreenings = ScreeningHistory::with('user')
            ->orderBy('created_at', 'desc')
          
            ->get();

        return view('admin.dashboard', compact('stats', 'recentScreenings'));
    }
}
