<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Scopes\TenantScope;

class OrderItem extends Model
{
    //
    protected $fillable = ['order_id', 'tenant_id', 'product_id', 'quantity', 'price'];

    protected static function booted()
    {
        static::addGlobalScope(new TenantScope);
    }

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}
