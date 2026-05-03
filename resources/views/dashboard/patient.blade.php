@extends('layouts.app')

@section('content')
<div class="page-hd">
    <div>
        <h1>My Health Portal</h1>
        <p>Welcome back, {{ auth()->user()->name }}</p>
    </div>
    <a href="{{ route('appointments.create') }}" class="btn btn-primary">Book Appointment</a>
</div>

<div class="stats-grid stats-3">
    <div class="stat">
        <div class="stat-icon">📅</div>
        <div class="stat-lbl">Upcoming</div>
        <div class="stat-val" style="color:var(--accent)">{{ $upcomingAppointments->count() }}</div>
    </div>
    <div class="stat">
        <div class="stat-icon">✅</div>
        <div class="stat-lbl">Completed Visits</div>
        <div class="stat-val" style="color:var(--green)">{{ $totalVisits }}</div>
    </div>
    <div class="stat">
        <div class="stat-icon">📋</div>
        <div class="stat-lbl">Medical Records</div>
        <div class="stat-val">{{ $myRecords->count() }}</div>
    </div>
</div>

<div class="grid-2">
    <div class="card">
        <div class="card-hd">
            <h3>Upcoming Appointments</h3>
            <a href="{{ route('appointments.index') }}" class="btn btn-ghost btn-sm">All</a>
        </div>
        @if($upcomingAppointments->isEmpty())
        <div class="empty">
            <div class="empty-icon">📭</div>
            <h3>No upcoming appointments</h3>
            <a href="{{ route('appointments.create') }}" class="btn btn-primary btn-sm" style="margin-top:10px;">Book Now</a>
        </div>
        @else
        <div class="tbl-wrap">
            <table>
                <thead><tr><th>Doctor</th><th>Date</th><th>Status</th><th></th></tr></thead>
                <tbody>
                    @foreach($upcomingAppointments as $a)
                    <tr>
                        <td>
                            <div class="u-cell">
                                <img src="{{ $a->doctor->avatarUrl() }}" class="u-av">
                                <div>
                                    <div class="u-name">{{ $a->doctor->name }}</div>
                                    <div class="u-sub">{{ $a->doctor->specialty }}</div>
                                </div>
                            </div>
                        </td>
                        <td>
                            <div style="font-size:13px; font-weight:500;">{{ $a->appointment_date->format('M d, Y') }}</div>
                            <div style="font-size:11px; color:var(--muted)">{{ $a->appointment_time }}</div>
                        </td>
                        <td><span class="badge badge-{{ $a->status }}">{{ ucfirst($a->status) }}</span></td>
                        <td>
                            @if($a->status === 'pending')
                            <form action="{{ route('appointments.destroy', $a->id) }}" method="POST"
                                  onsubmit="return confirm('Cancel appointment?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-danger btn-xs">Cancel</button>
                            </form>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @endif
    </div>

    <div class="card">
        <div class="card-hd">
            <h3>My Medical Records</h3>
            <a href="{{ route('records.index') }}" class="btn btn-ghost btn-sm">All</a>
        </div>
        @if($myRecords->isEmpty())
        <div class="empty">
            <div class="empty-icon">📂</div>
            <h3>No medical records yet</h3>
        </div>
        @else
        <div class="tbl-wrap">
            <table>
                <tbody>
                    @foreach($myRecords as $r)
                    <tr>
                        <td>
                            <div class="u-name">{{ $r->diagnosis }}</div>
                            <div class="u-sub">Dr. {{ $r->doctor->name }}</div>
                        </td>
                        <td style="font-size:12px; color:var(--muted)">{{ $r->record_date->format('M d, Y') }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @endif
    </div>
</div>
@endsection