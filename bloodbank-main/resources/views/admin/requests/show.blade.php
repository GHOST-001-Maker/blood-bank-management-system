@extends('layouts.admin')
@section('title', 'Request Details')
@section('page-title', 'Blood Request Details')

@section('content')
<div class="row g-3">
    {{-- Main details --}}
    <div class="col-md-7">
        <div class="lb-card p-4">
            {{-- Header --}}
            <div class="d-flex justify-content-between align-items-start mb-4">
                <div>
                    <div style="font-size:.68rem;color:#9CA3AF;font-weight:700;text-transform:uppercase;letter-spacing:.8px">Blood Request</div>
                    <h5 class="fw-800 mb-1" style="color:#111;font-size:1.2rem">#{{ $bloodRequest->id }}</h5>
                    <span class="status-{{ $bloodRequest->status }}">{{ ucfirst($bloodRequest->status) }}</span>
                </div>
                <div class="blood-badge blood-badge-lg">{{ $bloodRequest->blood_type }}</div>
            </div>

            {{-- Receiver info --}}
            <div class="d-flex align-items-center gap-3 p-3 mb-4" style="background:#F9FAFB;border-radius:8px;border:1px solid #F3F4F6">
                <div class="lb-avatar" style="width:44px;height:44px;font-size:1rem">
                    {{ strtoupper(substr($bloodRequest->user->name, 0, 1)) }}
                </div>
                <div>
                    <div class="fw-700" style="font-size:.9rem">{{ $bloodRequest->user->name }}</div>
                    <div style="font-size:.75rem;color:#6B7280">{{ $bloodRequest->user->email }}</div>
                    <div style="font-size:.72rem;color:#9CA3AF">Submitted {{ $bloodRequest->created_at->format('M d, Y \a\t H:i') }}</div>
                </div>
            </div>

            {{-- Details grid --}}
            <div class="row g-3 mb-4">
                <div class="col-6">
                    <div style="background:#F9FAFB;border:1px solid #F3F4F6;border-radius:8px;padding:14px">
                        <div style="font-size:.65rem;color:#9CA3AF;font-weight:700;text-transform:uppercase;letter-spacing:.5px">Units Needed</div>
                        <div class="fw-800 mt-1" style="font-size:1.6rem;color:#111">{{ $bloodRequest->units_needed }}</div>
                    </div>
                </div>
                <div class="col-6">
                    <div style="background:#F9FAFB;border:1px solid #F3F4F6;border-radius:8px;padding:14px">
                        <div style="font-size:.65rem;color:#9CA3AF;font-weight:700;text-transform:uppercase;letter-spacing:.5px">Urgency Level</div>
                        <div class="fw-700 mt-1 urgency-{{ $bloodRequest->urgency }}" style="font-size:1rem">{{ ucfirst($bloodRequest->urgency) }}</div>
                    </div>
                </div>
                <div class="col-6">
                    <div style="background:#F9FAFB;border:1px solid #F3F4F6;border-radius:8px;padding:14px">
                        <div style="font-size:.65rem;color:#9CA3AF;font-weight:700;text-transform:uppercase;letter-spacing:.5px">Hospital / Clinic</div>
                        <div class="fw-600 mt-1" style="font-size:.85rem">{{ $bloodRequest->hospital ?? 'Not specified' }}</div>
                    </div>
                </div>
                <div class="col-6">
                    <div style="background:#F9FAFB;border:1px solid #F3F4F6;border-radius:8px;padding:14px">
                        <div style="font-size:.65rem;color:#9CA3AF;font-weight:700;text-transform:uppercase;letter-spacing:.5px">City</div>
                        <div class="fw-600 mt-1" style="font-size:.85rem">{{ $bloodRequest->city ?? 'Not specified' }}</div>
                    </div>
                </div>
            </div>

            @if($bloodRequest->notes)
            <div class="p-3 mb-4" style="background:#FFF8E1;border-left:3px solid #F57F17;border-radius:0 6px 6px 0">
                <div style="font-size:.65rem;color:#E65100;font-weight:700;text-transform:uppercase;letter-spacing:.5px;margin-bottom:4px">Patient Notes</div>
                <div style="font-size:.85rem;color:#374151">{{ $bloodRequest->notes }}</div>
            </div>
            @endif

            @if($bloodRequest->approved_at)
            <div class="lb-alert-success mb-4">
                <i class="bi bi-check-circle-fill me-2"></i>
                Approved by <strong>{{ $bloodRequest->approvedBy->name ?? 'Admin' }}</strong> on {{ $bloodRequest->approved_at->format('M d, Y H:i') }}
            </div>
            @endif

            {{-- Actions --}}
            @if($bloodRequest->status === 'pending')
            <div class="d-flex gap-3 flex-wrap">
                <form action="{{ route('admin.requests.approve', $bloodRequest) }}" method="POST">
                    @csrf @method('PATCH')
                    <button class="btn-rf" style="border-radius:6px;cursor:pointer;padding:10px 22px">
                        <i class="bi bi-check-circle me-2"></i>Approve Request
                    </button>
                </form>
                <form action="{{ route('admin.requests.reject', $bloodRequest) }}" method="POST" onsubmit="return confirm('Reject this request?')">
                    @csrf @method('PATCH')
                    <button class="btn-rf-outline" style="border-radius:6px;cursor:pointer;padding:9px 20px">
                        <i class="bi bi-x-circle me-2"></i>Reject
                    </button>
                </form>
            </div>
            @elseif($bloodRequest->status === 'approved')
            <form action="{{ route('admin.requests.fulfill', $bloodRequest) }}" method="POST">
                @csrf @method('PATCH')
                <button class="btn-rf" style="background:linear-gradient(135deg,#2E7D32,#388E3C);border-radius:6px;cursor:pointer;padding:10px 22px">
                    <i class="bi bi-check2-all me-2"></i>Mark as Fulfilled
                </button>
            </form>
            @endif

            <div class="mt-3">
                <a href="{{ route('admin.requests.index') }}" class="btn-rf-outline" style="text-decoration:none;display:inline-block;padding:7px 16px;font-size:.83rem;border-radius:6px">← Back to Requests</a>
            </div>
        </div>
    </div>

    {{-- Inventory panel --}}
    <div class="col-md-5">
        <div class="lb-card p-4">
            <div class="fw-700 mb-4" style="font-size:.9rem">
                <i class="bi bi-droplet-fill me-2" style="color:#C62828"></i>
                {{ $bloodRequest->blood_type }} Inventory Status
            </div>
            @if($inventory)
            <div class="text-center py-3 mb-4" style="border-bottom:1px solid #F3F4F6">
                <div class="blood-badge blood-badge-lg mx-auto mb-3">{{ $bloodRequest->blood_type }}</div>
                <div class="fw-800" style="font-size:2.8rem;color:#111;line-height:1">{{ $inventory->units_available }}</div>
                <div style="font-size:.78rem;color:#6B7280">units currently available</div>
                <div style="font-size:.72rem;color:#9CA3AF;margin-top:4px">{{ $inventory->units_reserved }} reserved</div>
            </div>

            @php
                $enough = $inventory->units_available >= $bloodRequest->units_needed;
                $pct    = min(100, ($inventory->units_available / 50) * 100);
            @endphp

            <div class="lb-progress mb-3">
                <div class="lb-progress-bar" style="width:{{ $pct }}%;background:{{ $enough ? '#2E7D32' : '#C62828' }}"></div>
            </div>

            <div class="{{ $enough ? 'lb-alert-success' : 'lb-alert-danger' }}">
                @if($enough)
                    <i class="bi bi-check-circle-fill me-2"></i>
                    <strong>Sufficient stock.</strong> {{ $inventory->units_available - $bloodRequest->units_needed }} units will remain after fulfillment.
                @else
                    <i class="bi bi-exclamation-triangle-fill me-2"></i>
                    <strong>Insufficient stock.</strong> Need {{ $bloodRequest->units_needed }}, only {{ $inventory->units_available }} available.
                @endif
            </div>

            <div class="mt-3 p-3" style="background:#F9FAFB;border-radius:8px;border:1px solid #F3F4F6">
                <div style="font-size:.72rem;font-weight:700;color:#6B7280;text-transform:uppercase;letter-spacing:.5px;margin-bottom:8px">Request Summary</div>
                <div class="d-flex justify-content-between py-1">
                    <span style="font-size:.8rem;color:#6B7280">Blood Type</span>
                    <span class="fw-700" style="font-size:.8rem">{{ $bloodRequest->blood_type }}</span>
                </div>
                <div class="d-flex justify-content-between py-1">
                    <span style="font-size:.8rem;color:#6B7280">Units Requested</span>
                    <span class="fw-700" style="font-size:.8rem">{{ $bloodRequest->units_needed }}</span>
                </div>
                <div class="d-flex justify-content-between py-1">
                    <span style="font-size:.8rem;color:#6B7280">Urgency</span>
                    <span class="urgency-{{ $bloodRequest->urgency }}" style="font-size:.8rem">{{ ucfirst($bloodRequest->urgency) }}</span>
                </div>
            </div>
            @else
            <div class="lb-alert-warning">
                <i class="bi bi-exclamation-triangle me-2"></i>No inventory record found for {{ $bloodRequest->blood_type }}.
            </div>
            @endif
        </div>
    </div>
</div>
@endsection
