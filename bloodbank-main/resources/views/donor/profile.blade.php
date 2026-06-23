@extends('layouts.app')
@section('title', 'Edit Profile')
@section('content')

<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-md-8">

            <div class="d-flex align-items-center gap-3 mb-4">
                <a href="{{ route('donor.dashboard') }}" style="color:#6B7280;text-decoration:none;font-size:.85rem">
                    <i class="bi bi-arrow-left me-1"></i>Back to Dashboard
                </a>
            </div>

            <div class="lb-card p-5">
                <div class="d-flex align-items-center gap-3 mb-4 pb-3" style="border-bottom:1px solid #F3F4F6">
                    <div style="width:52px;height:52px;border-radius:50%;background:linear-gradient(135deg,#C62828,#E53935);display:flex;align-items:center;justify-content:center;font-size:1.2rem;font-weight:800;color:#fff">
                        {{ strtoupper(substr($user->name, 0, 1)) }}
                    </div>
                    <div>
                        <h5 class="fw-800 mb-0" style="font-size:1rem">Edit Donor Profile</h5>
                        <div style="font-size:.78rem;color:#6B7280">Update your personal and donor information</div>
                    </div>
                </div>

                @if(session('success'))
                    <div class="lb-alert-success mb-4 d-flex align-items-center gap-2">
                        <i class="bi bi-check-circle-fill"></i> {{ session('success') }}
                    </div>
                @endif
                @if($errors->any())
                    <div class="lb-alert-danger mb-4">
                        @foreach($errors->all() as $error)
                            <div class="d-flex align-items-center gap-2 mb-1"><i class="bi bi-exclamation-circle"></i> {{ $error }}</div>
                        @endforeach
                    </div>
                @endif

                <form action="{{ route('donor.profile.update') }}" method="POST">
                    @csrf @method('PUT')

                    <div style="font-size:.72rem;font-weight:700;color:#6B7280;text-transform:uppercase;letter-spacing:.5px;margin-bottom:12px">Personal Information</div>
                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label class="lb-label">Full Name</label>
                            <input type="text" name="name" class="form-control lb-input" value="{{ old('name', $user->name) }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="lb-label">Email</label>
                            <input type="email" class="form-control lb-input" value="{{ $user->email }}" disabled style="opacity:.5;background:#F9FAFB">
                        </div>
                        <div class="col-md-6">
                            <label class="lb-label">Phone</label>
                            <input type="text" name="phone" class="form-control lb-input" value="{{ old('phone', $user->phone) }}" placeholder="+1 555 000 0000">
                        </div>
                        <div class="col-md-6">
                            <label class="lb-label">Address</label>
                            <input type="text" name="address" class="form-control lb-input" value="{{ old('address', $user->address) }}">
                        </div>
                    </div>

                    @if($donor)
                    <div style="height:1px;background:#F3F4F6;margin-bottom:16px"></div>
                    <div style="font-size:.72rem;font-weight:700;color:#C62828;text-transform:uppercase;letter-spacing:.5px;margin-bottom:12px">
                        <i class="bi bi-heart-pulse-fill me-1"></i>Donor Health Details
                    </div>
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="lb-label">Age</label>
                            <input type="number" name="age" class="form-control lb-input" min="18" max="65" value="{{ old('age', $donor->age) }}">
                        </div>
                        <div class="col-md-4">
                            <label class="lb-label">Gender</label>
                            <select name="gender" class="form-select lb-input">
                                <option value="">Select</option>
                                @foreach(['male','female','other'] as $g)
                                    <option value="{{ $g }}" {{ old('gender', $donor->gender) == $g ? 'selected' : '' }}>{{ ucfirst($g) }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="lb-label">City</label>
                            <input type="text" name="city" class="form-control lb-input" value="{{ old('city', $donor->city) }}">
                        </div>
                        <div class="col-md-8">
                            <label class="lb-label">Medical Conditions <span style="font-weight:400;color:#9CA3AF">(if any)</span></label>
                            <input type="text" name="medical_conditions" class="form-control lb-input" value="{{ old('medical_conditions', $donor->medical_conditions) }}" placeholder="None">
                        </div>
                        <div class="col-md-4">
                            <label class="lb-label">Availability</label>
                            <div class="d-flex align-items-center gap-2 mt-2">
                                <div class="form-check form-switch mb-0">
                                    <input class="form-check-input" type="checkbox" name="is_available" value="1"
                                        {{ old('is_available', $donor->is_available) ? 'checked' : '' }}
                                        style="width:40px;height:20px;cursor:pointer;accent-color:#C62828">
                                    <label class="form-check-label" style="font-size:.82rem;font-weight:600">Available to Donate</label>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endif

                    <div class="mt-4 pt-3" style="border-top:1px solid #F3F4F6">
                        <button type="submit" class="btn-lb px-5 py-2" style="border-radius:6px;cursor:pointer">Save Changes</button>
                        <a href="{{ route('donor.dashboard') }}" class="btn-lb-outline ms-3 px-4 py-2" style="text-decoration:none;display:inline-block;border-radius:6px">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@push('styles')
<style>
.btn-lb { background:linear-gradient(135deg,#C62828,#E53935);color:#fff;border:none;font-weight:600; }
.btn-lb:hover { background:linear-gradient(135deg,#B71C1C,#C62828);color:#fff; }
.btn-lb-outline { background:transparent;color:#C62828;border:2px solid #C62828;font-weight:600; }
.btn-lb-outline:hover { background:#C62828;color:#fff; }
</style>
@endpush
@endsection
