<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Enrollment;
use App\Models\FormationSession;
use Illuminate\Http\Request;

class EnrollmentApiController extends Controller
{
    public function index(Request $request)
    {
        $enrollments = Enrollment::with(['session.formation'])
            ->where('user_id', $request->user()->id)
            ->latest()->paginate(10);
        return response()->json($enrollments);
    }

    public function store(Request $request)
    {
        $request->validate(['session_id' => 'required|exists:formation_sessions,id']);

        $session = FormationSession::findOrFail($request->session_id);

        if (!$session->hasAvailableSeats()) {
            return response()->json(['message' => 'No seats available.'], 422);
        }

        $existing = Enrollment::where('user_id', $request->user()->id)
            ->where('formation_session_id', $session->id)->exists();

        if ($existing) {
            return response()->json(['message' => 'Already enrolled.'], 422);
        }

        $enrollment = Enrollment::create([
            'user_id'              => $request->user()->id,
            'formation_session_id' => $session->id,
        ]);

        return response()->json($enrollment, 201);
    }
}
