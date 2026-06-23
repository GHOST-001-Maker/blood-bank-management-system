@extends('layouts.admin')
@section('title', 'Users')
@section('page-title', 'Manage Users')

@section('content')
<div class="lb-card">
    {{-- Filter bar --}}
    <div class="p-4 pb-3" style="border-bottom:1px solid #F3F4F6">
        <form class="row g-2 align-items-center" method="GET">
            <div class="col-md-4">
                <div style="position:relative">
                    <i class="bi bi-search" style="position:absolute;left:11px;top:50%;transform:translateY(-50%);color:#9CA3AF;font-size:.85rem"></i>
                    <input type="text" name="search" class="form-control lb-input" style="padding-left:32px" placeholder="Search name or email..." value="{{ request('search') }}">
                </div>
            </div>
            <div class="col-md-3">
                <select name="role" class="form-select lb-input">
                    <option value="">All Roles</option>
                    <option value="donor"    {{ request('role') == 'donor'    ? 'selected' : '' }}>Donors</option>
                    <option value="receiver" {{ request('role') == 'receiver' ? 'selected' : '' }}>Receivers</option>
                </select>
            </div>
            <div class="col-auto">
                <button class="btn-rf" style="border-radius:6px;cursor:pointer;padding:8px 18px;font-size:.83rem">Filter</button>
            </div>
            <div class="col-auto">
                <a href="{{ route('admin.users.index') }}" class="btn-rf-outline" style="text-decoration:none;display:inline-block;padding:7px 16px;font-size:.83rem;border-radius:6px">Reset</a>
            </div>
        </form>
    </div>

    <table class="rf-table">
        <thead>
            <tr>
                <th style="padding-left:20px">User</th>
                <th>Role</th>
                <th>Blood Type</th>
                <th>Phone</th>
                <th>Status</th>
                <th>Joined</th>
                <th style="padding-right:20px">Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($users as $user)
            <tr>
                <td style="padding-left:20px">
                    <div class="d-flex align-items-center gap-3">
                        <div class="lb-avatar">{{ strtoupper(substr($user->name, 0, 1)) }}</div>
                        <div>
                            <div class="fw-600" style="font-size:.85rem">{{ $user->name }}</div>
                            <div style="font-size:.72rem;color:#9CA3AF">{{ $user->email }}</div>
                        </div>
                    </div>
                </td>
                <td>
                    @if($user->role === 'donor')
                        <span style="background:#FFEBEE;color:#C62828;border-radius:4px;padding:3px 10px;font-size:.7rem;font-weight:700;text-transform:uppercase">Donor</span>
                    @elseif($user->role === 'receiver')
                        <span style="background:#E3F2FD;color:#1565C0;border-radius:4px;padding:3px 10px;font-size:.7rem;font-weight:700;text-transform:uppercase">Receiver</span>
                    @else
                        <span style="background:#F3F4F6;color:#374151;border-radius:4px;padding:3px 10px;font-size:.7rem;font-weight:700;text-transform:uppercase">{{ ucfirst($user->role) }}</span>
                    @endif
                </td>
                <td>
                    @if($user->blood_type)
                        <div class="blood-badge blood-badge-sm">{{ $user->blood_type }}</div>
                    @else
                        <span style="color:#9CA3AF;font-size:.82rem">—</span>
                    @endif
                </td>
                <td style="font-size:.82rem;color:#6B7280">{{ $user->phone ?? '—' }}</td>
                <td>
                    @if($user->is_active)
                        <span style="background:#E8F5E9;color:#2E7D32;border-radius:4px;padding:3px 10px;font-size:.7rem;font-weight:700;text-transform:uppercase">Active</span>
                    @else
                        <span style="background:#FFEBEE;color:#C62828;border-radius:4px;padding:3px 10px;font-size:.7rem;font-weight:700;text-transform:uppercase">Inactive</span>
                    @endif
                </td>
                <td style="font-size:.78rem;color:#9CA3AF">{{ $user->created_at->format('M d, Y') }}</td>
                <td style="padding-right:20px">
                    <div class="d-flex gap-2">
                        <a href="{{ route('admin.users.show', $user) }}" class="btn-rf btn-rf-sm" style="text-decoration:none">View</a>
                        <form action="{{ route('admin.users.toggle-status', $user) }}" method="POST">
                            @csrf @method('PATCH')
                            <button class="btn-rf-outline btn-rf-outline-sm" style="cursor:pointer;color:{{ $user->is_active ? '#E65100' : '#2E7D32' }};border-color:{{ $user->is_active ? '#E65100' : '#2E7D32' }}">
                                {{ $user->is_active ? 'Deactivate' : 'Activate' }}
                            </button>
                        </form>
                        <form action="{{ route('admin.users.destroy', $user) }}" method="POST" onsubmit="return confirm('Delete this user permanently?')">
                            @csrf @method('DELETE')
                            <button class="btn-rf-outline btn-rf-outline-sm" style="cursor:pointer;color:#C62828;border-color:#C62828">Delete</button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="7" class="text-center py-5" style="color:#9CA3AF">
                    <i class="bi bi-people d-block mb-2" style="font-size:2rem;opacity:.3"></i>
                    No users found
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <div class="p-4 pt-3">
        {{ $users->withQueryString()->links() }}
    </div>
</div>
@endsection
