@extends('layouts.admin')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')
@section('breadcrumb', 'CRMKita › Dashboard')

@section('content')
<div style="display:grid; grid-template-columns:repeat(4,1fr); gap:16px; margin-bottom:24px;">
    {{-- Stat Cards --}}
    <div class="stat-card">
        <div class="stat-card-icon" style="background:#dbeafe;">📋</div>
        <div class="stat-card-value">{{ number_format($stats['total_clients']) }}</div>
        <div class="stat-card-label">Total Klien</div>
        <div class="stat-card-change neutral">{{ $stats['active_clients'] }} aktif</div>
    </div>
    <div class="stat-card">
        <div class="stat-card-icon" style="background:#dcfce7;">📁</div>
        <div class="stat-card-value">{{ number_format($stats['total_projects']) }}</div>
        <div class="stat-card-label">Total Projek</div>
        <div class="stat-card-change up">{{ $stats['active_projects'] }} berjalan</div>
    </div>
    <div class="stat-card">
        <div class="stat-card-icon" style="background:#fef9c3;">🧾</div>
        <div class="stat-card-value">{{ number_format($stats['total_invoices']) }}</div>
        <div class="stat-card-label">Total Invoice</div>
        <div class="stat-card-change" style="color:{{ $stats['overdue_invoices'] > 0 ? '#ef4444' : '#10b981' }}">
            {{ $stats['overdue_invoices'] }} jatuh tempo
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-card-icon" style="background:#f0fdf4;">💰</div>
        <div class="stat-card-value" style="font-size:20px;">Rp {{ number_format($stats['total_revenue'], 0, ',', '.') }}</div>
        <div class="stat-card-label">Total Revenue</div>
        <div class="stat-card-change up">+Rp {{ number_format($stats['this_month_revenue'], 0, ',', '.') }} bulan ini</div>
    </div>
</div>

<div style="display:grid; grid-template-columns:2fr 1fr; gap:20px; margin-bottom:20px;">
    {{-- Revenue Chart --}}
    <div class="card">
        <div class="card-header">
            <div class="card-title">📈 Revenue 6 Bulan Terakhir</div>
            <span class="badge badge-green">Lunas</span>
        </div>
        <div class="card-body">
            <canvas id="revenueChart" style="height:260px;"></canvas>
        </div>
    </div>

    {{-- Project Status Donut --}}
    <div class="card">
        <div class="card-header">
            <div class="card-title">📊 Status Projek</div>
        </div>
        <div class="card-body" style="display:flex; flex-direction:column; align-items:center;">
            <canvas id="projectChart" style="max-width:200px; max-height:200px;"></canvas>
            <div style="margin-top:16px; width:100%;">
                @foreach([
                    ['label'=>'Menunggu','key'=>'pending','color'=>'#f59e0b'],
                    ['label'=>'Berjalan','key'=>'in_progress','color'=>'#3b82f6'],
                    ['label'=>'Revisi','key'=>'revision','color'=>'#8b5cf6'],
                    ['label'=>'Selesai','key'=>'completed','color'=>'#10b981'],
                    ['label'=>'Batal','key'=>'cancelled','color'=>'#ef4444'],
                ] as $item)
                <div style="display:flex; justify-content:space-between; align-items:center; padding:4px 0; font-size:13px;">
                    <span style="display:flex; align-items:center; gap:6px; color:#374151;">
                        <span style="width:10px;height:10px;border-radius:50%;background:{{ $item['color'] }};display:inline-block;"></span>
                        {{ $item['label'] }}
                    </span>
                    <strong>{{ $projectStats[$item['key']] }}</strong>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</div>

<div style="display:grid; grid-template-columns:1fr 1fr; gap:20px; margin-bottom:20px;">
    {{-- Recent Invoices --}}
    <div class="card">
        <div class="card-header">
            <div class="card-title">🧾 Invoice Terbaru</div>
            <a href="{{ route('admin.invoices.index') }}" class="btn btn-ghost btn-xs">Lihat Semua</a>
        </div>
        <div class="card-body" style="padding:0;">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Nomor</th>
                        <th>Klien</th>
                        <th>Total</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($recentInvoices as $inv)
                    <tr>
                        <td><a href="{{ route('admin.invoices.show', $inv) }}" style="color:#3b82f6; font-weight:600; text-decoration:none; font-size:13px;">{{ $inv->invoice_number }}</a></td>
                        <td style="font-size:13px;">{{ $inv->client->name ?? '-' }}</td>
                        <td style="font-size:13px; font-weight:600;">Rp {{ number_format($inv->total, 0, ',', '.') }}</td>
                        <td>
                            @php $colors = ['paid'=>'green','dp_paid'=>'blue','sent'=>'purple','overdue'=>'red','cancelled'=>'gray','draft'=>'gray','partial'=>'yellow'] @endphp
                            <span class="badge badge-{{ $colors[$inv->status] ?? 'gray' }}">{{ $inv->status_label }}</span>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="4" style="text-align:center; color:#94a3b8; padding:24px;">Belum ada invoice</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Upcoming Deadlines --}}
    <div class="card">
        <div class="card-header">
            <div class="card-title">⏰ Deadline Mendatang</div>
            <a href="{{ route('admin.projects.index') }}" class="btn btn-ghost btn-xs">Lihat Semua</a>
        </div>
        <div class="card-body">
            @forelse($upcomingDeadlines as $proj)
            <div style="display:flex; align-items:center; gap:12px; padding:10px 0; border-bottom:1px solid #f1f5f9;">
                <div style="width:42px;height:42px;border-radius:10px;background:#dbeafe;display:flex;align-items:center;justify-content:center;font-size:18px;flex-shrink:0;">📁</div>
                <div style="flex:1; overflow:hidden;">
                    <div style="font-size:13px;font-weight:600;color:#0f172a;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">{{ $proj->name }}</div>
                    <div style="font-size:12px;color:#64748b;">{{ $proj->client->name ?? '-' }}</div>
                </div>
                <div style="text-align:right; flex-shrink:0;">
                    <div style="font-size:13px;font-weight:700;color:{{ $proj->deadline->diffInDays(now()) <= 3 ? '#ef4444' : '#0f172a' }};">
                        {{ $proj->deadline->format('d M Y') }}
                    </div>
                    <div style="font-size:11px;color:#94a3b8;">{{ $proj->deadline->diffForHumans() }}</div>
                </div>
            </div>
            @empty
            <div style="text-align:center; color:#94a3b8; padding:32px 0;">
                <div style="font-size:32px; margin-bottom:8px;">🎉</div>
                <div style="font-size:14px;">Tidak ada deadline mendatang</div>
            </div>
            @endforelse
        </div>
    </div>
</div>

<div style="display:grid; grid-template-columns:1fr 1fr; gap:20px;">
    {{-- Recent Activities --}}
    <div class="card">
        <div class="card-header">
            <div class="card-title">🕐 Aktivitas Terbaru</div>
        </div>
        <div class="card-body">
            @forelse($activities as $act)
            <div style="display:flex; gap:12px; padding:8px 0; border-bottom:1px solid #f1f5f9; align-items:flex-start;">
                <div style="width:32px;height:32px;border-radius:8px;background:#f1f5f9;display:flex;align-items:center;justify-content:center;font-size:15px;flex-shrink:0;">
                    {{ $act->icon }}
                </div>
                <div style="flex:1;">
                    <div style="font-size:13px;font-weight:600;color:#0f172a;">{{ $act->title }}</div>
                    @if($act->description)
                    <div style="font-size:12px;color:#64748b;">{{ $act->description }}</div>
                    @endif
                    <div style="font-size:11px;color:#94a3b8;margin-top:2px;">{{ $act->created_at->diffForHumans() }} · {{ $act->user->name ?? 'System' }}</div>
                </div>
            </div>
            @empty
            <div style="text-align:center; color:#94a3b8; padding:24px 0; font-size:14px;">Belum ada aktivitas</div>
            @endforelse
        </div>
    </div>

    {{-- Pinned Notes --}}
    <div class="card">
        <div class="card-header">
            <div class="card-title">📌 Catatan Disematkan</div>
            <a href="{{ route('admin.notes.index') }}" class="btn btn-ghost btn-xs">+ Tambah</a>
        </div>
        <div class="card-body">
            @if($pinnedNotes->isEmpty())
            <div style="text-align:center; color:#94a3b8; padding:32px 0;">
                <div style="font-size:32px;margin-bottom:8px;">📝</div>
                <div style="font-size:14px;">Belum ada catatan disematkan</div>
                <a href="{{ route('admin.notes.index') }}" style="font-size:13px;color:#3b82f6;text-decoration:none;font-weight:600;">Buat catatan →</a>
            </div>
            @else
            <div style="display:grid; grid-template-columns:1fr 1fr; gap:12px;">
                @foreach($pinnedNotes as $note)
                <div style="background:#f8fafc;border-radius:12px;padding:14px;border-left:4px solid {{ $note->color ?? '#3b82f6' }};">
                    <div style="font-size:13px;font-weight:700;color:#0f172a;margin-bottom:4px;">{{ $note->title }}</div>
                    <div style="font-size:12px;color:#64748b;overflow:hidden;display:-webkit-box;-webkit-line-clamp:3;-webkit-box-orient:vertical;">
                        {!! strip_tags($note->content) !!}
                    </div>
                </div>
                @endforeach
            </div>
            @endif
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
// Revenue Chart
const revenueCtx = document.getElementById('revenueChart').getContext('2d');
new Chart(revenueCtx, {
    type: 'bar',
    data: {
        labels: {!! json_encode(collect($monthlyRevenue)->pluck('month')) !!},
        datasets: [{
            label: 'Revenue (Rp)',
            data: {!! json_encode(collect($monthlyRevenue)->pluck('revenue')) !!},
            backgroundColor: 'rgba(59,130,246,0.15)',
            borderColor: '#3b82f6',
            borderWidth: 2,
            borderRadius: 8,
            borderSkipped: false,
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: { legend: { display: false } },
        scales: {
            y: {
                beginAtZero: true,
                grid: { color: '#f1f5f9' },
                ticks: {
                    callback: v => 'Rp ' + (v >= 1000000 ? (v/1000000).toFixed(1)+'M' : v.toLocaleString('id'))
                }
            },
            x: { grid: { display: false } }
        }
    }
});

// Project Donut Chart
const projCtx = document.getElementById('projectChart').getContext('2d');
new Chart(projCtx, {
    type: 'doughnut',
    data: {
        labels: ['Menunggu', 'Berjalan', 'Revisi', 'Selesai', 'Batal'],
        datasets: [{
            data: [
                {{ $projectStats['pending'] }},
                {{ $projectStats['in_progress'] }},
                {{ $projectStats['revision'] }},
                {{ $projectStats['completed'] }},
                {{ $projectStats['cancelled'] }},
            ],
            backgroundColor: ['#f59e0b','#3b82f6','#8b5cf6','#10b981','#ef4444'],
            borderWidth: 0,
            hoverOffset: 6,
        }]
    },
    options: {
        responsive: true,
        cutout: '72%',
        plugins: {
            legend: { display: false },
            tooltip: {
                callbacks: {
                    label: ctx => ` ${ctx.label}: ${ctx.parsed} projek`
                }
            }
        }
    }
});
</script>
@endpush
