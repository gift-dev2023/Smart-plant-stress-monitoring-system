<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Alert extends Model
{
    use HasFactory;

    protected $fillable = [
        'plant_id',
        'sensor_data_id',
        'alert_type',
        'severity',
        'title',
        'message',
        'is_acknowledged',
        'acknowledged_at',
    ];

    protected $casts = [
        'is_acknowledged' => 'boolean',
        'acknowledged_at' => 'datetime',
    ];

    public function plant(): BelongsTo
    {
        return $this->belongsTo(Plant::class);
    }

    public function sensorData(): BelongsTo
    {
        return $this->belongsTo(SensorData::class);
    }

    public function acknowledge(): void
    {
        $this->update([
            'is_acknowledged' => true,
            'acknowledged_at' => now(),
        ]);
    }

    public function scopeUnacknowledged($query)
    {
        return $query->where('is_acknowledged', false);
    }

    public function scopeBySeverity($query, string $severity)
    {
        return $query->where('severity', $severity);
    }

    public function getSeverityColorAttribute(): string
    {
        return match($this->severity) {
            'low' => 'warning',
            'medium' => 'info',
            'high' => 'danger',
            'critical' => 'dark',
            default => 'secondary'
        };
    }

    public static function getAlertIcon(string $alertType): string
    {
        return match($alertType) {
            'water_stress' => '💧',
            'nutrient_stress' => '🌱',
            'temperature_stress' => '🌡️',
            'system_error' => '⚠️',
            default => '📢'
        };
    }
}
