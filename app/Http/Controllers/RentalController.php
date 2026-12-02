<?php
namespace App\Http\Controllers;
use App\Models\Transaction;
use Illuminate\Http\Request;
class RentalController extends Controller {
    public function index(Request $r) {
        $tab = in_array($r->query('s'), ['aktif', 'telat', 'kembali']) ? $r->query('s') : 'aktif';
        $q = Transaction::with('items')->whereNotNull('rental_due')->where('status', 'selesai');
        $count = [
            'aktif' => (clone $q)->whereNull('returned_at')->count(),
            'telat' => Transaction::overdueQuery()->count(),
            'kembali' => (clone $q)->whereNotNull('returned_at')->count(),
        ];
        if ($tab === 'kembali') {
            $q->whereNotNull('returned_at')->orderByDesc('returned_at');
        } else {
            $q->whereNull('returned_at');
            if ($tab === 'telat') $q->whereDate('rental_due', '<', today());
            $q->orderBy('rental_due');
        }
        $q->when($r->query('q'), fn ($x, $v) => $x->where(fn ($y) => $y->where('invoice_no', 'like', "%$v%")
            ->orWhere('customer_name', 'like', "%$v%")->orWhere('customer_phone', 'like', "%$v%")));
        $rentals = $q->simplePaginate(18)->withQueryString();
        return view('rentals.index', compact('rentals', 'tab', 'count'));
    }

    public function toggleReturn(Transaction $transaction) {
        abort_unless($transaction->rental_due, 404);
        $transaction->update(['returned_at' => $transaction->returned_at ? null : now()]);
        return back()->with('ok', $transaction->returned_at ? "Barang {$transaction->invoice_no} ditandai sudah kembali." : "Status kembali {$transaction->invoice_no} dibatalkan.");
    }

    // Dicatat saat owner/staff menekan tombol "Chat WhatsApp"
    public function remind(Transaction $transaction) {
        abort_unless($transaction->rental_due, 404);
        $transaction->update(['reminded_at' => now()]);
        return response()->noContent();
    }
}
