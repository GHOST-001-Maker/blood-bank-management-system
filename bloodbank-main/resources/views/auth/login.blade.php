@extends('layouts.app')
@section('title', 'Sign In')
@section('content')

<div style="min-height:calc(100vh - 110px);background:#F5F5F5;display:flex;align-items:center">
    <div class="container py-5">
        <div class="row justify-content-center align-items-center g-5">

            {{-- Left panel --}}
            <div class="col-lg-5 d-none d-lg-block">
                <div style="background:#B71C1C;border-radius:12px;padding:40px;color:#fff;position:relative;overflow:hidden">
                    <div style="position:absolute;right:-30px;top:-30px;width:160px;height:160px;border-radius:50%;background:rgba(255,255,255,.06)"></div>
                    <div style="position:absolute;left:-20px;bottom:-40px;width:120px;height:120px;border-radius:50%;background:rgba(255,255,255,.04)"></div>
                    <div style="position:relative;z-index:1">
                        <div style="width:56px;height:56px;background:rgba(255,255,255,.15);border-radius:10px;display:flex;align-items:center;justify-content:center;margin-bottom:24px">
                            <svg width="32" height="32" viewBox="0 0 24 24">
                                <path d="M12 2C12 2 4 9.5 4 14.5C4 18.64 7.58 22 12 22C16.42 22 20 18.64 20 14.5C20 9.5 12 2 12 2Z" fill="#fff"/>
                                <path d="M12 9L12 17M9 13L15 13" stroke="#B71C1C" stroke-width="2" stroke-linecap="round"/>
                            </svg>
                        </div>
                        <h2 class="fw-800 mb-2" style="font-size:1.7rem">LifeBank<br>Blood Center</h2>
                        <p style="color:rgba(255,255,255,.75);font-size:.9rem;line-height:1.7;margin-bottom:28px">
                            Connecting donors with patients in need. Every login brings you closer to saving a life.
                        </p>
                        <div class="d-flex flex-column gap-3">
                            @foreach([
                                ['bi-shield-fill-check', 'Screened & Safe', 'All donations are medically screened'],
                                ['bi-clock-fill',        '24/7 Available',  'Emergency requests handled round the clock'],
                                ['bi-geo-alt-fill',      'Nationwide',      'Network of hospitals and collection centers'],
                            ] as [$icon, $title, $sub])
                            <div class="d-flex align-items-center gap-3">
                                <div style="width:36px;height:36px;background:rgba(255,255,255,.15);border-radius:8px;display:flex;align-items:center;justify-content:center;flex-shrink:0">
                                    <i class="bi {{ $icon }}" style="color:#fff;font-size:.95rem"></i>
                                </div>
                                <div>
                                    <div style="font-weight:600;font-size:.85rem">{{ $title }}</div>
                                    <div style="font-size:.75rem;color:rgba(255,255,255,.6)">{{ $sub }}</div>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>

            {{-- Form --}}
            <div class="col-lg-5 col-md-8">
                <div class="lb-card p-5">
                    <div class="mb-4">
                        <h4 class="fw-800 mb-1" style="color:#111">Sign In</h4>
                        <p style="color:#6B7280;font-size:.85rem;margin:0">Enter your credentials to access your account.</p>
                    </div>

                    @if($errors->any())
                        <div class="lb-alert-danger mb-4">
                            @foreach($errors->all() as $error)
                                <div class="d-flex align-items-center gap-2 mb-1"><i class="bi bi-exclamation-circle"></i> {{ $error }}</div>
                            @endforeach
                        </div>
                    @endif

                    <form action="{{ route('login') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label class="lb-label">Email Address</label>
                            <input type="email" name="email" class="form-control lb-input w-100" value="{{ old('email') }}" placeholder="you@example.com" required autofocus>
                        </div>
                        <div class="mb-4">
                            <label class="lb-label">Password</label>
                            <input type="password" name="password" class="form-control lb-input w-100" placeholder="••••••••" required>
                        </div>
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <div class="form-check">
                                <input type="checkbox" name="remember" class="form-check-input" id="remember" style="accent-color:#C62828">
                                <label class="form-check-label" for="remember" style="font-size:.85rem">Remember me</label>
                            </div>
                        </div>
                        <button type="submit" class="btn-lb w-100 py-3" style="font-size:.95rem;border-radius:6px;cursor:pointer">
                            Sign In to LifeBank
                        </button>
                    </form>

                    <p class="text-center mt-4 mb-3" style="font-size:.85rem;color:#6B7280">
                        Don't have an account? <a href="{{ route('register') }}" style="color:#C62828;font-weight:600">Register here</a>
                    </p>

                    <div style="background:#F9FAFB;border:1px solid #E5E7EB;border-radius:8px;padding:14px">
                        <div style="font-size:.72rem;font-weight:700;color:#6B7280;text-transform:uppercase;letter-spacing:.5px;margin-bottom:8px">Demo Accounts (password: <code>password</code>)</div>
                        <div class="d-flex flex-column gap-1">
                            <div style="font-size:.78rem;color:#374151"><span style="background:#FFEBEE;color:#C62828;border-radius:3px;padding:1px 6px;font-weight:700;font-size:.7rem;margin-right:6px">ADMIN</span>admin@bloodbank.com</div>
                            <div style="font-size:.78rem;color:#374151"><span style="background:#E8F5E9;color:#2E7D32;border-radius:3px;padding:1px 6px;font-weight:700;font-size:.7rem;margin-right:6px">DONOR</span>donor@bloodbank.com</div>
                            <div style="font-size:.78rem;color:#374151"><span style="background:#E3F2FD;color:#1565C0;border-radius:3px;padding:1px 6px;font-weight:700;font-size:.7rem;margin-right:6px">RECEIVER</span>receiver@bloodbank.com</div>
                        </div>
                    </div>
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
