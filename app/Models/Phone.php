<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Phone extends Model
{
    protected $table = 'phones';

    protected $fillable = [
        'stakeholder_id',
        'number',
        'notes',
    ];

    public function stakeholder()
    {
        return $this->belongsTo(Stakeholder::class);
    }
}
