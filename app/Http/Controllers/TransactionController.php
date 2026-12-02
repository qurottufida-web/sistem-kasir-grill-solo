<?php
namespace App\Http\Controllers;
use App\Models\Transaction;
use App\Models\TransactionItem;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;
class TransactionController extends Controller {
    // Rentang tanggal dari filter (?from=&to=). Default: 30 hari terakhir.
    private function period(Request $r): array {
        $parse = function ($v, $default) {
            try { return $v ? Carbon::parse($v) : $default; } catch (\Throwable $e) { return $default; }
        };
        $to = $parse($r->query('to'), today())->copy()->endOfDay();
        $from = $parse($r->query('from'), $to->copy()->subDays(29))->copy()->startOfDay();
        if ($from->gt($to)) { [$from, $to] = [$to->copy()->startOfDay(), $from->copy()->endOfDay()]; }
        if ($from->diffInDays($to) > 365) { $from = $to->copy()->subDays(365)->startOfDay(); }
        return [$from, $to];
    }

    public function dashboard(Request $r) {
        [$from, $to] = $this->period($r);
        $days = (int) round($from->copy()->startOfDay()->diffInDays($to->copy()->startOfDay())) + 1;
        $base = Transaction::where('status', 'selesai')->whereBetween('created_at', [$from, $to]);

        $omzet = (int) (clone $base)->sum('total');
        $stats = [
            'omzet' => $omzet, 'count' => (clone $base)->count(),
            'tunai' => (int) (clone $base)->where('payment_method', 'tunai')->sum('total'),
            'qris' => (int) (clone $base)->where('payment_method', 'qris')->sum('total'),
        ];
        // Banding dengan periode sebelumnya yang panjangnya sama
        $pFrom = $from->copy()->subDays($days);
        $pTo = $from->copy()->subSecond();
        $prev = (int) Transaction::where('status', 'selesai')->whereBetween('created_at', [$pFrom, $pTo])->sum('total');
        $pct = $prev > 0 ? ($omzet - $prev) / $prev * 100 : null;

        // Titik grafik: otomatis per hari / minggu / bulan menurut panjang rentang
        $rows = (clone $base)->selectRaw('DATE(created_at) as d, SUM(total) as t')->groupBy('d')->pluck('t', 'd');
        $unit = $days <= 31 ? 'hari' : ($days <= 180 ? 'minggu' : 'bulan');
        $buckets = [];
        for ($d = $from->copy()->startOfDay(); $d->lte($to); $d->addDay()) {
            if ($unit === 'hari') { $k = $d->format('Y-m-d'); $lab = $d->format('d/m'); }
            elseif ($unit === 'minggu') { $ws = $d->copy()->startOfWeek(); $k = $ws->format('Y-m-d'); $lab = $ws->format('d/m'); }
            else { $k = $d->format('Y-m'); $lab = $d->copy()->locale('id')->translatedFormat('M y'); }
            $buckets[$k] ??= ['l' => $lab, 't' => 0];
            $buckets[$k]['t'] += (int) ($rows[$d->format('Y-m-d')] ?? 0);
        }
        $pts = array_values($buckets);

        $top = TransactionItem::whereIn('transaction_id', (clone $base)->select('id'))
            ->selectRaw('product_name, SUM(qty) as q')->groupBy('product_name')->orderByDesc('q')->limit(6)->get();
        $transactions = (clone $base)->with('user')->withSum('items', 'qty')->latest()->simplePaginate(10)->withQueryString();
        $late = Transaction::overdueQuery()->count();
        return view('dashboard.index', compact('from', 'to', 'days', 'unit', 'stats', 'pct', 'prev', 'pFrom', 'pTo', 'pts', 'top', 'transactions', 'late'));
    }

    public function history(Request $r) {
        $u = $r->user();
        $q = Transaction::with('user')->withSum('items', 'qty')->latest();
        if (! $u->isOwner()) {
            $q->where('user_id', $u->id)->whereDate('created_at', today()); // staff: transaksi sendiri hari ini
        } else {
            $q->when($r->query('from'), fn ($x, $v) => $x->whereDate('created_at', '>=', $v))
              ->when($r->query('to'), fn ($x, $v) => $x->whereDate('created_at', '<=', $v))
              ->when(in_array($r->query('status'), ['selesai', 'batal']), fn ($x) => $x->where('status', $r->query('status')));
        }
        $q->when(in_array($r->query('method'), ['tunai', 'qris']), fn ($x) => $x->where('payment_method', $r->query('method')));
        $q->when($r->query('q'), fn ($x, $v) => $x->where(fn ($y) => $y->where('invoice_no', 'like', "%$v%")->orWhere('customer_name', 'like', "%$v%")));
        $transactions = $q->simplePaginate(20)->withQueryString();
        return view('history.index', compact('transactions'));
    }

    public function void(Request $r, Transaction $transaction) {
        $d = $r->validate(['reason' => 'required|string|max:200']);
        abort_if($transaction->status === 'batal', 422, 'Transaksi sudah dibatalkan.');
        $transaction->update(['status' => 'batal', 'void_reason' => $d['reason'], 'voided_at' => now()]);
        return back()->with('ok', "Transaksi {$transaction->invoice_no} dibatalkan.");
    }

    public function receipt(Request $r, Transaction $transaction) {
        $transaction->load(['items', 'user']);
        $height = 400 + $transaction->items->count() * 34;
        $pdf = Pdf::loadView('receipt', ['t' => $transaction])->setPaper([0, 0, 226.77, $height]);
        $name = $transaction->invoice_no . '.pdf';
        return $r->boolean('download') ? $pdf->download($name) : $pdf->stream($name);
    }

    public function export(Request $r) {
        [$from, $to] = $this->period($r);
        $rows = Transaction::where('status', 'selesai')->whereBetween('created_at', [$from, $to])->with('items')->latest()->get();
        return response()->streamDownload(function () use ($rows) {
            $f = fopen('php://output', 'w');
            fputcsv($f, ['No Struk', 'Waktu', 'Pelanggan', 'WhatsApp', 'Metode', 'Item', 'Pinjam', 'Kembali', 'Subtotal', 'Diskon', 'Total']);
            foreach ($rows as $t) {
                fputcsv($f, [$t->invoice_no, $t->created_at, $t->customer_name, $t->customer_phone, $t->payment_method,
                    $t->items->map(fn ($i) => $i->qty . 'x ' . $i->product_name)->implode('; '),
                    $t->rental_start?->format('Y-m-d'), $t->rental_due?->format('Y-m-d'), $t->subtotal, $t->discount, $t->total]);
            }
            fclose($f);
        }, 'transaksi-' . $from->format('Ymd') . '-' . $to->format('Ymd') . '.csv');
    }
}
