<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;
use Spatie\Permission\Models\Role;

class UserController extends Controller
{
    // =====================================================
    // INDEX
    // =====================================================
    public function index()
    {
        $users = User::with('roles')
            ->latest()
            ->get()
            ->map(function ($user) {
                return [
                    'id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email,
                    'is_active' => $user->is_active,

                    /**
                     * ROLE SPATIE
                     */
                    'role' => $user->roles->first()?->name,

                    'created_at' => $user->created_at->format('d M Y'),
                ];
            });

        return Inertia::render('Admin/User/Index', [
            'users' => $users,

            /**
             * LIST ROLE
             */
            'roles' => Role::all(),
        ]);
    }

    // =====================================================
    // CREATE
    // =====================================================
    public function create()
    {
        return Inertia::render('Admin/User/Create', [
            'roles' => Role::all(),
        ]);
    }

    // =====================================================
    // STORE
    // =====================================================
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',

            'email' => 'required|email|unique:users,email',

            'password' => 'required|min:6',

            /**
             * ROLE SPATIE
             */
            'role' => 'required|exists:roles,name',
        ]);

        /**
         * CREATE USER
         */
        $user = User::create([
            'name' => $request->name,

            'email' => $request->email,

            'password' => Hash::make($request->password),

            'is_active' => true,
        ]);

        /**
         * ASSIGN ROLE
         */
        $user->assignRole($request->role);

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'User berhasil ditambahkan');
    }

    // =====================================================
    // EDIT
    // =====================================================
    public function edit(User $user)
    {
        $user->load('roles');

        return Inertia::render('Admin/User/Edit', [

            'user' => [
                'id' => $user->id,

                'name' => $user->name,

                'email' => $user->email,

                'is_active' => $user->is_active,

                /**
                 * ROLE SPATIE
                 */
                'role' => $user->roles->first()?->name,
            ],

            'roles' => Role::all(),
        ]);
    }

    // =====================================================
    // UPDATE
    // =====================================================
    public function update(Request $request, User $user)
    {
        $request->validate([
            'name' => 'required|string|max:255',

            'email' => 'required|email|unique:users,email,' . $user->id,

            /**
             * ROLE SPATIE
             */
            'role' => 'required|exists:roles,name',

            'password' => 'nullable|min:6',
        ]);

        $data = [
            'name' => $request->name,

            'email' => $request->email,

            'is_active' => $request->is_active ?? true,
        ];

        /**
         * UPDATE PASSWORD
         */
        if (!empty($request->password)) {
            $data['password'] = Hash::make($request->password);
        }

        /**
         * UPDATE USER
         */
        $user->update($data);

        /**
         * SYNC ROLE SPATIE
         */
        $user->syncRoles([$request->role]);

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'User berhasil diupdate');
    }

    // =====================================================
    // DELETE
    // =====================================================
    public function destroy(User $user)
    {
        /**
         * PREVENT SELF DELETE
         */
        if (Auth::id() === $user->id) {

            return back()->with(
                'error',
                'Anda tidak bisa menghapus akun sendiri'
            );
        }

        /**
         * CEK ROLE SUPERADMIN
         */
        if ($user->hasRole('superadmin')) {

            return back()->with(
                'error',
                'Superadmin tidak bisa dihapus'
            );
        }

        $user->delete();

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'User berhasil dihapus');
    }
}
