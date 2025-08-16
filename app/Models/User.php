<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
// use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Carbon;

class User extends Authenticatable implements MustVerifyEmail
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'username',
        'first_name',
        'last_name',
        'phone',
        'email',
        'password',
        'password_decrypt',
        'is_delete',
        'is_locked',
        'failed_login',
        'last_time_password_update',
        'email_verified_at',
        'locked_at',
        'last_login_at',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
        'password_decrypt',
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
            'last_time_password_update' => 'datetime',
            'locked_at' => 'datetime',
            'last_login_at' => 'datetime',
            'is_delete' => 'boolean',
            'is_locked' => 'boolean',
        ];
    }

    /**
     * Scope a query to only include active users.
     *
     * @param  \Illuminate\Database\Eloquent\Builder  $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeActive($query)
    {
        return $query->where('is_delete', false);
    }

    /**
     * Scope a query to only include locked users.
     *
     * @param  \Illuminate\Database\Eloquent\Builder  $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeLocked($query)
    {
        return $query->where('is_locked', true);
    }

    /**
     * Get the user's full name.
     *
     * @return string
     */
    public function getFullNameAttribute()
    {
        return "{$this->first_name} {$this->last_name}";
    }

    /**
     * Encrypt the password_decrypt value before saving.
     *
     * @param  string  $value
     * @return void
     */
    // public function setPasswordDecryptAttribute($value)
    // {
    //     $this->attributes['password_decrypt'] = Crypt::encryptString($value);
    // }

    /**
     * Decrypt the password_decrypt value when accessing.
     *
     * @param  string  $value
     * @return string
     */
    // public function getPasswordDecryptAttribute($value)
    // {
    //     try {
    //         return $value ? Crypt::decryptString($value) : null;
    //     } catch (\Exception $e) {
    //         return null;
    //     }
    // }

    /**
     * Check if the user's password is expired.
     *
     * @param int $days Password validity period in days
     * @return bool
     */
    public function isPasswordExpired($days = 90)
    {
        if (!$this->last_time_password_update) {
            return true;
        }

        return $this->last_time_password_update->diffInDays(Carbon::now()) > $days;
    }

    /**
     * Increment failed login attempts and lock account if threshold reached.
     *
     * @param int $maxAttempts
     * @return void
     */
    public function recordFailedLoginAttempt($maxAttempts = 5)
    {
        $this->increment('failed_login');

        if ($this->failed_login >= $maxAttempts) {
            $this->update([
                'is_locked' => true,
                'locked_at' => now()
            ]);
        }
    }

    /**
     * Reset failed login attempts on successful login.
     *
     * @return void
     */
    public function resetFailedLoginAttempts()
    {
        $this->update([
            'failed_login' => 0,
            'last_login_at' => now()
        ]);
    }
}
