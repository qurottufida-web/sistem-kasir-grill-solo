<?php
namespace App\Http\Controllers;
use App\Models\Product;
use App\Models\Setting;
use App\Models\Transaction;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
class PosController extends Controller {
    public function index() {
        $products = Product::where('is_active', true)->orderBy('id')->get()->map(fn ($p) => [
            'id' => $p->id, 'c' => $p->category, 'n' => $p->name, 'p' => $p->price, 'i' => $p->icon, 'd' => $p->description,
            'm' => $p->image ? asset($p->image) : null, 'r' => (bool) $p->is_rental,
        ]);
        $qris = Setting::get('qris_path', 'images/qris.png');
        $qrisUrl = asset($qris) . '?v=' . (@filemtime(public_path($qris)) ?: 1);
        return view('pos.index', compact('products', 'qrisUrl'));
    }

    public function checkout(Request $r) {
        $data = $r->validate([
            'items' => 'required|array|min:1|max:50',
            'items.*.id' => 'required|integer|exists:products,id',
            'items.*.qty' => 'required|integer|min:1|max:99',
            'payment_method' => 'required|in:tunai,qris',
            'discount' => 'nullable|integer|min:0',
            'paid' => 'nullable|integer|min:0',
            'customer_name' => 'nullable|string|max:80',
            'customer_phone' => ['nullable', 'regex:/^[0-9+\-\s]{6,20}$/'],
            'rental_start' => 'nullable|date',
            'rental_due' => 'nullable|date',
            'qris_confirmed' => 'nullable|boolean',
        ], ['customer_phone.regex' => 'Nomor WhatsApp tidak valid.']);

        // Harga SELALU dihitung ulang dari database, bukan dari browser.
        $products = Product::whereIn('id', collect($data['items'])->pluck('id'))->where('is_active', true)->get()->keyBy('id');
        $subtotal = 0; $lines = [];
        foreach ($data['items'] as $it) {
            $p = $products[$it['id']] ?? throw ValidationException::withMessages(['items' => 'Ada menu yang sudah tidak aktif. Muat ulang halaman.']);
            $line = $p->price * $it['qty'];
            $subtotal += $line;
            $lines[] = ['product_id' => $p->id, 'product_name' => $p->name, 'price' => $p->price, 'qty' => $it['qty'], 'line_total' => $line, 'is_rental' => (bool) $p->is_rental];
        }
        $discount = min((int) ($data['discount'] ?? 0), $subtotal);
        $total = $subtotal - $discount;

        // Barang pinjam: wajib ada nama, WhatsApp, dan tanggal kembali
        $rentalStart = $rentalDue = null;
        if (collect($lines)->contains(fn ($l) => $l['is_rental'])) {
            $e = [];
            if (blank($data['customer_name'] ?? null)) $e['customer_name'] = 'Nama pelanggan wajib diisi untuk barang pinjam.';
            if (blank($data['customer_phone'] ?? null)) $e['customer_phone'] = 'No. WhatsApp wajib diisi untuk barang pinjam.';
            if (blank($data['rental_due'] ?? null)) $e['rental_due'] = 'Tanggal kembali wajib diisi.';
            if ($e) throw ValidationException::withMessages($e);
            $rentalStart = Carbon::parse($data['rental_start'] ?? today()->toDateString())->toDateString();
            $rentalDue = Carbon::parse($data['rental_due'])->toDateString();
            if ($rentalDue < $rentalStart) throw ValidationException::withMessages(['rental_due' => 'Tanggal kembali tidak boleh sebelum tanggal pinjam.']);
        }

        if ($data['payment_method'] === 'tunai') {
            $paid = (int) ($data['paid'] ?? 0);
            if ($paid < $total) throw ValidationException::withMessages(['paid' => 'Uang diterima kurang dari total.']);
        } else {
            if (! $r->boolean('qris_confirmed')) throw ValidationException::withMessages(['payment_method' => 'Pembayaran QRIS belum dikonfirmasi.']);
            $paid = $total;
        }

        $trx = DB::transaction(function () use ($r, $data, $lines, $subtotal, $discount, $total, $paid, $rentalStart, $rentalDue) {
            $trx = Transaction::create([
                'invoice_no' => Transaction::nextInvoice('IGS'),
                'user_id' => $r->user()->id,
                'customer_name' => $data['customer_name'] ?? null, 'customer_phone' => $data['customer_phone'] ?? null,
                'rental_start' => $rentalStart, 'rental_due' => $rentalDue,
                'payment_method' => $data['payment_method'], 'status' => 'selesai',
                'subtotal' => $subtotal, 'discount' => $discount, 'total' => $total,
                'paid' => $paid, 'change_amount' => $paid - $total,
            ]);
            $trx->items()->createMany($lines);
            return $trx;
        });

        return response()->json([
            'invoice_no' => $trx->invoice_no, 'change' => $trx->change_amount,
            'receipt_url' => route('receipt', $trx), 'download_url' => route('receipt', $trx) . '?download=1',
        ], 201);
    }
}
