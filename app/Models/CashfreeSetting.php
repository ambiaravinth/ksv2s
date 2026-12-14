<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * @property bool $is_enabled
 * @property string $environment
 * @property string|null $app_id
 * @property string|null $secret_key
 */
class CashfreeSetting extends Model
{
    protected $hidden = [
        'app_id',
        'secret_key',
    ];

    protected $fillable = [
        'is_enabled',
        'environment',
        'app_id',
        'secret_key',
    ];

    protected function casts(): array
    {
        return [
            'is_enabled' => 'boolean',
            'app_id' => 'encrypted',
            'secret_key' => 'encrypted',
        ];
    }

    public function hasCredentials(): bool
    {
        return filled($this->app_id) && filled($this->secret_key);
    }

    public function apiBaseUrl(): string
    {
        return $this->environment === 'production'
            ? 'https://api.cashfree.com/pg'
            : 'https://sandbox.cashfree.com/pg';
    }
}
