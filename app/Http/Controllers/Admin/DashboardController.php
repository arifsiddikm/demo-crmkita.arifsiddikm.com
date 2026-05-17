<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Client;
use App\Models\Project;
use App\Models\Invoice;
use App\Models\Activity;
use App\Models\Note;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        // Stats
        $stats = [
            'total_clients'       => Client::count(),
            'active_clients'      => Client::where('status', 'active')->count(),
            'total_projects'      => Project::count(),
            'active_projects'     => Project::whereIn('status', ['pending', 'in_progress', 'revision'])->count(),
            'completed_projects'  => Project::where('status', 'completed')->count(),
            'total_invoices'      => Invoice::count(),
            'paid_invoices'       => Invoice::where('status', 'paid')->count(),
            'overdue_invoices'    => Invoice::where('status', 'overdue')->count(),
            'total_revenue'       => Invoice::where('status', 'paid')->sum('total'),
            'pending_revenue'     => Invoice::whereIn('status', ['sent', 'dp_paid', 'partial'])->sum('remaining'),
            'this_month_revenue'  => Invoice::where('status', 'paid')
                                        ->whereMonth('paid_date', now()->month)
                                        ->whereYear('paid_date', now()->year)
                                        ->sum('total'),
        ];

        // Monthly revenue chart (last 6 months)
        $monthlyRevenue = [];
        for ($i = 5; $i >= 0; $i--) {
            $date = now()->subMonths($i);
            $monthlyRevenue[] = [
                'month'   => $date->format('M Y'),
                'revenue' => Invoice::where('status', 'paid')
                                ->whereMonth('paid_date', $date->month)
                                ->whereYear('paid_date', $date->year)
                                ->sum('total'),
            ];
        }

        // Project status chart
        $projectStats = [
            'pending'     => Project::where('status', 'pending')->count(),
            'in_progress' => Project::where('status', 'in_progress')->count(),
            'revision'    => Project::where('status', 'revision')->count(),
            'completed'   => Project::where('status', 'completed')->count(),
            'cancelled'   => Project::where('status', 'cancelled')->count(),
        ];

        // Invoice status chart
        $invoiceStats = [
            'draft'    => Invoice::where('status', 'draft')->count(),
            'sent'     => Invoice::where('status', 'sent')->count(),
            'dp_paid'  => Invoice::where('status', 'dp_paid')->count(),
            'paid'     => Invoice::where('status', 'paid')->count(),
            'overdue'  => Invoice::where('status', 'overdue')->count(),
        ];

        // Recent activities
        $activities = Activity::with('user')->latest()->take(10)->get();

        // Recent invoices
        $recentInvoices = Invoice::with('client')->latest()->take(5)->get();

        // Upcoming deadlines
        $upcomingDeadlines = Project::with('client')
            ->whereIn('status', ['pending', 'in_progress'])
            ->whereNotNull('deadline')
            ->where('deadline', '>=', now())
            ->orderBy('deadline')
            ->take(5)
            ->get();

        // Pinned notes
        $pinnedNotes = Note::where('created_by', $user->id)
            ->where('is_pinned', true)
            ->latest()
            ->take(4)
            ->get();

        return view('admin.dashboard.index', compact(
            'stats', 'monthlyRevenue', 'projectStats', 'invoiceStats',
            'activities', 'recentInvoices', 'upcomingDeadlines', 'pinnedNotes'
        ));
    }
}
