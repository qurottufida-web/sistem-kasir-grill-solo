<?php
namespace App\Http\Controllers;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
class StaffController extends Controller {
    public function index() { return view('staff.index', ['users' => User::orderBy('role')->orderBy('name')->get()]); }

    public function store(Request $r) {
        $d = $r->validate(['name' => 'required|string|max:80', 'email' => 'required|email|max:120|unique:users,email', 'password' => 'required|string|min:8']);
        User::create($d + ['role' => 'staff', 'is_active' => true]);
        return back()->with('ok', 'Staff ditambahkan.');
    }
    public function update(Request $r, User $user) {
        abort_unless($user->role === 'staff', 403);
        $d = $r->validate([
            'name' => 'required|string|max:80',
            'email' => ['required', 'email', 'max:120', Rule::unique('users', 'email')->ignore($user->id)],
            'password' => 'nullable|string|min:8', // kosongkan jika tidak ingin ganti password
        ]);
        $data = ['name' => $d['name'], 'email' => $d['email']];
        if (! empty($d['password'])) $data['password'] = $d['password'];
        $user->update($data);
        return back()->with('ok', 'Data ' . $user->name . ' disimpan.');
    }
    public function toggle(User $user) {
        abort_unless($user->role === 'staff', 403);
        $user->update(['is_active' => ! $user->is_active]);
        return back()->with('ok', $user->name . ($user->is_active ? ' diaktifkan.' : ' dinonaktifkan.'));
    }
    public function destroy(User $user) {
        abort_unless($user->role === 'staff', 403);
        $user->delete();
        return back()->with('ok', 'Staff dihapus.');
    }
}
