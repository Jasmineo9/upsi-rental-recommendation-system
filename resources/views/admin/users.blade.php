@extends('layouts.app')

@section('content')
<style>
    .users-wrapper {
        max-width: 1100px;
        margin: 0 auto;
        padding: 24px 16px;
    }
    .users-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 12px;
        margin-bottom: 20px;
    }
    .users-title {
        font-size: 22px;
        font-weight: 700;
        color: #1f2937;
        margin: 0;
    }
    .tab-group {
        display: inline-flex;
        background: #e5e7eb;
        padding: 4px;
        border-radius: 10px;
        gap: 4px;
    }
    .tab-btn {
        border: none;
        background: transparent;
        padding: 8px 18px;
        border-radius: 8px;
        font-size: 14px;
        font-weight: 600;
        color: #4b5563;
        cursor: pointer;
        transition: all 0.2s ease;
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }
    .tab-btn.active {
        background: #ffffff;
        color: #1d4ed8;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
    }
    .tab-badge {
        background: #d1d5db;
        color: #374151;
        font-size: 12px;
        padding: 2px 8px;
        border-radius: 999px;
    }
    .tab-btn.active .tab-badge {
        background: #dbeafe;
        color: #1d4ed8;
    }
    .table-card {
        background: #ffffff;
        border: 1px solid #e5e7eb;
        border-radius: 12px;
        box-shadow: 0 2px 6px rgba(0, 0, 0, 0.04);
        overflow: hidden;
    }
    .table-responsive {
        width: 100%;
        overflow-x: auto;
    }
    .modern-table {
        width: 100%;
        border-collapse: collapse;
        text-align: left;
    }
    .modern-table thead {
        background: #f8fafc;
        border-bottom: 1px solid #e5e7eb;
    }
    .modern-table th {
        padding: 14px 18px;
        font-size: 12px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        color: #64748b;
    }
    .modern-table td {
        padding: 14px 18px;
        font-size: 14px;
        color: #1f2937;
        border-bottom: 1px solid #f1f5f9;
    }
    .modern-table tbody tr:last-child td {
        border-bottom: none;
    }
    .modern-table tbody tr:hover {
        background: #f8fafc;
    }
    .empty-state {
        padding: 40px 20px;
        text-align: center;
        color: #6b7280;
        font-size: 14px;
    }
    .tab-panel {
        display: none;
    }
    .tab-panel.active {
        display: block;
    }
</style>

<div class="users-wrapper">
    <div class="users-header">
        <h3 class="users-title">User Profiles</h3>

        <div class="tab-group">
            <button type="button" class="tab-btn active" onclick="switchTab(event, 'landlords-panel')">
                Landlords <span class="tab-badge">{{ $landlords->count() }}</span>
            </button>
            <button type="button" class="tab-btn" onclick="switchTab(event, 'students-panel')">
                Students <span class="tab-badge">{{ $students->count() }}</span>
            </button>
        </div>
    </div>

    <!-- Landlords Tab -->
    <div id="landlords-panel" class="tab-panel active">
        <div class="table-card">
            <div class="table-responsive">
                <table class="modern-table">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Full Name</th>
                            <th>IC Number</th>
                            <th>Email</th>
                            <th>Phone</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($landlords as $index => $landlord)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td style="font-weight: 600;">{{ $landlord->name }}</td>
                                <td>{{ $landlord->ic_number ?? '-' }}</td>
                                <td>{{ $landlord->email }}</td>
                                <td>{{ $landlord->phone_number ?? '-' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="empty-state">No landlords registered yet.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Students Tab -->
    <div id="students-panel" class="tab-panel">
        <div class="table-card">
            <div class="table-responsive">
                <table class="modern-table">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Full Name</th>
                            <th>IC Number</th>
                            <th>Email</th>
                            <th>Phone</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($students as $index => $student)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td style="font-weight: 600;">{{ $student->name }}</td>
                                <td>{{ $student->ic_number ?? '-' }}</td>
                                <td>{{ $student->email }}</td>
                                <td>{{ $student->phone_number ?? '-' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="empty-state">No students registered yet.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script>
    function switchTab(event, panelId) {
        document.querySelectorAll('.tab-btn').forEach(btn => btn.classList.remove('active'));
        document.querySelectorAll('.tab-panel').forEach(panel => panel.classList.remove('active'));

        event.currentTarget.classList.add('active');
        document.getElementById(panelId).classList.add('active');
    }
</script>
@endsection