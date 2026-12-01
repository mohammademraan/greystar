<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrderListImage extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_list_id',
        'image',
    ];

    public function orderList()
    {
        return $this->belongsTo(OrderList::class, 'order_list_id');
    }
}
