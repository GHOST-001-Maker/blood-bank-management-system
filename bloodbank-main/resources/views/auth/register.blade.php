@extends('layouts.app')
@section('title', 'Register')
@section('content')

<div style="min-height:calc(100vh - 110px);background:#F5F5F5">
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-7 col-md-10">

                {{-- Header --}}
                <div class="text-center mb-4">
                    <div style="width:52px;height:52px;background:#C62828;border-radius:10px;display:flex;align-items:center;justify-content:center;margin:0 auto 14px">
                        <svg width="28" height="28" viewBox="0 0 24 24">
                            <path d="M12 2C12 2 4 9.5 4 14.5C4 18.64 7.58 22 12 22C16.42 22 20 18.64 20 14.5C20 9.5 12 2 12 2Z" fill="#fff"/>
                            <path d="M12 9L12 17M9 13L15 13" stroke="#C62828" stroke-width="2" stroke-linecap="round"/>
                        </svg>
                    </div>
                    <h4 class="fw-800 mb-1" style="color:#111">Create Your Account</h4>
                    <p style="color:#6B7280;font-size:.85rem">Join LifeBank — register as a donor or receiver</p>
                </div>

                <div class="lb-card p-5">
                    @if($errors->any())
                        <div class="lb-alert-danger mb-4">
                            @foreach($errors->all() as $error)
                                <div class="d-flex align-items-center gap-2 mb-1"><i class="bi bi-exclamation-circle"></i> {{ $error }}</div>
                            @endforeach
                        </div>
                    @endif

                    <form action="{{ route('register') }}" method="POST">
                        @csrf

                        {{-- Role selector --}}
                        <div class="mb-4">
                            <label class="lb-label">I am registering as a</label>
                            <div class="row g-3 mt-1">
                                <div class="col-6">
                                    <label class="d-block" style="cursor:pointer">
                                        <input type="radio" name="role" value="donor" class="d-none role-radio" {{ old('role','donor') == 'donor' ? 'checked' : '' }}>
                                        <div class="role-card" style="border:2px solid {{ old('role','donor') == 'donor' ? '#C62828' : '#E5E7EB' }};background:{{ old('role','donor') == 'donor' ? '#FFEBEE' : '#FAFAFA' }};border-radius:8px;padding:16px;text-align:center;transition:all .2s">
                                            <div style="width:40px;height:40px;background:{{ old('role','donor') == 'donor' ? '#C62828' : '#E5E7EB' }};border-radius:8px;display:flex;align-items:center;justify-content:center;margin:0 auto 10px">
                                                <i class="bi bi-heart-pulse-fill" style="color:{{ old('role','donor') == 'donor' ? '#fff' : '#9CA3AF' }};font-size:1.1rem"></i>
                                            </div>
                                            <div class="fw-700" style="font-size:.88rem;color:{{ old('role','donor') == 'donor' ? '#C62828' : '#374151' }}">Blood Donor</div>
                                            <div style="font-size:.72rem;color:#6B7280;margin-top:2px">I want to donate blood</div>
                                        </div>
                                    </label>
                                </div>
                                <div class="col-6">
                                    <label class="d-block" style="cursor:pointer">
                                        <input type="radio" name="role" value="receiver" class="d-none role-radio" {{ old('role') == 'receiver' ? 'checked' : '' }}>
                                        <div class="role-card" style="border:2px solid {{ old('role') == 'receiver' ? '#C62828' : '#E5E7EB' }};background:{{ old('role') == 'receiver' ? '#FFEBEE' : '#FAFAFA' }};border-radius:8px;padding:16px;text-align:center;transition:all .2s">
                                            <div style="width:40px;height:40px;background:{{ old('role') == 'receiver' ? '#C62828' : '#E5E7EB' }};border-radius:8px;display:flex;align-items:center;justify-content:center;margin:0 auto 10px">
                                                <i class="bi bi-hospital-fill" style="color:{{ old('role') == 'receiver' ? '#fff' : '#9CA3AF' }};font-size:1.1rem"></i>
                                            </div>
                                            <div class="fw-700" style="font-size:.88rem;color:{{ old('role') == 'receiver' ? '#C62828' : '#374151' }}">Blood Receiver</div>
                                            <div style="font-size:.72rem;color:#6B7280;margin-top:2px">I need blood / for a patient</div>
                                        </div>
                                    </label>
                                </div>
                            </div>
                        </div>

                        <div style="height:1px;background:#F3F4F6;margin-bottom:20px"></div>

                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="lb-label">Full Name</label>
                                <input type="text" name="name" class="form-control lb-input" value="{{ old('name') }}" placeholder="John Doe" required>
                            </div>
                            <div class="col-md-6">
                                <label class="lb-label">Email Address</label>
                                <input type="email" name="email" class="form-control lb-input" value="{{ old('email') }}" placeholder="you@example.com" required>
                            </div>
                            <div class="col-md-6">
                                <label class="lb-label">Password</label>
                                <input type="password" name="password" class="form-control lb-input" placeholder="Min. 6 characters" required>
                            </div>
                            <div class="col-md-6">
                                <label class="lb-label">Confirm Password</label>
                                <input type="password" name="password_confirmation" class="form-control lb-input" placeholder="Repeat password" required>
                            </div>
                            <div class="col-md-6">
                                <label class="lb-label">Blood Type</label>
                                <select name="blood_type" class="form-select lb-input" required>
                                    <option value="">Select blood type</option>
                                    @foreach(['A+','A-','B+','B-','AB+','AB-','O+','O-'] as $type)
                                        <option value="{{ $type }}" {{ old('blood_type') == $type ? 'selected' : '' }}>{{ $type }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="lb-label">Phone Number</label>
                                <input type="text" name="phone" class="form-control lb-input" value="{{ old('phone') }}" placeholder="+1 555 000 0000">
                            </div>
                            <div class="col-12">
                                <label class="lb-label">Address</label>
                                <input type="text" name="address" class="form-control lb-input" value="{{ old('address') }}" placeholder="Your address">
                            </div>

                            {{-- Donor extra fields --}}
                            <div id="donorFields" class="col-12" style="display:{{ old('role','donor') == 'donor' ? 'block' : 'none' }}">
                                <div style="height:1px;background:#F3F4F6;margin-bottom:16px"></div>
                                <div style="font-size:.75rem;font-weight:700;color:#C62828;text-transform:uppercase;letter-spacing:.5px;margin-bottom:12px">
                                    <i class="bi bi-heart-pulse me-1"></i>Donor Health Information
                                </div>
                                <div class="row g-3">
                                    <div class="col-md-4">
                                        <label class="lb-label">Age</label>
                                        <input type="number" name="age" class="form-control lb-input" min="18" max="65" value="{{ old('age') }}" placeholder="18–65">
                                    </div>
                                    <div class="col-md-4">
                                        <label class="lb-label">Gender</label>
                                        <select name="gender" class="form-select lb-input">
                                            <option value="">Select</option>
                                            <option value="male"   {{ old('gender') == 'male'   ? 'selected' : '' }}>Male</option>
                                            <option value="female" {{ old('gender') == 'female' ? 'selected' : '' }}>Female</option>
                                            <option value="other"  {{ old('gender') == 'other'  ? 'selected' : '' }}>Other</option>
                                        </select>
                                    </div>
                                    <div class="col-md-4">
                                        <label class="lb-label">City</label>
                                        <input type="text" name="city" class="form-control lb-input" value="{{ old('city') }}" placeholder="Your city">
                                    </div>
                                </div>
                            </div>

                            <div class="col-12 mt-2">
                                <button type="submit" class="btn-lb w-100 py-3" style="font-size:.95rem;border-radius:6px;cursor:pointer">
                                    Create Account
                                </button>
                            </div>
                        </div>
                    </form>

                    <p class="text-center mt-3 mb-0" style="font-size:.85rem;color:#6B7280">
                        Already have an account? <a href="{{ route('login') }}" style="color:#C62828;font-weight:600">Sign In</a>
                    </p>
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

@push('scripts')
<script>
    document.querySelectorAll('.role-radio').forEach(radio => {
        radio.addEventListener('change', function() {
            document.querySelectorAll('.role-card').forEach(c => {
                c.style.border = '2px solid #E5E7EB';
                c.style.background = '#FAFAFA';
                c.querySelector('div').style.background = '#E5E7EB';
                c.querySelector('i').style.color = '#9CA3AF';
                c.querySelector('.fw-700').style.color = '#374151';
            });
            const card = this.nextElementSibling;
            card.style.border = '2px solid #C62828';
            card.style.background = '#FFEBEE';
            card.querySelector('div').style.background = '#C62828';
            card.querySelector('i').style.color = '#fff';
            card.querySelector('.fw-700').style.color = '#C62828';
            document.getElementById('donorFields').style.display = this.value === 'donor' ? 'block' : 'none';
        });
    });
</script>
@endpush
@endsection
