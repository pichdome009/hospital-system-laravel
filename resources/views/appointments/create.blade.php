@extends('layouts.app')

@section('content')
<div class="page-hd">
    <div><h1>Book Appointment</h1><p>Schedule a visit with a doctor</p></div>
    <a href="{{ route('appointments.index') }}" class="btn btn-outline">&#8592; Back</a>
</div>

<div class="form-wrap">
    @if($errors->any())
    <div class="alert-errors">
        @foreach($errors->all() as $e)<p>• {{ $e }}</p>@endforeach
    </div>
    @endif

    <div class="card">
        <div class="card-body">
            <form action="{{ route('appointments.store') }}" method="POST">
                @csrf

                <div class="sep">Appointment Details</div>

                <div class="field">
                    <label>Select Doctor <span class="req">*</span></label>
                    <select name="doctor_id" class="{{ $errors->has('doctor_id')?'err':'' }}">
                        <option value="">Choose a doctor...</option>
                        @foreach($doctors as $d)
                            <option value="{{ $d->id }}" {{ old('doctor_id')==$d->id?'selected':'' }}>
                                {{ $d->name }} — {{ $d->specialty }}
                            </option>
                        @endforeach
                    </select>
                    @error('doctor_id')<p class="field-error">{{ $message }}</p>@enderror
                </div>

                <div class="fg-2">
                    <div class="field">
                        <label>Date <span class="req">*</span></label>
                        <input type="date" name="appointment_date"
                               value="{{ old('appointment_date') }}"
                               min="{{ today()->format('Y-m-d') }}"
                               class="{{ $errors->has('appointment_date')?'err':'' }}">
                        @error('appointment_date')<p class="field-error">{{ $message }}</p>@enderror
                    </div>
                    <div class="field">
                        <label>Time <span class="req">*</span></label>
                        <input type="time" name="appointment_time"
                               value="{{ old('appointment_time') }}"
                               class="{{ $errors->has('appointment_time')?'err':'' }}">
                        @error('appointment_time')<p class="field-error">{{ $message }}</p>@enderror
                    </div>
                </div>

                <div class="field">
                    <label>Reason for Visit</label>
                    <textarea name="reason"
                              placeholder="Describe your symptoms or reason...">{{ old('reason') }}</textarea>
                    @error('reason')<p class="field-error">{{ $message }}</p>@enderror
                </div>

                <button type="submit" class="btn btn-primary"
                        style="width:100%; justify-content:center; height:42px; margin-top:4px;">
                    📅 Book Appointment
                </button>
            </form>
        </div>
    </div>
</div>
@endsection