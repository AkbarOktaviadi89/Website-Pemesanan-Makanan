<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Order extends Model
{
    use HasFactory;
    protected $guarded = ['id'];

    /**
     * Get the user that owns the Order
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Get the menu that owns the Order
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function menu(): BelongsTo
    {
        return $this->belongsTo(Menu::class, 'menu_id');
    }

     /**
     * Get the total amount for this order line.
     */
    public function getLineTotal()
    {
        return $this->quantity * $this->menu->price;
    }

    /**
     * Scope to get orders by code with calculated total.
     */
    public function scopeWithTotal($query, $code)
    {
        return $query->where('code', $code)
            ->with('menu')
            ->get()
            ->sum(function($order) {
                return $order->quantity * $order->menu->price;
            });
    }
}
