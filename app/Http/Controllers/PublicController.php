<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Education;
use App\Models\Report;
use Illuminate\Http\Request;

class PublicController extends Controller
{
    public function index()
    {
        $stats = [
            'total_reports' => Report::count(),
            'verified_blacklist' => Report::where('status', 'verified')->count(),
            'pending_reports' => Report::where('status', 'pending')->count(),
            'total_loss' => Report::where('status', 'verified')->sum('loss_amount'),
        ];

        $recentBlacklist = Report::with('category')
            ->where('status', 'verified')
            ->latest('verified_at')
            ->take(6)
            ->get();

        $categories = Category::withCount(['reports' => function ($q) {
            $q->where('status', 'verified');
        }])->get();

        $educations = Education::latest()->take(3)->get();

        return view('public.home', compact('stats', 'recentBlacklist', 'categories', 'educations'));
    }

    public function checkAccount(Request $request)
    {
        $query = trim($request->input('q', ''));
        $results = collect();
        $pendingCount = 0;

        if ($query !== '') {
            $cleanQuery = preg_replace('/\s+/', '', $query);
            $results = Report::with('category')
                ->where('status', 'verified')
                ->where(function ($q) use ($query, $cleanQuery) {
                    $q->where('account_number', 'LIKE', "%{$cleanQuery}%")
                      ->orWhere('reported_name', 'LIKE', "%{$query}%");
                })
                ->latest('verified_at')
                ->get();

            $pendingCount = Report::where('status', 'pending')
                ->where('account_number', 'LIKE', "%{$cleanQuery}%")
                ->count();
        }

        return view('public.check', compact('query', 'results', 'pendingCount'));
    }

    public function scamList(Request $request)
    {
        $categories = Category::all();
        $reports = Report::with('category')
            ->where('status', 'verified')
            ->when($request->category_id, function ($q) use ($request) {
                $q->where('category_id', $request->category_id);
            })
            ->when($request->search, function ($q) use ($request) {
                $s = $request->search;
                $q->where(function ($sub) use ($s) {
                    $sub->where('account_number', 'LIKE', "%{$s}%")
                        ->orWhere('reported_name', 'LIKE', "%{$s}%")
                        ->orWhere('provider_name', 'LIKE', "%{$s}%");
                });
            })
            ->latest('verified_at')
            ->paginate(10)
            ->withQueryString();

        return view('public.scam_list', compact('reports', 'categories'));
    }

    public function education(Request $request)
    {
        $educations = Education::with('author')
            ->when($request->search, function ($q) use ($request) {
                $q->where('title', 'LIKE', "%{$request->search}%")
                  ->orWhere('summary', 'LIKE', "%{$request->search}%");
            })
            ->latest()
            ->paginate(6);

        return view('public.education', compact('educations'));
    }

    public function educationDetail($slug)
    {
        $article = Education::with('author')->where('slug', $slug)->firstOrFail();
        $others = Education::where('id', '!=', $article->id)->latest()->take(3)->get();
        return view('public.education_detail', compact('article', 'others'));
    }

    public function terms()
    {
        return view('public.terms');
    }
}
