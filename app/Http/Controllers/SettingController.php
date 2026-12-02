<?php
namespace App\Http\Controllers;
use App\Models\Setting;
use Illuminate\Http\Request;
class SettingController extends Controller {
    public function edit() { return view('settings.edit'); }
    public function update(Request $r) {
        $d = $r->validate([
            'store_name' => 'required|string|max:60', 'store_address' => 'nullable|string|max:160',
            'store_phone' => 'nullable|string|max:30', 'receipt_footer' => 'nullable|string|max:120', 'wa_template' => 'nullable|string|max:500',
            'qris' => 'nullable|image|mimes:png,jpg,jpeg|max:2048',
        ]);
        foreach (['store_name', 'store_address', 'store_phone', 'receipt_footer', 'wa_template'] as $k) Setting::put($k, $d[$k] ?? null);
        if ($r->hasFile('qris')) {
            $old = Setting::get('qris_path');
            $f = $r->file('qris');
            $name = 'qris-' . time() . '.' . $f->extension();
            $f->move(public_path('uploads'), $name);
            Setting::put('qris_path', 'uploads/' . $name);
            if ($old && str_starts_with($old, 'uploads/') && file_exists(public_path($old))) @unlink(public_path($old));
        }
        return back()->with('ok', 'Pengaturan disimpan.');
    }
}
