<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class order extends Model
{
    use HasFactory;
     protected $fillable=[
        'id',
        'transaction_id',
        'order_id',
        'code_user',
        'user_id',
        'type_user',
        'payment_method',
        'status',
        'amount_cents',
        'currency',
        'discount',
        'before_discount',
        'shipping_data',
        'items',
        'commission_paid',
        'created_at',
        'updated_at',
    ];
    public $timestamps=true;

     protected $casts = [
    'shipping_data' => 'array',
    'items' => 'array',

    ];

    public function users(){
        return $this->belongsTo(User::class,'user_id');
    }
}
