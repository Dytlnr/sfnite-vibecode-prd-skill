<?php

namespace App\Http\Controllers;

use App\Models\User;
use Auth;
use Hash;
use Illuminate\Http\Request;

class UserController extends Controller
{
    protected function onlyAdmin()
    {
        if (Auth::user()->role !== 'admin') {
            abort(403, 'Akses hanya untuk Admin.');
        }
    }

    public function index(Request $request)
    {
        $this->onlyAdmin();

        $pencarian = trim((string) $request->query('cari'));
        $users = User::query()
            ->when($pencarian !== '', function ($query) use ($pencarian) {
                $query->where(function ($query) use ($pencarian) {
                    $query->where('name', 'like', "%{$pencarian}%")
                        ->orWhere('email', 'like', "%{$pencarian}%")
                        ->orWhere('role', 'like', "%{$pencarian}%");
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $ringkasan = [
            'total' => User::count(),
            'admin' => User::where('role', 'admin')->count(),
            'kasir' => User::where('role', 'kasir')->count(),
        ];

        return view('user.index', compact('users', 'pencarian', 'ringkasan'));
    }

    public function create()
    {
        $this->onlyAdmin();

        return view('user.create');
    }

    public function store(Request $request)
    {
        $this->onlyAdmin();

        $validated = $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email',
            'password' => 'required|string|min:6|confirmed',
            'role'     => 'required|in:admin,kasir',
        ]);

        $validated['password'] = Hash::make($validated['password']);

        User::create($validated);

        return redirect()->route('user.index')->with('success', 'User berhasil ditambahkan.');
    }

    public function edit(User $user)
    {
        $this->onlyAdmin();

        return view('user.edit', compact('user'));
    }

    public function update(Request $request, User $user)
    {
        $this->onlyAdmin();

        $validated = $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email,' . $user->id,
            'role'     => 'required|in:admin,kasir',
            'password' => 'nullable|string|min:6|confirmed',
        ]);

        if ($request->filled('password')) {
            $validated['password'] = Hash::make($request->password);
        } else {
            unset($validated['password']);
        }

        $user->update($validated);

        return redirect()->route('user.index')->with('success', 'User berhasil diperbarui.');
    }

    public function destroy(User $user)
    {
        $this->onlyAdmin();

        if ($user->is(Auth::user())) {
            return back()->with('error', 'Akun yang sedang digunakan tidak dapat dihapus.');
        }

        if ($user->role === 'admin' && User::where('role', 'admin')->count() <= 1) {
            return back()->with('error', 'Admin terakhir tidak dapat dihapus.');
        }

        $user->delete();
        return redirect()->route('user.index')->with('success', 'User berhasil dihapus.');
    }
}
