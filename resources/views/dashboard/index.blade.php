@extends('layouts.app')
@section('title', 'Dashboard')
@section('content')
@php
 $rp = fn ($n) => 'Rp ' . number_format($n, 0, ',', '.');
 $f = $from->format('Y-m-d'); $t = $to->format('Y-m-d');
 $lm = today()->startOfMonth()->subMonth();
 $presets = ['Hari ini' => [today(), today()], '7 hari' => [today()->subDays(6), today()], '30 hari' => [today()->subDays(29), today()],
             'Bulan ini' => [today()->startOfMonth(), today()], 'Bulan lalu' => [$lm->copy(), $lm->copy()->endOfMonth()]];
@endphp
<div class="hdr"><div><h1>Dashboard</h1><div class="sub">Rekap penjualan {{ $from->format('d/m/Y') }} sampai {{ $to->format('d/m/Y') }} ({{ $days }} hari). Transaksi yang dibatalkan tidak dihitung.</div></div></div>
<div class="filters">
 @foreach ($presets as $label => $pr)
  <a class="tab {{ $f === $pr[0]->format('Y-m-d') && $t === $pr[1]->format('Y-m-d') ? 'on' : '' }}" href="{{ route('dashboard', ['from' => $pr[0]->format('Y-m-d'), 'to' => $pr[1]->format('Y-m-d')]) }}">{{ $label }}</a>
 @endforeach
</div>
<form class="card fgrid" method="GET" action="{{ route('dashboard') }}">
 <div><label>Dari tanggal</label><input class="in" type="date" name="from" value="{{ $f }}" required></div>
 <div><label>Sampai tanggal</label><input class="in" type="date" name="to" value="{{ $t }}" required></div>
 <div><button class="btn" style="width:100%">Terapkan tanggal</button></div>
</form>
<div class="cards">
 <div class="card"><div class="sub">Omzet</div><div class="v">{{ $rp($stats['omzet']) }}</div></div>
 <div class="card"><div class="sub">Transaksi</div><div class="v">{{ $stats['count'] }}</div></div>
 <div class="card"><div class="sub">Rata-rata</div><div class="v">{{ $rp($stats['count'] ? round($stats['omzet'] / $stats['count']) : 0) }}</div></div>
 <div class="card"><div class="sub">Tunai</div><div class="v">{{ $rp($stats['tunai']) }}</div></div>
 <div class="card"><div class="sub">QRIS</div><div class="v">{{ $rp($stats['qris']) }}</div></div>
 <a class="card" href="{{ route('rentals', ['s' => 'telat']) }}" style="text-decoration:none;color:inherit"><div class="sub">Peminjaman terlambat</div><div class="v {{ $late ? 'badc' : '' }}">{{ $late }}</div></a>
</div>
<div class="two">
 <div class="card"><b>Tren omzet per {{ $unit }}</b>
  <div class="trend">
   @if (! is_null($pct))<span class="chg {{ $pct >= 0 ? 'up' : 'dn' }}">{{ $pct >= 0 ? '↑' : '↓' }} {{ number_format(abs($pct), 1, ',', '.') }}%</span> dibanding periode sebelumnya ({{ $pFrom->format('d/m') }} sampai {{ $pTo->format('d/m') }}: {{ $rp($prev) }})
   @elseif ($stats['omzet'] > 0)<span class="chg up">baru</span> belum ada omzet di periode sebelumnya
   @else<span class="chg nl">–</span> belum ada omzet di periode ini @endif
  </div><div id="chart"></div></div>
 <div class="card"><b>Menu terlaris</b>
  @forelse ($top as $m)<div class="row"><span>{{ $m->product_name }}</span><b>{{ $m->q }}</b></div>@empty<div class="empty">Belum ada data</div>@endforelse
 </div>
</div>
<div class="card" style="margin-top:14px">
 <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:8px;gap:8px;flex-wrap:wrap"><b>Transaksi di periode ini</b>
  <span style="display:flex;gap:8px"><a class="btn ghost sm" style="text-decoration:none" href="{{ route('history') }}">Semua riwayat</a><a class="btn ghost sm" style="text-decoration:none" href="{{ route('export', ['from' => $f, 'to' => $t]) }}">Ekspor CSV</a></span></div>
 <div class="wrap"><table class="rt"><thead><tr><th>No. Struk</th><th>Waktu</th><th>Pelanggan</th><th>Item</th><th>Metode</th><th>Total</th><th></th></tr></thead><tbody>
 @forelse ($transactions as $tr)
  <tr><td class="inv">{{ $tr->invoice_no }}</td><td data-label="Waktu">{{ $tr->created_at->format('d/m/Y H:i') }}</td><td data-label="Pelanggan">{{ $tr->customer_name ?: '-' }}</td><td data-label="Item">{{ $tr->items_sum_qty }}</td>
   <td data-label="Metode"><span class="badge {{ $tr->payment_method === 'qris' ? 'q' : '' }}">{{ strtoupper($tr->payment_method) }}</span></td><td data-label="Total"><b>{{ $rp($tr->total) }}</b></td>
   <td class="act"><a href="{{ route('receipt', $tr) }}" target="_blank">Struk</a> · <a href="{{ route('receipt', $tr) }}?download=1">PDF</a></td></tr>
 @empty <tr><td colspan="7" class="empty">Belum ada transaksi di periode ini</td></tr>@endforelse
 </tbody></table></div>
 <div class="pager">@if ($transactions->previousPageUrl())<a href="{{ $transactions->previousPageUrl() }}">← Sebelumnya</a>@endif @if ($transactions->nextPageUrl())<a href="{{ $transactions->nextPageUrl() }}">Berikutnya →</a>@endif</div>
</div>
@endsection
@push('scripts')
<script>window.PTS=@json($pts);</script>
<script src="{{ asset('js/chart.js') }}?v=4"></script>
@endpush
