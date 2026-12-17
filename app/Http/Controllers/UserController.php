<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    /**
     * Menampilkan daftar user.
     */
    public function index()
    {
        $users = User::orderByRaw("FIELD(role, 'admin', 'wali_kelas', 'guru')")->orderBy('name')->get();
        $availableMenus = User::AVAILABLE_MENUS;
        return view('users.index', compact('users', 'availableMenus'));
    }

    /**
     * Menampilkan form untuk membuat user baru.
     */
    public function create()
    {
        $availableMenus = User::AVAILABLE_MENUS;
        $defaultMenus = User::DEFAULT_NON_ADMIN_MENUS;
        return view('users.create', compact('availableMenus', 'defaultMenus'));
    }

    /**
     * Menyimpan user baru ke database.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8',
            'role' => 'required|in:admin,guru,wali_kelas',
            'menu_permissions' => 'nullable|array',
        ]);

        $permissions = $request->role === 'admin'
            ? null
            : array_values(array_intersect($request->input('menu_permissions', User::DEFAULT_NON_ADMIN_MENUS), array_keys(User::AVAILABLE_MENUS)));

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role,
            'menu_permissions' => $permissions,
        ]);

        return redirect()->route('users.index')->with('success', 'User berhasil ditambahkan.');
    }

    public function show(User $user)
    {
        //
    }

    /**
     * Menampilkan form untuk mengedit user.
     */
    public function edit(User $user)
    {
        $availableMenus = User::AVAILABLE_MENUS;
        return view('users.edit', compact('user', 'availableMenus'));
    }

    /**
     * Memperbarui data user.
     */
    public function update(Request $request, User $user)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $user->id,
            'role' => 'required|in:admin,guru,wali_kelas',
            'menu_permissions' => 'nullable|array',
        ]);

        $user->name = $request->name;
        $user->email = $request->email;
        $user->role = $request->role;

        if ($request->role === 'admin') {
            $user->menu_permissions = null;
        } else {
            $user->menu_permissions = array_values(array_intersect($request->input('menu_permissions', []), array_keys(User::AVAILABLE_MENUS)));
        }

        if ($request->filled('password')) {
            $request->validate(['password' => 'string|min:8']);
            $user->password = Hash::make($request->password);
        }

        $user->save();

        return redirect()->route('users.index')->with('success', 'User berhasil diperbarui.');
    }

    /**
     * Memperbarui hak akses menu (ON/OFF) untuk user tertentu dari modal /users.
     */
    public function updatePermissions(Request $request, User $user)
    {
        if ($user->role === 'admin') {
            return redirect()->route('users.index')->with('error', 'Admin Utama selalu memiliki akses penuh.');
        }

        $selected = array_values(array_intersect($request->input('menu_permissions', []), array_keys(User::AVAILABLE_MENUS)));
        $user->menu_permissions = $selected;
        $user->save();

        return redirect()->route('users.index')->with('success', "Hak akses menu untuk {$user->name} berhasil diperbarui.");
    }

    /**
     * Menghapus user.
     */
    public function destroy(User $user)
    {
        if (auth()->id() === $user->id) {
            return redirect()->route('users.index')->with('error', 'Anda tidak dapat menghapus akun Anda sendiri.');
        }

        $user->delete();
        return redirect()->route('users.index')->with('success', 'User berhasil dihapus.');
    }
}
