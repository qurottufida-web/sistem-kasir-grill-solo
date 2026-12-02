@extends('layouts.app')
@section('title', 'Kelola Staff')
@section('content')
<div class="hdr"><div><h1>Kelola Staff</h1><div class="sub">Staff bisa memakai kasir, peminjaman, dan melihat transaksinya sendiri hari ini.</div></div></div>
<details class="card add" @if ($errors->any()) open @endif><summary>+ Tambah akun staff</summary>
 <form class="fgrid" method="POST" action="{{ route('staff.store') }}" style="margin-top:12px">@csrf
  <div><label>Nama</label><input class="in" name="name" required maxlength="80"></div>
  <div><label>Email (untuk login)</label><input class="in" type="email" name="email" required maxlength="120"></div>
  <div><label>Password (min. 8 karakter)</label><input class="in" type="password" name="password" minlength="8" required autocomplete="new-password"></div>
  <div><button class="btn" style="width:100%">Tambah staff</button></div>
 </form></details>
<div class="pgrid" style="margin-top:14px">
@foreach ($users as $usr)
 <div class="card staff">
  <div class="ohead"><div style="display:flex;gap:10px;align-items:center"><span class="avatar">{{ mb_strtoupper(mb_substr($usr->name, 0, 1)) }}</span><div><b>{{ $usr->name }}</b><div class="sub">{{ $usr->email }}</div></div></div>
   <span class="st {{ $usr->is_active ? 'st-selesai' : 'st-dibatalkan' }}">{{ $usr->role === 'owner' ? 'Owner' : ($usr->is_active ? 'Aktif' : 'Nonaktif') }}</span></div>
  @if ($usr->role === 'staff')
  <form class="fgrid" method="POST" action="{{ route('staff.update', $usr) }}" style="grid-template-columns:1fr">@csrf @method('PUT')
   <div><label>Nama</label><input class="in" name="name" value="{{ $usr->name }}" required maxlength="80"></div>
   <div><label>Email</label><input class="in" type="email" name="email" value="{{ $usr->email }}" required maxlength="120"></div>
   <div><label>Password baru (kosongkan kalau tidak diganti)</label><input class="in" type="password" name="password" minlength="8" autocomplete="new-password" placeholder="min. 8 karakter"></div>
   <div><button class="btn sm" style="width:100%">Simpan perubahan</button></div>
  </form>
  <div class="acts" style="margin-top:10px">
   <form method="POST" action="{{ route('staff.toggle', $usr) }}" style="flex:1">@csrf @method('PATCH')<button class="btn sm ghost" style="width:100%">{{ $usr->is_active ? 'Nonaktifkan' : 'Aktifkan' }}</button></form>
   <form method="POST" action="{{ route('staff.destroy', $usr) }}" onsubmit="return confirm('Hapus akun staff ini?')">@csrf @method('DELETE')<button class="btn sm danger">Hapus</button></form>
  </div>
  @else
  <div class="sub" style="margin-top:8px">Akun owner diubah lewat menu Akun (ikon orang di bagian bawah menu samping).</div>
  @endif
 </div>
@endforeach
</div>
@endsection
