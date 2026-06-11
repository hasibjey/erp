<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Purchase extends Model
{
    protected $table = 'purchases';

    protected $fillable = [
        'stakeholder_id',
        'invoice',
        'date',
        'image',
        'note',
        'amount',
        'reference_id',
    ];

    public function supplier()
    {
        return $this->hasOne(Stakeholder::class, 'id', 'stakeholder_id');
    }

    public function PurchaseItems()
    {
        return $this->hasMany(purchaseItem::class);
    }
}
