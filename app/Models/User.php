<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Filament\Models\Contracts\FilamentUser;
use Filament\Panel;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable implements FilamentUser
{
    use HasApiTokens, HasFactory, Notifiable;

    public const ROLE_ADMIN = 'admin';

    public const ROLE_CATALOG = 'catalog';

    public const ROLE_CONTENT = 'content';

    public const ROLE_SALES = 'sales';

    public const ROLE_SALES_FULL = 'sales_full';

    public const ROLE_SALES_LEADS_ONLY = 'sales_leads_only';

    public const ROLE_SALES_PRODUCTS_LEADS = 'sales_products_leads';

    public const ROLE_CUSTOMER = 'customer';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'phone',
        'company_name',
        'password',
        'is_admin',
        'role',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
        'is_admin' => 'boolean',
    ];

    public function isAdmin(): bool
    {
        return (bool) $this->is_admin || $this->role === self::ROLE_ADMIN;
    }

    public function hasRole(string $role): bool
    {
        if ($this->isAdmin()) {
            return true;
        }

        return $this->role === $role;
    }

    /**
     * @param  array<int, string>  $roles
     */
    public function hasAnyRole(array $roles): bool
    {
        if ($this->isAdmin()) {
            return true;
        }

        return in_array($this->role, $roles, true);
    }

    public function isCustomer(): bool
    {
        return $this->role === self::ROLE_CUSTOMER;
    }

    public function isStaff(): bool
    {
        if ($this->isAdmin()) {
            return true;
        }

        $role = $this->role;

        if ($role === null || $role === '' || $role === self::ROLE_CUSTOMER) {
            return false;
        }

        return true;
    }

    /**
     * Filament calls this on every /admin request (and after login).
     * Admins/staff must pass; storefront customers are blocked from /admin.
     */
    public function canAccessPanel(Panel $panel): bool
    {
        if ($panel->getId() !== 'admin') {
            return false;
        }

        if ($this->isAdmin()) {
            return true;
        }

        if ($this->isCustomer()) {
            return false;
        }

        return $this->isStaff();
    }

    public function initials(): string
    {
        $parts = preg_split('/\s+/', trim($this->name), 2);

        if (! $parts) {
            return '?';
        }

        $first = mb_substr($parts[0], 0, 1);
        $second = isset($parts[1]) ? mb_substr($parts[1], 0, 1) : '';

        return mb_strtoupper($first.$second);
    }
}
