@extends('layouts.admin')
@section('title', 'Blood Inventory')
@section('page-title', 'Blood Inventory')

@section('content')

{{-- Summary bar --}}
<div class="lb-card p-4 mb-4">
    <div class="row g-3 align-items-center">
        <div class="col-md-8">
            <div class="d-flex align-items-center gap-3 flex-wrap">
                @php
                    $critical = $inventory->where('units_available', '<', 10)->count();
                    $low      = $inventory->whereBetween('units_available', [10, 19])->count();
                    $good     = $inventory->where('units_available', '>=', 20)->count();
                    $total    = $inventory->sum('units_available');
                @endphp
                <div style="text-align:center;padding:0 16px;border-right:1px solid #F3F4F6">
                    <div class="fw-800" style="font-size:1.6rem;color:#111">{{ $total }}</div>
                    <div style="font-size:.72rem;color:#6B7280;font-weight:500">Total Units</div>
                </div>
                <div style="text-align:center;padding:0 16px;border-right:1px solid #F3F4F6">
                    <div class="fw-800" style="font-size:1.6rem;color:#2E7D32">{{ $good }}</div>
                    <div style="font-size:.72rem;color:#6B7280;font-weight:500">Types at Good Level</div>
                </div>
                <div style="text-align:center;padding:0 16px;border-right:1px solid #F3F4F6">
                    <div class="fw-800" style="font-size:1.6rem;color:#E65100">{{ $low }}</div>
                    <div style="font-size:.72rem;color:#6B7280;font-weight:500">Types Low</div>
                </div>
                <div style="text-align:center;padding:0 16px">
                    <div class="fw-800" style="font-size:1.6rem;color:#C62828">{{ $critical }}</div>
                    <div style="font-size:.72rem;color:#6B7280;font-weight:500">Types Critical</div>
                </div>
            </div>
        </div>
        <div class="col-md-4 text-md-end">
            <div style="font-size:.72rem;color:#9CA3AF">Last updated: {{ now()->format('M d, Y H:i') }}</div>
        </div>
    </div>
</div>

<div class="row g-3">
    @foreach($inventory as $item)
    @php
        $level      = $item->units_available;
        $status     = $level >= 20 ? 'Good' : ($level >= 10 ? 'Low' : 'Critical');
        $statusColor= $level >= 20 ? '#2E7D32' : ($level >= 10 ? '#E65100' : '#C62828');
        $statusBg   = $level >= 20 ? '#E8F5E9' : ($level >= 10 ? '#FFF8E1' : '#FFEBEE');
        $pct        = min(100, ($level / 50) * 100);
    @endphp
    <div class="col-md-3">
        <div class="lb-card p-4">
            {{-- Header --}}
            <div class="d-flex justify-content-between align-items-start mb-3">
                <div class="blood-badge blood-badge-lg">{{ $item->blood_type }}</div>
                <span style="background:{{ $statusBg }};color:{{ $statusColor }};border-radius:4px;padding:3px 10px;font-size:.68rem;font-weight:700;text-transform:uppercase;letter-spacing:.3px">
                    {{ $status }}
                </span>
            </div>

            {{-- Units --}}
            <div class="mb-1">
                <div class="fw-800" style="font-size:2.2rem;color:#111;line-height:1">{{ $item->units_available }}</div>
                <div style="font-size:.75rem;color:#6B7280">units available</div>
            </div>
            <div style="font-size:.72rem;color:#9CA3AF;margin-bottom:12px">
                {{ $item->units_reserved }} reserved
            </div>

            <div class="lb-progress mb-4">
                <div class="lb-progress-bar" style="width:{{ $pct }}%;background:{{ $statusColor }}"></div>
            </div>

            {{-- Add units --}}
            <form action="{{ route('admin.inventory.add', $item) }}" method="POST" class="mb-2">
                @csrf
                <div class="d-flex gap-2">
                    <input type="number" name="units" class="form-control lb-input flex-grow-1" placeholder="Add units" min="1" required style="padding:7px 10px;font-size:.8rem">
                    <button class="btn-rf" style="padding:7px 12px;font-size:.78rem;white-space:nowrap;border-radius:6px;cursor:pointer">
                        <i class="bi bi-plus-lg"></i> Add
                    </button>
                </div>
            </form>

            {{-- Set total --}}
            <form action="{{ route('admin.inventory.update', $item) }}" method="POST">
                @csrf @method('PATCH')
                <div class="d-flex gap-2">
                    <input type="number" name="units_available" class="form-control lb-input flex-grow-1" placeholder="Set total" min="0" value="{{ $item->units_available }}" required style="padding:7px 10px;font-size:.8rem">
                    <button class="btn-rf-outline" style="padding:7px 12px;font-size:.78rem;white-space:nowrap;border-radius:6px;cursor:pointer">
                        <i class="bi bi-check-lg"></i> Set
                    </button>
                </div>
            </form>
        </div>
    </div>
    @endforeach
</div>
@endsection
