<?php
namespace App\Console\Commands;

use App\Models\Enrollment;
use App\Models\Formation;
use Illuminate\Console\Command;

class WeeklyReport extends Command
{
    protected $signature   = 'report:weekly';
    protected $description = 'Generate and send weekly activity report';

    public function handle(): void
    {
        $stats = [
            'new_enrollments' => Enrollment::whereBetween('created_at', [now()->subWeek(), now()])->count(),
            'new_formations'  => Formation::whereBetween('created_at', [now()->subWeek(), now()])->count(),
            'revenue'         => Enrollment::whereBetween('created_at', [now()->subWeek(), now()])
                ->where('status', 'confirmed')
                ->join('formation_sessions', 'enrollments.formation_session_id', '=', 'formation_sessions.id')
                ->join('formations', 'formation_sessions.formation_id', '=', 'formations.id')
                ->sum('formations.price'),
        ];

        $this->info("Weekly Report:");
        $this->table(['Metric', 'Value'], [
            ['New Enrollments', $stats['new_enrollments']],
            ['New Formations',  $stats['new_formations']],
            ['Revenue',         $stats['revenue'] . ' MAD'],
        ]);
    }
}
