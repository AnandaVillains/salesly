
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
        'order_number',
        'customer_name',
        'customer_email',
        'status',
        'subtotal',
        'total',
        'notes',
    ];

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }
}