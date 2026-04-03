<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Enums\EnrollmentStatus;
use App\Mail\EnrollmentConfirmed;
use App\Mail\EnrollmentCancelled;
use App\Models\Enrollment;
use App\Models\FormationSession;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class EnrollmentController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:manage-enrollments');
    }

    public function index(Request $request)
    {
        $query = Enrollment::with(['user', 'session.formation']);
        if ($request->status) {
            $query->where('status', $request->status);
        }
        $enrollments = $query->latest()->paginate(15);
        $statuses    = EnrollmentStatus::cases();
        return view('admin.enrollments.index', compact('enrollments', 'statuses'));
    }

    public function create()
    {
        $sessions = FormationSession::with('formation')->upcoming()->get();
        $users    = User::role('participant')->get();
        return view('admin.enrollments.create', compact('sessions', 'users'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'user_id'              => 'required|exists:users,id',
            'formation_session_id' => 'required|exists:formation_sessions,id',
        ]);

        Enrollment::create($request->only('user_id', 'formation_session_id'));
        return redirect()->route('admin.enrollments.index')->with('success', 'Inscription créée.');
    }

    public function updateStatus(Request $request, Enrollment $enrollment)
    {
        $request->validate(['status' => 'required|in:pending,confirmed,cancelled']);

        $updates = ['status' => $request->status];

        if ($request->status === 'confirmed') {
            $updates['confirmed_at'] = now();
            Mail::to($enrollment->user->email)->queue(new EnrollmentConfirmed($enrollment));
        } elseif ($request->status === 'cancelled') {
            $updates['cancelled_at'] = now();
            Mail::to($enrollment->user->email)->queue(new EnrollmentCancelled($enrollment));
        }

        $enrollment->update($updates);
        return response()->json(['success' => true]);
    }

    public function destroy(Enrollment $enrollment)
    {
        $enrollment->delete();
        return response()->json(['success' => true]);
    }
}
