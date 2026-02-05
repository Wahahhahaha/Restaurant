<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;

class Menu extends Model
{
    use LogsActivity, SoftDeletes;

    protected $table = 'menu';
    protected $primaryKey = 'menuid';

    protected $fillable = ['categoryid', 'menuname', 'price', 'picture', 'detail', 'stock'];

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly(['menuname','price','stock','detail','categoryid'])
            ->logOnlyDirty()
            ->useLogName('menu')
            ->setDescriptionForEvent(fn ($event) =>
                "Menu {$event}"
            );
    }
}
