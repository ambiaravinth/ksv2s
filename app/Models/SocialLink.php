<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property string $platform
 * @property string|null $url
 */
class SocialLink extends Model
{
    /**
     * @var array<string, array{label: string, aria_label: string, icon: string, input_type: string, placeholder: string}>
     */
    public const PLATFORMS = [
        'instagram' => [
            'label' => 'Instagram profile URL',
            'aria_label' => 'Instagram',
            'icon' => 'bi-instagram',
            'input_type' => 'url',
            'placeholder' => 'https://www.instagram.com/your-profile',
        ],
        'facebook' => [
            'label' => 'Facebook page URL',
            'aria_label' => 'Facebook',
            'icon' => 'bi-facebook',
            'input_type' => 'url',
            'placeholder' => 'https://www.facebook.com/your-page',
        ],
        'email' => [
            'label' => 'Email address',
            'aria_label' => 'Email',
            'icon' => 'bi-envelope-fill',
            'input_type' => 'email',
            'placeholder' => 'hello@example.com',
        ],
        'threads' => [
            'label' => 'Threads profile URL',
            'aria_label' => 'Threads',
            'icon' => 'bi-threads',
            'input_type' => 'url',
            'placeholder' => 'https://www.threads.net/@your-profile',
        ],
        'tiktok' => [
            'label' => 'TikTok profile URL',
            'aria_label' => 'TikTok',
            'icon' => 'bi-tiktok',
            'input_type' => 'url',
            'placeholder' => 'https://www.tiktok.com/@your-profile',
        ],
        'youtube' => [
            'label' => 'YouTube channel URL',
            'aria_label' => 'YouTube',
            'icon' => 'bi-youtube',
            'input_type' => 'url',
            'placeholder' => 'https://www.youtube.com/@your-channel',
        ],
        'whatsapp' => [
            'label' => 'WhatsApp URL',
            'aria_label' => 'WhatsApp',
            'icon' => 'bi-whatsapp',
            'input_type' => 'url',
            'placeholder' => 'https://wa.me/your-number',
        ],
        'x' => [
            'label' => 'X profile URL',
            'aria_label' => 'X',
            'icon' => 'bi-twitter-x',
            'input_type' => 'url',
            'placeholder' => 'https://x.com/your-profile',
        ],
        'linkedin' => [
            'label' => 'LinkedIn page URL',
            'aria_label' => 'LinkedIn',
            'icon' => 'bi-linkedin',
            'input_type' => 'url',
            'placeholder' => 'https://www.linkedin.com/company/your-page',
        ],
    ];

    protected $fillable = [
        'platform',
        'url',
    ];
}
