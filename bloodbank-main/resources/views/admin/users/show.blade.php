@extends('layouts.admin')
@section('title', 'User Details')
@section('page-title', 'User Details')

@section('content')
<div class="row g-3">
    {{-- Profile card --}}
    <div class="col-md-4">
        <div class="lb-card p-4 text-center mb-3">
            <div style="width:72px;height:72px;border-radius:50%;background:linear-gradient(135deg,#C62828,#E53935);display:flex;align-items:center;justify-content:center;margin:0 auto 14px;font-size:1.8rem;font-weight:800;color:#fff">
                {{ strtoupper(substr($user->name, 0, 1)) }}
            </div>
            <h5 class="fw-700 mb-1" style="font-size:1rem">{{ $user->name }}</h5>
            <div class="mb-2">
                @if($user->role === 'donor')
                    <span style="background:#FFEBEE;color:#C62828;border-radius:4px;padding:3px 12px;font-size:.72rem;font-weight:700;text-transform:uppercase">Donor</span>
                @elseif($user->role === 'receiver')
                    <span style="background:#E3F2FD;color:#1565C0;border-radius:4px;padding:3px 12px;font-size:.72rem;font-weight:700;text-transform:uppercase">Receiver</span>
                @else
                    <span style="background:#F3F4F6;color:#374151;border-radius:4px;padding:3px 12px;font-size:.72rem;font-weight:700;text-transform:uppercase">{{ ucfirst($user->role) }}</span>
                @endif
            </div>
            @if($user->blood_type)
                <div class="blood-badge mx-auto mb-3" style="width:44px;height:44px;font-size:.85rem">{{ $user->blood_type }}</div>
            @endif

            <div style="font-size:.8rem;color:#6B7280;margin-bottom:4px"><i class="bi bi-envelope me-1"></i>{{ $user->email }}</div>
            <div style="font-size:.8rem;color:#6B7280;margin-bottom:4px"><i class="bi bi-phone me-1"></i>{{ $user->phone ?? 'No phone' }}</div>
            <div style="font-size:.8rem;color:#6B7280;margin-bottom:14px"><i class="bi bi-geo-alt me-1"></i>{{ $user->address ?? 'No address' }}</div>

            @if($user->is_active)
                <span style="background:#E8F5E9;color:#2E7D32;border-radius:4px;padding:4px 14px;font-size:.72rem;font-weight:700;text-transform:uppercase">Active</span>
            @else
                <span style="background:#FFEBEE;color:#C62828;border-radius:4px;padding:4px 14px;font-size:.72rem;font-weight:700;text-transform:uppercase">Inactive</span>
            @endif

            <div class="d-flex gap-2 justify-content-center mt-4">
                <form action="{{ route('admin.users.toggle-status', $user) }}" method="POST">
                    @csrf @method('PATCH')
                    <button class="btn-rf-outline btn-rf-outline-sm" style="cursor:pointer;border-radius:6px">
                        {{ $user->is_active ? 'Deactivate' : 'Activate' }}
                    </button>
                </form>
                <a href="{{ route('admin.users.index') }}" class="btn-rf-outline btn-rf-outline-sm" style="text-decoration:none;border-radius:6px">Back</a>
            </div>
        </div>

        @if($user->isDonor() && $user->donor)
        <div class="lb-card p-4">
            <div class="fw-700 mb-3" style="font-size:.85rem">
                <i class="bi bi-heart-pulse-fill me-2" style="color:#C62828"></i>Donor Information
            </div>
            @php $d = $user->donor; @endphp
            @foreach([
                ['Age',           $d->age ?? '—'],
                ['Gender',        ucfirst($d->gender ?? '—')],
                ['City',          $d->city ?? '—'],
                ['Available',     $d->is_available ? 'Yes' : 'No'],
                ['Last Donation', $d->last_donation_date ? $d->last_donation_date->format('M d, Y') : 'Never'],
            ] as [$label, $value])
            <div class="d-flex justify-content-between py-2" style="border-bottom:1px solid #F9FAFB">
                <span style="font-size:.8rem;color:#6B7280">{{ $label }}</span>
                <span class="fw-600" style="font-size:.8rem;color:{{ $label === 'Available' ? ($d->is_available ? '#2E7D32' : '#9CA3AF') : '#374151' }}">{{ $value }}</span>
            </div>
            @endforeach
        </div>
        @endif
    </div>

    {{-- Requests --}}
    <div class="col-md-8">
        <div class="lb-card">
            <div class="p-4 pb-0" style="border-bottom:1px solid #F3F4F6">
                <div class="d-flex align-items-center gap-2">
                    <div class="fw-700" style="font-size:.9rem">Blood Requests</div>
                    <span style="background:#FFEBEE;color:#C62828;border-radius:4px;padding:2px 8px;font-size:.7rem;font-weight:700">{{ $user->bloodRequests->count() }}</span>
                </div>
            </div>
            <table class="rf-table">
                <thead>
                    <tr>
                        <th style="padding-left:20px">Blood Type</th>
                        <th>Units</th>
                        <th>Urgency</th>
                        <th>Hospital</th>
                        <th>Status</th>
                        <th>Date</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($user->bloodRequests as $req)
                    <tr>
                        <td style="padding-left:20px"><div class="blood-badge blood-badge-sm">{{ $req->blood_type }}</div></td>
                        <td class="fw-700" style="font-size:.85rem">{{ $req->units_needed }}</td>
                        <td><span class="urgency-{{ $req->urgency }}">{{ ucfirst($req->urgency) }}</span></td>
                        <td style="font-size:.8rem;color:#6B7280">{{ $req->hospital ?? '—' }}</td>
                        <td><span class="status-{{ $req->status }}">{{ ucfirst($req->status) }}</span></td>
                        <td style="font-size:.78rem;color:#9CA3AF">{{ $req->created_at->format('M d, Y') }}</td>
                    </tr>
                    @empty
                    <tr><td colspan="6" class="text-center py-5" style="color:#9CA3AF;font-size:.82rem">No requests found</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
