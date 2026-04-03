<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Enums\SessionMode;
use App\Enums\SessionStatus;
use App\Models\Formation;
use App\Models\FormationSession;
use App\Models\User;
use Illuminate\Http\Request;

class SessionController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:manage-sessions');
    }

    public function index()
    {
        $sessions = FormationSession::with(['formation', 'trainer'])
            ->latest()->paginate(15);
        return view('admin.sessions.index', compact('sessions'));
    }

    public function create()
    {
        $formations = Formation::published()->get();
        $trainers   = User::role('formateur')->get();
        $modes      = SessionMode::cases();
        $statuses   = SessionStatus::cases();
        return view('admin.sessions.create', compact('formations', 'trainers', 'modes', 'statuses'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'formation_id' => 'required|exists:formations,id',
            'trainer_id'   => 'required|exists:users,id',
            'start_date'   => 'required|date',
            'end_date'     => 'required|date|after:start_date',
            'capacity'     => 'required|integer|min:1',
            'mode'         => 'required|in:online,onsite,hybrid',
            'city'         => 'nullable|string',
            'meeting_link' => 'nullable|url',
            'status'       => 'required|in:scheduled,ongoing,completed,cancelled',
        ]);

        FormationSession::create($data);
        return redirect()->route('admin.sessions.index')->with('success', 'Session créée.');
    }

    public function edit(FormationSession $session)
    {
        $formations = Formation::published()->get();
        $trainers   = User::role('formateur')->get();
        $modes      = SessionMode::cases();
        $statuses   = SessionStatus::cases();
        return view('admin.sessions.edit', compact('session', 'formations', 'trainers', 'modes', 'statuses'));
    }

    public function update(Request $request, FormationSession $session)
    {
        $data = $request->validate([
            'formation_id' => 'required|exists:formations,id',
            'trainer_id'   => 'required|exists:users,id',
            'start_date'   => 'required|date',
            'end_date'     => 'required|date|after:start_date',
            'capacity'     => 'required|integer|min:1',
            'mode'         => 'required|in:online,onsite,hybrid',
            'city'         => 'nullable|string',
            'meeting_link' => 'nullable|url',
            'status'       => 'required|in:scheduled,ongoing,completed,cancelled',
        ]);

        $session->update($data);
        return redirect()->route('admin.sessions.index')->with('success', 'Session mise à jour.');
    }

    public function destroy(FormationSession $session)
    {
        $session->delete();
        return response()->json(['success' => true]);
    }
}
