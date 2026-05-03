<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Stakeholder extends Model
{
    protected $table = 'stakeholders';

    protected $fillable = [
        'type',
        'name',
        'address',
        'amount',
        'status',
        'reference_id',
    ];

    public function reference()
    {
        return $this->belongsTo(User::class, 'reference_id');
    }

    public function phones()
    {
        return $this->hasMany(Phone::class);
    }

    public function company()
    {
        return $this->hasOne(Company::class);
    }

    public function employee()
    {
        return $this->hasOne(Employee::class);
    }
}
