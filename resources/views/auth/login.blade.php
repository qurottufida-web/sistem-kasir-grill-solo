<!DOCTYPE html><html lang="id"><head><meta charset="utf-8">
@php $shop = \App\Models\Setting::get('store_name', 'Ikik Grill Solo'); @endphp
<title>Masuk - {{ $shop }}</title>
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<meta name="theme-color" content="#0a0a0a">
<link rel="icon" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 32 32'%3E%3Crect width='32' height='32' rx='8' fill='%23f26b0f'/%3E%3Cpath d='M16 5c1 4.5 6.5 6.5 6.5 12.5a6.5 6.5 0 0 1-13 0c0-2.2 1-3.6 2.2-4.6.1 2 1 3 2.3 3.2C13 12 13.5 8.5 16 5z' fill='white'/%3E%3C/svg%3E">
<link rel="stylesheet" href="{{ asset('css/kasir.css') }}?v=4"></head><body>
<div class="lg">
 <div class="embers" aria-hidden="true">@for ($i = 0; $i < 18; $i++)<span style="--l:{{ ($i * 37 + 5) % 96 }}%;--d:{{ 7 + ($i % 5) * 2 }}s;--s:{{ 4 + ($i % 4) * 3 }}px;--w:{{ round($i * 0.6, 1) }}s"></span>@endfor</div>
 <section class="lg-hero">
  <div class="fl"><i data-i="flame"></i></div>
  <h2>{{ $shop }}</h2>
  <p>Kasir, peminjaman alat, dan laporan penjualan dalam satu aplikasi.</p>
  <ul><li><i data-i="check"></i> Kasir cepat: tunai &amp; QRIS</li><li><i data-i="check"></i> Pengingat peminjaman lewat WhatsApp</li><li><i data-i="check"></i> Laporan omzet &amp; tren penjualan</li></ul>
 </section>
 <section class="lg-form">
  <form class="lg-card {{ $errors->any() ? 'shake' : '' }}" method="POST" action="{{ route('login') }}">@csrf
   <div class="lg-m fl"><i data-i="flame"></i></div>
   <h1>Selamat datang</h1>
   <div class="sub" style="margin-bottom:16px">Masuk untuk membuka kasir</div>
   @if ($errors->any())<div class="alert">{{ $errors->first() }}</div>@endif
   <input class="in" type="email" name="email" value="{{ old('email') }}" placeholder="Email" autocomplete="username" autocapitalize="none" autocorrect="off" spellcheck="false" inputmode="email" required autofocus>
   <div class="pw"><input class="in" type="password" id="pw" name="password" placeholder="Password" autocomplete="current-password" required><button type="button" id="eye" aria-label="Lihat password"><i data-i="eye"></i></button></div>
   <label class="sw"><input type="checkbox" name="remember" checked> Ingat saya di perangkat ini</label>
   <button class="btn shine" style="width:100%;padding:13px">Masuk</button>
  </form>
 </section>
</div>
<script src="{{ asset('js/icons.js') }}?v=4"></script>
<script>if(window.matchMedia&&matchMedia('(pointer:coarse)').matches){var a=document.querySelector('[autofocus]');if(a)a.blur()}
document.getElementById('eye').onclick=function(){var p=document.getElementById('pw');p.type=p.type==='password'?'text':'password'}</script>
</body></html>
