@extends('layouts.app')
@section('title', 'Kasir')
@section('content')
 <div class="top"><div><h1>Kasir</h1><div class="sub" id="tgl"></div></div><input class="search" id="q" placeholder="Cari menu..."></div>
 <div class="pos"><div><div class="tabs" id="tabs"></div><div class="grid" id="grid"></div></div>
 <aside class="panel"><div class="phead"><h2>Pesanan</h2><button class="x" id="cx" aria-label="Tutup"><i data-i="x"></i></button></div><div class="cartlist" id="cart"></div>
  <div class="row"><span>Subtotal</span><span id="sub"></span></div>
  <div class="row"><span>Diskon (Rp)</span><input class="in money" id="disc" type="text" inputmode="numeric" value="0" style="width:120px;text-align:right"></div>
  <div class="row t"><span>Total</span><span id="tot"></span></div>

  <div id="rent">
   <b style="font-size:13px">Data peminjaman</b>
   <div class="hint">Ada barang pinjam di pesanan ini. Isi no. WhatsApp dan tanggal kembali.</div>
   <input class="in" id="phone" type="tel" inputmode="tel" placeholder="No. WhatsApp (mis. 0812xxxx)" maxlength="20" style="margin:6px 0">
   <div class="two-d"><div><label class="hint">Tanggal pinjam</label><input class="in" id="rs" type="date"></div><div><label class="hint">Tanggal kembali</label><input class="in" id="rd" type="date"></div></div>
   <div class="chips"><button type="button" data-days="1">+1 hari</button><button type="button" data-days="2">+2 hari</button><button type="button" data-days="3">+3 hari</button><button type="button" data-days="7">+7 hari</button></div>
   <div class="hint" id="rsum"></div>
  </div>

  <input class="in" id="cust" placeholder="Nama pelanggan (opsional)" style="margin:8px 0">
  <div class="seg"><button id="m-tunai" class="on">Tunai</button><button id="m-qris">QRIS</button></div>
  <div id="cashbox">
   <label class="hint" for="paid">Uang yang diberikan pelanggan</label>
   <input class="in money" id="paid" type="text" inputmode="numeric" placeholder="Ketik jumlah uang, mis. 300000">
   <div class="quick" id="quick"></div>
   <div class="row"><span>Kembalian</span><b id="chg" class="okc">Rp 0</b></div>
  </div>
  <div class="alert" id="err" style="display:none"></div>
  <button class="btn" id="pay" style="width:100%;padding:13px;margin-top:6px" disabled>Bayar</button>
  <button class="btn ghost" id="clr" style="width:100%;margin-top:8px">Kosongkan</button>
 </aside></div>
<button class="cartbar" id="cartbar"><span id="cb-n"></span><span id="cb-t"></span></button><div class="scrim" id="scrim"></div>

<div class="modal" id="mq"><div class="box"><h2 style="margin:0 0 4px">Pembayaran QRIS</h2><div class="sub">Minta pelanggan scan, lalu cek mutasi di aplikasi merchant.</div>
 <div style="font-size:26px;font-weight:700;text-align:center;margin:10px 0" id="qt"></div><img class="qr" src="{{ $qrisUrl }}" alt="QRIS">
 <label class="sw" style="margin:12px 0"><input type="checkbox" id="qok"> Dana sudah masuk di aplikasi merchant</label>
 <div style="display:flex;gap:8px"><button class="btn ghost" id="qx" style="flex:1">Batal</button><button class="btn" id="qgo" style="flex:1" disabled>Konfirmasi</button></div></div></div>
<div class="modal" id="mr"><div class="box" style="text-align:center"><div class="okic"><i data-i="check"></i></div><h2 style="margin:4px 0">Transaksi berhasil</h2>
 <div class="sub" id="mrinv"></div><div id="mrchg" style="margin:8px 0;font-weight:600"></div>
 <div style="display:flex;gap:8px;margin-top:12px"><a class="btn ghost" id="mrview" target="_blank" style="flex:1;text-decoration:none">Lihat struk</a><a class="btn" id="mrdl" style="flex:1;text-decoration:none">Unduh PDF</a></div>
 <button class="btn ghost" id="rx" style="width:100%;margin-top:8px">Transaksi baru</button></div></div>
@endsection
@push('scripts')
<script>window.MENU=@json($products);window.CHECKOUT_URL=@json(route('checkout'));</script>
<script src="{{ asset('js/pos.js') }}?v=4"></script>
@endpush
