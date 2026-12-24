@extends('layouts.app')

@section('content')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />

<style>
    .dash-wrapper { max-width: 1200px; margin: 0 auto; padding: 24px 16px; }
    .kpi-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 16px; margin-bottom: 24px; }
    .kpi-card { background: #fff; border: 1px solid #e5e7eb; border-radius: 12px; padding: 20px; text-decoration: none; color: inherit; box-shadow: 0 1px 3px rgba(0,0,0,0.04); display: block; transition: border-color 0.15s; }
    .kpi-card:hover { border-color: #2563eb; }
    .kpi-label { font-size: 13px; color: #6b7280; margin-bottom: 6px; font-weight: 600; }
    .kpi-value { font-size: 28px; font-weight: 700; color: #111827; }

    .section-card { background: #fff; border: 1px solid #e5e7eb; border-radius: 12px; padding: 22px; box-shadow: 0 1px 3px rgba(0,0,0,0.04); margin-bottom: 24px; }
    .section-header { display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px; margin-bottom: 16px; }
    .section-title { font-size: 18px; font-weight: 700; color: #1f2937; margin: 0; }
    .controls-row { display: flex; gap: 8px; flex-wrap: wrap; align-items: center; }
    .filter-select { padding: 7px 12px; border: 1px solid #d1d5db; border-radius: 8px; font-size: 13px; font-weight: 600; color: #1e3a8a; background: #fff; cursor: pointer; }
    .btn-export { background: #2563eb; color: #fff; border: none; padding: 8px 14px; border-radius: 8px; font-size: 13px; font-weight: 600; text-decoration: none; cursor: pointer; }
    .btn-export:hover { background: #1d4ed8; }

    .area-grid { display: grid; grid-template-columns: 1.4fr 1fr; gap: 20px; align-items: start; }
    @media (max-width: 900px) { .area-grid { grid-template-columns: 1fr; } }
    #tanjongMalimMap { width: 100%; height: 340px; border-radius: 10px; border: 1px solid #e5e7eb; z-index: 1; }

    .area-table { width: 100%; border-collapse: collapse; }
    .area-table th { text-align: left; font-size: 12px; text-transform: uppercase; color: #64748b; padding: 10px 12px; border-bottom: 1px solid #e5e7eb; background: #f8fafc; }
    .area-table td { font-size: 14px; color: #1f2937; padding: 12px; border-bottom: 1px solid #f1f5f9; }
    .area-table tbody tr:last-child td { border-bottom: none; }
</style>

<div class="dash-wrapper">
    <!-- KPI Cards -->
    <div class="kpi-grid">
        <a href="{{ route('admin.users', ['role' => 'student']) }}" class="kpi-card">
            <div class="kpi-label">Total Students</div>
            <div class="kpi-value">{{ number_format($totalStudents) }}</div>
        </a>
        <a href="{{ route('admin.users', ['role' => 'landlord']) }}" class="kpi-card">
            <div class="kpi-label">Total Landlords</div>
            <div class="kpi-value">{{ number_format($totalLandlords) }}</div>
        </a>
        <div class="kpi-card">
            <div class="kpi-label">Approved Listings</div>
            <div class="kpi-value">{{ number_format($approvedListings) }}</div>
        </div>
        <a href="{{ route('admin.listings.pending') }}" class="kpi-card">
            <div class="kpi-label">Pending Listings</div>
            <div class="kpi-value">{{ number_format($pendingListings) }}</div>
        </a>
    </div>

    <!-- Map / Area Overview & Distance Filter -->
    <div class="section-card">
        <div class="section-header">
            <h4 class="section-title">Property Distribution by Area (Tanjong Malim)</h4>

            <form method="GET" action="{{ route('admin.dashboard') }}" class="controls-row">
                <input type="hidden" name="year" value="{{ $selectedYear }}">
                <select name="distance" class="filter-select" onchange="this.form.submit()">
                    <option value="all" {{ $distanceFilter === 'all' ? 'selected' : '' }}>All Distances</option>
                    <option value="walking" {{ $distanceFilter === 'walking' ? 'selected' : '' }}>Walking Distance (≤ 1.5 km)</option>
                    <option value="bus_route" {{ $distanceFilter === 'bus_route' ? 'selected' : '' }}>Along UPSI Bus Route</option>
                </select>
            </form>
        </div>

        <div class="area-grid">
            <div id="tanjongMalimMap"></div>

            <div>
                <table class="area-table">
                    <thead>
                        <tr>
                            <th>Area</th>
                            <th>Listings</th>
                            <th>Avg Rent (RM)</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($areaStats as $row)
                            <tr>
                                <td style="font-weight: 600;">{{ $row['area'] }}</td>
                                <td>{{ $row['count'] }}</td>
                                <td>RM {{ number_format($row['avg_rent'], 2) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Simple Analytics & Export: Monthly Registrations -->
    <div class="section-card">
        <div class="section-header">
            <h4 class="section-title">Monthly Registrations ({{ $selectedYear }})</h4>

            <div class="controls-row">
                <form method="GET" action="{{ route('admin.dashboard') }}">
                    <input type="hidden" name="distance" value="{{ $distanceFilter }}">
                    <select name="year" class="filter-select" onchange="this.form.submit()">
                        @foreach ($availableYears as $yr)
                            <option value="{{ $yr }}" {{ $selectedYear == $yr ? 'selected' : '' }}>{{ $yr }}</option>
                        @endforeach
                    </select>
                </form>

                <a href="{{ route('admin.dashboard.export', ['year' => $selectedYear]) }}" class="btn-export">
                    Export CSV
                </a>
            </div>
        </div>

        <div style="height: 290px;">
            <canvas id="registrationsChart"></canvas>
        </div>
    </div>
</div>

<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.4/dist/chart.umd.min.js"></script>
<script>
    // 1. Tanjong Malim Map
    const map = L.map('tanjongMalimMap').setView([3.6852, 101.5240], 13);

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; OpenStreetMap contributors'
    }).addTo(map);

    const markers = @json($mapMarkers);
    markers.forEach(item => {
        L.marker([item.lat, item.lng])
            .addTo(map)
            .bindPopup(
                `<strong>${item.title}</strong><br>${item.area}<br>RM ${Number(item.price).toFixed(2)} / month<br>Status: ${item.status}`
            );
    });

    // 2. Monthly Registrations Chart
    const ctx = document.getElementById('registrationsChart').getContext('2d');
    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: @json($monthlyLabels),
            datasets: [{
                label: 'New Users ({{ $selectedYear }})',
                data: @json($monthlyData),
                backgroundColor: '#3b82f6',
                borderRadius: 6,
                maxBarThickness: 38
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: { precision: 0 }
                }
            },
            plugins: {
                legend: { display: false }
            }
        }
    });
</script>
@endsection