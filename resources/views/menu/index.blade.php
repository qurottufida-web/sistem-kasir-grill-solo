@extends('layouts.app')
@section('title', 'Kelola Menu')
@section('content')
<div class="hdr"><div><h1>Kelola Menu</h1><div class="sub">Atur daftar barang dan harga yang muncul di kasir.</div></div><input class="search" id="mq" placeholder="Cari menu..."></div>
<div class="card help"><b>Cara pakai</b>
 <ol><li>Ubah nama, harga, atau foto langsung di kartu menu, lalu tekan <b>Simpan</b> di kartu itu.</li>
 <li><b>Tampil di kasir</b>: matikan kalau barang sedang habis (menu tidak dihapus, hanya disembunyikan).</li>
 <li><b>Barang pinjam</b>: nyalakan untuk alat yang harus dikembalikan. Kasir akan meminta no. WhatsApp dan tanggal kembali.</li></ol></div>
<datalist id="cats">@foreach ($categories as $c)<option value="{{ $c }}">@endforeach</datalist>
<details class="card add"><summary>+ Tambah menu baru</summary>
 <form class="fgrid" method="POST" action="{{ route('menu.store') }}" enctype="multipart/form-data" style="margin-top:12px">@csrf
  <div><label>Nama menu</label><input class="in" name="name" required maxlength="100" placeholder="mis. Beef Slice 2000 gr"></div>
  <div><label>Kategori</label><input class="in" name="category" list="cats" required maxlength="60" placeholder="mis. Beef Slice"></div>
  <div><label>Harga (Rp)</label><input class="in money" type="text" inputmode="numeric" name="price" required placeholder="50.000"></div>
  <div><label>Ikon (kalau tanpa foto)</label><select class="in" name="icon">@foreach ($icons as $k => $l)<option value="{{ $k }}">{{ $l }}</option>@endforeach</select></div>
  <div><label>Foto (opsional)</label><input class="in" type="file" name="photo" accept="image/*"></div>
  <div><label class="sw"><input type="checkbox" name="is_rental" value="1"> Barang pinjam</label></div>
  <div><button class="btn" style="width:100%">Tambah</button></div>
 </form></details>
<div class="pgrid" id="pgrid">
@foreach ($products as $p)
 <div class="pwrap" data-n="{{ mb_strtolower($p->name) }}">
  <form class="pcard {{ $p->is_active ? '' : 'off' }}" method="POST" action="{{ route('menu.update', $p) }}" enctype="multipart/form-data">@csrf @method('PUT')
   <label class="pimg">
    @if ($p->image)<img src="{{ asset($p->image) }}" alt="">@else<span class="pic"><i data-i="{{ $p->icon }}"></i></span>@endif
    <span class="pchg">Ganti foto</span><input type="file" name="photo" accept="image/*" hidden onchange="this.closest('label').querySelector('.pchg').textContent='Dipilih: '+this.files[0].name">
   </label>
   <div><label>Nama</label><input class="in" name="name" value="{{ $p->name }}" required maxlength="100"></div>
   <div><label>Kategori</label><input class="in" name="category" value="{{ $p->category }}" list="cats" required maxlength="60"></div>
   <div class="two-d"><div><label>Harga (Rp)</label><input class="in money" type="text" inputmode="numeric" name="price" value="{{ $p->price }}" required></div>
    <div><label>Ikon</label><select class="in" name="icon">@foreach ($icons as $k => $l)<option value="{{ $k }}" @selected($p->icon === $k)>{{ $l }}</option>@endforeach</select></div></div>
   <label class="sw"><input type="hidden" name="is_active" value="0"><input type="checkbox" name="is_active" value="1" @checked($p->is_active)> Tampil di kasir</label>
   <label class="sw"><input type="hidden" name="is_rental" value="0"><input type="checkbox" name="is_rental" value="1" @checked($p->is_rental)> Barang pinjam (harus dikembalikan)</label>
   @if ($p->image)<label class="sw"><input type="checkbox" name="remove_photo" value="1"> Hapus foto</label>@endif
   <div class="acts"><button class="btn sm" style="flex:1">Simpan</button><button type="submit" form="del{{ $p->id }}" class="btn sm danger">Hapus</button></div>
  </form>
  <form id="del{{ $p->id }}" method="POST" action="{{ route('menu.destroy', $p) }}" onsubmit="return confirm('Hapus menu ini?')">@csrf @method('DELETE')</form>
 </div>
@endforeach
</div>
@endsection
