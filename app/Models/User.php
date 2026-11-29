<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    /** use HasFactory<UserFactory> */
    use HasFactory, Notifiable, HasRoles;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'two_factor_secret',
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
        ];
    }

    /**
     * Override Spatie's hasRole to support session-based impersonation.
     */
    public function hasRole($role, $guard = null)
    {
        if (session()->has('impersonated_role')) {
            return session('impersonated_role') === $role;
        }
        return parent::hasRole($role, $guard);
    }

    /**
     * Override Spatie's hasAnyRole to support session-based impersonation.
     */
    public function hasAnyRole($roles, $guard = null)
    {
        if (session()->has('impersonated_role')) {
            $impersonated = session('impersonated_role');
            $rolesArray = is_array($roles) ? $roles : [$roles];
            return in_array($impersonated, $rolesArray);
        }
        return parent::hasAnyRole($roles, $guard);
    }
}
