<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SensorData extends Model
{
    use HasFactory;

    protected $fillable = [
        'plant_id',
        'soil_moisture',
        'temperature',
        'humidity',
        'light_intensity',
        'plant_status',
        'classification_method',
        'confidence_score',
    ];

    protected $casts = [
        'soil_moisture' => 'float',
        'temperature' => 'float',
        'humidity' => 'float',
        'light_intensity' => 'float',
        'confidence_score' => 'float',
    ];

    public function plant(): BelongsTo
    {
        return $this->belongsTo(Plant::class);
    }

    public function alerts(): HasMany
    {
        return $this->hasMany(Alert::class);
    }

    public function getIsStressedAttribute(): bool
    {
        return $this->plant_status !== 'healthy';
    }

    public function scopeLatestForPlant($query, $plantId)
    {
        return $query->where('plant_id', $plantId)->latest()->first();
    }

    public function scopeRecent($query, int $hours = 24)
    {
        return $query->where('created_at', '>=', now()->subHours($hours));
    }

    public static function getStatusColor(string $status): string
    {
        return match($status) {
            'healthy' => 'success',
            'water_stress' => 'info',
            'nutrient_stress' => 'warning',
            'temperature_stress' => 'danger',
            default => 'secondary'
        };
    }
}
