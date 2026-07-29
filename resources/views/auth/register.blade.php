@extends('layouts.app', ['title' => 'Daftar Ahli'])
@section('content')
<div class="row justify-content-center"><div class="col-lg-7"><div class="card"><div class="card-body p-4">
    <h1 class="h4 mb-3">Pendaftaran Ahli Kelab Staf</h1>
    <form method="post" action="{{ route('register') }}">@csrf
        <div class="row g-3">
            <div class="col-md-6"><label class="form-label">Nama Penuh</label><input class="form-control" name="name" value="{{ old('name') }}" required>@include('partials.errors',['name'=>'name'])</div>
            <div class="col-md-6"><label class="form-label">No. K/P</label><input class="form-control" name="ic_number" value="{{ old('ic_number') }}" required>@include('partials.errors',['name'=>'ic_number'])</div>
            <div class="col-md-6"><label class="form-label">Emel</label><input class="form-control" type="email" name="email" value="{{ old('email') }}" required>@include('partials.errors',['name'=>'email'])</div>
            <div class="col-md-6"><label class="form-label">Jabatan</label><input class="form-control" name="department" value="{{ old('department') }}" required></div>
            <div class="col-md-6"><label class="form-label">Telefon</label><input class="form-control" name="phone" value="{{ old('phone') }}"></div>
            <div class="col-md-6"><label class="form-label">Kata Laluan</label><input class="form-control" type="password" name="password" required></div>
            <div class="col-md-6"><label class="form-label">Sahkan Kata Laluan</label><input class="form-control" type="password" name="password_confirmation" required></div>
        </div>
        <button class="btn btn-danger mt-4">Daftar</button>
    </form>
</div></div></div></div>
@endsection
