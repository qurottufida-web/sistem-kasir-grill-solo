<!DOCTYPE html><html><head><meta charset="utf-8"><style>
@page{margin:8px}body{font-family:DejaVu Sans,sans-serif;font-size:9px;color:#000}
.c{text-align:center}hr{border:0;border-top:1px dashed #555;margin:6px 0}table{width:100%;border-collapse:collapse}td{padding:1px 0;vertical-align:top}.r{text-align:right}
</style></head><body>
@php $rp = fn ($n) => 'Rp ' . number_format($n, 0, ',', '.'); $S = fn ($k) => \App\Models\Setting::get($k); @endphp
<div class="c"><b style="font-size:12px">{{ strtoupper($S('store_name') ?? 'TOKO') }}</b>@if ($S('store_address'))<br>{{ $S('store_address') }}@endif @if ($S('store_phone'))<br>{{ $S('store_phone') }}@endif</div><hr>
{{ $t->invoice_no }}<br>{{ $t->created_at->format('d/m/Y H:i') }}<br>
@if ($t->customer_name)Pelanggan: {{ $t->customer_name }}<br>@endif
@if ($t->customer_phone)WA: {{ $t->customer_phone }}<br>@endif
Kasir: {{ $t->user?->name ?? '-' }}
@if ($t->rental_due)<br>Pinjam: {{ $t->rental_start?->format('d/m/Y') }}<br>Kembali: <b>{{ $t->rental_due->format('d/m/Y') }}</b>@endif
@if ($t->status === 'batal')<br><b>*** DIBATALKAN ***</b>@endif<hr>
<table>@foreach ($t->items as $i)
<tr><td colspan="2">{{ $i->product_name }}{{ $i->is_rental ? ' (pinjam)' : '' }}</td></tr>
<tr><td>{{ $i->qty }} x {{ number_format($i->price, 0, ',', '.') }}</td><td class="r">{{ number_format($i->line_total, 0, ',', '.') }}</td></tr>
@endforeach</table><hr>
<table>
<tr><td>Subtotal</td><td class="r">{{ $rp($t->subtotal) }}</td></tr>
@if ($t->discount)<tr><td>Diskon</td><td class="r">-{{ $rp($t->discount) }}</td></tr>@endif
<tr><td><b>TOTAL</b></td><td class="r"><b>{{ $rp($t->total) }}</b></td></tr>
<tr><td>Metode</td><td class="r">{{ strtoupper($t->payment_method) }}</td></tr>
@if ($t->payment_method === 'tunai')
<tr><td>Tunai</td><td class="r">{{ $rp($t->paid) }}</td></tr><tr><td>Kembali</td><td class="r">{{ $rp($t->change_amount) }}</td></tr>
@endif</table><hr>
@if ($t->rental_due)<div class="c">Barang pinjam wajib dikembalikan<br>paling lambat {{ $t->rental_due->format('d/m/Y') }}</div><hr>@endif
<div class="c">{{ $S('receipt_footer') ?? 'Terima kasih!' }}</div>
</body></html>
