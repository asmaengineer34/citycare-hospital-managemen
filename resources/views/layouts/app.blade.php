<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>CityCare Medical Centre</title>
<link rel="icon" type="image/png" href="{{ asset('images/favicon.png') }}?v=1">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="{{asset('css/style.css')}}">
<style>
body { font-family: 'Poppins', sans-serif; background-color: #F4F7F9; }
.sidebar { width: 250px; min-height: 100vh; background-color: #FFFFFF; border-right: 1px solid #E2E8F0; flex-shrink: 0; }
.nav-link-custom { color: #475569; padding: 11px 16px; border-radius: 10px; display: flex; align-items: center; gap: 12px; text-decoration: none; font-weight: 500; font-size: 0.92rem; transition: 0.2s; }
.nav-link-custom:hover { background-color: var(--bs-success-bg-subtle); color: var(--bs-success); }
.nav-link-custom.active { background-color: var(--bs-success) !important; color: #FFFFFF !important; }
.btn-teal { background-color: var(--bs-success) !important; color: #ffffff !important; border: none; }
.btn-teal:hover { background-color: #157347 !important; color: #ffffff !important; }
.text-teal { color: var(--bs-success) !important; }
</style>
</head>
<body>

<div class="d-flex">
<aside class="sidebar d-flex flex-column justify-content-between p-3">
<div>
<div class="text-center py-2 mb-4 ">
<img src="{{ asset('images/logo.png') }}" alt="CityCare Logo" style="height: 80px; object-fit: contain;">
</div>

<nav class="d-flex flex-column gap-1">
<a href="{{ route('dashboard') }}" class="nav-link-custom {{ request()->routeIs('dashboard') ? 'active' : '' }}">
    <i class="fas fa-th-large"></i> Dashboard
</a>

@if(Auth::user()->role === 'admin')
    <a href="{{ route('departments.index') }}" class="nav-link-custom {{ request()->routeIs('departments.*') ? 'active' : '' }}">
    <i class="fas fa-hospital"></i> Departments</a>

<a href="{{ route('doctors.index') }}" class="nav-link-custom {{ request()->routeIs('doctors.*') ? 'active' : '' }}">
<i class="fas fa-user-doctor"></i> Doctors</a>                
@endif

@if(in_array(Auth::user()->role, ['admin', 'receptionist', 'doctor']))
    <a href="{{ route('patients.index') }}" class="nav-link-custom {{ request()->routeIs('patients.*') ? 'active' : '' }}">
    <i class="fas fa-users"></i> Patients</a> 
@endif

<a href="{{ route('appointments.index') }}" class="nav-link-custom {{ request()->routeIs('appointments.*') ? 'active' : '' }}">
<i class="fas fa-calendar-check"></i> Appointments</a>


@if(in_array(Auth::user()->role, ['admin', 'cashier', 'patient']))
<a href="{{ route('payments.index') }}" class="nav-link-custom {{ request()->routeIs('payments.*') ? 'active' : '' }}">
<i class="fas fa-file-invoice-dollar"></i> Billing & Payments </a>                
@endif

@if(in_array(Auth::user()->role, ['admin', 'cashier']))
    <a href="{{ route('reports.index') }}" class="nav-link-custom {{ request()->routeIs('reports.*') ? 'active' : '' }}">
        <i class="fas fa-chart-line"></i> Reports
    </a>
@endif


<a href="{{ route('profile.edit') }}" class="nav-link-custom {{ request()->routeIs('profile.edit') ? 'active' : '' }}">
    <i class="fas fa-user-cog"></i> Profile & Avatar
</a>
</nav>
</div>

<div class="pt-3 mt-4">
<a href="{{ route('profile.edit') }}" class="d-flex align-items-center gap-2 mb-3 px-1 text-decoration-none text-dark" title="Edit Profile & Avatar">
@if(Auth::user()->avatar)
    <img src="{{ asset('storage/' . Auth::user()->avatar) }}" alt="Avatar"
            class="rounded-circle object-fit-cover" style="width: 42px; height: 42px; border: 2px solid #00796B;">
@else
    <div class="rounded-circle d-flex align-items-center justify-content-center text-white fw-bold"
            style="width: 42px; height: 42px; background-color: #00796B;">
        {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
    </div>
@endif

<div class="overflow-hidden">
    <div class="fw-semibold small text-truncate">{{ Auth::user()->name }}</div>
    <span class="badge bg-success-subtle text-teal text-uppercase" style="font-size: 0.7rem;">
        {{ Auth::user()->role }}
    </span>
</div>
</a>

<form method="POST" action="{{ route('logout') }}">
@csrf
<button type="submit" class="btn btn-outline-secondary btn-sm w-100 rounded-3">
    <i class="fas fa-sign-out-alt me-1"></i> Sign Out
</button>
</form>
</div>
</aside>

<div class="flex-grow-1">
<header class="bg-white border-bottom px-4 py-3 d-flex justify-content-between align-items-center">
<h5 class="fw-bold mb-0">@yield('page_title', 'Dashboard')</h5>
<div class="d-flex gap-2">
@if(in_array(Auth::user()->role, ['admin', 'receptionist']))
    <a href="{{ route('patients.index') }}" class="btn btn-outline-secondary btn-sm rounded-3">+ Register Patient</a>
    <a href="{{ route('appointments.index') }}" class="btn btn-teal btn-sm rounded-3">+ New Appointment</a>
@endif
</div>
</header>

<main class="p-4">
@if(session('success'))
<div class="alert alert-success alert-dismissible fade show">
    {{ session('success') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
@endif

@yield('content')
</main>
</div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
