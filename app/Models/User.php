<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Str;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'clinic_name',
        'phone',
        'crm',
        'specialty',
        'auto_confirm',
        'auto_reminder',
        'notify_by_email',
        'notify_by_whatsapp',
        'confirm_message_template',
        'reminder_message_template',
        'public_booking_slug',
        'public_booking_enabled',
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
            'auto_confirm' => 'boolean',
            'auto_reminder' => 'boolean',
            'notify_by_email' => 'boolean',
            'notify_by_whatsapp' => 'boolean',
            'public_booking_enabled' => 'boolean',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (self $user): void {
            if (blank($user->public_booking_slug)) {
                $user->public_booking_slug = static::generatePublicBookingSlug(
                    $user->clinic_name ?: $user->name
                );
            }
        });
    }

    public function patients(): HasMany
    {
        return $this->hasMany(Patient::class);
    }

    public function appointments(): HasMany
    {
        return $this->hasMany(Appointment::class);
    }

    public function getPublicBookingUrlAttribute(): string
    {
        return route('public.booking.show', $this->public_booking_slug);
    }

    public static function generatePublicBookingSlug(string $base): string
    {
        $slug = Str::slug($base);
        $slug = $slug !== '' ? $slug : 'clinica';
        $candidate = $slug;
        $suffix = 1;

        while (static::where('public_booking_slug', $candidate)->exists()) {
            $candidate = "{$slug}-{$suffix}";
            $suffix++;
        }

        return $candidate;
    }
}
