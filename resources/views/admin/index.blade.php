@extends('layouts.app')
@section('judul', 'Audit Log')
@section('isi')
<h2>Audit Log</h2>
<table><tr><th>Waktu</th><th>User</th><th>Aksi</th><th>Detail</th><th>IP</th></tr>
@foreach ($logs as $l)<tr><td>{{ $l->waktu_aktivitas }}</td><td>{{ $l->user?->username ?? '-' }}</td><td>{{ $l->aksi }}</td><td>{{ $l->detail_aktivitas }}</td><td>{{ $l->ip_address }}</td></tr>@endforeach
</table>
{{ $logs->links() }}
@endsection
