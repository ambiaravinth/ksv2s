<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Auth\MustVerifyEmail as MustVerifyEmailTrait;
use Illuminate\Contracts\Auth\MustVerifyEmail as MustVerifyEmailContract;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

/**
 * @property int $id
 * @property string $name
 * @property string $email
 * @property string $role
 * @property bool $is_active
 * @property string|null $mobile
 * @property string|null $address
 * @property string|null $landmark
 * @property string|null $pincode
 */
class User extends Authenticatable implements MustVerifyEmailContract
{
    public const ROLE_SUPERADMIN = 'superadmin';

    public const ROLE_ADMIN = 'admin';

    public const ROLE_NORMAL = 'normal';

    public const PERMISSION_ADMIN_DASHBOARD = 'admin.dashboard';

    public const PERMISSION_USERS_VIEW = 'users.view';

    public const PERMISSION_CREATE_USERS = 'users.create';

    public const PERMISSION_EDIT_USERS = 'users.edit';

    public const PERMISSION_DEACTIVATE_USERS = 'users.deactivate';

    public const PERMISSION_ACTIVATE_USERS = 'users.activate';

    public const PERMISSION_ASSIGN_ROLES = 'users.assign-role';

    public const PERMISSION_MANAGE_SUPERADMINS = 'users.manage-superadmin';

    public const PERMISSION_MANAGE_ROLES = 'roles.manage';

    public const PERMISSION_MANAGE_SUPERADMIN_ROLE = 'roles.manage-superadmin';

    public const PERMISSION_MANAGE_PERMISSIONS = 'permissions.manage';

    public const PERMISSION_MANAGE_SUPERADMIN_PERMISSIONS = 'permissions.manage-superadmin';

    /** @use HasFactory<UserFactory> */
    use HasFactory, MustVerifyEmailTrait, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'is_active',
        'gender',
        'mobile',
        'alternate_mobile',
        'address',
        'landmark',
        'pincode',
        'latitude',
        'longitude',
    ];

    protected $attributes = [
        'role' => self::ROLE_NORMAL,
        'is_active' => true,
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
        ];
    }

    public function roleDefinition(): BelongsTo
    {
        return $this->belongsTo(Role::class, 'role', 'key');
    }

    public function cartItems(): HasMany
    {
        return $this->hasMany(CartItem::class);
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    public function hasPermission(string $permission): bool
    {
        if (! $this->is_active || $this->role === self::ROLE_NORMAL) {
            return false;
        }

        $this->loadMissing('roleDefinition.permissions');

        return $this->roleDefinition?->permissions->contains('key', $permission) ?? false;
    }

    /**
     * @return Collection<int, Role>
     */
    public function assignableRoles(): Collection
    {
        if (! $this->hasPermission(self::PERMISSION_ASSIGN_ROLES)) {
            return new Collection;
        }

        return Role::query()
            ->when(
                $this->role !== self::ROLE_SUPERADMIN
                    || ! $this->hasPermission(self::PERMISSION_MANAGE_SUPERADMINS),
                fn ($query) => $query->where('key', '!=', self::ROLE_SUPERADMIN)
            )
            ->orderBy('name')
            ->get();
    }

    public function roleLabel(): string
    {
        return $this->roleDefinition?->name ?? ucfirst(str_replace(['-', '_'], ' ', $this->role));
    }
}
