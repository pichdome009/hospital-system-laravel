@extends('layouts.app')

@section('content')
<div class="page-hd">
    <div><h1>Manage Users</h1><p>{{ $users->total() }} registered users</p></div>
</div>

<div class="card">
    <div class="card-hd">
        <form method="GET" action="{{ route('admin.users') }}"
              class="filter-bar" style="margin:0;flex:1">
            <input type="text" name="search" class="fi fi-lg"
                   placeholder="Search name or email..." value="{{ request('search') }}">
            <select name="role" class="fi">
                <option value="">All Roles</option>
                <option value="admin"   {{ request('role')=='admin'  ?'selected':'' }}>Admin</option>
                <option value="doctor"  {{ request('role')=='doctor' ?'selected':'' }}>Doctor</option>
                <option value="patient" {{ request('role')=='patient'?'selected':'' }}>Patient</option>
            </select>
            <button type="submit" class="btn btn-ghost btn-sm">Filter</button>
            @if(request()->hasAny(['search','role']))
                <a href="{{ route('admin.users') }}" class="btn btn-ghost btn-sm">Clear</a>
            @endif
        </form>
    </div>

    <div class="tbl-wrap">
        <table>
            <thead>
                <tr>
                    <th>User</th>
                    <th>Role</th>
                    <th>Phone</th>
                    <th>Specialty / DOB</th>
                    <th>Joined</th>
                    <th style="text-align:right">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($users as $u)
                <tr>
                    <td>
                        <div class="u-cell">
                            <img src="{{ $u->avatarUrl() }}" class="u-av">
                            <div>
                                <div class="u-name">{{ $u->name }}</div>
                                <div class="u-sub">{{ $u->email }}</div>
                            </div>
                        </div>
                    </td>
                    <td>
                        @if($u->id !== auth()->id())
                        <form action="{{ route('admin.users.role', $u->id) }}" method="POST">
                            @csrf @method('PUT')
                            <select name="role" class="role-sel" onchange="this.form.submit()">
                                <option value="admin"   {{ $u->role=='admin'  ?'selected':'' }}>⚙️ Admin</option>
                                <option value="doctor"  {{ $u->role=='doctor' ?'selected':'' }}>👨‍⚕️ Doctor</option>
                                <option value="patient" {{ $u->role=='patient'?'selected':'' }}>🏥 Patient</option>
                            </select>
                        </form>
                        @else
                            <span class="role-chip chip-{{ $u->role }}">{{ $u->role }}</span>
                        @endif
                    </td>
                    <td style="font-size:12px; color:var(--muted)">{{ $u->phone ?? '—' }}</td>
                    <td style="font-size:12px; color:var(--muted)">
                        {{ $u->specialty ?? ($u->dob ? $u->dob->format('M d, Y') : '—') }}
                    </td>
                    <td style="font-size:12px; color:var(--muted)">
                        {{ $u->created_at->format('M d, Y') }}
                    </td>
                    <td style="text-align:right">
                        @if($u->id !== auth()->id())
                        <form action="{{ route('admin.users.destroy', $u->id) }}" method="POST"
                              onsubmit="return confirm('Remove {{ addslashes($u->name) }}?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-danger btn-xs">Remove</button>
                        </form>
                        @else
                            <span style="font-size:11px; color:var(--muted)">You</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6"><div class="empty"><div class="empty-icon">👤</div><h3>No users found</h3></div></td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($users->hasPages())
    <div style="padding:14px 20px">
        <div class="pg-wrap">
            <span class="pg-info">{{ $users->firstItem() }}–{{ $users->lastItem() }} of {{ $users->total() }}</span>
            <div class="pg-links">
                <a href="{{ $users->previousPageUrl() }}" class="pg-btn {{ $users->onFirstPage()?'disabled':'' }}">&#8249;</a>
                @foreach($users->getUrlRange(1,$users->lastPage()) as $p=>$url)
                    <a href="{{ $url }}" class="pg-btn {{ $users->currentPage()==$p?'active':'' }}">{{ $p }}</a>
                @endforeach
                <a href="{{ $users->nextPageUrl() }}" class="pg-btn {{ !$users->hasMorePages()?'disabled':'' }}">&#8250;</a>
            </div>
        </div>
    </div>
    @endif
</div>
@endsection