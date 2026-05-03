<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Employee extends Model
{
    protected $table = 'employees';

    protected $fillable = [
        'stakeholder_id',
        'designation_id',
        'nid',
        'reference_person',
        'joining_date',
        'leaving_date',
        'salary_type',
        'salary',
    ];

    public function stakeholder()
    {
        return $this->belongsTo(Stakeholder::class);
    }

    public function phones()
    {
        return $this->morphMany(Phone::class, 'phoneable');
    }

    public function designation()
    {
        return $this->belongsTo(Designation::class);
    }
}
