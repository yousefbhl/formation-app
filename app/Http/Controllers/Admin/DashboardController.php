<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Contact;
use App\Models\Enrollment;
use App\Models\Formation;
use App\Models\FormationSession;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'formations'  => Formation::count(),
            'sessions'    => FormationSession::count(),
            'enrollments' => Enrollment::count(),
            'users'       => User::count(),
            'contacts'    => Contact::where('is_read', false)->count(),
            // CORRECT
            'revenue' => Enrollment::where('enrollments.status', 'confirmed')
                ->join('formation_sessions', 'enrollments.formation_session_id', '=', 'formation_sessions.id')
                ->join('formations', 'formation_sessions.formation_id', '=', 'formations.id')
                ->sum('formations.price'),
        ];

        $recentEnrollments = Enrollment::with(['user', 'session.formation'])
            ->latest()->limit(5)->get();

        $upcomingSessions = FormationSession::with(['formation', 'trainer'])
            ->upcoming()->limit(5)->get();

        return view('admin.dashboard', compact('stats', 'recentEnrollments', 'upcomingSessions'));
    }
}
