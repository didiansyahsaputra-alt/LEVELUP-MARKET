<?php

namespace App\Http\Controllers;

use App\Models\{User, Product, Order, SecurityLog};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminController extends Controller
{
    public function index()
    {
        $stats = [
            'Pengguna' => User::count(),
            'Listing' => Product::count(),
            'Pesanan' => Order::count()
        ];

        $users = User::latest()->get();
        $logs = SecurityLog::latest()->limit(30)->get();

        return view('admin.index', compact('stats', 'users', 'logs'));
    }

    public function role(Request $request, User $user)
    {
        abort_if((int) $user->id === (int) $request->user()->id, 403);

        $validated = $request->validate([
            'role' => 'required|in:buyer,seller,super_admin'
        ]);

        $oldRole = $user->role;
        $newRole = $validated['role'];

        if ($oldRole === $newRole) {
            return back()->with('success', 'Role pengguna tidak berubah.');
        }

        DB::transaction(function () use ($user, $request, $oldRole, $newRole) {

            if (
                $oldRole === 'super_admin' &&
                $newRole !== 'super_admin'
            ) {
                $adminCount = User::where('role', 'super_admin')
                    ->lockForUpdate()
                    ->count();

                abort_if($adminCount <= 1, 403,
                    'Super admin terakhir tidak dapat dihapus hak aksesnya.');
            }

            $user->forceFill([
    'role' => $newRole
])->save();

            SecurityLog::create([
                'user_id' => $request->user()->id,
                'event' => 'role_changed',
                'ip_address' => $request->ip(),
                'details' => 'Role user ' . $user->id .
                    ' diubah dari ' . $oldRole . ' menjadi ' . $newRole
            ]);
        });

        return back()->with('success', 'Role berhasil diperbarui.');
    }
}

