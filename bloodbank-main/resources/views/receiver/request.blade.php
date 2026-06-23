@extends('layouts.app')
@section('title', 'Request Blood')
@section('content')

<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-md-7">

            <div class="d-flex align-items-center gap-3 mb-4">
                <a href="{{ route('receiver.dashboard') }}" style="color:#6B7280;text-decoration:none;font-size:.85rem">
                    <i class="bi bi-arrow-left me-1"></i>Back to Dashboard
                </a>
            </div>

            <div class="lb-card p-5">
                <div class="d-flex align-items-center gap-3 mb-4 pb-3" style="border-bottom:1px solid #F3F4F6">
                    <div style="width:44px;height:44px;background:#C62828;border-radius:8px;display:flex;align-items:center;justify-content:center">
                        <i class="bi bi-clipboard-pulse-fill" style="font-size:1.2rem;color:#fff"></i>
                    </div>
                    <div>
                        <h5 class="fw-800 mb-0" style="font-size:1rem">Blood Request Form</h5>
                        <div style="font-size:.78rem;color:#6B7280">Fill in the details below. Our medical team will review your request.</div>
                    </div>
                </div>

                @if($errors->any())
                    <div class="lb-alert-danger mb-4">
                        @foreach($errors->all() as $error)
                            <div class="d-flex align-items-center gap-2 mb-1"><i class="bi bi-exclamation-circle"></i> {{ $error }}</div>
                        @endforeach
                    </div>
                @endif

                <form action="{{ route('receiver.request.store') }}" method="POST">
                    @csrf
                    <div class="row g-3">

                        {{-- Blood type selector --}}
                        <div class="col-12">
                            <label class="lb-label">Blood Type Required</label>
                            <div class="d-flex flex-wrap gap-2 mt-1">
                                @foreach(['A+','A-','B+','B-','AB+','AB-','O+','O-'] as $type)
                                <label style="cursor:pointer">
                                    <input type="radio" name="blood_type" value="{{ $type }}" class="d-none blood-type-radio" {{ old('blood_type') == $type ? 'checked' : '' }}>
                                    <div class="blood-type-opt" style="width:50px;height:50px;border-radius:50%;border:2px solid {{ old('blood_type') == $type ? '#C62828' : '#E5E7EB' }};background:{{ old('blood_type') == $type ? '#FFEBEE' : '#FAFAFA' }};display:flex;align-items:center;justify-content:center;font-weight:700;font-size:.82rem;color:{{ old('blood_type') == $type ? '#C62828' : '#6B7280' }};transition:all .2s">
                                        {{ $type }}
                                    </div>
                                </label>
                                @endforeach
                            </div>
                        </div>

                        <div class="col-md-6">
                            <label class="lb-label">Units Needed</label>
                            <input type="number" name="units_needed" class="form-control lb-input" min="1" max="10" value="{{ old('units_needed', 1) }}" required>
                        </div>

                        <div class="col-md-6">
                            <label class="lb-label">Urgency Level</label>
                            <div class="d-flex gap-2 mt-1">
                                @foreach(['normal' => ['#2E7D32','#E8F5E9'], 'urgent' => ['#E65100','#FFF8E1'], 'critical' => ['#C62828','#FFEBEE']] as $level => [$color, $bg])
                                <label style="cursor:pointer;flex:1">
                                    <input type="radio" name="urgency" value="{{ $level }}" class="d-none urgency-radio" {{ old('urgency', 'normal') == $level ? 'checked' : '' }}>
                                    <div class="urgency-opt text-center py-2 rounded" style="border:2px solid {{ old('urgency','normal') == $level ? $color : '#E5E7EB' }};background:{{ old('urgency','normal') == $level ? $bg : '#FAFAFA' }};font-size:.75rem;font-weight:700;color:{{ $color }};transition:all .2s">
                                        {{ ucfirst($level) }}
                                    </div>
                                </label>
                                @endforeach
                            </div>
                        </div>

                        <div class="col-md-6">
                            <label class="lb-label">Hospital / Clinic</label>
                            <input type="text" name="hospital" class="form-control lb-input" value="{{ old('hospital') }}" placeholder="Hospital name">
                        </div>
                        <div class="col-md-6">
                            <label class="lb-label">City</label>
                            <input type="text" name="city" class="form-control lb-input" value="{{ old('city') }}" placeholder="Your city">
                        </div>
                        <div class="col-12">
                            <label class="lb-label">Additional Notes <span style="font-weight:400;color:#9CA3AF">(optional)</span></label>
                            <textarea name="notes" class="form-control lb-input" rows="3" placeholder="Patient condition, special requirements, etc.">{{ old('notes') }}</textarea>
                        </div>

                        <div class="col-12">
                            <div class="lb-alert-info">
                                <i class="bi bi-info-circle-fill me-2"></i>
                                Your request will be reviewed by our medical team. You will be notified once it is approved or if additional information is needed.
                            </div>
                        </div>

                        <div class="col-12 mt-2">
                            <button type="submit" class="btn-lb w-100 py-3" style="font-size:.95rem;border-radius:6px;cursor:pointer">
                                <i class="bi bi-send me-2"></i>Submit Blood Request
                            </button>
                            <a href="{{ route('receiver.dashboard') }}" class="btn-lb-outline w-100 mt-2 py-2" style="text-decoration:none;display:block;text-align:center;border-radius:6px">Cancel</a>
                        </div>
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

@push('scripts')
<script>
    document.querySelectorAll('.blood-type-radio').forEach(r => {
        r.addEventListener('change', function() {
            document.querySelectorAll('.blood-type-opt').forEach(o => {
                o.style.border = '2px solid #E5E7EB';
                o.style.background = '#FAFAFA';
                o.style.color = '#6B7280';
            });
            const opt = this.nextElementSibling;
            opt.style.border = '2px solid #C62828';
            opt.style.background = '#FFEBEE';
            opt.style.color = '#C62828';
        });
    });

    const urgencyColors = { normal: ['#2E7D32','#E8F5E9'], urgent: ['#E65100','#FFF8E1'], critical: ['#C62828','#FFEBEE'] };
    document.querySelectorAll('.urgency-radio').forEach(r => {
        r.addEventListener('change', function() {
            document.querySelectorAll('.urgency-opt').forEach(o => {
                o.style.border = '2px solid #E5E7EB';
                o.style.background = '#FAFAFA';
            });
            const [color, bg] = urgencyColors[this.value];
            const opt = this.nextElementSibling;
            opt.style.border = `2px solid ${color}`;
            opt.style.background = bg;
        });
    });
</script>
@endpush
@endsection
