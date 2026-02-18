<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasApiTokens, HasFactory, Notifiable;

    // Role level constants
    public const ROLE_SALESMAN = 4;
    public const ROLE_CONTROLLER = 5;
    public const ROLE_MANAGER = 6;
    public const ROLE_SUPERVISOR = 7;
    public const ROLE_ADMIN = 8;
    public const ROLE_SUPERADMIN = 9;

    protected $table = 'sales_user';
    public $timestamps = false;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'username',
        'emailname',
        'password',
        // Add other columns as needed from legacy app
        'employeeid','ntlempnum','firstname','midname','lastname','title','extension','address',
        'city','postalcode','homephone','mobilphone','category','note','ccempl','photograph','nprospect','mpaswrd','mlevel',
        'dnactive','csupv','ntipe','id_brc','creby','cretime','modby','modtime',
        'calendar_token',
        'two_factor_secret',
        'two_factor_recovery_codes',
        'two_factor_confirmed_at',
    ];

    /**
     * The "booted" method of the model.
     */
    protected static function boot(): void
    {
        parent::boot();

        static::creating(function ($user) {
            $user->calendar_token = \Illuminate\Support\Str::random(60);
        });
    }

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
        'mpaswrd',
        'two_factor_secret',
        'two_factor_recovery_codes',
    ];

    /**
     * Get the password for the user.
     *
     * @return string
     */
    public function getAuthPassword()
    {
        return $this->mpaswrd;
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'password' => 'hashed',
            'two_factor_confirmed_at' => 'datetime',
        ];
    }

    /**
     * Check if user has 2FA enabled.
     */
    public function hasTwoFactorEnabled(): bool
    {
        return !is_null($this->two_factor_confirmed_at);
    }

    /**
     * Get the user's sessions.
     */
    public function sessions()
    {
        return $this->hasMany(UserSession::class);
    }

    // Role helper methods
    public function isSalesman(): bool { return $this->mlevel >= self::ROLE_SALESMAN; }
    public function isSupervisor(): bool { return $this->mlevel >= self::ROLE_SUPERVISOR; }
    public function isAdmin(): bool { return $this->mlevel >= self::ROLE_ADMIN; }
    public function isSuperAdmin(): bool { return $this->mlevel >= self::ROLE_SUPERADMIN; }

    public function getRoleName(): string
    {
        return match (true) {
            $this->mlevel >= self::ROLE_SUPERADMIN => 'Super Admin',
            $this->mlevel >= self::ROLE_ADMIN      => 'Admin',
            $this->mlevel >= self::ROLE_SUPERVISOR  => 'Supervisor',
            $this->mlevel >= self::ROLE_MANAGER     => 'Manager',
            $this->mlevel >= self::ROLE_CONTROLLER  => 'Controller',
            $this->mlevel >= self::ROLE_SALESMAN    => 'Salesman',
            default                                  => 'User',
        };
    }
}
