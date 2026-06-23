@extends('layouts.admin')
@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@section('content')

{{-- Stat Cards --}}
<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="lb-stat-card" style="background:linear-gradient(135deg,#C62828,#E53935)">
            <div class="stat-label">Total Donors</div>
            <div class="stat-num">{{ $stats['total_donors'] }}</div>
            <i class="bi bi-heart-pulse-fill stat-icon"></i>
        </div>
    </div>
    <div class="col-md-3">
        <div class="lb-stat-card" style="background:linear-gradient(135deg,#1565C0,#1976D2)">
            <div class="stat-label">Total Receivers</div>
            <div class="stat-num">{{ $stats['total_receivers'] }}</div>
            <i class="bi bi-hospital-fill stat-icon"></i>
        </div>
    </div>
    <div class="col-md-3">
        <div class="lb-stat-card" style="background:linear-gradient(135deg,#E65100,#F57C00)">
            <div class="stat-label">Pending Requests</div>
            <div class="stat-num">{{ $stats['pending_requests'] }}</div>
            <i class="bi bi-hourglass-split stat-icon"></i>
        </div>
    </div>
    <div class="col-md-3">
        <div class="lb-stat-card" style="background:linear-gradient(135deg,#2E7D32,#388E3C)">
            <div class="stat-label">Fulfilled</div>
            <div class="stat-num">{{ $stats['fulfilled_requests'] }}</div>
            <i class="bi bi-check-circle-fill stat-icon"></i>
        </div>
    </div>
</div>

<div class="row g-3">
    {{-- Blood Inventory --}}
    <div class="col-md-5">
        <div class="lb-card h-100">
            <div class="d-flex justify-content-between align-items-center p-4 pb-3" style="border-bottom:1px solid #F3F4F6">
                <div>
                    <div class="fw-700" style="font-size:.9rem">Blood Inventory</div>
                    <div style="font-size:.72rem;color:#9CA3AF">Current stock levels</div>
                </div>
                <a href="{{ route('admin.inventory.index') }}" class="btn-rf btn-rf-sm" style="text-decoration:none">Manage</a>
            </div>
            <div class="p-4">
                @foreach($inventory as $item)
                @php
                    $pct   = min(100, ($item->units_available / 50) * 100);
                    $color = $item->units_available >= 20 ? '#2E7D32' : ($item->units_available >= 10 ? '#E65100' : '#C62828');
                    $label = $item->units_available >= 20 ? 'Good' : ($item->units_available >= 10 ? 'Low' : 'Critical');
                @endphp
                <div class="d-flex align-items-center gap-3 mb-3">
                    <div class="blood-badge blood-badge-sm">{{ $item->blood_type }}</div>
                    <div class="flex-grow-1">
                        <div class="d-flex justify-content-between mb-1">
                            <span style="font-size:.78rem;font-weight:600;color:#374151">{{ $item->blood_type }}</span>
                            <span style="font-size:.72rem;color:#9CA3AF">{{ $item->units_available }} units</span>
                        </div>
                        <div class="lb-progress">
                            <div class="lb-progress-bar" style="width:{{ $pct }}%;background:{{ $color }}"></div>
                        </div>
                    </div>
                    <span style="font-size:.65rem;font-weight:700;color:{{ $color }};min-width:44px;text-align:right">{{ $label }}</span>
                </div>
                @endforeach
            </div>
        </div>
    </div>

    {{-- Right column --}}
    <div class="col-md-7">
        {{-- Urgent Requests --}}
        <div class="lb-card mb-3">
            <div class="d-flex justify-content-between align-items-center p-4 pb-0">
                <div class="d-flex align-items-center gap-2">
                    <span style="display:inline-block;width:8px;height:8px;border-radius:50%;background:#C62828;animation:pulse 1.5s infinite"></span>
                    <div class="fw-700" style="font-size:.9rem">Urgent Requests</div>
                </div>
                <a href="{{ route('admin.requests.index') }}" class="btn-rf-outline btn-rf-outline-sm" style="text-decoration:none">View All</a>
            </div>
            <div class="mt-2">
                @forelse($urgentRequests as $req)
                <div class="d-flex align-items-center gap-3 px-4 py-3" style="border-bottom:1px solid #F9FAFB">
                    <div class="blood-badge">{{ $req->blood_type }}</div>
                    <div class="flex-grow-1">
                        <div class="fw-600" style="font-size:.85rem">{{ $req->user->name }}</div>
                        <div style="font-size:.72rem;color:#9CA3AF">{{ $req->hospital ?? 'No hospital specified' }} &bull; {{ $req->units_needed }} unit(s)</div>
                    </div>
                    <span class="urgency-{{ $req->urgency }}">{{ ucfirst($req->urgency) }}</span>
                    <a href="{{ route('admin.requests.show', $req) }}" class="btn-rf btn-rf-sm" style="text-decoration:none">Review</a>
                </div>
                @empty
                <div class="text-center py-4" style="color:#9CA3AF;font-size:.82rem">
                    <i class="bi bi-check-circle d-block mb-2" style="font-size:1.5rem;color:#2E7D32"></i>
                    No urgent requests at this time
                </div>
                @endforelse
            </div>
        </div>

        {{-- Recent Requests --}}
        <div class="lb-card">
            <div class="p-4 pb-0" style="border-bottom:1px solid #F3F4F6">
                <div class="fw-700" style="font-size:.9rem">Recent Requests</div>
            </div>
            <div>
                @forelse($recentRequests as $req)
                <div class="d-flex align-items-center gap-3 px-4 py-3" style="border-bottom:1px solid #F9FAFB">
                    <div class="lb-avatar">{{ strtoupper(substr($req->user->name, 0, 1)) }}</div>
                    <div class="flex-grow-1">
                        <div class="fw-600" style="font-size:.85rem">{{ $req->user->name }}</div>
                        <div style="font-size:.72rem;color:#9CA3AF">{{ $req->created_at->diffForHumans() }}</div>
                    </div>
                    <div class="blood-badge blood-badge-sm">{{ $req->blood_type }}</div>
                    <span class="status-{{ $req->status }}">{{ ucfirst($req->status) }}</span>
                </div>
                @empty
                <div class="text-center py-4" style="color:#9CA3AF;font-size:.82rem">No requests yet</div>
                @endforelse
            </div>
        </div>
    </div>
</div>

@push('styles')
<style>
@keyframes pulse { 0%,100%{opacity:1;transform:scale(1)} 50%{opacity:.4;transform:scale(1.4)} }
</style>
@endpush
@endsection
