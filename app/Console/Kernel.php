<?php
namespace App\Console;

use App\Mail\SessionReminder;
use App\Models\Formation;
use App\Models\FormationSession;
use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;
use Illuminate\Support\Facades\Mail;

class Kernel extends ConsoleKernel
{
    protected function schedule(Schedule $schedule): void
    {
        // Send reminders 24h before session
        $schedule->call(function () {
            $sessions = FormationSession::with(['enrollments.user'])
                ->where('status', 'scheduled')
                ->whereBetween('start_date', [now()->addHours(23), now()->addHours(25)])
                ->get();

            foreach ($sessions as $session) {
                foreach ($session->enrollments->where('status', 'confirmed') as $enrollment) {
                    Mail::to($enrollment->user->email)->queue(new SessionReminder($session));
                }
            }
        })->hourly()->name('send-session-reminders');

        // Auto-archive old formations
        $schedule->call(function () {
            Formation::where('status', 'published')
                ->whereDoesntHave('sessions', fn($q) => $q->where('end_date', '>', now()))
                ->update(['status' => 'archived']);
        })->weekly()->name('auto-archive-formations');

        // Weekly report
        $schedule->command('report:weekly')->weeklyOn(1, '08:00')->name('weekly-report');
    }

    protected function commands(): void
    {
        $this->load(__DIR__ . '/Commands');
        require base_path('routes/console.php');
    }
}
