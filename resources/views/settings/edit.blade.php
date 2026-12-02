@extends('layouts.app')
@section('title', 'Pengaturan')
@section('content')
@php $qp = \App\Models\Setting::get('qris_path', 'images/qris.png'); @endphp
<div class="hdr"><div><h1>Pengaturan Toko</h1><div class="sub">Dipakai di struk dan halaman login.</div></div></div>
<form class="card" method="POST" action="{{ route('settings.update') }}" enctype="multipart/form-data" style="max-width:640px">@csrf @method('PUT')
 <div class="fgrid" style="grid-template-columns:1fr">
  <div><label>Nama toko</label><input class="in" name="store_name" value="{{ old('store_name', \App\Models\Setting::get('store_name')) }}" required maxlength="60"></div>
  <div><label>Alamat</label><input class="in" name="store_address" value="{{ old('store_address', \App\Models\Setting::get('store_address')) }}" maxlength="160"></div>
  <div><label>No. telepon / WhatsApp</label><input class="in" name="store_phone" value="{{ old('store_phone', \App\Models\Setting::get('store_phone')) }}" maxlength="30"></div>
  <div><label>Teks bawah struk</label><input class="in" name="receipt_footer" value="{{ old('receipt_footer', \App\Models\Setting::get('receipt_footer')) }}" maxlength="120"></div>
  <div><label>Pesan WhatsApp pengingat peminjaman</label><textarea class="in" name="wa_template" rows="4" maxlength="500">{{ old('wa_template', \App\Models\Setting::get('wa_template') ?: \App\Models\Transaction::DEFAULT_WA) }}</textarea>
   <div class="hint">Kode otomatis yang bisa dipakai: {nama} {toko} {barang} {invoice} {tgl} {telat}</div></div>
  <div><label>Gambar QRIS toko (PNG/JPG, maks. 2 MB)</label>
   <img class="qr" src="{{ asset($qp) }}?v={{ @filemtime(public_path($qp)) ?: 1 }}" alt="QRIS saat ini" style="max-width:180px;margin:6px 0">
   <input class="in" type="file" name="qris" accept="image/png,image/jpeg"></div>
  <div><button class="btn" style="padding:12px 22px">Simpan pengaturan</button></div>
 </div>
</form>
@endsection
