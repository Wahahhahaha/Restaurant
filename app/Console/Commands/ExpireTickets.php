<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\SupportTicket;

class ExpireTickets extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'ticket:expire';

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
        SupportTicket::where('status', 'active')
            ->where('last_reply_by', 'cs')
            ->where('last_reply_at', '<', now()->subMinutes(10))
            ->update(['status' => 'expired']);

        SupportTicket::where('status', 'active')
            ->where('last_reply_by', 'user')
            ->where('last_reply_at', '<', now()->subMinutes(10))
            ->update(['status' => 'closed']);
    }
}
