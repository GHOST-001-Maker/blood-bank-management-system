@extends('layouts.app')
@section('title', 'Receiver Dashboard')
@section('content')

<div style="background:#1565C0;color:#fff;padding:28px 0">
    <div class="container">
        <div class="row align-items-center">
            <div class="col">
                <div style="font-size:.75rem;opacity:.7;font-weight:500;margin-bottom:4px;text-transform:uppercase;letter-spacing:.5px">Patient Portal</div>
                <h4 class="fw-800 mb-1" style="font-size:1.5rem">Welcome, {{ $user->name }}</h4>
                <p class="mb-0" style="opacity:.8;font-size:.88rem">Submit and track your blood requests. Our team is here to help.</p>
            </div>
            <div class="col-auto">
                <a href="{{ route('receiver.request.create') }}" style="background:#fff;color:#1565C0;border-radius:6px;font-weight:700;padding:10px 20px;text-decoration:none;font-size:.88rem;display:inline-flex;align-items:center;gap:8px">
                    <i class="bi bi-plus-circle-fill"></i> New Request
                </a>
            </div>
        </div>
    </div>
</div>

<div class="container py-4">
    <div class="row g-3">

        {{-- Stats --}}
        <div class="col-6 col-md-3">
            <div class="lb-card p-4 text-center">
                <div class="fw-800" style="font-size:1.8rem;color:#111">{{ $requests->count() }}</div>
                <div style="font-size:.75rem;color:#6B7280;margin-top:2px">Total Requests</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="lb-card p-4 text-center">
                <div class="fw-800" style="font-size:1.8rem;color:#F57F17">{{ $requests->where('status','pending')->count() }}</div>
                <div style="font-size:.75rem;color:#6B7280;margin-top:2px">Pending</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="lb-card p-4 text-center">
                <div class="fw-800" style="font-size:1.8rem;color:#2E7D32">{{ $requests->where('status','approved')->count() }}</div>
                <div style="font-size:.75rem;color:#6B7280;margin-top:2px">Approved</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="lb-card p-4 text-center">
                <div class="fw-800" style="font-size:1.8rem;color:#1565C0">{{ $requests->where('status','fulfilled')->count() }}</div>
                <div style="font-size:.75rem;color:#6B7280;margin-top:2px">Fulfilled</div>
            </div>
        </div>

        {{-- My Requests --}}
        <div class="col-md-8">
            <div class="lb-card">
                <div class="d-flex justify-content-between align-items-center p-4 pb-3" style="border-bottom:1px solid #F3F4F6">
                    <div class="fw-700" style="font-size:.9rem">My Blood Requests</div>
                    <a href="{{ route('receiver.request.create') }}" class="btn-lb" style="text-decoration:none;padding:6px 14px;font-size:.78rem;border-radius:6px">+ New Request</a>
                </div>

                @forelse($requests->take(8) as $req)
                <div class="d-flex align-items-center gap-3 px-4 py-3" style="border-bottom:1px solid #F9FAFB">
                    <div class="blood-badge blood-badge-sm">{{ $req->blood_type }}</div>
                    <div class="flex-grow-1">
                        <div class="fw-600" style="font-size:.85rem">{{ $req->units_needed }} unit(s) of {{ $req->blood_type }}</div>
                        <div style="font-size:.72rem;color:#9CA3AF">
                            {{ $req->hospital ?? 'No hospital' }}
                            &bull; <span class="urgency-{{ $req->urgency }}">{{ ucfirst($req->urgency) }}</span>
                            &bull; {{ $req->created_at->format('M d, Y') }}
                        </div>
                    </div>
                    <span class="status-{{ $req->status }}">{{ ucfirst($req->status) }}</span>
                    @if($req->status === 'pending')
                    <form action="{{ route('receiver.request.destroy', $req) }}" method="POST" onsubmit="return confirm('Cancel this request?')">
                        @csrf @method('DELETE')
                        <button style="background:none;border:1px solid #E5E7EB;border-radius:4px;padding:4px 8px;cursor:pointer;color:#9CA3AF;font-size:.75rem" title="Cancel">
                            <i class="bi bi-x"></i>
                        </button>
                    </form>
                    @endif
                </div>
                @empty
                <div class="text-center py-5" style="color:#9CA3AF">
                    <i class="bi bi-clipboard-x d-block mb-2" style="font-size:2.5rem;opacity:.2"></i>
                    <div style="font-size:.85rem">No requests yet.</div>
                    <a href="{{ route('receiver.request.create') }}" class="btn-lb mt-3" style="text-decoration:none;display:inline-block;padding:8px 18px;font-size:.82rem;border-radius:6px">Make your first request</a>
                </div>
                @endforelse
            </div>
        </div>

        {{-- Blood availability --}}
        <div class="col-md-4">
            <div class="lb-card p-4 mb-3">
                <div class="fw-700 mb-3" style="font-size:.9rem">Blood Availability</div>
                @foreach($inventory as $item)
                @php
                    $pct   = min(100, ($item->units_available / 50) * 100);
                    $color = $item->units_available >= 20 ? '#2E7D32' : ($item->units_available >= 10 ? '#E65100' : '#C62828');
                @endphp
                <div class="d-flex align-items-center gap-3 mb-3">
                    <div class="blood-badge blood-badge-sm">{{ $item->blood_type }}</div>
                    <div class="flex-grow-1">
                        <div class="lb-progress">
                            <div class="lb-progress-bar" style="width:{{ $pct }}%;background:{{ $color }}"></div>
                        </div>
                    </div>
                    <span style="font-size:.75rem;font-weight:600;color:#374151;min-width:26px;text-align:right">{{ $item->units_available }}</span>
                </div>
                @endforeach

                <a href="{{ route('receiver.request.create') }}" class="btn-lb w-100 mt-2" style="text-decoration:none;display:block;text-align:center;padding:10px;border-radius:6px;font-size:.85rem">
                    <i class="bi bi-plus-circle me-2"></i>Request Blood
                </a>
            </div>

            <div class="lb-card p-4">
                <div class="fw-700 mb-2" style="font-size:.85rem"><i class="bi bi-info-circle-fill me-2" style="color:#1565C0"></i>How It Works</div>
                <div class="d-flex flex-column gap-2">
                    @foreach([
                        ['1', 'Submit a blood request with your details'],
                        ['2', 'Admin reviews and approves your request'],
                        ['3', 'Blood is dispatched to your hospital'],
                    ] as [$n, $text])
                    <div class="d-flex align-items-start gap-2">
                        <div style="width:20px;height:20px;background:#1565C0;border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:.65rem;font-weight:700;color:#fff;flex-shrink:0;margin-top:1px">{{ $n }}</div>
                        <div style="font-size:.78rem;color:#6B7280">{{ $text }}</div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>

@push('styles')
<style>
.btn-lb { background:linear-gradient(135deg,#1565C0,#1976D2);color:#fff;border:none;font-weight:600; }
.btn-lb:hover { background:linear-gradient(135deg,#0D47A1,#1565C0);color:#fff; }
</style>
@endpush
@endsection
