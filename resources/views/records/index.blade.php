@extends('layouts.app')

@section('content')
<div class="page-hd">
    <div>
        <h1>Medical Records</h1>
        <p>{{ $records->total() }} total</p>
    </div>
    @if(auth()->user()->isDoctor())
        <a href="{{ route('records.create') }}" class="btn btn-primary">+ Create Record</a>
    @endif
</div>

<div class="card">
    <div class="card-hd">
        <form method="GET" action="{{ route('records.index') }}"
              class="filter-bar" style="margin:0;flex:1">
            <input type="search" name="search" class="fi" placeholder="Search diagnosis..." 
                   value="{{ request('search') }}">
            <button type="submit" class="btn btn-ghost btn-sm">Search</button>
            @if(request('search'))
                <a href="{{ route('records.index') }}" class="btn btn-ghost btn-sm">Clear</a>
            @endif
        </form>
    </div>

    <div class="tbl-wrap">
        <table>
            <thead>
                <tr>
                    <th>Patient</th>
                    <th>Doctor</th>
                    <th>Date</th>
                    <th>Diagnosis</th>
                    <th style="text-align:right">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($records as $record)
                <tr>
                    <td>
                        <div class="u-cell">
                            <img src="{{ $record->patient->avatarUrl() }}" class="u-av">
                            <span class="u-name">{{ $record->patient->name }}</span>
                        </div>
                    </td>
                    <td>
                        <div class="u-name" style="font-size:13px;">{{ $record->doctor->name }}</div>
                        <div class="u-sub">{{ $record->doctor->specialty }}</div>
                    </td>
                    <td>
                        <div style="font-weight:500; font-size:13px;">{{ $record->record_date->format('M d, Y') }}</div>
                    </td>
                    <td style="font-size:12px; color:var(--muted); max-width:200px;">
                        {{ Str::limit($record->diagnosis, 50, '...') }}
                    </td>
                    <td style="text-align:right">
                        <div style="display:flex;gap:6px;justify-content:flex-end;flex-wrap:wrap">
                            {{-- Doctor/Admin: delete record --}}
                            @if(auth()->user()->isDoctorOrAdmin() && (auth()->user()->isAdmin() || $record->doctor_id === auth()->id()))
                            <form action="{{ route('records.destroy', $record->id) }}" method="POST"
                                  onsubmit="return confirm('Delete this medical record?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-danger btn-xs">Delete</button>
                            </form>
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5">
                        <div class="empty">
                            <div class="empty-icon">📋</div>
                            <h3>No medical records found</h3>
                            @if(auth()->user()->isDoctor())
                                <p>Create your first medical record to get started.</p>
                            @endif
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($records->hasPages())
    <div style="padding:16px 20px">
        <div class="pg-wrap">
            <span class="pg-info">{{ $records->firstItem() }}–{{ $records->lastItem() }} of {{ $records->total() }}</span>
            <div class="pg-links">
                <a href="{{ $records->previousPageUrl() }}" class="pg-btn {{ $records->onFirstPage()?'disabled':'' }}">&#8249;</a>
                @foreach($records->getUrlRange(1,$records->lastPage()) as $p=>$url)
                    <a href="{{ $url }}" class="pg-btn {{ $records->currentPage()==$p?'active':'' }}">{{ $p }}</a>
                @endforeach
                <a href="{{ $records->nextPageUrl() }}" class="pg-btn {{ !$records->hasMorePages()?'disabled':'' }}">&#8250;</a>
            </div>
        </div>
    </div>
    @endif
</div>
@endsection
