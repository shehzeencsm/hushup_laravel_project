<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;
    
    protected $fillable = [
        'order_number',
        'customer_name',
        'customer_email',
        'customer_phone',
        'customer_address',
        'payment_method',
        'cart_items',
        'total_amount',
        'order_status'
    ];
    
    protected $casts = [
        'total_amount' => 'decimal:2'
    ];
    
    /**
     * Generate a unique order number
     */
    public static function generateOrderNumber()
    {
        $prefix = 'HUSH';
        $date = date('Ymd');
        $random = str_pad(mt_rand(1, 9999), 4, '0', STR_PAD_LEFT);
        
        return $prefix . $date . $random;
    }
}