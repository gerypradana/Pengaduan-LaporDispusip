<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\Report;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;

class SuperAdminController extends Controller
{
    /**
     * Dashboard Admin
     */
    public function dashboard()
    {
        // Statistik keseluruhan
        $stats = [
            'total_users' => User::where('role', 'user')->count(),
            'total_admins' => User::where('role', 'petugas')->count(),
            'total_reports' => Report::count(),
            'reports_baru' => Report::where('status', 'baru')->count(),
            'reports_diproses' => Report::where('status', 'diproses')->count(),
            'reports_selesai' => Report::where('status', 'selesai')->count(),
        ];

        // Laporan terbaru
        $latestReports = Report::with('user')->latest()->take(5)->get();

        // User terbaru
        $latestUsers = User::where('role', 'user')->latest()->take(5)->get();

        return view('superadmin.dashboard', compact('stats', 'latestReports', 'latestUsers'));
    }

    // ==================== MANAJEMEN USER ====================

    /**
     * Tampilkan semua user
     */
    public function users(Request $request)
    {
        $query = User::query();

        // Filter berdasarkan role
        if ($request->has('role') && $request->role != '') {
            $query->where('role', $request->role);
        }

        // Search berdasarkan nama atau NIK
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('nik', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        $users = $query->latest()->paginate(15);

        return view('superadmin.users.index', compact('users'));
    }

    /**
     * Tampilkan form tambah user/admin
     */
    public function createUser()
    {
        return view('superadmin.users.create');
    }

    /**
     * Simpan user/admin baru
     */
    public function storeUser(Request $request)
    {
        $validated = $request->validate([
            'nik' => ['required', 'string', 'size:16', 'unique:users', 'regex:/^[0-9]+$/'],
            'name' => ['required', 'string', 'max:255'],
            'email' => ['nullable', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'role' => ['required', 'in:user,petugas,admin'],
        ], [
            'nik.required' => 'NIK wajib diisi',
            'nik.size' => 'NIK harus 16 digit',
            'nik.unique' => 'NIK sudah terdaftar',
            'name.required' => 'Nama wajib diisi',
            'password.required' => 'Password wajib diisi',
            'role.required' => 'Role wajib dipilih',
        ]);

        User::create([
            'nik' => $validated['nik'],
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => $validated['role'],
            'email_verified_at' => now(),
        ]);

        return redirect()
            ->route('superadmin.users')
            ->with('success', 'User berhasil ditambahkan!');
    }

    /**
     * Tampilkan detail user
     */
    public function showUser(User $user)
    {
        // Load laporan user jika role = user
        if ($user->isUser()) {
            $user->load(['reports' => function($query) {
                $query->latest()->take(10);
            }]);
        }

        return view('superadmin.users.show', compact('user'));
    }

    /**
     * Tampilkan form edit user
     */
    public function editUser(User $user)
    {
        return view('superadmin.users.edit', compact('user'));
    }

    /**
     * Update data user
     */
    public function updateUser(Request $request, User $user)
    {
        $validated = $request->validate([
            'nik' => ['required', 'string', 'size:16', 'unique:users,nik,'.$user->id, 'regex:/^[0-9]+$/'],
            'name' => ['required', 'string', 'max:255'],
            'email' => ['nullable', 'string', 'email', 'max:255', 'unique:users,email,'.$user->id],
            'role' => ['required', 'in:user,petugas,admin'],
            'password' => ['nullable', 'confirmed', Rules\Password::defaults()],
        ], [
            'nik.required' => 'NIK wajib diisi',
            'nik.size' => 'NIK harus 16 digit',
            'name.required' => 'Nama wajib diisi',
            'role.required' => 'Role wajib dipilih',
        ]);

        // Update data
        $user->nik = $validated['nik'];
        $user->name = $validated['name'];
        $user->email = $validated['email'];
        $user->role = $validated['role'];

        // Update password jika diisi
        if ($request->filled('password')) {
            $user->password = Hash::make($validated['password']);
        }

        $user->save();

        return redirect()
            ->route('superadmin.users.show', $user)
            ->with('success', 'Data user berhasil diperbarui!');
    }

    /**
     * Hapus user
     */
    public function destroyUser(User $user)
    {
        // Cegah hapus diri sendiri
        if ($user->id === auth()->id()) {
            return redirect()
                ->back()
                ->with('error', 'Anda tidak dapat menghapus akun sendiri!');
        }

        // Hapus semua laporan user jika ada
        if ($user->isUser()) {
            foreach ($user->reports as $report) {
                if ($report->bukti_foto && \Storage::disk('public')->exists($report->bukti_foto)) {
                    \Storage::disk('public')->delete($report->bukti_foto);
                }
            }
        }

        $user->delete();

        return redirect()
            ->route('superadmin.users')
            ->with('success', 'User berhasil dihapus!');
    }

    // ==================== MANAJEMEN LAPORAN ====================

    /**
     * Tampilkan semua laporan (sama seperti admin tapi dengan akses penuh)
     */
    public function reports(Request $request)
    {
        $query = Report::with(['user', 'admin'])->latest();

        // Filter status
        if ($request->has('status') && $request->status != '') {
            $query->where('status', $request->status);
        }

        // Search
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('judul', 'like', "%{$search}%")
                  ->orWhere('lokasi', 'like', "%{$search}%");
            });
        }

        $reports = $query->paginate(15);

        $stats = [
            'total' => Report::count(),
            'baru' => Report::where('status', 'baru')->count(),
            'diproses' => Report::where('status', 'diproses')->count(),
            'selesai' => Report::where('status', 'selesai')->count(),
        ];

        return view('superadmin.reports.index', compact('reports', 'stats'));
    }

    /**
     * Tampilkan detail laporan
     */
    public function showReport(Report $report)
    {
        $report->load(['user', 'admin']);
        return view('superadmin.reports.show', compact('report'));
    }

    /**
     * Hapus laporan
     */
    public function destroyReport(Report $report)
    {
        if ($report->bukti_foto && \Storage::disk('public')->exists($report->bukti_foto)) {
            \Storage::disk('public')->delete($report->bukti_foto);
        }

        $report->delete();

        return redirect()
            ->route('superadmin.reports')
            ->with('success', 'Laporan berhasil dihapus!');
    }
}