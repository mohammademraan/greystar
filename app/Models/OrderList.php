<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrderList extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'price',
        'description',
        'status',
        'image',
    ];

    /**
     * Get the additional gallery images for this order list item.
     */
    public function images()
    {
        return $this->hasMany(OrderListImage::class, 'order_list_id');
    }
}
