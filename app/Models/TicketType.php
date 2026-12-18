<?php

namespace App\Models;

use App\Enums\OrderStatus;
use Database\Factories\TicketTypeFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['event_id', 'name', 'price', 'total_quantity', 'max_per_order'])]
class TicketType extends Model
{
    /** @use HasFactory<TicketTypeFactory> */
    use HasFactory;

    public function event(): BelongsTo
    {
        return $this->belongsTo(Event::class);
    }

    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function tickets(): HasMany
    {
        return $this->hasMany(Ticket::class);
    }

    /**
     * Adds `reserved_quantity`: seats in paid orders plus seats held by pending
     * orders that haven't expired yet. Done as a subquery, so it's one query
     * no matter how many ticket types are loaded (no N+1).
     *
     * Counts order_items, not tickets, because tickets are only created after
     * payment — a pending hold has order_items but no tickets yet.
     */
    public function scopeWithReservedQuantity(Builder $query): void
    {
        $query->withSum(['orderItems as reserved_quantity' => function (Builder $items) {
            $items->whereHas('order', function (Builder $order) {
                // Wrap the OR in its own group so it can't escape and match unrelated orders.
                $order->where(function (Builder $q) {
                    $q->where('status', OrderStatus::Paid)
                        ->orWhere(function (Builder $q) {
                            $q->where('status', OrderStatus::Pending)
                                ->where('expires_at', '>', now());
                        });
                });
            });
        }], 'quantity');
    }

    /**
     * Requires withReservedQuantity() to be loaded. The sum is null when there
     * are no orders, so (int) turns it into 0.
     */
    public function availableQuantity(): int
    {
        return max(0, $this->total_quantity - (int) $this->reserved_quantity);
    }
}
