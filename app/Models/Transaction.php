<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Transaction extends Model {
    public const DEFAULT_WA = 'Halo kak {nama}, ini {toko}. Peminjaman {barang} ({invoice}) jatuh tempo pada {tgl}{telat}. Mohon segera dikembalikan ya kak, terima kasih.';

    protected $guarded = [];
    protected function casts(): array {
        return ['rental_start' => 'date', 'rental_due' => 'date', 'returned_at' => 'datetime', 'reminded_at' => 'datetime'];
    }
    public function items() { return $this->hasMany(TransactionItem::class); }
    public function user() { return $this->belongsTo(User::class); }

    public static function nextInvoice(string $prefix): string {
        $p = $prefix . '-' . now()->format('ymd');
        $n = static::where('invoice_no', 'like', $p . '-%')->lockForUpdate()->count() + 1;
        return $p . '-' . str_pad($n, 3, '0', STR_PAD_LEFT);
    }

    // Peminjaman yang sudah lewat tanggal kembali dan barangnya belum dikembalikan
    public static function overdueQuery() {
        return static::whereNotNull('rental_due')->where('status', 'selesai')->whereNull('returned_at')->whereDate('rental_due', '<', today());
    }

    public function daysLeft(): ?int {
        if (! $this->rental_due) return null;
        return (int) round(today()->diffInDays($this->rental_due->copy()->startOfDay(), false));
    }
    public function rentalState(): ?string {
        if (! $this->rental_due) return null;
        if ($this->returned_at) return 'kembali';
        $d = $this->daysLeft();
        return $d < 0 ? 'telat' : ($d === 0 ? 'hari_ini' : 'aktif');
    }
    public function lateDays(): int {
        return ($this->rental_due && ! $this->returned_at) ? max(0, -$this->daysLeft()) : 0;
    }
    public function waNumber(): ?string {
        $d = preg_replace('/\D/', '', (string) $this->customer_phone);
        if ($d === '') return null;
        if (str_starts_with($d, '0')) return '62' . substr($d, 1);
        if (str_starts_with($d, '8')) return '62' . $d;
        return $d;
    }
    public function waMessage(): string {
        $tpl = Setting::get('wa_template') ?: self::DEFAULT_WA;
        $items = $this->items->filter(fn ($i) => $i->is_rental)->map(fn ($i) => $i->qty . 'x ' . $i->product_name)->implode(', ');
        $late = $this->lateDays();
        return strtr($tpl, [
            '{nama}' => $this->customer_name ?: 'Kak', '{toko}' => Setting::get('store_name', 'Toko'), '{barang}' => $items ?: 'barang',
            '{invoice}' => $this->invoice_no, '{tgl}' => $this->rental_due?->locale('id')->translatedFormat('j F Y'),
            '{telat}' => $late > 0 ? " (terlambat {$late} hari)" : '',
        ]);
    }
    public function waLink(): ?string {
        $n = $this->waNumber();
        return $n ? 'https://wa.me/' . $n . '?text=' . rawurlencode($this->waMessage()) : null;
    }
}
