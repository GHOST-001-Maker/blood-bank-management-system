@extends('layouts.app')
@section('title', 'Donor Dashboard')
@section('content')

<div style="background:#B71C1C;color:#fff;padding:28px 0">
    <div class="container">
        <div class="row align-items-center">
            <div class="col">
                <div style="font-size:.75rem;opacity:.7;font-weight:500;margin-bottom:4px;text-transform:uppercase;letter-spacing:.5px">Donor Portal</div>
                <h4 class="fw-800 mb-1" style="font-size:1.5rem">Welcome, {{ $user->name }}</h4>
                <p class="mb-0" style="opacity:.8;font-size:.88rem">Thank you for being a blood donor. Your generosity saves lives.</p>
            </div>
            <div class="col-auto">
                <div style="background:rgba(255,255,255,.15);border-radius:10px;padding:14px 20px;text-align:center">
                    <div class="fw-800" style="font-size:1.6rem">{{ $user->blood_type ?? '?' }}</div>
                    <div style="font-size:.68rem;opacity:.75;text-transform:uppercase;letter-spacing:.5px">Blood Type</div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="container py-4">
    <div class="row g-3">

        {{-- Donor profile --}}
        <div class="col-md-4">
            <div class="lb-card p-4 h-100">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div class="fw-700" style="font-size:.9rem">My Profile</div>
                    <a href="{{ route('donor.profile') }}" class="btn-lb" style="text-decoration:none;padding:6px 14px;font-size:.78rem;border-radius:6px">Edit</a>
                </div>

                @if($donor)
                <div class="text-center mb-4 pb-3" style="border-bottom:1px solid #F3F4F6">
                    <div style="width:60px;height:60px;border-radius:50%;background:linear-gradient(135deg,#C62828,#E53935);display:flex;align-items:center;justify-content:center;margin:0 auto 10px;font-size:1.4rem;font-weight:800;color:#fff">
                        {{ strtoupper(substr($user->name, 0, 1)) }}
                    </div>
                    <div class="fw-700" style="font-size:.9rem">{{ $user->name }}</div>
                    <div style="font-size:.75rem;color:#6B7280">{{ $user->email }}</div>
                    <div class="mt-2">
                        @if($donor->is_available)
                            <span style="background:#E8F5E9;color:#2E7D32;border-radius:4px;padding:3px 12px;font-size:.72rem;font-weight:700;text-transform:uppercase">
                                <i class="bi bi-circle-fill me-1" style="font-size:.45rem"></i>Available to Donate
                            </span>
                        @else
                            <span style="background:#F5F5F5;color:#9CA3AF;border-radius:4px;padding:3px 12px;font-size:.72rem;font-weight:700;text-transform:uppercase">Unavailable</span>
                        @endif
                    </div>
                </div>

                @foreach([
                    ['Blood Type',     '<div class="blood-badge blood-badge-sm">'.$donor->blood_type.'</div>'],
                    ['Age',            '<span class="fw-600" style="font-size:.82rem">'.($donor->age ?? '—').'</span>'],
                    ['City',           '<span class="fw-600" style="font-size:.82rem">'.($donor->city ?? '—').'</span>'],
                    ['Last Donation',  '<span class="fw-600" style="font-size:.82rem">'.($donor->last_donation_date ? $donor->last_donation_date->format('M d, Y') : 'Never').'</span>'],
                ] as [$label, $val])
                <div class="d-flex justify-content-between align-items-center py-2" style="border-bottom:1px solid #F9FAFB">
                    <span style="font-size:.8rem;color:#6B7280">{{ $label }}</span>
                    {!! $val !!}
                </div>
                @endforeach
                @else
                <p style="font-size:.85rem;color:#6B7280">No donor profile found.</p>
                @endif
            </div>
        </div>

        {{-- Record donation --}}
        <div class="col-md-4">
            <div class="lb-card p-4 h-100">
                <div class="fw-700 mb-1" style="font-size:.9rem">Record Donation</div>
                <p style="font-size:.8rem;color:#6B7280;margin-bottom:20px">Update your last donation date to keep your profile current.</p>

                @if(session('success'))
                    <div class="lb-alert-success mb-3" style="font-size:.82rem">
                        <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
                    </div>
                @endif

                <form action="{{ route('donor.profile.donation') }}" method="POST">
                    @csrf @method('PATCH')
                    <div class="mb-4">
                        <label class="lb-label">Donation Date</label>
                        <input type="date" name="last_donation_date" class="form-control lb-input" max="{{ date('Y-m-d') }}" required>
                    </div>
                    <button class="btn-lb w-100" style="border-radius:6px;cursor:pointer;padding:10px">
                        <i class="bi bi-calendar-check me-2"></i>Update Donation Date
                    </button>
                </form>

                <div class="mt-4 p-3" style="background:#FFEBEE;border-left:3px solid #C62828;border-radius:0 6px 6px 0">
                    <div class="fw-700" style="font-size:.78rem;color:#C62828;margin-bottom:3px"><i class="bi bi-info-circle me-1"></i>Donation Interval</div>
                    <div style="font-size:.75rem;color:#6B7280">Whole blood donors must wait at least <strong>56 days</strong> between donations.</div>
                </div>
            </div>
        </div>

        {{-- Blood inventory --}}
        <div class="col-md-4">
            <div class="lb-card p-4 h-100">
                <div class="fw-700 mb-3" style="font-size:.9rem">Current Blood Availability</div>
                <div class="row g-2">
                    @foreach($inventory as $item)
                    @php
                        $pct   = min(100, ($item->units_available / 50) * 100);
                        $color = $item->units_available >= 20 ? '#2E7D32' : ($item->units_available >= 10 ? '#E65100' : '#C62828');
                    @endphp
                    <div class="col-6">
                        <div style="background:#F9FAFB;border:1px solid #F3F4F6;border-radius:8px;padding:10px">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <span class="fw-700" style="font-size:.82rem;color:#C62828">{{ $item->blood_type }}</span>
                                <span style="font-size:.7rem;color:#9CA3AF">{{ $item->units_available }}</span>
                            </div>
                            <div class="lb-progress">
                                <div class="lb-progress-bar" style="width:{{ $pct }}%;background:{{ $color }}"></div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>

        {{-- Donation tips --}}
        <div class="col-12">
            <div class="lb-card p-4">
                <div class="fw-700 mb-3" style="font-size:.9rem">Donation Guidelines</div>
                <div class="row g-3">
                    @foreach([
                        ['bi-cup-hot-fill',       '#C62828', 'Stay Hydrated',    'Drink at least 16 oz of water before donating.'],
                        ['bi-egg-fried',           '#E65100', 'Eat Iron-Rich',    'Have a healthy meal with iron-rich foods beforehand.'],
                        ['bi-clock-fill',          '#1565C0', 'Wait 56 Days',     'Allow at least 56 days between whole blood donations.'],
                        ['bi-activity',            '#2E7D32', 'Rest Afterward',   'Avoid strenuous activity for 24 hours post-donation.'],
                    ] as [$icon, $color, $title, $desc])
                    <div class="col-md-3">
                        <div style="background:#F9FAFB;border:1px solid #F3F4F6;border-radius:8px;padding:16px">
                            <div style="width:36px;height:36px;background:{{ $color }};border-radius:6px;display:flex;align-items:center;justify-content:center;margin-bottom:10px">
                                <i class="bi {{ $icon }}" style="color:#fff;font-size:.95rem"></i>
                            </div>
                            <div class="fw-700 mb-1" style="font-size:.85rem">{{ $title }}</div>
                            <div style="font-size:.78rem;color:#6B7280">{{ $desc }}</div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>

@push('styles')
<style>
.btn-lb { background:linear-gradient(135deg,#C62828,#E53935);color:#fff;border:none;font-weight:600; }
.btn-lb:hover { background:linear-gradient(135deg,#B71C1C,#C62828);color:#fff; }
</style>
@endpush
@endsection
