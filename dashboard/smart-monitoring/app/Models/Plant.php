<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Plant extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'species',
        'location',
        'description',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function sensorData(): HasMany
    {
        return $this->hasMany(SensorData::class)->latest();
    }

    public function alerts(): HasMany
    {
        return $this->hasMany(Alert::class)->latest();
    }

    public function latestSensorData()
    {
        return $this->hasOne(SensorData::class)->latest();
    }

    public function activeAlerts(): HasMany
    {
        return $this->alerts()->where('is_acknowledged', false);
    }

    public function getLatestStatusAttribute(): string
    {
        return $this->sensorData()->first()?->plant_status ?? 'healthy';
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
}
