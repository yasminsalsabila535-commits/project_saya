<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Report;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class PelaporController extends Controller
{
    public function dashboard()
    {
        $user = Auth::user();
        $reports = Report::with('category')
            ->where('user_id', $user->id)
            ->latest()
            ->paginate(10);

        $summary = [
            'total' => Report::where('user_id', $user->id)->count(),
            'pending' => Report::where('user_id', $user->id)->where('status', 'pending')->count(),
            'verified' => Report::where('user_id', $user->id)->where('status', 'verified')->count(),
            'rejected' => Report::where('user_id', $user->id)->where('status', 'rejected')->count(),
        ];

        return view('pelapor.dashboard', compact('reports', 'summary'));
    }

    public function create()
    {
        $categories = Category::all();
        return view('pelapor.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'category_id' => 'required|exists:categories,id',
            'reported_name' => 'required|string|max:255',
            'account_type' => 'required|in:bank,ewallet,phone',
            'provider_name' => 'required|string|max:100',
            'account_number' => 'required|string|max:100',
            'loss_amount' => 'required|numeric|min:0',
            'incident_date' => 'required|date|before_or_equal:today',
            'chronology' => 'required|string|min:20',
            'evidence_file' => 'required|file|mimes:jpg,jpeg,png,pdf|max:4096',
            'confirm_truth' => 'accepted',
        ], [
            'evidence_file.required' => 'Bukti transaksi atau tangkapan layar chat wajib diunggah.',
            'evidence_file.mimes' => 'Format bukti harus JPG, JPEG, PNG, atau PDF (Maks 4MB).',
            'confirm_truth.accepted' => 'Anda harus menyatakan bahwa laporan ini benar sesuai fakta.',
        ]);

        $path = null;
        if ($request->hasFile('evidence_file')) {
            $path = $request->file('evidence_file')->store('evidences', 'public');
        }

        $ticketCode = 'RPT-' . date('Ymd') . '-' . strtoupper(Str::random(4));

        Report::create([
            'ticket_code' => $ticketCode,
            'user_id' => Auth::id(),
            'category_id' => $request->category_id,
            'reported_name' => $request->reported_name,
            'account_type' => $request->account_type,
            'provider_name' => strtoupper($request->provider_name),
            'account_number' => preg_replace('/\s+/', '', $request->account_number),
            'loss_amount' => $request->loss_amount,
            'incident_date' => $request->incident_date,
            'chronology' => $request->chronology,
            'evidence_file' => $path,
            'status' => 'pending',
        ]);

        return redirect()->route('pelapor.dashboard')
            ->with('success', "Laporan berhasil dikirim dengan Kode Tiket: {$ticketCode}. Tim Admin akan segera memverifikasi.");
    }

    public function show(Report $report)
    {
        if ($report->user_id !== Auth::id()) {
            abort(403);
        }
        $report->load(['category', 'verifier']);
        return view('pelapor.show', compact('report'));
    }

    public function edit(Report $report)
    {
        if ($report->user_id !== Auth::id() || $report->status !== 'pending') {
            return redirect()->route('pelapor.dashboard')
                ->with('error', 'Laporan yang sudah diverifikasi atau ditolak tidak dapat diubah.');
        }

        $categories = Category::all();
        return view('pelapor.edit', compact('report', 'categories'));
    }

    public function update(Request $request, Report $report)
    {
        if ($report->user_id !== Auth::id() || $report->status !== 'pending') {
            abort(403);
        }

        $request->validate([
            'category_id' => 'required|exists:categories,id',
            'reported_name' => 'required|string|max:255',
            'account_type' => 'required|in:bank,ewallet,phone',
            'provider_name' => 'required|string|max:100',
            'account_number' => 'required|string|max:100',
            'loss_amount' => 'required|numeric|min:0',
            'incident_date' => 'required|date|before_or_equal:today',
            'chronology' => 'required|string|min:20',
            'evidence_file' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:4096',
        ]);

        $path = $report->evidence_file;
        if ($request->hasFile('evidence_file')) {
            if ($path) {
                Storage::disk('public')->delete($path);
            }
            $path = $request->file('evidence_file')->store('evidences', 'public');
        }

        $report->update([
            'category_id' => $request->category_id,
            'reported_name' => $request->reported_name,
            'account_type' => $request->account_type,
            'provider_name' => strtoupper($request->provider_name),
            'account_number' => preg_replace('/\s+/', '', $request->account_number),
            'loss_amount' => $request->loss_amount,
            'incident_date' => $request->incident_date,
            'chronology' => $request->chronology,
            'evidence_file' => $path,
        ]);

        return redirect()->route('pelapor.dashboard')
            ->with('success', 'Data laporan berhasil diperbarui.');
    }

    public function destroy(Report $report)
    {
        if ($report->user_id !== Auth::id() || $report->status !== 'pending') {
            return back()->with('error', 'Hanya laporan berstatus Menunggu Verifikasi yang dapat dihapus.');
        }

        if ($report->evidence_file) {
            Storage::disk('public')->delete($report->evidence_file);
        }

        $report->delete();

        return redirect()->route('pelapor.dashboard')
            ->with('success', 'Laporan berhasil dibatalkan dan dihapus.');
    }
}
