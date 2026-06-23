@extends('layouts.admin')
@section('title', 'Blood Requests')
@section('page-title', 'Blood Requests')

@section('content')
<div class="lb-card">
    {{-- Filter bar --}}
    <div class="p-4 pb-3" style="border-bottom:1px solid #F3F4F6">
        <form class="row g-2 align-items-center" method="GET">
            <div class="col-md-3">
                <select name="status" class="form-select lb-input">
                    <option value="">All Statuses</option>
                    @foreach(['pending','approved','fulfilled','rejected'] as $s)
                        <option value="{{ $s }}" {{ request('status') == $s ? 'selected' : '' }}>{{ ucfirst($s) }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <select name="blood_type" class="form-select lb-input">
                    <option value="">All Blood Types</option>
                    @foreach(['A+','A-','B+','B-','AB+','AB-','O+','O-'] as $t)
                        <option value="{{ $t }}" {{ request('blood_type') == $t ? 'selected' : '' }}>{{ $t }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-auto">
                <button class="btn-rf" style="border-radius:6px;cursor:pointer;padding:8px 18px;font-size:.83rem">Filter</button>
            </div>
            <div class="col-auto">
                <a href="{{ route('admin.requests.index') }}" class="btn-rf-outline" style="text-decoration:none;display:inline-block;padding:7px 16px;font-size:.83rem;border-radius:6px">Reset</a>
            </div>
        </form>
    </div>

    <table class="rf-table">
        <thead>
            <tr>
                <th style="padding-left:20px">ID</th>
                <th>Receiver</th>
                <th>Blood Type</th>
                <th>Units</th>
                <th>Urgency</th>
                <th>Hospital</th>
                <th>Status</th>
                <th>Date</th>
                <th style="padding-right:20px">Action</th>
            </tr>
        </thead>
        <tbody>
            @forelse($requests as $req)
            <tr>
                <td style="padding-left:20px;color:#9CA3AF;font-size:.78rem;font-weight:600">#{{ $req->id }}</td>
                <td>
                    <div class="d-flex align-items-center gap-2">
                        <div class="lb-avatar" style="width:30px;height:30px;font-size:.72rem">{{ strtoupper(substr($req->user->name,0,1)) }}</div>
                        <span class="fw-600" style="font-size:.85rem">{{ $req->user->name }}</span>
                    </div>
                </td>
                <td><div class="blood-badge blood-badge-sm">{{ $req->blood_type }}</div></td>
                <td class="fw-700" style="font-size:.85rem">{{ $req->units_needed }}</td>
                <td><span class="urgency-{{ $req->urgency }}">{{ ucfirst($req->urgency) }}</span></td>
                <td style="font-size:.8rem;color:#6B7280">{{ $req->hospital ?? '—' }}</td>
                <td><span class="status-{{ $req->status }}">{{ ucfirst($req->status) }}</span></td>
                <td style="font-size:.75rem;color:#9CA3AF">{{ $req->created_at->format('M d, Y') }}</td>
                <td style="padding-right:20px">
                    <a href="{{ route('admin.requests.show', $req) }}" class="btn-rf btn-rf-sm" style="text-decoration:none">Review</a>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="9" class="text-center py-5" style="color:#9CA3AF">
                    <i class="bi bi-clipboard-x d-block mb-2" style="font-size:2rem;opacity:.3"></i>
                    No requests found
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <div class="p-4 pt-3">
        {{ $requests->withQueryString()->links() }}
    </div>
</div>
@endsection
