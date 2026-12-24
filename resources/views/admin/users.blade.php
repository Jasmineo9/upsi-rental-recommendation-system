@extends('layouts.app')

@section('content')
<style>
    .users-wrapper {
        max-width: 1200px;
        margin: 0 auto;
        padding: 24px 16px;
    }
    .profiles-card {
        background: #ffffff;
        border: 1px solid #e5e7eb;
        border-radius: 12px;
        padding: 24px;
        box-shadow: 0 2px 6px rgba(0, 0, 0, 0.04);
    }
    .profiles-header {
        display: flex;
        align-items: center;
        gap: 10px;
        margin-bottom: 18px;
    }
    .users-title {
        font-size: 22px;
        font-weight: 700;
        color: #1f2937;
        margin: 0;
    }
    .user-count-badge {
        background: #eff6ff;
        color: #1d4ed8;
        font-size: 12px;
        font-weight: 600;
        padding: 4px 10px;
        border-radius: 999px;
    }
    .filters-bar {
        display: flex;
        flex-wrap: wrap;
        gap: 12px;
        margin-bottom: 20px;
        align-items: center;
    }
    .filters-bar input[type="text"] {
        flex: 1;
        min-width: 240px;
        max-width: 340px;
        padding: 9px 12px;
        border: 1px solid #d1d5db;
        border-radius: 8px;
        font-size: 14px;
    }
    .filters-bar select {
        padding: 9px 12px;
        border: 1px solid #d1d5db;
        border-radius: 8px;
        font-size: 14px;
        background: #fff;
        color: #1e3a8a;
        font-weight: 600;
        cursor: pointer;
    }
    .btn-reset {
        padding: 9px 14px;
        border-radius: 6px;
        font-size: 12px;
        font-weight: 600;
        text-decoration: none;
        border: 1px solid #d1d5db;
        background: #ffffff;
        color: #475569;
        display: inline-flex;
        align-items: center;
        transition: background 0.15s ease;
    }
    .btn-reset:hover {
        background: #f1f5f9;
        color: #0f172a;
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
        border-top: 1px solid #e5e7eb;
        border-bottom: 1px solid #e5e7eb;
    }
    .modern-table th {
        padding: 12px 14px;
        font-size: 12px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        color: #64748b;
        white-space: nowrap;
    }
    .modern-table td {
        padding: 14px;
        font-size: 14px;
        color: #1f2937;
        border-bottom: 1px solid #f1f5f9;
        vertical-align: middle;
        white-space: nowrap;
    }
    .modern-table tbody tr:last-child td {
        border-bottom: none;
    }
    .modern-table tbody tr:hover {
        background: #f8fafc;
    }
    .user-cell {
        display: flex;
        align-items: center;
        gap: 10px;
    }
    .user-avatar {
        width: 36px;
        height: 36px;
        border-radius: 50%;
        object-fit: cover;
        border: 1px solid #e2e8f0;
        background: #f8fafc;
        flex-shrink: 0;
    }
    .user-avatar-fallback {
        width: 36px;
        height: 36px;
        border-radius: 50%;
        background: #dbeafe;
        color: #1d4ed8;
        font-size: 14px;
        font-weight: 700;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border: 1px solid #bfdbfe;
        flex-shrink: 0;
    }
    .status-pill {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 4px 10px;
        border-radius: 999px;
        font-size: 12px;
        font-weight: 600;
    }
    .status-dot {
        width: 6px;
        height: 6px;
        border-radius: 50%;
    }
    .status-verified { background: #dcfce7; color: #15803d; }
    .status-verified .status-dot { background: #16a34a; }
    .status-pending { background: #fef3c7; color: #b45309; }
    .status-pending .status-dot { background: #d97706; }
    .status-suspended { background: #fee2e2; color: #b91c1c; }
    .status-suspended .status-dot { background: #dc2626; }
    .status-in_review { background: #e0f2fe; color: #0369a1; }
    .status-in_review .status-dot { background: #0284c7; }
    .btn-action {
        padding: 9px 14px;
        border-radius: 6px;
        font-size: 12px;
        font-weight: 600;
        cursor: pointer;
        border: 1px solid transparent;
        background: #fff;
        transition: opacity 0.15s ease;
    }
    .btn-action:hover { opacity: 0.85; }
    .btn-verify { background: #eff6ff; color: #1d4ed8; border-color: #bfdbfe; }
    .empty-state {
        padding: 40px 20px;
        text-align: center;
        color: #6b7280;
        font-size: 14px;
    }
    .profiles-footer {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-top: 16px;
        font-size: 13px;
        color: #6b7280;
    }
    .action-dropdown {
        position: relative;
        display: inline-block;
    }
    .dropdown-toggle-btn {
        padding: 6px 12px;
        border-radius: 6px;
        font-size: 12px;
        font-weight: 600;
        cursor: pointer;
        border: 1px solid #d1d5db;
        background: #ffffff;
        color: #1f2937;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }
    .dropdown-toggle-btn:hover {
        background: #f8fafc;
        border-color: #9ca3af;
    }
    .dropdown-menu-list {
        display: none;
        position: absolute;
        right: 0;
        top: calc(100% + 4px);
        min-width: 140px;
        background: #ffffff;
        border: 1px solid #e5e7eb;
        border-radius: 8px;
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.08);
        z-index: 50;
        padding: 4px;
    }
    .action-dropdown.open .dropdown-menu-list {
        display: block;
    }
    .dropdown-item-btn {
        width: 100%;
        text-align: left;
        padding: 8px 10px;
        border: none;
        background: transparent;
        border-radius: 6px;
        font-size: 13px;
        font-weight: 600;
        cursor: pointer;
        display: block;
    }
    .dropdown-item-btn:hover {
        background: #f3f4f6;
    }
    .item-verify { color: #1d4ed8; }
    .item-review { color: #0369a1; }
    .item-suspend { color: #b91c1c; }
</style>

<div class="users-wrapper">
    <div class="profiles-card">
        <div class="profiles-header">
            <h3 class="users-title">All profiles</h3>
            <span class="user-count-badge">{{ number_format($totalCount) }} users</span>
        </div>

        @if (session('success'))
            <div class="alert-success" style="margin-bottom: 16px;">{{ session('success') }}</div>
        @endif

        <form method="GET" action="{{ route('admin.users') }}" class="filters-bar">
            <input
                type="text"
                name="search"
                value="{{ request('search') }}"
                placeholder="Search by name, email, or user ID"
            >

            <select name="role" onchange="this.form.submit()">
                <option value="all" {{ request('role', 'all') === 'all' ? 'selected' : '' }}>All roles</option>
                <option value="student" {{ request('role') === 'student' ? 'selected' : '' }}>Student</option>
                <option value="landlord" {{ request('role') === 'landlord' ? 'selected' : '' }}>Landlord</option>
                <option value="admin" {{ request('role') === 'admin' ? 'selected' : '' }}>UKLK Staff</option>
            </select>

            <select name="status" onchange="this.form.submit()">
                <option value="all" {{ request('status', 'all') === 'all' ? 'selected' : '' }}>All statuses</option>
                <option value="verified" {{ request('status') === 'verified' ? 'selected' : '' }}>Verified</option>
                <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Pending</option>
                <option value="in_review" {{ request('status') === 'in_review' ? 'selected' : '' }}>In Review</option>
                <option value="suspended" {{ request('status') === 'suspended' ? 'selected' : '' }}>Suspended</option>
            </select>

            <button type="submit" class="btn-action btn-verify">Filter</button>
            <a href="{{ route('admin.users') }}" class="btn-reset">Reset</a>
        </form>

        <div class="table-responsive">
            <table class="modern-table">
                <thead>
                    <tr>
                        <th>User ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Matric/IC No.</th>
                        <th>Account Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($users as $user)
                        <tr>
                            <td>{{ $user->user_code ?? 'U-' . (1000 + $user->id) }}</td>
                            <td>
                                <div class="user-cell">
                                    @if (!empty($user->profile_picture))
                                        <img src="{{ asset('storage/' . $user->profile_picture) }}"
                                             alt="{{ $user->name }}"
                                             class="user-avatar">
                                    @else
                                        <div class="user-avatar-fallback">
                                            {{ strtoupper(substr($user->name, 0, 1)) }}
                                        </div>
                                    @endif
                                    <span style="font-weight: 600; color: #111827;">{{ $user->name }}</span>
                                </div>
                            </td>
                            <td>{{ $user->email }}</td>
                            <td>{{ $user->role === 'admin' ? 'UKLK Staff' : ucfirst($user->role) }}</td>
                            <td>{{ $user->masked_identity }}</td>
                            <td>
                                @php
                                    $statusLabel = ucfirst(str_replace('_', ' ', $user->status));
                                @endphp
                                <span class="status-pill status-{{ $user->status }}">
                                    <span class="status-dot"></span>
                                    {{ $statusLabel }}
                                </span>
                            </td>
                            <td>
                                <div class="action-dropdown">
                                    <button type="button" class="dropdown-toggle-btn" onclick="toggleActionMenu(event, this)">
                                        Choose &#9662;
                                    </button>
                                    <div class="dropdown-menu-list">
                                        @if ($user->status !== 'verified')
                                            <form method="POST" action="{{ route('admin.users.status', $user) }}">
                                                @csrf
                                                @method('PATCH')
                                                <input type="hidden" name="status" value="verified">
                                                <button type="submit" class="dropdown-item-btn item-verify">Verify</button>
                                            </form>
                                        @endif

                                        @if ($user->status !== 'in_review')
                                            <form method="POST" action="{{ route('admin.users.status', $user) }}">
                                                @csrf
                                                @method('PATCH')
                                                <input type="hidden" name="status" value="in_review">
                                                <button type="submit" class="dropdown-item-btn item-review">In Review</button>
                                            </form>
                                        @endif

                                        @if ($user->status !== 'suspended')
                                            <form method="POST" action="{{ route('admin.users.status', $user) }}">
                                                @csrf
                                                @method('PATCH')
                                                <input type="hidden" name="status" value="suspended">
                                                <button type="submit" class="dropdown-item-btn item-suspend">Suspend</button>
                                            </form>
                                        @endif
                                    </div>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="empty-state">No user profiles found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="profiles-footer">
            <div>
                Showing {{ $users->firstItem() ?? 0 }}–{{ $users->lastItem() ?? 0 }} of {{ number_format($users->total()) }} users
            </div>
            <div>
                {{ $users->links() }}
            </div>
        </div>
    </div>
</div>

<script>
    function toggleActionMenu(event, btn) {
        event.stopPropagation();
        const dropdown = btn.closest('.action-dropdown');
        const isOpen = dropdown.classList.contains('open');

        document.querySelectorAll('.action-dropdown.open').forEach(el => {
            el.classList.remove('open');
        });

        if (!isOpen) {
            dropdown.classList.add('open');
        }
    }

    document.addEventListener('click', function () {
        document.querySelectorAll('.action-dropdown.open').forEach(el => {
            el.classList.remove('open');
        });
    });
</script>
@endsection