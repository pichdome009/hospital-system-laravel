@extends('layouts.app')

@section('content')
<div class="page-hd">
    <div>
        <h1>Appointments</h1>
        <p>{{ $appointments->total() }} total</p>
    </div>
    @if(auth()->user()->isPatient())
        <a href="{{ route('appointments.create') }}" class="btn btn-primary">+ Book</a>
    @endif
</div>

<div class="card">
    <div class="card-hd">
        <form method="GET" action="{{ route('appointments.index') }}"
              class="filter-bar" style="margin:0;flex:1">
            <select name="status" class="fi">
                <option value="">All Status</option>
                @foreach(['pending','confirmed','completed','cancelled'] as $s)
                    <option value="{{ $s }}" {{ request('status')==$s?'selected':'' }}>{{ ucfirst($s) }}</option>
                @endforeach
            </select>
            <input type="date" name="date" class="fi" value="{{ request('date') }}">
            <button type="submit" class="btn btn-ghost btn-sm">Filter</button>
            @if(request()->hasAny(['status','date']))
                <a href="{{ route('appointments.index') }}" class="btn btn-ghost btn-sm">Clear</a>
            @endif
        </form>
    </div>

    <div class="tbl-wrap">
        <table>
            <thead>
                <tr>
                    <th>Patient</th>
                    <th>Doctor</th>
                    <th>Date & Time</th>
                    <th>Reason</th>
                    <th>Status</th>
                    <th style="text-align:right">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($appointments as $a)
                <tr>
                    <td>
                        <div class="u-cell">
                            <img src="{{ $a->patient->avatarUrl() }}" class="u-av">
                            <span class="u-name">{{ $a->patient->name }}</span>
                        </div>
                    </td>
                    <td>
                        <div class="u-name" style="font-size:13px;">{{ $a->doctor->name }}</div>
                        <div class="u-sub">{{ $a->doctor->specialty }}</div>
                    </td>
                    <td>
                        <div style="font-weight:500; font-size:13px;">{{ $a->appointment_date->format('M d, Y') }}</div>
                        <div style="font-size:11px; color:var(--muted)">{{ $a->appointment_time }}</div>
                    </td>
                    <td style="font-size:12px; color:var(--muted); max-width:140px;">
                        {{ Str::limit($a->reason, 40, '...') ?? '—' }}
                    </td>
                    <td>
                        <span class="badge badge-{{ $a->status }}">
                            <span class="dot"></span>{{ ucfirst($a->status) }}
                        </span>
                    </td>
                    <td style="text-align:right">
                        <div style="display:flex;gap:6px;justify-content:flex-end;flex-wrap:wrap">

                            {{-- Doctor: update status --}}
                            @if(auth()->user()->isDoctorOrAdmin() && in_array($a->status,['pending','confirmed']))
                            <form action="{{ route('appointments.status', $a->id) }}" method="POST"
                                  style="display:flex;gap:6px">
                                @csrf @method('PUT')
                                <select name="status" class="fi" style="height:30px;font-size:11px;">
                                    <option value="confirmed" {{ $a->status=='confirmed'?'selected':'' }}>Confirm</option>
                                    <option value="completed">Complete</option>
                                    <option value="cancelled">Cancel</option>
                                </select>
                                <button class="btn btn-sky btn-xs" style="background:var(--sky);color:#fff;">Update</button>
                            </form>
                            @endif

                            {{-- Patient: cancel pending --}}
                            @if(auth()->user()->isPatient() && $a->status === 'pending')
                            <form action="{{ route('appointments.destroy', $a->id) }}" method="POST"
                                  onsubmit="return confirm('Cancel this appointment?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-danger btn-xs">Cancel</button>
                            </form>
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6">
                        <div class="empty">
                            <div class="empty-icon">📭</div>
                            <h3>No appointments found</h3>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($appointments->hasPages())
    <div style="padding:16px 20px">
        <div class="pg-wrap">
            <span class="pg-info">{{ $appointments->firstItem() }}–{{ $appointments->lastItem() }} of {{ $appointments->total() }}</span>
            <div class="pg-links">
                <a href="{{ $appointments->previousPageUrl() }}" class="pg-btn {{ $appointments->onFirstPage()?'disabled':'' }}">&#8249;</a>
                @foreach($appointments->getUrlRange(1,$appointments->lastPage()) as $p=>$url)
                    <a href="{{ $url }}" class="pg-btn {{ $appointments->currentPage()==$p?'active':'' }}">{{ $p }}</a>
                @endforeach
                <a href="{{ $appointments->nextPageUrl() }}" class="pg-btn {{ !$appointments->hasMorePages()?'disabled':'' }}">&#8250;</a>
            </div>
        </div>
    </div>
    @endif
</div>
@endsection