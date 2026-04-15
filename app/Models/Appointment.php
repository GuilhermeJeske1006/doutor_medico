<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Appointment extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'patient_id',
        'date_time',
        'status',
        'notes',
        'confirmation_token',
        'confirmed_at',
        'payment_link',
        'payment_status',
        'price',
        'reminder_sent',
        'confirmation_sent',
        'confirmation_last_sent_at',
        'confirmation_attempts',
        'pre_consultation_sent_at',
    ];

    protected function casts(): array
    {
        return [
            'date_time' => 'datetime',
            'confirmed_at' => 'datetime',
            'reminder_sent' => 'boolean',
            'confirmation_sent' => 'boolean',
            'confirmation_last_sent_at' => 'datetime',
            'confirmation_attempts' => 'integer',
            'pre_consultation_sent_at' => 'datetime',
            'price' => 'decimal:2',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function patient(): BelongsTo
    {
        return $this->belongsTo(Patient::class);
    }

    public function preConsultation(): HasOne
    {
        return $this->hasOne(PreConsultation::class);
    }

    public function prescriptions(): HasMany
    {
        return $this->hasMany(Prescription::class);
    }

    public function getStatusColorAttribute(): string
    {
        return match($this->status) {
            'requested'   => 'orange',
            'scheduled'   => 'yellow',
            'confirmed'   => 'blue',
            'attended'    => 'green',
            'missed'      => 'red',
            'negotiating' => 'purple',
            default       => 'gray',
        };
    }

    public function getStatusLabelAttribute(): string
    {
        return match($this->status) {
            'requested'   => 'Solicitado',
            'scheduled'   => 'Agendado',
            'confirmed'   => 'Confirmado',
            'attended'    => 'Compareceu',
            'missed'      => 'Faltou',
            'negotiating' => 'Negociando',
            default       => 'Desconhecido',
        };
    }

    public function getStatusBadgeClassAttribute(): string
    {
        return match($this->status) {
            'requested'   => 'bg-orange-100 text-orange-800 border-orange-300',
            'scheduled'   => 'bg-yellow-100 text-yellow-800 border-yellow-300',
            'confirmed'   => 'bg-blue-100 text-blue-800 border-blue-300',
            'attended'    => 'bg-green-100 text-green-800 border-green-300',
            'missed'      => 'bg-red-100 text-red-800 border-red-300',
            'negotiating' => 'bg-purple-100 text-purple-800 border-purple-300',
            default       => 'bg-gray-100 text-gray-800 border-gray-300',
        };
    }
}
