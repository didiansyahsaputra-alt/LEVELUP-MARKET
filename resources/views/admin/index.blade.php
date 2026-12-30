
@extends('layouts.app')

@section('content')

<div class="eyebrow">CONTROL CENTER</div>

<h1 class="h2 fw-bold">Super Admin</h1>

{{-- Statistik --}}
<div class="row g-3 my-3">
    @foreach($stats as $k => $v)
        <div class="col-md-4">
            <div class="panel">
                <small class="eyebrow">{{ $k }}</small>
                <div class="display-6 fw-bold">{{ $v }}</div>
            </div>
        </div>
    @endforeach
</div>

{{-- Manajemen Role --}}
<h2 class="h4">Manajemen Role</h2>

<div class="table-responsive panel">
    <table class="table">
        <thead>
            <tr>
                <th>Nama</th>
                <th>Email</th>
                <th>Role</th>
                <th>Ubah</th>
            </tr>
        </thead>

        <tbody>
            @foreach($users as $u)
                <tr>
                    <td>{{ $u->name }}</td>
                    <td>{{ $u->email }}</td>
                    <td>{{ $u->role }}</td>

                    <td>
                        @if($u->id !== auth()->id())

                            <form method="POST"
                                action="{{ route('admin.role', $u) }}"
                                class="d-flex gap-2">

                                @csrf

                                <select name="role" class="form-select">
                                    <option value="buyer">Buyer</option>
                                    <option value="seller">Seller</option>
                                    <option value="super_admin">Super Admin</option>
                                </select>

                                <button type="submit" class="btn btn-sm btn-dark">
                                    Simpan
                                </button>

                            </form>

                        @else

                            Akun aktif

                        @endif
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>

{{-- Log Keamanan --}}
<h2 class="h4 mt-4">Log Keamanan</h2>

<div class="panel table-responsive">
    <table class="table">
        <thead>
            <tr>
                <th>Waktu</th>
                <th>User</th>
                <th>Event</th>
                <th>IP</th>
            </tr>
        </thead>

        <tbody>
            @foreach($logs as $l)
                <tr>
                    <td>{{ $l->created_at }}</td>
                    <td>{{ $l->user_id ?? '—' }}</td>
                    <td>{{ $l->event }}</td>
                    <td>{{ $l->ip_address }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>

@endsection
