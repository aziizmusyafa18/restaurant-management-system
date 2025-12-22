<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    public function index()
    {
        $users = User::latest()->get();
        return view('users.index', compact('users'));
    }

    public function create()
    {
        return view('users.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => [
                'required',
                'email',
                'unique:users,email',
                function ($attribute, $value, $fail) use ($request) {
                    $role = $request->input('role');
                    $domain = substr(strrchr($value, "@"), 1);

                    if ($role === 'admin' && $domain !== 'adminresto.com') {
                        $fail('Email admin harus menggunakan domain @adminresto.com');
                    }

                    if ($role === 'kasir' && $domain !== 'cashierman.com') {
                        $fail('Email kasir harus menggunakan domain @cashierman.com');
                    }
                },
            ],
            'password' => 'required|string|min:6|confirmed',
            'role' => 'required|in:admin,kasir',
        ]);

        $validated['password'] = Hash::make($validated['password']);

        User::create($validated);

        return redirect()->route('admin.users.index')
            ->with('success', 'User berhasil ditambahkan!');
    }

    public function show(User $user)
    {
        return view('users.show', compact('user'));
    }

    public function edit(User $user)
    {
        return view('users.edit', compact('user'));
    }

    public function update(Request $request, User $user)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => [
                'required',
                'email',
                Rule::unique('users')->ignore($user->id),
                function ($attribute, $value, $fail) use ($request) {
                    $role = $request->input('role');
                    $domain = substr(strrchr($value, "@"), 1);

                    if ($role === 'admin' && $domain !== 'adminresto.com') {
                        $fail('Email admin harus menggunakan domain @adminresto.com');
                    }

                    if ($role === 'kasir' && $domain !== 'cashierman.com') {
                        $fail('Email kasir harus menggunakan domain @cashierman.com');
                    }
                },
            ],
            'password' => 'nullable|string|min:6|confirmed',
            'role' => 'required|in:admin,kasir',
        ]);

        if (!empty($validated['password'])) {
            $validated['password'] = Hash::make($validated['password']);
        } else {
            unset($validated['password']);
        }

        $user->update($validated);

        return redirect()->route('admin.users.index')
            ->with('success', 'User berhasil diperbarui!');
    }

    public function destroy(User $user)
    {
        // Prevent deleting own account
        if ($user->id === auth()->id()) {
            return back()->with('error', 'Tidak dapat menghapus akun Anda sendiri!');
        }

        $user->delete();

        return redirect()->route('admin.users.index')
            ->with('success', 'User berhasil dihapus!');
    }
}
