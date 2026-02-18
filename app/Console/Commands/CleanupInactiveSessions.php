<?php

namespace App\Console\Commands;

use App\Models\UserSession;
use Illuminate\Console\Command;

class CleanupInactiveSessions extends Command
{
    protected $signature = 'sessions:cleanup {--days=7 : Number of days of inactivity before cleanup}';

    protected $description = 'Clean up sessions that have been inactive for a specified number of days';

    public function handle(): int
    {
        $days = (int) $this->option('days');
        $threshold = now()->subDays($days);

        $count = UserSession::where('last_active_at', '<', $threshold)->count();

        if ($count === 0) {
            $this->info('No inactive sessions to clean up.');
            return Command::SUCCESS;
        }

        // Also delete from Laravel sessions table
        $sessionIds = UserSession::where('last_active_at', '<', $threshold)
            ->pluck('session_id')
            ->toArray();

        \DB::table('sessions')->whereIn('id', $sessionIds)->delete();

        UserSession::where('last_active_at', '<', $threshold)->delete();

        $this->info("Cleaned up {$count} inactive session(s) older than {$days} day(s).");

        return Command::SUCCESS;
    }
}
