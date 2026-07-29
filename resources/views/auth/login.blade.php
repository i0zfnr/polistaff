@extends('layouts.app', ['title' => 'Log Masuk'])
@section('content')
<div class="row justify-content-center"><div class="col-md-5"><div class="card"><div class="card-body p-4">
    <h1 class="h4 mb-3">Log Masuk PoliBest</h1>
    <form method="post" action="{{ route('login') }}">@csrf
        <div class="mb-3"><label class="form-label">Emel</label><input class="form-control" name="email" type="email" value="{{ old('email') }}" required>@include('partials.errors',['name'=>'email'])</div>
        <div class="mb-3"><label class="form-label">Kata Laluan</label><input class="form-control" name="password" type="password" required></div>
        <label class="form-check mb-3"><input class="form-check-input" type="checkbox" name="remember" value="1"> <span class="form-check-label">Ingat saya</span></label>
        <button class="btn btn-danger w-100">Log Masuk</button>
    </form>
    <p class="mt-3 mb-0">Belum ada akaun? <a href="{{ route('register') }}">Daftar ahli</a></p>
</div></div></div></div>
@endsection
