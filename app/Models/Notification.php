<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

class Notification extends Model
{
    protected $keyType = 'string';

    public $incrementing = false;

    protected $guarded = [];

    protected $appends = [
        'created_at_readable',
    ];

    public function getCreatedAtReadableAttribute()
    {
        return Carbon::parse($this->created_at)->locale('id')->diffForHumans();
    }
    
    protected function casts(): array
    {
        return [
            'data' => 'json',
        ];
    }
}
