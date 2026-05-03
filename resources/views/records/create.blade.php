@extends('layouts.app')

@section('content')
<div class="page-hd">
    <div><h1>Create Medical Record</h1><p>Add a new medical record for a patient</p></div>
    <a href="{{ route('records.index') }}" class="btn btn-outline">&#8592; Back</a>
</div>

<div class="form-wrap">
    @if($errors->any())
    <div class="alert-errors">
        @foreach($errors->all() as $e)<p>• {{ $e }}</p>@endforeach
    </div>
    @endif

    <div class="card">
        <div class="card-body">
            <form action="{{ route('records.store') }}" method="POST">
                @csrf

                <div class="sep">Patient Information</div>

                <div class="field">
                    <label>Select Patient <span class="req">*</span></label>
                    <select name="patient_id" class="{{ $errors->has('patient_id')?'err':'' }}">
                        <option value="">Choose a patient...</option>
                        @foreach($patients as $patient)
                            <option value="{{ $patient->id }}" {{ old('patient_id')==$patient->id?'selected':'' }}>
                                {{ $patient->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('patient_id')<p class="field-error">{{ $message }}</p>@enderror
                </div>

                <div class="sep">Medical Details</div>

                <div class="field">
                    <label>Diagnosis <span class="req">*</span></label>
                    <input type="text" name="diagnosis"
                           value="{{ old('diagnosis') }}"
                           placeholder="Enter diagnosis..."
                           class="{{ $errors->has('diagnosis')?'err':'' }}">
                    @error('diagnosis')<p class="field-error">{{ $message }}</p>@enderror
                </div>

                <div class="field">
                    <label>Prescription</label>
                    <textarea name="prescription"
                              placeholder="Enter prescription details..."
                              rows="3">{{ old('prescription') }}</textarea>
                    @error('prescription')<p class="field-error">{{ $message }}</p>@enderror
                </div>

                <div class="field">
                    <label>Notes</label>
                    <textarea name="notes"
                              placeholder="Additional notes or observations..."
                              rows="4">{{ old('notes') }}</textarea>
                    @error('notes')<p class="field-error">{{ $message }}</p>@enderror
                </div>

                <div class="field">
                    <label>Record Date <span class="req">*</span></label>
                    <input type="date" name="record_date"
                           value="{{ old('record_date', today()->format('Y-m-d')) }}"
                           max="{{ today()->format('Y-m-d') }}"
                           class="{{ $errors->has('record_date')?'err':'' }}">
                    @error('record_date')<p class="field-error">{{ $message }}</p>@enderror
                </div>

                <button type="submit" class="btn btn-primary"
                        style="width:100%; justify-content:center; height:42px; margin-top:4px;">
                    📋 Create Medical Record
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
