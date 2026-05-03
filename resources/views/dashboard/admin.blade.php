@extends('layouts.app')

@section('content')
<div class="page-hd">
    <div>
        <h1>Admin Dashboard</h1>
        <p>Hospital system overview</p>
    </div>
</div>

<div class="stats-grid stats-4">
    <div class="stat">
        <div class="stat-icon">👨‍⚕️</div>
        <div class="stat-lbl">Doctors</div>
        <div class="stat-val" style="color:var(--sky)">{{ $totalDoctors }}</div>
    </div>
    <div class="stat">
        <div class="stat-icon">🏥</div>
        <div class="stat-lbl">Patients</div>
        <div class="stat-val" style="color:var(--accent)">{{ $totalPatients }}</div>
    </div>
    <div class="stat">
        <div class="stat-icon">📅</div>
        <div class="stat-lbl">Appointments</div>
        <div class="stat-val">{{ $totalAppointments }}</div>
    </div>
    <div class="stat">
        <div class="stat-icon">⏳</div>
        <div class="stat-lbl">Pending</div>
        <div class="stat-val" style="color:var(--amber)">{{ $pendingCount }}</div>
    </div>
</div>

<div class="grid-2">
    <div class="card">
        <div class="card-hd">
            <h3>Recent Appointments</h3>
            <a href="{{ route('appointments.index') }}" class="btn btn-ghost btn-sm">View All</a>
        </div>
        <div class="tbl-wrap">
            <table>
                <thead><tr><th>Patient</th><th>Doctor</th><th>Date</th><th>Status</th></tr></thead>
                <tbody>
                    @foreach($recentAppointments as $a)
                    <tr>
                        <td><span class="u-name">{{ $a->patient->name }}</span></td>
                        <td><span style="color:var(--muted); font-size:12px;">{{ $a->doctor->name }}</span></td>
                        <td><span style="font-size:12px;">{{ $a->appointment_date->format('M d') }}</span></td>
                        <td>
                            <span class="badge badge-{{ $a->status }}">
                                <span class="dot"></span>{{ ucfirst($a->status) }}
                            </span>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <div class="card">
        <div class="card-hd">
            <h3>Our Doctors</h3>
            <a href="{{ route('admin.users') }}" class="btn btn-ghost btn-sm">Manage</a>
        </div>
        <div class="tbl-wrap">
            <table>
                <tbody>
                    @foreach($doctors as $d)
                    <tr>
                        <td>
                            <div class="u-cell">
                                <img src="{{ $d->avatarUrl() }}" class="u-av">
                                <div>
                                    <div class="u-name">{{ $d->name }}</div>
                                    <div class="u-sub">{{ $d->specialty }}</div>
                                </div>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection