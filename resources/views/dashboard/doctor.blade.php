@extends('layouts.app')

@section('content')
<div class="page-hd">
    <div>
        <h1>Doctor Dashboard</h1>
        <p>{{ auth()->user()->specialty }} — {{ today()->format('l, M d Y') }}</p>
    </div>
    <a href="{{ route('records.create') }}" class="btn btn-primary">+ New Record</a>
</div>

<div class="stats-grid stats-3">
    <div class="stat">
        <div class="stat-icon">📅</div>
        <div class="stat-lbl">Today's Appointments</div>
        <div class="stat-val" style="color:var(--accent)">{{ $todayAppointments->count() }}</div>
    </div>
    <div class="stat">
        <div class="stat-icon">⏳</div>
        <div class="stat-lbl">Pending</div>
        <div class="stat-val" style="color:var(--amber)">{{ $pendingAppointments }}</div>
    </div>
    <div class="stat">
        <div class="stat-icon">🏥</div>
        <div class="stat-lbl">Total Patients</div>
        <div class="stat-val" style="color:var(--green)">{{ $totalPatients }}</div>
    </div>
</div>

<div class="grid-2">
    <div class="card">
        <div class="card-hd"><h3>Today's Schedule</h3></div>
        @if($todayAppointments->isEmpty())
        <div class="empty">
            <div class="empty-icon">📭</div>
            <h3>No appointments today</h3>
        </div>
        @else
        <div class="tbl-wrap">
            <table>
                <thead><tr><th>Patient</th><th>Time</th><th>Reason</th><th>Status</th><th></th></tr></thead>
                <tbody>
                    @foreach($todayAppointments as $a)
                    <tr>
                        <td>
                            <div class="u-cell">
                                <img src="{{ $a->patient->avatarUrl() }}" class="u-av">
                                <span class="u-name">{{ $a->patient->name }}</span>
                            </div>
                        </td>
                        <td style="font-size:13px; font-weight:500;">{{ $a->appointment_time }}</td>
                        <td style="font-size:12px; color:var(--muted); max-width:120px;">
                            {{ Str::limit($a->reason, 30) }}
                        </td>
                        <td><span class="badge badge-{{ $a->status }}">{{ ucfirst($a->status) }}</span></td>
                        <td>
                            @if($a->status === 'confirmed')
                            <form action="{{ route('appointments.status', $a->id) }}" method="POST">
                                @csrf @method('PUT')
                                <input type="hidden" name="status" value="completed">
                                <button class="btn btn-green btn-xs">Complete</button>
                            </form>
                            @elseif($a->status === 'pending')
                            <form action="{{ route('appointments.status', $a->id) }}" method="POST">
                                @csrf @method('PUT')
                                <input type="hidden" name="status" value="confirmed">
                                <button class="btn btn-sky btn-xs" style="background:var(--sky);color:#fff;">Confirm</button>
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
            <h3>Recent Records</h3>
            <a href="{{ route('records.index') }}" class="btn btn-ghost btn-sm">View All</a>
        </div>
        <div class="tbl-wrap">
            <table>
                <tbody>
                    @forelse($recentRecords as $r)
                    <tr>
                        <td>
                            <div class="u-name">{{ $r->patient->name }}</div>
                            <div class="u-sub">{{ $r->diagnosis }}</div>
                        </td>
                        <td style="font-size:12px; color:var(--muted)">{{ $r->record_date->format('M d, Y') }}</td>
                    </tr>
                    @empty
                    <tr><td colspan="2" style="text-align:center;color:var(--muted);padding:24px;">No records yet</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection