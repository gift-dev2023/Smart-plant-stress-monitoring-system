@extends('layouts.app')

@section('content')

<style>
/* ================================================
   PLANTSENSE DASHBOARD — WHITE & MAROON THEME
   ================================================ */

@import url('https://fonts.googleapis.com/css2?family=Playfair+Display:wght@500;600&family=DM+Sans:ital,wght@0,300;0,400;0,500;1,400&display=swap');

:root {
    --maroon:         #800020;
    --maroon-dark:    #5c0018;
    --maroon-light:   #a3002a;
    --maroon-pale:    #f7e9ec;
    --maroon-muted:   #edd0d6;
    --white:          #ffffff;
    --off-white:      #fafafa;
    --surface:        #f4f0f1;
    --text-primary:   #1a0a0d;
    --text-secondary: #6b4450;
    --text-muted:     #9e7680;
    --border:         rgba(128,0,32,0.10);
    --border-strong:  rgba(128,0,32,0.22);
    --success:        #2d6a4f;
    --success-bg:     #e8f5ee;
    --warning:        #7d4f00;
    --warning-bg:     #fff3cd;
    --radius-sm:      6px;
    --radius-md:      10px;
    --radius-lg:      14px;
    --shadow-sm:      0 1px 4px rgba(128,0,32,0.07);
    --shadow-md:      0 4px 16px rgba(128,0,32,0.11);
}

/* ---- Reset ---- */
*, *::before, *::after { box-sizing: border-box; }

a { text-decoration: none; }

/* Outer wrapper — sits inside Bootstrap's .container or content area */
.ps-wrap {
    font-family: 'DM Sans', sans-serif;
    background: var(--surface);
    color: var(--text-primary);
    min-height: 100vh;
    margin: -20px -15px 0;   /* flush against Bootstrap padding */
}

/* ================================================
   TOPBAR
   ================================================ */
.ps-topbar {
    background: var(--maroon);
    height: 62px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 0 2rem;
    position: sticky;
    top: 0;
    z-index: 1000;
    box-shadow: 0 2px 16px rgba(92,0,24,0.28);
}

.ps-logo {
    font-family: 'Playfair Display', serif;
    font-size: 19px;
    font-weight: 600;
    color: #fff;
    letter-spacing: 0.02em;
    display: flex;
    align-items: center;
    gap: 10px;
}

.ps-logo-icon {
    width: 32px;
    height: 32px;
    background: rgba(255,255,255,0.14);
    border: 1px solid rgba(255,255,255,0.22);
    border-radius: 8px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 17px;
}

.ps-nav {
    display: flex;
    align-items: center;
    gap: 1.5rem;
}

.ps-nav a {
    font-size: 13px;
    font-weight: 400;
    color: rgba(255,255,255,0.70);
    letter-spacing: 0.025em;
    transition: color 0.18s;
    padding-bottom: 3px;
    border-bottom: 2px solid transparent;
    text-decoration: none;
}

.ps-nav a:hover { color: #fff; }

.ps-nav a.active {
    color: #fff;
    font-weight: 500;
    border-bottom-color: rgba(255,255,255,0.55);
}

.ps-live-pill {
    display: flex;
    align-items: center;
    gap: 6px;
    background: rgba(255,255,255,0.12);
    border: 1px solid rgba(255,255,255,0.2);
    border-radius: 20px;
    padding: 4px 13px;
    font-size: 12px;
    color: #fff;
}

.ps-live-dot {
    width: 7px;
    height: 7px;
    background: #4ade80;
    border-radius: 50%;
    animation: ps-blink 2s ease-in-out infinite;
    display: inline-block;
}

@keyframes ps-blink {
    0%, 100% { opacity: 1; }
    50%       { opacity: 0.35; }
}

/* ================================================
   PAGE SHELL
   ================================================ */
.ps-page {
    max-width: 1200px;
    margin: 0 auto;
    padding: 0 2rem 3rem;
}

/* ---- Page header ---- */
.ps-page-header {
    display: flex;
    align-items: flex-end;
    justify-content: space-between;
    padding: 2rem 0 1.75rem;
    flex-wrap: wrap;
    gap: 1rem;
}

.ps-page-header h1 {
    font-family: 'Playfair Display', serif;
    font-size: 27px;
    font-weight: 500;
    color: var(--text-primary);
    margin: 0 0 4px;
    line-height: 1.2;
}

.ps-page-header p {
    font-size: 13px;
    color: var(--text-muted);
    margin: 0;
}

.ps-eyebrow {
    font-size: 11px;
    font-weight: 500;
    letter-spacing: 0.08em;
    text-transform: uppercase;
    color: var(--text-muted);
    margin-bottom: 5px;
}

.ps-header-actions {
    display: flex;
    gap: 8px;
    align-items: center;
}

/* ---- Buttons ---- */
.btn-ps-primary {
    background: var(--maroon) !important;
    color: #fff !important;
    border: none !important;
    border-radius: var(--radius-sm) !important;
    padding: 9px 18px !important;
    font-size: 13px !important;
    font-family: 'DM Sans', sans-serif !important;
    font-weight: 500 !important;
    cursor: pointer;
    letter-spacing: 0.025em;
    display: inline-flex;
    align-items: center;
    gap: 6px;
    transition: background 0.18s, transform 0.12s;
    text-decoration: none !important;
    line-height: 1.4;
}

.btn-ps-primary:hover {
    background: var(--maroon-dark) !important;
    color: #fff !important;
    text-decoration: none !important;
}

.btn-ps-primary:active { transform: scale(0.98); }

.btn-ps-outline {
    background: transparent !important;
    color: var(--maroon) !important;
    border: 1px solid var(--border-strong) !important;
    border-radius: var(--radius-sm) !important;
    padding: 9px 18px !important;
    font-size: 13px !important;
    font-family: 'DM Sans', sans-serif !important;
    font-weight: 500 !important;
    cursor: pointer;
    letter-spacing: 0.025em;
    display: inline-flex;
    align-items: center;
    gap: 6px;
    transition: background 0.18s;
    text-decoration: none !important;
    line-height: 1.4;
}

.btn-ps-outline:hover {
    background: var(--maroon-pale) !important;
    color: var(--maroon) !important;
    text-decoration: none !important;
}

/* ================================================
   STAT CARDS
   ================================================ */
.ps-stats-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 14px;
    margin-bottom: 1.75rem;
}

.ps-stat-card {
    background: var(--white);
    border-radius: var(--radius-lg);
    border: 1px solid var(--border);
    padding: 1.35rem 1.25rem 1.1rem;
    position: relative;
    overflow: hidden;
    box-shadow: var(--shadow-sm);
    transition: box-shadow 0.2s, transform 0.2s;
}

.ps-stat-card:hover {
    box-shadow: var(--shadow-md);
    transform: translateY(-2px);
}

.ps-stat-card::after {
    content: '';
    position: absolute;
    top: 0; left: 0; right: 0;
    height: 3px;
    border-radius: var(--radius-lg) var(--radius-lg) 0 0;
}

.ps-stat-card.ps-total::after    { background: var(--maroon); }
.ps-stat-card.ps-healthy::after  { background: var(--success); }
.ps-stat-card.ps-stressed::after { background: #b45309; }
.ps-stat-card.ps-alerts::after   { background: var(--maroon); }

.ps-stat-label {
    font-size: 11px;
    font-weight: 500;
    letter-spacing: 0.08em;
    text-transform: uppercase;
    color: var(--text-muted);
    margin-bottom: 8px;
    display: block;
}

.ps-stat-value {
    font-size: 34px;
    font-weight: 300;
    line-height: 1;
    margin-bottom: 7px;
    font-family: 'DM Sans', sans-serif;
    display: block;
}

.ps-total   .ps-stat-value { color: var(--maroon); font-weight: 400; }
.ps-healthy .ps-stat-value { color: var(--success); }
.ps-stressed .ps-stat-value { color: #92400e; }
.ps-alerts  .ps-stat-value { color: var(--maroon); }

.ps-stat-sub {
    font-size: 12px;
    color: var(--text-muted);
    display: block;
}

.ps-stat-icon {
    position: absolute;
    top: 1.1rem;
    right: 1.1rem;
    font-size: 26px;
    opacity: 0.14;
}

/* ================================================
   MAIN TWO-COLUMN GRID
   ================================================ */
.ps-main-grid {
    display: grid;
    grid-template-columns: 1fr 340px;
    gap: 16px;
    align-items: start;
}

/* ================================================
   CARD COMPONENT
   ================================================ */
.ps-card {
    background: var(--white);
    border-radius: var(--radius-lg);
    border: 1px solid var(--border);
    box-shadow: var(--shadow-sm);
    overflow: hidden;
    margin-bottom: 16px;
}

.ps-card-header {
    padding: 1rem 1.25rem;
    border-bottom: 1px solid var(--border);
    display: flex;
    align-items: center;
    justify-content: space-between;
    background: var(--off-white);
}

.ps-card-title {
    font-size: 12px;
    font-weight: 500;
    letter-spacing: 0.07em;
    text-transform: uppercase;
    color: var(--maroon);
    margin: 0;
}

.ps-card-body { padding: 1.25rem; }

.ps-card-action {
    font-size: 12px;
    color: var(--maroon);
    background: var(--maroon-pale);
    border: 1px solid var(--maroon-muted);
    border-radius: 20px;
    padding: 4px 12px;
    font-weight: 500;
    cursor: pointer;
    transition: background 0.15s;
    display: inline-flex;
    align-items: center;
    gap: 4px;
    text-decoration: none;
}

.ps-card-action:hover {
    background: var(--maroon-muted);
    color: var(--maroon);
    text-decoration: none;
}

/* ================================================
   PLANT CARDS GRID
   ================================================ */
.ps-plants-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 12px;
}

.ps-plant-card {
    border: 1px solid var(--border);
    border-radius: var(--radius-md);
    padding: 1rem;
    background: var(--off-white);
    transition: box-shadow 0.2s, border-color 0.2s;
}

.ps-plant-card:hover { box-shadow: var(--shadow-md); }

.ps-plant-card.ps-status-stressed { border-color: rgba(128,0,32,0.26); }
.ps-plant-card.ps-status-critical {
    border-color: rgba(128,0,32,0.45);
    background: #fff8f9;
}

.ps-plant-name {
    font-size: 14px;
    font-weight: 500;
    color: var(--text-primary);
    margin: 0 0 2px;
}

.ps-plant-species {
    font-size: 11px;
    color: var(--text-muted);
    font-style: italic;
    margin: 0 0 10px;
}

.ps-sensor-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 6px;
    margin-bottom: 10px;
}

.ps-sensor-item {
    background: var(--white);
    border: 1px solid var(--border);
    border-radius: var(--radius-sm);
    padding: 7px 8px;
    text-align: center;
}

.ps-sensor-icon { font-size: 14px; line-height: 1; display: block; }
.ps-sensor-val  { font-size: 13px; font-weight: 500; color: var(--text-primary); display: block; margin-top: 3px; }
.ps-sensor-key  { font-size: 10px; color: var(--text-muted); display: block; margin-top: 1px; }

.ps-no-data {
    font-size: 12px;
    color: var(--text-muted);
    font-style: italic;
    padding: 8px 0;
    margin: 0 0 10px;
}

/* ================================================
   BADGE COMPONENT
   ================================================ */
.ps-badge {
    display: inline-flex;
    align-items: center;
    font-size: 10px;
    font-weight: 500;
    letter-spacing: 0.05em;
    text-transform: uppercase;
    padding: 3px 9px;
    border-radius: 20px;
    line-height: 1.4;
}

.ps-badge-healthy  { background: var(--success-bg);  color: var(--success); }
.ps-badge-stressed { background: var(--warning-bg);  color: var(--warning); }
.ps-badge-critical { background: var(--maroon-pale); color: var(--maroon);  }
.ps-badge-unknown  { background: #f0f0f0;            color: #555; }
.ps-badge-alert    { background: var(--maroon);      color: #fff; margin-left: 5px; }

.ps-badge-sev-high { background: var(--maroon);     color: #fff; }
.ps-badge-sev-med  { background: var(--warning-bg); color: var(--warning); }
.ps-badge-sev-low  { background: var(--success-bg); color: var(--success); }

.ps-alert-count-badge {
    background: var(--maroon);
    color: #fff;
    font-size: 11px;
    font-weight: 500;
    padding: 2px 9px;
    border-radius: 12px;
    letter-spacing: 0.02em;
}

/* ================================================
   RECENT DATA LIST
   ================================================ */
.ps-data-item {
    padding: 11px 1.25rem;
    border-bottom: 1px solid var(--border);
    transition: background 0.15s;
}

.ps-data-item:last-child { border-bottom: none; }
.ps-data-item:hover { background: var(--maroon-pale); }

.ps-data-row {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 3px;
}

.ps-data-name { font-size: 13px; font-weight: 500; color: var(--text-primary); }
.ps-data-time { font-size: 11px; color: var(--text-muted); margin-bottom: 5px; display: block; }

.ps-data-sensors {
    display: flex;
    gap: 5px;
    flex-wrap: wrap;
}

.ps-data-sensor {
    font-size: 11px;
    color: var(--text-secondary);
    background: var(--surface);
    border: 1px solid var(--border);
    padding: 2px 7px;
    border-radius: 4px;
}

/* ================================================
   ALERT LIST
   ================================================ */
.ps-alert-item {
    padding: 11px 1.25rem;
    border-bottom: 1px solid var(--border);
    transition: background 0.15s;
}

.ps-alert-item:last-child { border-bottom: none; }
.ps-alert-item:hover { background: #fff5f6; }

.ps-alert-inner {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    gap: 10px;
}

.ps-alert-body { flex: 1; min-width: 0; }

.ps-alert-title {
    font-size: 13px;
    font-weight: 500;
    color: var(--maroon-dark);
    margin: 0 0 3px;
}

.ps-alert-msg {
    font-size: 12px;
    color: var(--text-secondary);
    line-height: 1.5;
    margin: 0 0 4px;
}

.ps-alert-meta {
    font-size: 11px;
    color: var(--text-muted);
    margin: 0;
}

/* ================================================
   EMPTY STATES
   ================================================ */
.ps-empty {
    text-align: center;
    padding: 2.5rem 1rem;
    color: var(--text-muted);
}

.ps-empty-icon { font-size: 36px; margin-bottom: 8px; opacity: 0.4; display: block; }
.ps-empty p    { font-size: 13px; margin: 0; line-height: 1.6; }

/* ================================================
   STATUS FOOTER BAR
   ================================================ */
.ps-status-bar {
    background: var(--maroon-pale);
    border: 1px solid var(--maroon-muted);
    border-radius: var(--radius-md);
    padding: 10px 1.5rem;
    display: flex;
    align-items: center;
    gap: 2rem;
    font-size: 12px;
    color: var(--text-secondary);
    margin-top: 0.5rem;
    flex-wrap: wrap;
}

.ps-status-bar span {
    display: flex;
    align-items: center;
    gap: 5px;
}

.ps-countdown {
    font-weight: 500;
    color: var(--maroon);
}

/* ================================================
   RESPONSIVE
   ================================================ */
@media (max-width: 1024px) {
    .ps-main-grid   { grid-template-columns: 1fr; }
    .ps-stats-grid  { grid-template-columns: repeat(2, 1fr); }
    .ps-plants-grid { grid-template-columns: repeat(2, 1fr); }
}

@media (max-width: 640px) {
    .ps-wrap        { margin: -20px -10px 0; }
    .ps-page        { padding: 0 1rem 2rem; }
    .ps-topbar      { padding: 0 1rem; }
    .ps-stats-grid  { grid-template-columns: 1fr 1fr; gap: 10px; }
    .ps-plants-grid { grid-template-columns: 1fr; }
    .ps-page-header { flex-direction: column; align-items: flex-start; }
    .ps-nav a:not(.active) { display: none; }
}
</style>

{{-- =====================================================
     OUTER WRAPPER
     ===================================================== --}}
<div class="ps-wrap">

    {{-- ==================== TOPBAR ==================== --}}
    <nav class="ps-topbar">
        <div class="ps-logo">
            <div class="ps-logo-icon">🌿</div>
            PlantSense
        </div>

        <div class="ps-nav">
            <a href="{{ url('/dashboard') }}" class="active">Dashboard</a>
            <a href="{{ route('plants.index') }}">Plants</a>
            <a href="#">Sensors</a>
            <a href="#">Reports</a>
            <div class="ps-live-pill">
                <span class="ps-live-dot"></span>
                Live
            </div>
        </div>
    </nav>

    {{-- ==================== PAGE BODY ==================== --}}
    <div class="ps-page">

        {{-- Page Header --}}
        <div class="ps-page-header">
            <div>
                <div class="ps-eyebrow">Overview</div>
                <h1>Plant Monitoring Dashboard</h1>
                <p>Real-time plant health monitoring · Auto-refreshes every 30 seconds</p>
            </div>
            <div class="ps-header-actions">
                <a href="{{ route('plants.create') }}" class="btn-ps-outline">+ Add Plant</a>
                <a href="{{ route('plants.index') }}" class="btn-ps-primary">View All Plants →</a>
            </div>
        </div>

        {{-- ==================== STAT CARDS ==================== --}}
        <div class="ps-stats-grid" id="stats-container">

            <div class="ps-stat-card ps-total">
                <div class="ps-stat-icon">🌱</div>
                <span class="ps-stat-label">Total Plants</span>
                <span class="ps-stat-value" id="total-plants">{{ $plants->count() }}</span>
                <span class="ps-stat-sub">Across all locations</span>
            </div>

            <div class="ps-stat-card ps-healthy">
                <div class="ps-stat-icon">✅</div>
                <span class="ps-stat-label">Healthy Plants</span>
                <span class="ps-stat-value" id="healthy-plants">
                    {{ $plants->filter(fn($p) => $p->latest_status === 'healthy')->count() }}
                </span>
                <span class="ps-stat-sub">Currently thriving</span>
            </div>

            <div class="ps-stat-card ps-stressed">
                <div class="ps-stat-icon">⚠️</div>
                <span class="ps-stat-label">Stressed Plants</span>
                <span class="ps-stat-value" id="stressed-plants">
                    {{ $plants->filter(fn($p) => in_array($p->latest_status, ['stressed','needs_water','over_watered']))->count() }}
                </span>
                <span class="ps-stat-sub">Needs attention</span>
            </div>

            <div class="ps-stat-card ps-alerts">
                <div class="ps-stat-icon">🔔</div>
                <span class="ps-stat-label">Active Alerts</span>
                <span class="ps-stat-value" id="active-alerts">{{ $activeAlerts->count() }}</span>
                <span class="ps-stat-sub">Unresolved issues</span>
            </div>

        </div>

        {{-- ==================== MAIN GRID ==================== --}}
        <div class="ps-main-grid">

            {{-- ===== LEFT: Plants ===== --}}
            <div>
                <div class="ps-card">
                    <div class="ps-card-header">
                        <span class="ps-card-title">Plants Status</span>
                        <a href="{{ route('plants.index') }}" class="ps-card-action">View All →</a>
                    </div>
                    <div class="ps-card-body">

                        @php
                            $statusCardMap = [
                                'healthy'      => 'ps-status-healthy',
                                'stressed'     => 'ps-status-stressed',
                                'critical'     => 'ps-status-critical',
                                'needs_water'  => 'ps-status-stressed',
                                'over_watered' => 'ps-status-stressed',
                            ];
                            $statusBadgeMap = [
                                'healthy'      => 'ps-badge-healthy',
                                'stressed'     => 'ps-badge-stressed',
                                'critical'     => 'ps-badge-critical',
                                'needs_water'  => 'ps-badge-stressed',
                                'over_watered' => 'ps-badge-stressed',
                            ];
                        @endphp

                        <div class="ps-plants-grid" id="plants-container">
                            @forelse($plants as $plant)
                                @php
                                    $sKey   = $plant->latest_status ?? 'unknown';
                                    $cClass = $statusCardMap[$sKey]  ?? '';
                                    $bClass = $statusBadgeMap[$sKey] ?? 'ps-badge-unknown';
                                    $sLabel = ucfirst(str_replace('_', ' ', $sKey));
                                    $nAlert = $plant->activeAlerts->count();
                                @endphp

                                <div class="ps-plant-card {{ $cClass }}">
                                    <p class="ps-plant-name">{{ $plant->name }}</p>
                                    <p class="ps-plant-species">{{ $plant->species ?? 'Unknown species' }}</p>

                                    @if($plant->latestSensorData)
                                        <div class="ps-sensor-grid">
                                            <div class="ps-sensor-item">
                                                <span class="ps-sensor-icon">💧</span>
                                                <span class="ps-sensor-val">{{ $plant->latestSensorData->soil_moisture }}%</span>
                                                <span class="ps-sensor-key">Moisture</span>
                                            </div>
                                            <div class="ps-sensor-item">
                                                <span class="ps-sensor-icon">🌡️</span>
                                                <span class="ps-sensor-val">{{ $plant->latestSensorData->temperature }}°C</span>
                                                <span class="ps-sensor-key">Temp</span>
                                            </div>
                                            <div class="ps-sensor-item">
                                                <span class="ps-sensor-icon">💨</span>
                                                <span class="ps-sensor-val">{{ $plant->latestSensorData->humidity }}%</span>
                                                <span class="ps-sensor-key">Humidity</span>
                                            </div>
                                            <div class="ps-sensor-item">
                                                <span class="ps-sensor-icon">☀️</span>
                                                <span class="ps-sensor-val">{{ $plant->latestSensorData->light_intensity }}</span>
                                                <span class="ps-sensor-key">Light (lx)</span>
                                            </div>
                                        </div>
                                    @else
                                        <p class="ps-no-data">No sensor data available</p>
                                    @endif

                                    <div>
                                        <span class="ps-badge {{ $bClass }}">{{ $sLabel }}</span>
                                        @if($nAlert > 0)
                                            <span class="ps-badge ps-badge-alert">
                                                {{ $nAlert }} {{ Str::plural('alert', $nAlert) }}
                                            </span>
                                        @endif
                                    </div>
                                </div>

                            @empty
                                <div style="grid-column:1/-1;">
                                    <div class="ps-empty">
                                        <span class="ps-empty-icon">🌱</span>
                                        <p>No plants registered yet.<br>Add your first plant to get started.</p>
                                        <a href="{{ route('plants.create') }}"
                                           class="btn-ps-primary"
                                           style="margin-top:14px; display:inline-flex;">
                                            + Add Plant
                                        </a>
                                    </div>
                                </div>
                            @endforelse
                        </div>

                    </div>
                </div>
            </div>

            {{-- ===== RIGHT: Sidebar ===== --}}
            <div>

                {{-- Recent Sensor Data --}}
                <div class="ps-card">
                    <div class="ps-card-header">
                        <span class="ps-card-title">Recent Sensor Data</span>
                    </div>
                    <div id="recent-data-container">
                        @forelse($recentData as $data)
                            @php
                                $bClass = $statusBadgeMap[$data->plant_status] ?? 'ps-badge-unknown';
                                $label  = ucfirst(str_replace('_', ' ', $data->plant_status));
                            @endphp
                            <div class="ps-data-item">
                                <div class="ps-data-row">
                                    <span class="ps-data-name">{{ $data->plant->name }}</span>
                                    <span class="ps-badge {{ $bClass }}">{{ $label }}</span>
                                </div>
                                <span class="ps-data-time">{{ $data->created_at->diffForHumans() }}</span>
                                <div class="ps-data-sensors">
                                    <span class="ps-data-sensor">💧 {{ $data->soil_moisture }}%</span>
                                    <span class="ps-data-sensor">🌡️ {{ $data->temperature }}°C</span>
                                    <span class="ps-data-sensor">💨 {{ $data->humidity }}%</span>
                                    <span class="ps-data-sensor">☀️ {{ $data->light_intensity }}</span>
                                </div>
                            </div>
                        @empty
                            <div class="ps-empty">
                                <span class="ps-empty-icon">📡</span>
                                <p>No sensor data recorded yet.</p>
                            </div>
                        @endforelse
                    </div>
                </div>

                {{-- Active Alerts --}}
                <div class="ps-card">
                    <div class="ps-card-header">
                        <span class="ps-card-title">Active Alerts</span>
                        <span class="ps-alert-count-badge" id="alert-count">{{ $activeAlerts->count() }}</span>
                    </div>
                    <div id="alerts-container">
                        @forelse($activeAlerts as $alert)
                            @php
                                $sevClass = match(strtolower($alert->severity)) {
                                    'high', 'critical' => 'ps-badge-sev-high',
                                    'medium', 'med'    => 'ps-badge-sev-med',
                                    default            => 'ps-badge-sev-low',
                                };
                            @endphp
                            <div class="ps-alert-item">
                                <div class="ps-alert-inner">
                                    <div class="ps-alert-body">
                                        <p class="ps-alert-title">{{ $alert->title }}</p>
                                        <p class="ps-alert-msg">{{ $alert->message }}</p>
                                        <p class="ps-alert-meta">
                                            {{ $alert->plant->name }} · {{ $alert->created_at->diffForHumans() }}
                                        </p>
                                    </div>
                                    <span class="ps-badge {{ $sevClass }}" style="flex-shrink:0;">
                                        {{ ucfirst($alert->severity) }}
                                    </span>
                                </div>
                            </div>
                        @empty
                            <div class="ps-empty">
                                <span class="ps-empty-icon">🎉</span>
                                <p>No active alerts.<br>All plants are happy!</p>
                            </div>
                        @endforelse
                    </div>
                </div>

            </div>
            {{-- end sidebar --}}

        </div>
        {{-- end ps-main-grid --}}

        {{-- ==================== STATUS BAR ==================== --}}
        <div class="ps-status-bar">
            <span>
                <span class="ps-live-dot"></span>
                Live monitoring active
            </span>
            <span>Last sync: just now</span>
            <span>{{ $plants->count() }} {{ Str::plural('sensor', $plants->count()) }} online</span>
            <span>Next refresh in <span class="ps-countdown" id="ps-countdown">30s</span></span>
        </div>

    </div>
    {{-- end ps-page --}}

</div>
{{-- end ps-wrap --}}

{{-- ==================== SCRIPTS ==================== --}}
<script>
/* ============================================================
   PlantSense Dashboard — Real-time Logic
   ============================================================ */

var secondsLeft = 30;
var countdownEl = document.getElementById('ps-countdown');

// Countdown ticker
setInterval(function () {
    secondsLeft--;
    if (countdownEl) countdownEl.textContent = secondsLeft + 's';
    if (secondsLeft <= 0) {
        secondsLeft = 30;
        fetchDashboardStats();
    }
}, 1000);

// Fetch latest stats
function fetchDashboardStats() {
    fetch('/api/dashboard/overview', {
        headers: {
            'Accept': 'application/json',
            'X-Requested-With': 'XMLHttpRequest'
        }
    })
    .then(function (res) {
        if (!res.ok) throw new Error('Network error');
        return res.json();
    })
    .then(function (data) {
        if (data.success && data.data && data.data.stats) {
            applyStats(data.data.stats);
        }
    })
    .catch(function (err) {
        console.warn('[PlantSense] Stats fetch failed:', err);
    });
}

function applyStats(stats) {
    function set(id, val) {
        var el = document.getElementById(id);
        if (el && val !== undefined && val !== null) el.textContent = val;
    }
    set('total-plants',    stats.total_plants);
    set('healthy-plants',  stats.healthy_plants);
    set('stressed-plants', stats.stressed_plants);
    set('active-alerts',   stats.active_alerts);
    set('alert-count',     stats.active_alerts);
}

// Initial load
document.addEventListener('DOMContentLoaded', function () {
    fetchDashboardStats();
});
</script>

@endsection