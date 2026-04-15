<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Patient extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'name',
        'phone',
        'email',
        'birth_date',
        'cpf',
        'lead_source',
        'notes',
        'address',
        'active',
    ];

    protected function casts(): array
    {
        return [
            'birth_date' => 'date',
            'active' => 'boolean',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function appointments(): HasMany
    {
        return $this->hasMany(Appointment::class);
    }

    public function prescriptions(): HasMany
    {
        return $this->hasMany(Prescription::class);
    }

    public function getLeadSourceLabelAttribute(): string
    {
        return match($this->lead_source) {
            'indicacao' => 'Indicação',
            'instagram' => 'Instagram',
            'google' => 'Google',
            'facebook' => 'Facebook',
            'whatsapp' => 'WhatsApp',
            default => 'Outro',
        };
    }
}
