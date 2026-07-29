@extends('layouts.app', ['title' => 'Kelulusan Ahli'])
@section('content')
<h1 class="h3 mb-3">Ahli Menunggu Kelulusan</h1><div class="card"><div class="table-responsive"><table class="table mb-0"><tr><th>Nama</th><th>Emel</th><th>Jabatan</th><th></th></tr>@forelse($members as $member)<tr><td>{{ $member->name }}</td><td>{{ $member->email }}</td><td>{{ $member->department }}</td><td><form method="post" action="{{ route('admin.members.approve',$member) }}">@csrf @method('patch')<button class="btn btn-sm btn-danger">Approve</button></form></td></tr>@empty<tr><td colspan="4" class="text-muted">Tiada ahli pending.</td></tr>@endforelse</table></div></div><div class="mt-3">{{ $members->links() }}</div>
@endsection
