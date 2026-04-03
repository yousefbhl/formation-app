<?php
namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Mail\EnrollmentCreated;
use App\Models\Enrollment;
use App\Models\FormationSession;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class EnrollmentPublicController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function store(Request $request)
    {
        $request->validate(['session_id' => 'required|exists:formation_sessions,id']);

        $session = FormationSession::findOrFail($request->session_id);

        if (!$session->hasAvailableSeats()) {
            return back()->with('error', __('enrollments.no_seats'));
        }

        $existing = Enrollment::where('user_id', auth()->id())
            ->where('formation_session_id', $session->id)
            ->exists();

        if ($existing) {
            return back()->with('error', __('enrollments.already_enrolled'));
        }

        $enrollment = Enrollment::create([
            'user_id'              => auth()->id(),
            'formation_session_id' => $session->id,
            'status'               => 'pending',
        ]);

        Mail::to(auth()->user()->email)->queue(new EnrollmentCreated($enrollment));

        return redirect()->route('public.dashboard', app()->getLocale())
            ->with('success', __('enrollments.success'));
    }

    public function myEnrollments()
    {
        $enrollments = Enrollment::with(['session.formation'])
            ->where('user_id', auth()->id())
            ->latest()->paginate(10);
        return view('public.pages.my-enrollments', compact('enrollments'));
    }
}
