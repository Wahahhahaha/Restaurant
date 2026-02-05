<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SupportMessage extends Model
{
    protected $table = 'support_messages';
    protected $primaryKey = 'messageid';
    public $timestamps = false;

    protected $fillable = [
        'ticketid',
        'csid',
        'sender_role',
        'message',
        'created_at',
    ];

    public function ticket()
    {
        return $this->belongsTo(SupportTicket::class, 'ticketid', 'ticketid');
    }
}

