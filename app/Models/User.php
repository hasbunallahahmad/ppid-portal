<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Andreia\FilamentUiSwitcher\Models\Traits\HasUiPreferences;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Observers\UserObserver;
use Illuminate\Database\Eloquent\Relations\HasOne;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable, HasUiPreferences, SoftDeletes;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'phone',
        'avatar',
        'role'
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
            'deleted_at' => 'datetime',
            'ui_preferences' => 'array'
        ];
    }
    public function ppidPosts()
    {
        return $this->hasMany(PpidPost::class);
    }
    public function informationRequests()
    {
        return $this->hasMany(InformationRequest::class, 'assigned_to');
    }
    public function letterDispositions()
    {
        return $this->hasMany(LetterDisposition::class, 'assigned_to');
    }

    public function accessibilitySetting()
    {
        return $this->hasOne(AccessibilitySetting::class);
    }

    /**
     * Get the landing page for this user
     */
    public function landingPage(): HasOne
    {
        return $this->hasOne(UserLandingPage::class);
    }

    /**
     * Boot method to register observers
     */
    protected static function boot()
    {
        parent::boot();
        static::observe(UserObserver::class);
    }
}
