<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BankAccount extends Model
{
    protected $table = 'bank_accounts';

    protected $fillable = [
        'stakeholder_id',
        'bank_id',
        'branch',
        'routing_number',
        'account_number',
        'reference_id',
    ];

    public function stakeholder()
    {
        return $this->belongsTo(Stakeholder::class);
    }

    public function bank()
    {
        return $this->belongsTo(Bank::class);
    }
}
