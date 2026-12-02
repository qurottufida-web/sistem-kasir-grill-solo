@extends('layouts.app')
@section('title', 'Akun')
@section('content')
<div class="hdr"><div><h1>Akun Saya</h1><div class="sub">{{ auth()->user()->isOwner() ? 'Owner' : 'Staff' }}</div></div></div>
<div class="pgrid" style="grid-template-columns:repeat(auto-fit,minmax(min(280px,100%),420px))">
 <form class="card" method="POST" action="{{ route('account.profile') }}">@csrf @method('PUT')
  <b>Nama &amp; email</b>
  <input class="in" name="name" value="{{ old('name', auth()->user()->name) }}" placeholder="Nama" required maxlength="80" style="margin:10px 0 8px">
  <input class="in" type="email" name="email" value="{{ old('email', auth()->user()->email) }}" placeholder="Email" required maxlength="120" style="margin-bottom:12px">
  <button class="btn">Simpan profil</button>
 </form>
 <form class="card" method="POST" action="{{ route('account.update') }}">@csrf @method('PUT')
  <b>Ganti password</b>
  <input class="in" type="password" name="current_password" placeholder="Password saat ini" required autocomplete="current-password" style="margin:10px 0 8px">
  <input class="in" type="password" name="password" placeholder="Password baru (min. 8)" minlength="8" required autocomplete="new-password" style="margin-bottom:8px">
  <input class="in" type="password" name="password_confirmation" placeholder="Ulangi password baru" required autocomplete="new-password" style="margin-bottom:12px">
  <button class="btn">Simpan password</button>
 </form>
</div>
@endsection
