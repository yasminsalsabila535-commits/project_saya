<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Education;
use App\Models\Report;
use App\Models\User;
use App\Services\ActivityLogger;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class AdminController extends Controller
{
    public function dashboard()
    {
        $stats = [
            'total_reports' => Report::count(),
            'pending_reports' => Report::where('status', 'pending')->count(),
            'verified_reports' => Report::where('status', 'verified')->count(),
            'rejected_reports' => Report::where('status', 'rejected')->count(),
            'total_users' => User::where('role', 'pelapor')->count(),
            'total_admins' => User::whereIn('role', ['admin', 'super_admin'])->count(),
            'total_loss' => Report::where('status', 'verified')->sum('loss_amount'),
        ];

        $categoryChart = Category::withCount('reports')->get();
        $latestPending = Report::with(['user', 'category'])
            ->where('status', 'pending')
            ->latest()
            ->take(5)
            ->get();

        return view('admin.dashboard', compact('stats', 'categoryChart', 'latestPending'));
    }

    // --- VERIFIKASI LAPORAN ---
    public function reports(Request $request)
    {
        $reports = Report::with(['user', 'category', 'verifier'])
            ->when($request->status, fn($q) => $q->where('status', $request->status))
            ->when($request->search, function ($q) use ($request) {
                $s = $request->search;
                $q->where(function ($sub) use ($s) {
                    $sub->where('ticket_code', 'LIKE', "%{$s}%")
                        ->orWhere('account_number', 'LIKE', "%{$s}%")
                        ->orWhere('reported_name', 'LIKE', "%{$s}%");
                });
            })
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('admin.reports.index', compact('reports'));
    }

    public function showReport(Report $report)
    {
        $report->load(['user', 'category', 'verifier']);
        return view('admin.reports.show', compact('report'));
    }

    public function verifyReport(Request $request, Report $report)
    {
        $request->validate([
            'status' => 'required|in:verified,rejected,pending',
            'admin_note' => 'required|string|min:5',
        ], [
            'admin_note.required' => 'Catatan keputusan verifikasi wajib diisi.',
        ]);

        $report->update([
            'status' => $request->status,
            'admin_note' => $request->admin_note,
            'verified_by' => Auth::id(),
            'verified_at' => now(),
        ]);

        $msg = $request->status === 'verified'
            ? 'Laporan disetujui & nomor terlapor resmi masuk ke Daftar Blacklist Publik.'
            : 'Status laporan telah diperbarui.';

        return redirect()->route('admin.reports.index')->with('success', $msg);
    }

    public function deleteReport(Report $report)
    {
        if ($report->evidence_file) {
            Storage::disk('public')->delete($report->evidence_file);
        }
        $report->delete();
        return back()->with('success', 'Data laporan berhasil dihapus permanen.');
    }

    // --- KELOLA KATEGORI (CRUD) ---
    public function categories()
    {
        $categories = Category::withCount('reports')->latest()->get();
        return view('admin.categories.index', compact('categories'));
    }

    public function storeCategory(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:categories,name',
            'icon' => 'nullable|string|max:100',
            'description' => 'nullable|string',
        ]);

        Category::create([
            'name' => $request->name,
            'slug' => Str::slug($request->name) . '-' . Str::lower(Str::random(3)),
            'icon' => $request->icon ?: 'bi-shield-exclamation',
            'description' => $request->description,
        ]);

        return back()->with('success', 'Kategori penipuan baru berhasil ditambahkan.');
    }

    public function updateCategory(Request $request, Category $category)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:categories,name,' . $category->id,
            'icon' => 'nullable|string|max:100',
            'description' => 'nullable|string',
        ]);

        $category->update([
            'name' => $request->name,
            'icon' => $request->icon ?: 'bi-shield-exclamation',
            'description' => $request->description,
        ]);

        return back()->with('success', 'Kategori berhasil diperbarui.');
    }

    public function destroyCategory(Category $category)
    {
        if ($category->reports()->count() > 0) {
            return back()->with('error', 'Kategori tidak dapat dihapus karena masih memiliki data laporan terkait.');
        }
        $category->delete();
        return back()->with('success', 'Kategori berhasil dihapus.');
    }

    // --- KELOLA EDUKASI & TIPS (CRUD) ---
    public function educations()
    {
        $educations = Education::with('author')->latest()->paginate(10);
        return view('admin.educations.index', compact('educations'));
    }

    public function storeEducation(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'badge' => 'required|string|max:50',
            'summary' => 'required|string|max:500',
            'content' => 'required|string',
        ]);

        Education::create([
            'title' => $request->title,
            'slug' => Str::slug($request->title) . '-' . Str::lower(Str::random(4)),
            'badge' => $request->badge,
            'summary' => $request->summary,
            'content' => $request->content,
            'author_id' => Auth::id(),
        ]);

        return back()->with('success', 'Artikel edukasi & tips berhasil diterbitkan.');
    }

    public function updateEducation(Request $request, Education $education)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'badge' => 'required|string|max:50',
            'summary' => 'required|string|max:500',
            'content' => 'required|string',
        ]);

        $education->update($request->only('title', 'badge', 'summary', 'content'));

        return back()->with('success', 'Artikel edukasi berhasil diperbarui.');
    }

    public function destroyEducation(Education $education)
    {
        $education->delete();
        return back()->with('success', 'Artikel edukasi berhasil dihapus.');
    }

    // --- BLACKLIST & EKSPOR DATA ---
    public function blacklist(Request $request)
    {
        $categories = Category::all();
        $blacklists = Report::with(['category', 'verifier'])
            ->where('status', 'verified')
            ->when($request->category_id, fn($q) => $q->where('category_id', $request->category_id))
            ->when($request->search, function ($q) use ($request) {
                $s = $request->search;
                $q->where(function ($sub) use ($s) {
                    $sub->where('account_number', 'LIKE', "%{$s}%")
                        ->orWhere('reported_name', 'LIKE', "%{$s}%");
                });
            })
            ->latest('verified_at')
            ->paginate(15)
            ->withQueryString();

        return view('admin.blacklist.index', compact('blacklists', 'categories'));
    }

    public function exportBlacklistCsv(Request $request)
    {
        $reports = Report::with(['category', 'verifier'])
            ->where('status', 'verified')
            ->when($request->category_id, fn($q) => $q->where('category_id', $request->category_id))
            ->latest('verified_at')
            ->get();

        $filename = 'blacklist-penipuan-' . date('Y-m-d-His') . '.csv';

        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ];

        $callback = function () use ($reports) {
            $file = fopen('php://output', 'w');
            // BOM agar Excel Windows membaca UTF-8 dengan sempurna
            fprintf($file, chr(0xEF) . chr(0xBB) . chr(0xBF));

            fputcsv($file, [
                'Kode Tiket',
                'Nama Terlapor / Toko',
                'Jenis Akun',
                'Bank / E-Wallet / Provider',
                'Nomor Rekening / HP',
                'Kategori Modus',
                'Total Kerugian (Rp)',
                'Tanggal Kejadian',
                'Tanggal Verifikasi',
                'Catatan Verifikator'
            ]);

            foreach ($reports as $r) {
                fputcsv($file, [
                    $r->ticket_code,
                    $r->reported_name,
                    strtoupper($r->account_type),
                    $r->provider_name,
                    "'" . $r->account_number, // tanda petik agar angka 0 di depan tidak hilang di Excel
                    $r->category->name ?? '-',
                    $r->loss_amount,
                    $r->incident_date->format('Y-m-d'),
                    $r->verified_at ? $r->verified_at->format('Y-m-d H:i') : '-',
                    $r->admin_note,
                ]);
            }
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    // --- KELOLA PENGGUNA, SESI LOGIN & ACTIVITY LOG (KHUSUS SUPER ADMIN) ---
    public function users(Request $request)
    {
        $users = User::withCount('reports')
            ->when($request->role, fn($q) => $q->where('role', $request->role))
            ->when($request->search, function ($q) use ($request) {
                $q->where('name', 'LIKE', "%{$request->search}%")
                  ->orWhere('email', 'LIKE', "%{$request->search}%");
            })
            ->latest()
            ->paginate(15);

        $activeSessions = DB::table('user_sessions')
            ->join('users', 'user_sessions.user_id', '=', 'users.id')
            ->select(
                'user_sessions.id',
                'user_sessions.user_id',
                'user_sessions.session_id',
                'user_sessions.ip_address',
                'user_sessions.user_agent',
                'user_sessions.last_activity_at',
                'user_sessions.is_revoked',
                'users.name',
                'users.email',
                'users.role',
                'users.is_active'
            )
            ->orderByDesc('user_sessions.last_activity_at')
            ->limit(30)
            ->get();

        return view('admin.users.index', compact('users', 'activeSessions'));
    }

    public function storeUser(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'phone' => 'nullable|string|max:25',
            'role' => 'required|in:pelapor,admin,super_admin',
            'password' => 'required|string|min:8',
        ]);

        $newUser = User::create([
            'name' => $request->name,
            'email' => strtolower(trim($request->email)),
            'phone' => $request->phone,
            'role' => $request->role,
            'is_active' => true,
            'agreed_terms_at' => now(),
            'password' => Hash::make($request->password),
        ]);

        ActivityLogger::log('user_created', "Super Admin membuat akun {$newUser->email} dengan role {$newUser->role}.", Auth::user(), $request, 'User', $newUser->id);

        return back()->with('success', 'Akun pengguna baru berhasil dibuat.');
    }

    public function updateUser(Request $request, User $user)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'phone' => 'nullable|string|max:25',
            'role' => 'required|in:pelapor,admin,super_admin',
            'is_active' => 'required|boolean',
            'password' => 'nullable|string|min:8',
        ]);

        $data = [
            'name' => $request->name,
            'email' => strtolower(trim($request->email)),
            'phone' => $request->phone,
            'role' => $user->id === Auth::id() ? $user->role : $request->role,
            'is_active' => $user->id === Auth::id() ? true : (bool) $request->is_active,
        ];

        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $user->update($data);

        if (! $user->is_active) {
            DB::table('user_sessions')->where('user_id', $user->id)->update(['is_revoked' => true, 'updated_at' => now()]);
        }

        ActivityLogger::log('user_updated', "Super Admin memperbarui akun {$user->email}.", Auth::user(), $request, 'User', $user->id);

        return back()->with('success', 'Data pengguna berhasil diperbarui.');
    }

    public function toggleBlockUser(User $user)
    {
        if ($user->id === Auth::id() || $user->role === 'super_admin') {
            return back()->with('error', 'Akun Super Admin atau akun yang sedang dipakai tidak dapat diblokir.');
        }

        $nextStatus = ! (bool) $user->is_active;
        $user->update(['is_active' => $nextStatus]);

        if (! $nextStatus) {
            DB::table('user_sessions')
                ->where('user_id', $user->id)
                ->update(['is_revoked' => true, 'updated_at' => now()]);
            ActivityLogger::log('user_blocked', "Super Admin memblokir akun {$user->email} ({$user->role}) dan mencabut sesinya.", Auth::user(), request(), 'User', $user->id);
            return back()->with('success', "Akun {$user->email} berhasil diblokir dan seluruh sesinya dihentikan.");
        }

        ActivityLogger::log('user_unblocked', "Super Admin membuka blokir akun {$user->email} ({$user->role}).", Auth::user(), request(), 'User', $user->id);
        return back()->with('success', "Blokir akun {$user->email} berhasil dibuka.");
    }

    public function unlockUser(User $user)
    {
        $user->update([
            'failed_login_attempts' => 0,
            'locked_until' => null,
        ]);

        ActivityLogger::log('user_unlocked', "Super Admin membuka kunci login 5 menit untuk {$user->email}.", Auth::user(), request(), 'User', $user->id);

        return back()->with('success', 'Kunci login pengguna berhasil dibuka.');
    }

    public function destroyUser(User $user)
    {
        if ($user->id === Auth::id() || $user->role === 'super_admin') {
            return back()->with('error', 'Akun Super Admin atau akun yang sedang digunakan tidak dapat dihapus.');
        }

        $email = $user->email;
        $userId = $user->id;

        DB::table('user_sessions')->where('user_id', $userId)->delete();
        $user->delete();

        ActivityLogger::log('user_deleted', "Super Admin menghapus akun {$email}.", Auth::user(), request(), 'User', $userId);

        return back()->with('success', "Akun {$email} berhasil dihapus.");
    }

    public function revokeSession(int $sessionId)
    {
        $sessionRow = DB::table('user_sessions')->where('id', $sessionId)->first();
        if (! $sessionRow) {
            return back()->with('error', 'Data sesi tidak ditemukan.');
        }

        if ($sessionRow->session_id === session()->getId()) {
            return back()->with('error', 'Anda tidak dapat mencabut sesi aktif Anda sendiri dari panel ini.');
        }

        DB::table('user_sessions')
            ->where('id', $sessionId)
            ->update(['is_revoked' => true, 'updated_at' => now()]);

        ActivityLogger::log('session_revoked', "Super Admin mencabut sesi #{$sessionId} milik user_id {$sessionRow->user_id} (IP: {$sessionRow->ip_address}).", Auth::user(), request(), 'UserSession', $sessionId);

        return back()->with('success', 'Sesi login berhasil dicabut.');
    }

    public function activityLogs(Request $request)
    {
        $logs = DB::table('activity_logs')
            ->leftJoin('users', 'activity_logs.user_id', '=', 'users.id')
            ->select('activity_logs.*', 'users.name as user_name', 'users.email as user_email')
            ->when($request->action, fn($q) => $q->where('activity_logs.action', 'LIKE', "%{$request->action}%"))
            ->when($request->search, function ($q) use ($request) {
                $s = $request->search;
                $q->where(function ($sub) use ($s) {
                    $sub->where('activity_logs.description', 'LIKE', "%{$s}%")
                        ->orWhere('activity_logs.ip_address', 'LIKE', "%{$s}%")
                        ->orWhere('users.email', 'LIKE', "%{$s}%");
                });
            })
            ->orderByDesc('activity_logs.created_at')
            ->paginate(25);

        return view('admin.activity_logs.index', compact('logs'));
    }
}