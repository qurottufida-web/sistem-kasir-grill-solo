<?php
namespace App\Http\Controllers;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
class MenuController extends Controller {
    public const ICONS = [
        'flame' => 'Api / Kompor', 'pan' => 'Panci / Pan', 'gas' => 'Gas', 'tongs' => 'Alat makan / Capitan', 'tools' => 'Perlengkapan',
        'pkg' => 'Paket', 'star' => 'Premium', 'crown' => 'Royal', 'slices' => 'Daging / Slice', 'sauce' => 'Saus / Bumbu',
    ];
    private function rules(): array {
        return [
            'name' => 'required|string|max:100', 'category' => 'required|string|max:60',
            'price' => 'required|integer|min:0|max:100000000', 'icon' => ['required', Rule::in(array_keys(self::ICONS))],
            'photo' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:3072',
        ];
    }
    private function dropPhoto(?string $path): void {
        if ($path && str_starts_with($path, 'uploads/menu/') && file_exists(public_path($path))) @unlink(public_path($path));
    }
    private function savePhoto(Request $r, ?string $old): ?string {
        if (! $r->hasFile('photo')) return $old;
        $f = $r->file('photo');
        $name = 'm' . time() . Str::random(5) . '.' . $f->extension();
        $f->move(public_path('uploads/menu'), $name);
        $this->dropPhoto($old);
        return 'uploads/menu/' . $name;
    }

    public function index() {
        return view('menu.index', [
            'products' => Product::orderBy('category')->orderBy('name')->get(),
            'categories' => Product::distinct()->orderBy('category')->pluck('category'),
            'icons' => self::ICONS,
        ]);
    }
    public function store(Request $r) {
        $r->merge(['price' => preg_replace('/\D/', '', (string) $r->input('price'))]);
        $d = $r->validate($this->rules());
        Product::create([
            'name' => $d['name'], 'category' => $d['category'], 'price' => $d['price'], 'icon' => $d['icon'],
            'is_active' => true, 'is_rental' => $r->boolean('is_rental'), 'image' => $this->savePhoto($r, null),
        ]);
        return back()->with('ok', 'Menu ditambahkan.');
    }
    public function update(Request $r, Product $product) {
        $r->merge(['price' => preg_replace('/\D/', '', (string) $r->input('price'))]);
        $d = $r->validate($this->rules());
        $image = $product->image;
        if ($r->boolean('remove_photo')) { $this->dropPhoto($image); $image = null; }
        $image = $this->savePhoto($r, $image);
        $product->update([
            'name' => $d['name'], 'category' => $d['category'], 'price' => $d['price'], 'icon' => $d['icon'],
            'is_active' => $r->boolean('is_active'), 'is_rental' => $r->boolean('is_rental'), 'image' => $image,
        ]);
        return back()->with('ok', 'Menu ' . $product->name . ' disimpan.');
    }
    public function destroy(Product $product) {
        $this->dropPhoto($product->image);
        $product->delete(); // riwayat transaksi aman: nama & harga sudah tersimpan di transaksi
        return back()->with('ok', 'Menu dihapus.');
    }
}
