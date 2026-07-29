@extends('layouts.app', ['title' => 'Dashboard'])

@section('content')
@php($role = auth()->user()->role)
@php($chartMax = max(1, $monthlyFinance->max(fn($item) => max($item['income'], $item['expenses']))))

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="h3 mb-0">{{ ucfirst($role) }} Dashboard</h1>
        <p class="text-muted mb-0">Role: {{ $role }} · Status keahlian: {{ auth()->user()->membership_status }}</p>
    </div>
    <div class="d-flex gap-2 flex-wrap">
        @if($role === 'member')
            <a class="btn btn-danger" href="{{ route('payments.create') }}">Bayar Yuran</a>
            <a class="btn btn-outline-danger" href="{{ route('attendance.scan') }}">Imbas Kehadiran</a>
        @elseif($role === 'treasurer')
            <a class="btn btn-danger" href="{{ route('payments.index') }}">Review Bayaran</a>
            <a class="btn btn-outline-danger" href="{{ route('transactions.create') }}">Transaksi Baru</a>
        @elseif($role === 'chairman')
            <a class="btn btn-danger" href="{{ route('reports.financial') }}">Laporan Sistem</a>
            <a class="btn btn-outline-danger" href="{{ route('admin.feedback.index') }}">Semak Feedback</a>
        @else
            <a class="btn btn-danger" href="{{ route('admin.index') }}">Admin System</a>
            <a class="btn btn-outline-danger" href="{{ route('admin.audit') }}">Audit Trail</a>
        @endif
    </div>
</div>

@if($role === 'admin')
    <div class="row g-3 mb-4">
        <div class="col-md-3"><div class="card stat-card"><div class="card-body"><div class="stat-label">Active Members</div><div class="stat-value">{{ $activeMembers }}</div><div class="text-muted small">Ahli aktif dalam sistem</div></div></div></div>
        <div class="col-md-3"><div class="card stat-card"><div class="card-body"><div class="stat-label">Pending Approval</div><div class="stat-value">{{ $pendingMembers }}</div><div class="text-muted small">Akaun menunggu admin</div></div></div></div>
        <div class="col-md-3"><div class="card stat-card"><div class="card-body"><div class="stat-label">Pending Payment</div><div class="stat-value">{{ $pendingPayments }}</div><div class="text-muted small">Bukti bayaran belum disemak</div></div></div></div>
        <div class="col-md-3"><div class="card stat-card"><div class="card-body"><div class="stat-label">Audit Logs</div><div class="stat-value">{{ $recentAuditLogs->count() }}</div><div class="text-muted small">Aktiviti sistem terkini</div></div></div></div>
    </div>
    <div class="row g-4">
        <div class="col-lg-7"><div class="card"><div class="card-body"><h2 class="h5 soft-panel-title">Admin Control Center</h2><div class="row g-3 mt-2"><div class="col-md-6"><a class="d-block border rounded-4 p-3 h-100" href="{{ route('admin.index') }}"><strong>User Management</strong><div class="small text-muted">Update role, status, and fee balance.</div></a></div><div class="col-md-6"><a class="d-block border rounded-4 p-3 h-100" href="{{ route('admin.members.pending') }}"><strong>Member Approval</strong><div class="small text-muted">Approve new staff registrations.</div></a></div><div class="col-md-6"><a class="d-block border rounded-4 p-3 h-100" href="{{ route('payments.index') }}"><strong>Payment Review</strong><div class="small text-muted">Monitor payment proof workflow.</div></a></div><div class="col-md-6"><a class="d-block border rounded-4 p-3 h-100" href="{{ route('admin.audit') }}"><strong>Audit Trail</strong><div class="small text-muted">Trace important system changes.</div></a></div></div></div></div></div>
        <div class="col-lg-5"><div class="card"><div class="card-body"><h2 class="h5 soft-panel-title">Recent Audit Trail</h2>@forelse($recentAuditLogs as $log)<div class="border-bottom py-2"><strong>{{ $log->module }}</strong><div class="small text-muted">{{ $log->description }}</div></div>@empty<p class="text-muted mb-0">No audit logs.</p>@endforelse</div></div></div>
    </div>
@elseif($role === 'treasurer')
    <div class="row g-3 mb-4">
        <div class="col-md-3"><div class="card stat-card"><div class="card-body"><div class="stat-label">Income</div><div class="stat-value">RM {{ number_format((float) $income, 2) }}</div></div></div></div>
        <div class="col-md-3"><div class="card stat-card"><div class="card-body"><div class="stat-label">Expenses</div><div class="stat-value">RM {{ number_format((float) $expenses, 2) }}</div></div></div></div>
        <div class="col-md-3"><div class="card stat-card"><div class="card-body"><div class="stat-label">Balance</div><div class="stat-value">RM {{ number_format((float) ($income - $expenses), 2) }}</div></div></div></div>
        <div class="col-md-3"><div class="card stat-card"><div class="card-body"><div class="stat-label">Pending Proof</div><div class="stat-value">{{ $pendingPayments }}</div></div></div></div>
    </div>
    <div class="row g-4"><div class="col-lg-7"><div class="card"><div class="card-body"><h2 class="h5 soft-panel-title">Recent Transactions</h2>@forelse($recentTransactions as $transaction)<div class="border-bottom py-2"><strong>{{ $transaction->receipt_number }}</strong><div class="small text-muted">{{ $transaction->description }} · RM {{ number_format((float)$transaction->amount, 2) }}</div></div>@empty<p class="text-muted mb-0">No transactions.</p>@endforelse</div></div></div><div class="col-lg-5"><div class="card mb-4"><div class="card-body"><h2 class="h5 soft-panel-title">6-Month Finance</h2>@foreach($monthlyFinance as $item)<div class="mb-2"><div class="small fw-bold">{{ $item['label'] }}</div><div class="progress mb-1" style="height:8px"><div class="progress-bar" style="width: {{ ($item['income'] / $chartMax) * 100 }}%"></div></div><div class="progress" style="height:8px"><div class="progress-bar bg-secondary" style="width: {{ ($item['expenses'] / $chartMax) * 100 }}%"></div></div></div>@endforeach<div class="small text-muted">Blue: income, grey: expense</div></div></div><div class="card"><div class="card-body"><h2 class="h5 soft-panel-title">Finance Automation</h2><p class="text-muted">Payment approval creates receipt and updates fee balance automatically, reducing manual ledger mistakes.</p><a class="btn btn-danger" href="{{ route('payments.index') }}">Review Payment Proof</a></div></div></div></div>
@elseif($role === 'chairman')
    <div class="row g-3 mb-4">
        <div class="col-md-3"><div class="card stat-card"><div class="card-body"><div class="stat-label">Activities</div><div class="stat-value">{{ $totalActivities }}</div></div></div></div>
        <div class="col-md-3"><div class="card stat-card"><div class="card-body"><div class="stat-label">Approved</div><div class="stat-value">{{ $approvedActivities }}</div></div></div></div>
        <div class="col-md-3"><div class="card stat-card"><div class="card-body"><div class="stat-label">Attendance</div><div class="stat-value">{{ $totalAttendances }}</div></div></div></div>
        <div class="col-md-3"><div class="card stat-card"><div class="card-body"><div class="stat-label">Feedback</div><div class="stat-value">{{ $totalFeedbacks }}</div></div></div></div>
    </div>
    <div class="row g-4"><div class="col-lg-7"><div class="card"><div class="card-body"><h2 class="h5 soft-panel-title">Upcoming Activities</h2>@forelse($upcomingActivities as $activity)<div class="border-bottom py-3"><a class="fw-semibold" href="{{ route('activities.show',$activity) }}">{{ $activity->title }}</a><div class="text-muted small">{{ $activity->date_time->format('d/m/Y h:i A') }} · {{ $activity->location }}</div></div>@empty<p class="text-muted">No activities.</p>@endforelse</div></div></div><div class="col-lg-5"><div class="card"><div class="card-body"><h2 class="h5 soft-panel-title">Management Review</h2><p class="text-muted">Monitor attendance, finance reports, feedback, and system notifications from one role-specific dashboard.</p><a class="btn btn-danger" href="{{ route('reports.financial') }}">Open Reports</a></div></div></div></div>
@else
    <div class="row g-3 mb-4">
        <div class="col-md-4"><div class="card stat-card"><div class="card-body"><div class="stat-label">Baki Yuran</div><div class="stat-value">RM {{ number_format((float) auth()->user()->fee_balance, 2) }}</div><div class="text-muted small">Status bayaran ahli</div></div></div></div>
        <div class="col-md-4"><div class="card stat-card"><div class="card-body"><div class="stat-label">Payment Status</div><div class="stat-value">{{ $latestPayments->first()?->status ?? 'None' }}</div><div class="text-muted small">Bayaran terbaru</div></div></div></div>
        <div class="col-md-4"><div class="card stat-card"><div class="card-body"><div class="stat-label">Upcoming</div><div class="stat-value">{{ $upcomingActivities->count() }}</div><div class="text-muted small">Aktiviti akan datang</div></div></div></div>
    </div>
    <div class="card mb-4"><div class="card-body"><h2 class="h5 soft-panel-title">Automasi Yang Mengurangkan Human Error</h2><div class="row g-3 mt-2"><div class="col-md-3"><div class="p-3 rounded-4 h-100" style="background:#E0F2FE"><strong>QR Attendance</strong><div class="small text-muted mt-1">Kehadiran direkod automatik.</div></div></div><div class="col-md-3"><div class="p-3 rounded-4 h-100" style="background:#E0F2FE"><strong>Payment Proof</strong><div class="small text-muted mt-1">Bukti bayaran disemak bendahari.</div></div></div><div class="col-md-3"><div class="p-3 rounded-4 h-100" style="background:#E0F2FE"><strong>Auto Receipt</strong><div class="small text-muted mt-1">Resit dijana selepas approve.</div></div></div><div class="col-md-3"><div class="p-3 rounded-4 h-100" style="background:#E0F2FE"><strong>Notifications</strong><div class="small text-muted mt-1">Makluman berpusat.</div></div></div></div></div></div>
    <div class="row g-4"><div class="col-lg-7"><div class="card"><div class="card-body"><h2 class="h5 soft-panel-title">Aktiviti Akan Datang</h2>@forelse($upcomingActivities as $activity)<div class="border-bottom py-3"><a class="fw-semibold" href="{{ route('activities.show',$activity) }}">{{ $activity->title }}</a><div class="text-muted small">{{ $activity->date_time->format('d/m/Y h:i A') }} · {{ $activity->location }}</div></div>@empty<p class="text-muted">Tiada aktiviti.</p>@endforelse</div></div></div><div class="col-lg-5"><div class="card mb-4"><div class="card-body"><h2 class="h5 soft-panel-title">Status Bayaran</h2>@forelse($latestPayments as $payment)<div class="border-bottom py-2"><strong>RM {{ number_format((float)$payment->amount,2) }}</strong><span class="badge bg-secondary ms-2">{{ $payment->status }}</span><div class="small text-muted">{{ $payment->payment_date->format('d/m/Y') }} · {{ $payment->payment_method }}</div></div>@empty<p class="text-muted">Tiada bayaran dihantar.</p>@endforelse</div></div><div class="card"><div class="card-body"><h2 class="h5 soft-panel-title">Notifikasi Terkini</h2>@forelse($notifications as $notification)<div class="border-bottom py-3"><strong>{{ $notification->title }}</strong><div class="small text-muted">{{ $notification->message }}</div></div>@empty<p class="text-muted">Tiada notifikasi.</p>@endforelse</div></div></div></div>
@endif
@endsection
