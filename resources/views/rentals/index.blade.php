@extends('layouts.app')
@section('title', 'Peminjaman')
@section('content')
@php $tabs = ['aktif' => 'Sedang dipinjam', 'telat' => 'Terlambat', 'kembali' => 'Sudah kembali']; @endphp
<div class="hdr"><div><h1>Peminjaman Barang</h1><div class="sub">Lihat siapa yang meminjam, tanggal pinjam sampai kembali, dan hubungi pelanggan lewat WhatsApp kalau terlambat.</div></div></div>
<div class="filters">
 @foreach ($tabs as $k => $l)
  <a class="tab {{ $tab === $k ? 'on' : '' }}" href="{{ route('rentals', ['s' => $k]) }}">{{ $l }} <b class="cnt {{ $k === 'telat' && $count[$k] ? 'red' : '' }}">{{ $count[$k] }}</b></a>
 @endforeach
</div>
<form class="card fgrid" method="GET"><input type="hidden" name="s" value="{{ $tab }}">
 <div><label>Cari pelanggan / no. WA / no. struk</label><input class="in" name="q" value="{{ request('q') }}"></div>
 <div><button class="btn" style="width:100%">Cari</button></div>
</form>
<div class="ogrid">
@forelse ($rentals as $t)
 @php
  $st = $t->rentalState(); $left = $t->daysLeft(); $late = $t->lateDays();
  $start = $t->rental_start ?? $t->created_at;
  $span = max(1, (int) round($start->copy()->startOfDay()->diffInDays($t->rental_due->copy()->startOfDay())));
  $el = max(0, min($span, (int) round($start->copy()->startOfDay()->diffInDays(today(), false))));
  $pct = $st === 'kembali' ? 100 : (int) round($el / $span * 100);
  $wa = $t->waLink();
 @endphp
 <div class="card rcard {{ $st }}">
  <div class="ohead"><b>{{ $t->customer_name ?: 'Tanpa nama' }}</b>
   @if ($st === 'telat')<span class="st st-dibatalkan">Terlambat {{ $late }} hari</span>
   @elseif ($st === 'hari_ini')<span class="st st-menunggu">Jatuh tempo hari ini</span>
   @elseif ($st === 'kembali')<span class="st st-kembali">Sudah kembali {{ $t->returned_at->format('d/m') }}</span>
   @else<span class="st st-selesai">Sisa {{ $left }} hari</span>@endif
  </div>
  <div class="sub">{{ $t->customer_phone ?: 'Tanpa nomor WA' }} · {{ $t->invoice_no }}</div>
  <div class="oitems">@foreach ($t->items->filter(fn ($i) => $i->is_rental) as $i)<div class="row"><span>{{ $i->qty }}x {{ $i->product_name }}</span></div>@endforeach</div>
  <div class="rperiod"><div><span class="sub">Pinjam</span><b>{{ $start->format('d/m/Y') }}</b></div><div style="text-align:right"><span class="sub">Kembali</span><b>{{ $t->rental_due->format('d/m/Y') }}</b></div></div>
  <div class="pbar {{ $st }}"><i style="width:{{ $pct }}%"></i></div>
  @if ($t->reminded_at && $st !== 'kembali')<div class="sub" style="margin-top:6px">Terakhir diingatkan: {{ $t->reminded_at->format('d/m H:i') }}</div>@endif
  <div class="oact">
   @if ($st !== 'kembali' && $wa)<a class="btn sm wa" style="text-decoration:none;flex:1" target="_blank" rel="noopener" href="{{ $wa }}"
     onclick="navigator.sendBeacon('{{ route('rentals.remind', $t) }}', new URLSearchParams({_token: '{{ csrf_token() }}'}))">Chat WhatsApp</a>@endif
   <form method="POST" action="{{ route('rentals.return', $t) }}" style="flex:1">@csrf<button class="btn sm {{ $st === 'kembali' ? 'ghost' : '' }}">{{ $st === 'kembali' ? 'Batalkan status kembali' : 'Tandai sudah kembali' }}</button></form>
  </div>
 </div>
@empty <div class="empty" style="grid-column:1/-1">{{ $tab === 'telat' ? 'Tidak ada peminjaman yang terlambat.' : 'Belum ada data peminjaman.' }}</div>@endforelse
</div>
<div class="pager">@if ($rentals->previousPageUrl())<a href="{{ $rentals->previousPageUrl() }}">← Sebelumnya</a>@endif @if ($rentals->nextPageUrl())<a href="{{ $rentals->nextPageUrl() }}">Berikutnya →</a>@endif</div>
@endsection
