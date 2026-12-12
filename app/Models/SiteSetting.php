<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property string $store_name
 * @property string $tagline
 * @property string|null $store_mobile
 * @property string|null $store_address
 * @property string $announcement
 * @property string $hero_eyebrow
 * @property string $hero_title
 * @property string $hero_highlight
 * @property string $hero_description
 * @property string|null $logo_path
 * @property string|null $hero_image_path
 */
class SiteSetting extends Model
{
    protected $fillable = [
        'store_name',
        'tagline',
        'store_mobile',
        'store_address',
        'announcement',
        'hero_eyebrow',
        'hero_title',
        'hero_highlight',
        'hero_description',
        'logo_path',
        'hero_image_path',
    ];

    public function logoUrl(): string
    {
        return $this->logo_path === null
            ? asset('styles/images/logo-tr.png')
            : asset('storage/'.$this->logo_path);
    }

    public function heroImageUrl(): string
    {
        return $this->hero_image_path === null
            ? asset('styles/images/background/back001.png')
            : asset('storage/'.$this->hero_image_path);
    }
}
