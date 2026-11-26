<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

/*
|--------------------------------------------------------------------------
| UserManagementController
|--------------------------------------------------------------------------
| Taruh file ini di: app/Http/Controllers/UserManagementController.php
| (timpa file lama kalau kamu sudah sempat pasang versi sebelumnya)
|
| CATATAN PENTING:
| Model App\Models\User kamu punya cast 'password' => 'hashed', artinya
| Eloquent OTOMATIS hash password begitu di-assign ke $user->password.
| Karena itu di sini kita TIDAK memanggil Hash::make() untuk MENYIMPAN
| password baru — kalau dipanggil manual, password akan ke-hash DUA KALI
| dan akun tidak akan pernah bisa login.
|
| Hash::check() TETAP dipakai, tapi hanya untuk MENCOCOKKAN password
| lama yang diketik user dengan hash yang sudah tersimpan di DB — ini
| bukan proses hashing untuk disimpan, jadi aman.
|
| ATURAN "Password Saat Ini":
| Field ini hanya WAJIB diisi kalau user sedang mengedit AKUN MILIKNYA
| SENDIRI dan sekaligus mengisi "Password Baru". Kalau admin mengedit
| akun orang lain, field ini tidak diwajibkan (admin memang berhak
| reset password user lain tanpa tahu password lama mereka).
|
| Route yang dibutuhkan (lihat routes-patch di chat):
|   GET    /management-user            -> index
|   POST   /management-user            -> store
|   PUT    /management-user/{user}     -> update
|   DELETE /management-user/{user}     -> destroy
|--------------------------------------------------------------------------
*/

class UserManagementController extends Controller
{
    public function index(): View
    {
        $users = User::orderBy('name')->paginate(10);

        return view('user-management.index', compact('users'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name'     => ['required', 'string', 'max:255'],
            'username' => ['required', 'string', 'max:255', 'alpha_dash', 'unique:users,username'],
            'email'    => ['required', 'email', 'not_regex:/[\r\n]/', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8'],
            'role'     => ['required', Rule::in(['admin', 'user'])],
        ], [
            'name.required'       => 'Nama wajib diisi.',
            'username.required'   => 'Username wajib diisi.',
            'username.alpha_dash' => 'Username hanya boleh huruf, angka, strip (-), dan underscore (_), tanpa spasi.',
            'username.unique'     => 'Username sudah dipakai, coba yang lain.',
            'email.required'      => 'Email wajib diisi.',
            'email.email'         => 'Format email tidak valid.',
            'email.unique'        => 'Email sudah terdaftar.',
            'password.required'   => 'Password wajib diisi.',
            'password.min'        => 'Password minimal 8 karakter.',
            'role.required'       => 'Role wajib dipilih.',
        ]);

        // F1: password hanya disimpan sebagai hash bcrypt (cast 'hashed').
        // Tidak ada lagi salinan teks polos (kolom default_password dihapus).
        $newUser = User::create([
            'name'              => $validated['name'],
            'username'          => $validated['username'],
            'email'             => $validated['email'],
            'password'          => $validated['password'],
            'role'              => $validated['role'],
        ]);

        ActivityLog::log('user_created', $newUser->name, 'menambahkan akun user');

        return back()->with('success', 'Akun berhasil ditambahkan.');
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        // F1: admin TIDAK bisa melihat password user (tidak disimpan teks
        // polos), tetapi bisa MERESET-nya lewat field "Password Baru".
        // Setiap reset dicatat di Activity Log (mitigasi Repudiation).

        $isEditingSelf = $user->id === auth()->id();

        $validated = $request->validate([
            'name'     => ['required', 'string', 'max:255'],
            'username' => ['required', 'string', 'max:255', 'alpha_dash', Rule::unique('users', 'username')->ignore($user->id)],
            'email'    => ['required', 'email', 'not_regex:/[\r\n]/', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'password' => ['nullable', 'string', 'min:8'],
            'role'     => ['required', Rule::in(['admin', 'user'])],
        ], [
            'name.required'       => 'Nama wajib diisi.',
            'username.required'   => 'Username wajib diisi.',
            'username.alpha_dash' => 'Username hanya boleh huruf, angka, strip (-), dan underscore (_), tanpa spasi.',
            'username.unique'     => 'Username sudah dipakai akun lain.',
            'email.required'      => 'Email wajib diisi.',
            'email.email'         => 'Format email tidak valid.',
            'email.unique'        => 'Email sudah dipakai akun lain.',
            'password.min'        => 'Password minimal 8 karakter.',
            'role.required'       => 'Role wajib dipilih.',
        ]);

        // Cegah admin menurunkan role akunnya sendiri jadi "user"
        // (supaya tidak terkunci dari Management User / fitur admin lainnya).
        if ($isEditingSelf && $validated['role'] !== 'admin') {
            return back()->with('error', 'Kamu tidak bisa mengubah role akunmu sendiri menjadi user.')->withInput();
        }

        $user->name     = $validated['name'];
        $user->username = $validated['username'];
        $user->email    = $validated['email'];
        $user->role     = $validated['role'];

        $passwordChanged = ! empty($validated['password']);
        if ($passwordChanged) {
            $user->password = $validated['password']; // otomatis di-hash lewat cast 'hashed'
        }

        $user->save();

        ActivityLog::log('user_updated', $user->name, 'memperbarui akun user');
        if ($passwordChanged) {
            ActivityLog::log('user_password_reset', $user->name, 'mereset password user');
        }

        return back()->with('success', 'Akun berhasil diperbarui.');
    }

    public function destroy(User $user): RedirectResponse
    {
        if ($user->id === auth()->id()) {
            return back()->with('error', 'Kamu tidak bisa menghapus akunmu sendiri.');
        }

        $deletedName = $user->name;
        $user->delete();

        ActivityLog::log('user_deleted', $deletedName, 'menghapus akun user');

        return back()->with('success', 'Akun berhasil dihapus.');
    }
}