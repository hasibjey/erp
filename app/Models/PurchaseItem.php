<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PurchaseItem extends Model
{
    protected $table = 'purchase_items';

    protected $fillable = [
        'purchase_id',
        'item_id',
        'quantity',
        'rate',
        'price',
    ];

    public function purchase()
    {
        return $this->belongsTo(purchase::class);
    }

    public function item()
    {
        return $this->hasOne(Item::class, 'id', 'item_id')->select('id', 'name');
    }
}
