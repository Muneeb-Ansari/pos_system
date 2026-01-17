<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Scopes\TenantScope;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Product extends Model
{
    use HasFactory;
    //
    protected $fillable = ['name', 'sku', 'price', 'stock_quantity', 'low_stock_alert'];

    protected static function booted()
    {
        static::addGlobalScope(new TenantScope);

        static::creating(function ($product) {
            if (app()->has('currentTenantId')) {
                $product->tenant_id = app('currentTenantId');
            }
        });
    }

    public function tenant()
    {
        return $this->belongsTo(Tenant::class);
    }

    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }
}
