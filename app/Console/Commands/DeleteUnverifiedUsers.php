<?php

namespace App\Console\Commands;

use Illuminate\Support\Facades\DB;
use Illuminate\Console\Command;

class DeleteUnverifiedUsers extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:delete-unverified-users';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $deleted = DB::table('user')
            ->whereNull('email_verified_at')
            ->whereNotNull('activation_expires_at')
            ->where('activation_expires_at', '<', now())
            ->delete();

        $this->info("Deleted {$deleted} expired unverified users");
    }
}
