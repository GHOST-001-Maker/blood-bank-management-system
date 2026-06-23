@extends('layouts.app')
@section('title', 'LifeBank Blood Center')
@section('content')

{{-- Emergency banner --}}
<div style="background:#B71C1C;color:#fff;text-align:center;padding:9px;font-size:.82rem;font-weight:600;letter-spacing:.2px">
    <i class="bi bi-exclamation-triangle-fill me-2"></i>
    Blood supply is critically low for types <strong>O−</strong> and <strong>AB−</strong>. Donors urgently needed.
    <a href="{{ route('register') }}" style="color:#FFCDD2;text-decoration:underline;margin-left:8px">Register to donate →</a>
</div>

{{-- Hero --}}
<div style="background:#fff;border-bottom:1px solid #E5E7EB">
    <div class="container py-5">
        <div class="row align-items-center g-5">
            <div class="col-lg-6">
                <div class="d-flex align-items-center gap-2 mb-3">
                    <span style="background:#FFEBEE;color:#C62828;border-radius:4px;padding:4px 12px;font-size:.75rem;font-weight:700;text-transform:uppercase;letter-spacing:.5px">
                        <i class="bi bi-hospital me-1"></i>Accredited Blood Center
                    </span>
                    <span style="background:#E8F5E9;color:#2E7D32;border-radius:4px;padding:4px 12px;font-size:.75rem;font-weight:700;text-transform:uppercase;letter-spacing:.5px">
                        <i class="bi bi-shield-check me-1"></i>WHO Certified
                    </span>
                </div>
                <h1 class="fw-800 mb-3" style="font-size:2.8rem;line-height:1.15;color:#111">
                    Every Drop<br>
                    <span style="color:#C62828">Saves a Life.</span>
                </h1>
                <p style="font-size:1rem;color:#4B5563;line-height:1.75;max-width:460px" class="mb-4">
                    LifeBank connects voluntary blood donors with patients in critical need. Safe, screened, and delivered when it matters most.
                </p>
                <div class="d-flex gap-3 flex-wrap">
                    <a href="{{ route('register') }}" class="btn-lb" style="text-decoration:none;display:inline-flex;align-items:center;gap:8px;padding:12px 28px;border-radius:6px;font-size:.95rem">
                        <i class="bi bi-heart-pulse-fill"></i> Become a Donor
                    </a>
                    <a href="{{ route('register') }}?role=receiver" class="btn-lb-outline" style="text-decoration:none;display:inline-flex;align-items:center;gap:8px;padding:12px 28px;border-radius:6px;font-size:.95rem">
                        <i class="bi bi-clipboard-plus"></i> Request Blood
                    </a>
                </div>

                <div class="d-flex gap-5 mt-5 pt-2" style="border-top:1px solid #F3F4F6">
                    <div>
                        <div class="fw-800" style="font-size:1.7rem;color:#C62828">2,400+</div>
                        <div style="font-size:.78rem;color:#6B7280;font-weight:500">Units Collected</div>
                    </div>
                    <div>
                        <div class="fw-800" style="font-size:1.7rem;color:#C62828">840</div>
                        <div style="font-size:.78rem;color:#6B7280;font-weight:500">Active Donors</div>
                    </div>
                    <div>
                        <div class="fw-800" style="font-size:1.7rem;color:#C62828">1,900+</div>
                        <div style="font-size:.78rem;color:#6B7280;font-weight:500">Lives Saved</div>
                    </div>
                    <div>
                        <div class="fw-800" style="font-size:1.7rem;color:#C62828">8</div>
                        <div style="font-size:.78rem;color:#6B7280;font-weight:500">Blood Types</div>
                    </div>
                </div>
            </div>

            <div class="col-lg-6">
                {{-- Blood type availability grid --}}
                <div class="lb-card p-4">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div>
                            <div class="fw-700" style="font-size:.95rem">Current Blood Availability</div>
                            <div style="font-size:.75rem;color:#6B7280">Updated in real-time</div>
                        </div>
                        <span style="background:#FFEBEE;color:#C62828;border-radius:4px;padding:3px 10px;font-size:.7rem;font-weight:700">
                            <span style="display:inline-block;width:6px;height:6px;border-radius:50%;background:#C62828;margin-right:4px;animation:blink 1.5s infinite"></span>LIVE
                        </span>
                    </div>
                  
                    <div class="row g-2">
    @php
        $colors = [
            'high'     => ['bg' => '#E8F5E9', 'text' => '#2E7D32', 'bar' => '#43A047', 'label' => 'Available'],
            'medium'   => ['bg' => '#FFF8E1', 'text' => '#F57F17', 'bar' => '#FFA000', 'label' => 'Moderate'],
            'low'      => ['bg' => '#FFF3E0', 'text' => '#E65100', 'bar' => '#FF6F00', 'label' => 'Low'],
            'critical' => ['bg' => '#FFEBEE', 'text' => '#C62828', 'bar' => '#C62828', 'label' => 'Critical'],
        ];
    @endphp

    @foreach($inventory as $item)
        @php
            $units    = $item->units_available ?? 0;
            $capacity = $item->max_capacity ?? 100;
            $pct      = $capacity > 0 ? round(($units / $capacity) * 100) : 0;

            $level = match(true) {
                $pct >= 60 => 'high',
                $pct >= 35 => 'medium',
                $pct >= 15 => 'low',
                default    => 'critical',
            };

            $c = $colors[$level];
        @endphp
        <div class="col-3">
            <div style="background:#FAFAFA;border:1px solid #F3F4F6;border-radius:8px;padding:12px 10px;text-align:center">
                <div class="blood-badge mx-auto mb-2" style="width:36px;height:36px;font-size:.72rem">
                    {{ $item->blood_type }}
                </div>
                <div style="font-size:.62rem;font-weight:700;color:{{ $c['text'] }};background:{{ $c['bg'] }};border-radius:3px;padding:2px 4px">
                    {{ $c['label'] }}
                </div>
                <div class="lb-progress mt-2">
                    <div class="lb-progress-bar" style="width:{{ $pct }}%;background:{{ $c['bar'] }}"></div>
                </div>
                <div style="font-size:.58rem;color:#9CA3AF;margin-top:4px">
                    {{ $units }} / {{ $capacity }} units
                </div>
            </div>
        </div>
    @endforeach
</div>


                    <div class="mt-3 pt-2" style="border-top:1px solid #F3F4F6;font-size:.72rem;color:#9CA3AF;text-align:center">
                        <i class="bi bi-info-circle me-1"></i>Availability shown is indicative. Contact us for exact units.
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- How it works --}}
<div style="background:#F9FAFB;border-bottom:1px solid #E5E7EB">
    <div class="container py-5">
        <div class="text-center mb-4">
            <div style="font-size:.75rem;font-weight:700;color:#C62828;text-transform:uppercase;letter-spacing:1px" class="mb-2">Process</div>
            <h2 class="fw-800" style="font-size:1.8rem;color:#111">How LifeBank Works</h2>
        </div>
        <div class="row g-4">
            @foreach([
                ['1', 'bi-person-plus-fill',    '#C62828', 'Register',          'Create your account as a donor or receiver. Provide your blood type and basic health information.'],
                ['2', 'bi-clipboard-check-fill', '#1565C0', 'Submit or Donate',  'Donors log availability. Receivers submit blood requests with urgency level and hospital details.'],
                ['3', 'bi-shield-fill-check',    '#2E7D32', 'Admin Review',      'Our medical team reviews every request, verifies compatibility, and approves safe donations.'],
                ['4', 'bi-heart-fill',           '#7B1FA2', 'Blood Delivered',   'Approved blood units are dispatched to the requesting hospital or collection center.'],
            ] as [$num, $icon, $color, $title, $desc])
            <div class="col-md-3">
                <div class="lb-card p-4 h-100">
                    <div style="width:44px;height:44px;border-radius:8px;background:{{ $color }};display:flex;align-items:center;justify-content:center;margin-bottom:14px">
                        <i class="bi {{ $icon }}" style="font-size:1.2rem;color:#fff"></i>
                    </div>
                    <div style="font-size:.68rem;font-weight:700;color:#9CA3AF;text-transform:uppercase;letter-spacing:.5px;margin-bottom:4px">Step {{ $num }}</div>
                    <div class="fw-700 mb-2" style="font-size:.95rem">{{ $title }}</div>
                    <p style="font-size:.82rem;color:#6B7280;line-height:1.6;margin:0">{{ $desc }}</p>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</div>

{{-- Blood type compatibility --}}
<div style="background:#fff;border-bottom:1px solid #E5E7EB">
    <div class="container py-5">
        <div class="row align-items-center g-5">
            <div class="col-lg-5">
                <div style="font-size:.75rem;font-weight:700;color:#C62828;text-transform:uppercase;letter-spacing:1px" class="mb-2">Did You Know?</div>
                <h2 class="fw-800 mb-3" style="font-size:1.8rem;color:#111">Blood Type Facts</h2>
                <div class="d-flex flex-column gap-3">
                    @foreach([
                        ['O−', 'Universal donor — can give to all blood types'],
                        ['AB+', 'Universal recipient — can receive from all types'],
                        ['O+', 'Most common blood type (38% of population)'],
                        ['AB−', 'Rarest blood type (1% of population)'],
                    ] as [$type, $fact])
                    <div class="d-flex align-items-center gap-3">
                        <div class="blood-badge" style="flex-shrink:0">{{ $type }}</div>
                        <div style="font-size:.85rem;color:#374151">{{ $fact }}</div>
                    </div>
                    @endforeach
                </div>
            </div>
            <div class="col-lg-7">
                <div class="lb-card p-4">
                    <div class="fw-700 mb-3" style="font-size:.9rem">Why Donate?</div>
                    <div class="row g-3">
                        @foreach([
                            ['bi-clock-fill',         '#C62828', 'Every 2 Seconds',    'Someone in the world needs blood every 2 seconds.'],
                            ['bi-droplet-fill',       '#1565C0', '1 Donation = 3 Lives','One donation can save up to 3 different patients.'],
                            ['bi-calendar-check-fill','#2E7D32', '56-Day Cycle',        'Whole blood donors can give every 56 days safely.'],
                            ['bi-activity',           '#7B1FA2', 'Health Check',        'Each donation includes a free mini health screening.'],
                        ] as [$icon, $color, $title, $desc])
                        <div class="col-6">
                            <div style="background:#F9FAFB;border-radius:8px;padding:16px">
                                <div style="width:36px;height:36px;border-radius:6px;background:{{ $color }};display:flex;align-items:center;justify-content:center;margin-bottom:10px">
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
</div>

{{-- CTA --}}
<div style="background:var(--lb-red-dark,#B71C1C)">
    <div class="container py-5 text-center">
        <h2 class="fw-800 text-white mb-2" style="font-size:2rem">Ready to Save a Life?</h2>
        <p style="color:rgba(255,255,255,.75);font-size:.95rem;margin-bottom:28px">Join thousands of donors and help keep our blood supply strong.</p>
        <div class="d-flex justify-content-center gap-3 flex-wrap">
            <a href="{{ route('register') }}" class="btn-lb-white" style="text-decoration:none;display:inline-flex;align-items:center;gap:8px;padding:12px 28px;border-radius:6px;font-size:.95rem;font-weight:700;color:#B71C1C">
                <i class="bi bi-heart-pulse-fill"></i> Register as Donor
            </a>
            <a href="{{ route('login') }}" style="text-decoration:none;display:inline-flex;align-items:center;gap:8px;padding:12px 28px;border-radius:6px;font-size:.95rem;font-weight:600;color:rgba(255,255,255,.85);border:2px solid rgba(255,255,255,.4)">
                Sign In
            </a>
        </div>
    </div>
</div>

{{-- Footer --}}
<div style="background:#111;color:rgba(255,255,255,.5);text-align:center;padding:18px;font-size:.78rem">
    © {{ date('Y') }} LifeBank Blood Center. All rights reserved. &nbsp;|&nbsp; Emergency: <strong style="color:#EF9A9A">+1 800 LIFEBANK</strong>
</div>

@push('styles')
<style>
    .btn-lb { background: linear-gradient(135deg,#C62828,#E53935); color:#fff; border:none; font-weight:600; cursor:pointer; }
    .btn-lb:hover { background: linear-gradient(135deg,#B71C1C,#C62828); color:#fff; }
    .btn-lb-outline { background:transparent; color:#C62828; border:2px solid #C62828; font-weight:600; cursor:pointer; }
    .btn-lb-outline:hover { background:#C62828; color:#fff; }
    .btn-lb-white { background:#fff; color:#B71C1C; font-weight:700; cursor:pointer; }
    .btn-lb-white:hover { background:#f5f5f5; }
    @keyframes blink { 0%,100%{opacity:1} 50%{opacity:.3} }
</style>
@endpush
@endsection
