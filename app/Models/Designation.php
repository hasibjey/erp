<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Designation extends Model
{
    protected $table = 'designations';

    protected $fillable = ['name'];

    public function employees()
    {
        return $this->belongsTo(Employee::class);
    }
}
