<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property string $name
 * @property string $category
 * @property string $quantity
 * @property string $unit
 * @property string $reorder_level
 */
class StockItem extends Model
{
    protected $fillable = [
        'name',
        'category',
        'quantity',
        'unit',
        'reorder_level',
    ];

    protected function casts(): array
    {
        return [
            'quantity' => 'decimal:3',
            'reorder_level' => 'decimal:3',
        ];
    }

    public function isLowStock(): bool
    {
        return (float) $this->quantity <= (float) $this->reorder_level;
    }

    public function statusLabel(): string
    {
        if ((float) $this->quantity === 0.0) {
            return 'Out of stock';
        }

        return $this->isLowStock() ? 'Reorder' : 'In stock';
    }

    public function statusClass(): string
    {
        return (float) $this->quantity === 0.0
            ? 'status-low'
            : ($this->isLowStock() ? 'status-waiting' : 'status-live');
    }
}
