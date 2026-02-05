<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Employer extends Model
{
   protected $table = 'employer';
    protected $primaryKey = 'employer_id';

    public function user()
    {
        return $this->belongsTo(User::class, 'userid', 'userid');
    }

    public function role()
    {
        return Role::find($this->role_id);
    }
}
