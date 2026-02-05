<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SupportTicket extends Model
{
    protected $table = 'support_tickets';
    protected $primaryKey = 'ticketid';

    protected $fillable = [
        'userid',
        'subject',
        'status',
        'last_reply_by',
        'last_reply_at',
    ];

    public function messages()
    {
        return $this->hasMany(SupportMessage::class, 'ticketid', 'ticketid')
            ->orderBy('created_at');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'userid', 'userid');
    }
}

