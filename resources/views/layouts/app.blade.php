<!DOCTYPE html><html lang="id"><head><meta charset="utf-8">
@php $me = auth()->user(); $owner = $me->isOwner(); $shop = \App\Models\Setting::get('store_name', 'Ikik Grill Solo');
 $late = \App\Models\Transaction::overdueQuery()->count(); @endphp
<title>@yield('title', 'Kasir') - {{ $shop }}</title>
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<meta name="theme-color" content="#0a0a0a">
<link rel="icon" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 32 32'%3E%3Crect width='32' height='32' rx='8' fill='%23f26b0f'/%3E%3Cpath d='M16 5c1 4.5 6.5 6.5 6.5 12.5a6.5 6.5 0 0 1-13 0c0-2.2 1-3.6 2.2-4.6.1 2 1 3 2.3 3.2C13 12 13.5 8.5 16 5z' fill='white'/%3E%3C/svg%3E">
<meta name="csrf-token" content="{{ csrf_token() }}">
<link rel="stylesheet" href="{{ asset('css/kasir.css') }}?v=4"></head><body>
<div class="app">
<nav aria-label="Menu utama"><div class="logo"><i data-i="flame"></i></div>
 <a href="{{ route('pos') }}" title="Kasir" class="{{ request()->routeIs('pos') ? 'on' : '' }}"><i data-i="calc"></i><small class="lb">Kasir</small></a>
 <a href="{{ route('rentals') }}" title="Peminjaman" class="{{ request()->routeIs('rentals*') ? 'on' : '' }}"><i data-i="clock"></i><small class="lb">Pinjam</small>@if ($late)<span class="dot">{{ $late }}</span>@endif</a>
 <a href="{{ route('history') }}" title="Riwayat" class="{{ request()->routeIs('history') ? 'on' : '' }}"><i data-i="list"></i><small class="lb">Riwayat</small></a>
 @if ($owner)
 <a href="{{ route('dashboard') }}" title="Dashboard" class="{{ request()->routeIs('dashboard') ? 'on' : '' }}"><i data-i="chart"></i><small class="lb">Dashboard</small></a>
 <a href="{{ route('menu') }}" title="Kelola Menu" class="{{ request()->routeIs('menu*') ? 'on' : '' }}"><i data-i="pkg"></i><small class="lb">Menu</small></a>
 <a href="{{ route('staff') }}" title="Kelola Staff" class="{{ request()->routeIs('staff*') ? 'on' : '' }}"><i data-i="users"></i><small class="lb">Staff</small></a>
 <a href="{{ route('settings') }}" title="Pengaturan Toko" class="{{ request()->routeIs('settings*') ? 'on' : '' }}"><i data-i="gear"></i><small class="lb">Toko</small></a>
 @endif
 <a href="{{ route('account') }}" title="Akun ({{ $me->name }})" class="mt {{ request()->routeIs('account*') ? 'on' : '' }}"><i data-i="user"></i><small class="lb">Akun</small></a>
 <form method="POST" action="{{ route('logout') }}">@csrf<button type="submit" title="Keluar"><i data-i="logout"></i><small class="lb">Keluar</small></button></form>
</nav>
<main>
 @if (session('ok'))<div class="ok">{{ session('ok') }}</div>@endif
 @if ($errors->any())<div class="alert">{{ $errors->first() }}</div>@endif
 @yield('content')
</main></div>
<script src="{{ asset('js/icons.js') }}?v=4"></script>
<script src="{{ asset('js/app.js') }}?v=4"></script>
@stack('scripts')
</body></html>
