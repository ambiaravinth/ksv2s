<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property string $name
 * @property string $brand
 * @property string $color
 * @property string $description
 * @property string $pack_size
 * @property string $price
 * @property string|null $image_path
 * @property bool $is_active
 * @property int $sort_order
 */
class Product extends Model
{
    protected $fillable = [
        'name',
        'brand',
        'color',
        'description',
        'pack_size',
        'price',
        'image_path',
        'is_active',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'is_active' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    public function imageUrl(): string
    {
        if ($this->image_path === null) {
            return asset('styles/images/product/p1.png');
        }

        if (str_starts_with($this->image_path, 'styles/')) {
            return asset($this->image_path);
        }

        return asset('storage/'.$this->image_path);
    }
}
