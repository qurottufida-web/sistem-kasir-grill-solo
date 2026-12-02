@extends('layouts.app')
@section('title', 'Riwayat')
@section('content')
@php $rp = fn ($n) => 'Rp ' . number_format($n, 0, ',', '.'); $owner = auth()->user()->isOwner(); @endphp
<div class="hdr"><div><h1>Riwayat Transaksi</h1><div class="sub">{{ $owner ? 'Semua transaksi. Atur filter lalu tekan Cari.' : 'Transaksi kamu hari ini' }}</div></div></div>
<form class="card fgrid" method="GET">
 <div><label>Cari</label><input class="in" name="q" value="{{ request('q') }}" placeholder="No. struk / nama pelanggan"></div>
 @if ($owner)
 <div><label>Dari tanggal</label><input class="in" type="date" name="from" value="{{ request('from') }}"></div>
 <div><label>Sampai tanggal</label><input class="in" type="date" name="to" value="{{ request('to') }}"></div>
 <div><label>Status</label><select class="in" name="status"><option value="">Semua</option><option value="selesai" @selected(request('status') === 'selesai')>Selesai</option><option value="batal" @selected(request('status') === 'batal')>Batal</option></select></div>
 @endif
 <div><label>Metode</label><select class="in" name="method"><option value="">Semua</option><option value="tunai" @selected(request('method') === 'tunai')>Tunai</option><option value="qris" @selected(request('method') === 'qris')>QRIS</option></select></div>
 <div><button class="btn" style="width:100%">Cari</button></div>
</form>
<div class="card" style="margin-top:14px"><div class="wrap"><table class="rt">
 <thead><tr><th>No. Struk</th><th>Waktu</th><th>Kasir</th><th>Pelanggan</th><th>Item</th><th>Metode</th><th>Total</th><th>Status</th><th></th></tr></thead><tbody>
 @forelse ($transactions as $t)
 <tr>
  <td class="inv">{{ $t->invoice_no }}@if ($t->rental_due)<div class="sub">Pinjam {{ $t->rental_start?->format('d/m') }} → kembali {{ $t->rental_due->format('d/m/Y') }}</div>@endif</td>
  <td data-label="Waktu">{{ $t->created_at->format('d/m/Y H:i') }}</td><td data-label="Kasir">{{ $t->user?->name ?? '-' }}</td><td data-label="Pelanggan">{{ $t->customer_name ?: '-' }}</td><td data-label="Item">{{ $t->items_sum_qty }}</td>
  <td data-label="Metode"><span class="badge {{ $t->payment_method === 'qris' ? 'q' : '' }}">{{ strtoupper($t->payment_method) }}</span></td>
  <td data-label="Total"><b>{{ $rp($t->total) }}</b></td>
  <td data-label="Status"><span class="st {{ $t->status === 'batal' ? 'st-dibatalkan' : 'st-selesai' }}" @if ($t->void_reason) title="{{ $t->void_reason }}" @endif>{{ $t->status === 'batal' ? 'Batal' : 'Selesai' }}</span></td>
  <td class="act">
   <a href="{{ route('receipt', $t) }}" target="_blank">Struk</a>
   @if ($owner && $t->status === 'selesai')
   <form method="POST" action="{{ route('transactions.void', $t) }}" onsubmit="var r=prompt('Alasan pembatalan?');if(!r){return false}this.reason.value=r;">@csrf<input type="hidden" name="reason"><button class="lnkbtn">Batalkan</button></form>
   @endif
  </td>
 </tr>
 @empty <tr><td colspan="9" class="empty">Belum ada transaksi</td></tr>@endforelse
</tbody></table></div>
<div class="pager">@if ($transactions->previousPageUrl())<a href="{{ $transactions->previousPageUrl() }}">← Sebelumnya</a>@endif @if ($transactions->nextPageUrl())<a href="{{ $transactions->nextPageUrl() }}">Berikutnya →</a>@endif</div>
</div>
@endsection
