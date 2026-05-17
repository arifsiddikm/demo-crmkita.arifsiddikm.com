@extends('layouts.admin')
@section('title', $spk->spk_number)
@section('page-title', 'Detail SPK')
@section('breadcrumb', 'CRMKita › SPK › '.$spk->spk_number)

@section('content')
@php $sColors=['draft'=>'gray','sent'=>'purple','signed'=>'blue','active'=>'green','completed'=>'green','cancelled'=>'red']; @endphp

<div style="display:flex;justify-content:flex-end;gap:10px;margin-bottom:20px;">
    <a href="{{ route('admin.spk.pdf', $spk) }}" class="btn btn-success" target="_blank">
        <svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
        Download PDF
    </a>
    <a href="{{ route('admin.spk.edit', $spk) }}" class="btn btn-secondary">Edit SPK</a>
    <form id="del-spk" action="{{ route('admin.spk.destroy', $spk) }}" method="POST" style="display:none;">@csrf @method('DELETE')</form>
    <button onclick="confirmDelete('del-spk','{{ addslashes($spk->spk_number) }}')" class="btn btn-danger">Hapus</button>
</div>

<div style="display:grid;grid-template-columns:1fr 300px;gap:20px;align-items:flex-start;">
    {{-- SPK Preview --}}
    <div class="card">
        <div class="card-body" style="padding:32px;">
            {{-- Header --}}
            <div style="background:linear-gradient(135deg,#1e3a5f,#3b82f6);border-radius:12px;padding:20px 24px;margin-bottom:28px;display:flex;justify-content:space-between;align-items:center;">
                <div>
                    <div style="font-size:20px;font-weight:900;color:#fff;text-transform:uppercase;letter-spacing:1px;">Surat Perintah Kerja</div>
                    <div style="font-size:12px;color:rgba(255,255,255,0.6);margin-top:3px;">Work Order / SPK</div>
                </div>
                <div style="text-align:right;">
                    <div style="font-size:11px;color:rgba(255,255,255,0.6);">Nomor Dokumen</div>
                    <div style="font-size:16px;font-weight:800;color:#fff;">{{ $spk->spk_number }}</div>
                    <span class="badge badge-{{ $sColors[$spk->status]??'gray' }}" style="margin-top:6px;">{{ $spk->status_label }}</span>
                </div>
            </div>

            {{-- Client + Dates Grid --}}
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:24px;margin-bottom:24px;">
                <div>
                    <div style="font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:1px;color:#94a3b8;margin-bottom:10px;">Pemberi Kerja (Klien)</div>
                    <div style="font-size:15px;font-weight:800;color:#0f172a;">{{ $spk->client_name }}</div>
                    @if($spk->client_nik)<div style="font-size:13px;color:#64748b;margin-top:3px;">NIK: {{ $spk->client_nik }}</div>@endif
                    @if($spk->client_phone)<div style="font-size:13px;color:#64748b;">📱 {{ $spk->client_phone }}</div>@endif
                    @if($spk->client_address)<div style="font-size:13px;color:#64748b;margin-top:3px;">{{ $spk->client_address }}</div>@endif
                </div>
                <div>
                    <div style="font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:1px;color:#94a3b8;margin-bottom:10px;">Informasi SPK</div>
                    @foreach([
                        ['Tanggal SPK', $spk->spk_date->format('d F Y')],
                        ['Mulai', $spk->start_date?->format('d M Y') ?? '-'],
                        ['Selesai', $spk->end_date?->format('d M Y') ?? '-'],
                    ] as [$l,$v])
                    <div style="display:flex;justify-content:space-between;padding:4px 0;font-size:13px;border-bottom:1px solid #f1f5f9;">
                        <span style="color:#64748b;">{{ $l }}</span>
                        <span style="font-weight:600;color:#0f172a;">{{ $v }}</span>
                    </div>
                    @endforeach
                </div>
            </div>

            {{-- Value Box --}}
            <div style="background:#f0f9ff;border-radius:12px;padding:16px 20px;text-align:center;margin-bottom:24px;border:1px solid #bae6fd;">
                <div style="font-size:12px;font-weight:700;color:#0369a1;text-transform:uppercase;letter-spacing:1px;margin-bottom:6px;">Total Nilai Pekerjaan</div>
                <div style="font-size:28px;font-weight:900;color:#1e3a5f;">Rp {{ number_format($spk->project_value,0,',','.') }}</div>
            </div>

            {{-- Project Name --}}
            <div style="margin-bottom:20px;">
                <div style="font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:1px;color:#94a3b8;margin-bottom:8px;">Nama Pekerjaan</div>
                <div style="font-size:17px;font-weight:800;color:#0f172a;line-height:1.3;">{{ $spk->project_name }}</div>
            </div>

            @if($spk->project_description)
            <div style="margin-bottom:20px;">
                <div style="font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:1px;color:#94a3b8;margin-bottom:8px;">Detail Pekerjaan</div>
                <div style="font-size:14px;color:#374151;line-height:1.7;background:#f8fafc;border-radius:10px;padding:14px 16px;border-left:3px solid #3b82f6;">{!! $spk->project_description !!}</div>
            </div>
            @endif

            @if($spk->deliverables)
            <div style="margin-bottom:20px;">
                <div style="font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:1px;color:#94a3b8;margin-bottom:8px;">Output / Deliverable</div>
                <div style="font-size:14px;color:#374151;line-height:1.7;background:#f8fafc;border-radius:10px;padding:14px 16px;border-left:3px solid #10b981;">{!! $spk->deliverables !!}</div>
            </div>
            @endif

            @if($spk->payment_terms)
            <div style="margin-bottom:20px;">
                <div style="font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:1px;color:#94a3b8;margin-bottom:8px;">Termin Pembayaran</div>
                <div style="font-size:14px;color:#374151;background:#f8fafc;border-radius:10px;padding:12px 16px;border-left:3px solid #f59e0b;">{{ $spk->payment_terms }}</div>
            </div>
            @endif

            @if($spk->terms_conditions)
            <div>
                <div style="font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:1px;color:#94a3b8;margin-bottom:8px;">Syarat & Ketentuan</div>
                <div style="font-size:14px;color:#374151;line-height:1.7;background:#f8fafc;border-radius:10px;padding:14px 16px;">{!! $spk->terms_conditions !!}</div>
            </div>
            @endif
        </div>
    </div>

    {{-- Right Panel --}}
    <div>
        <div class="card">
            <div class="card-header"><div class="card-title">ℹ️ Info Dokumen</div></div>
            <div class="card-body">
                @foreach([
                    ['Klien', $spk->client->name??'-'],
                    ['Projek', $spk->project->name??'-'],
                    ['TTD Perusahaan', $spk->signed_by_company??'-'],
                    ['Dibuat oleh', $spk->creator->name??'-'],
                    ['Dibuat', $spk->created_at->format('d M Y H:i')],
                ] as [$l,$v])
                <div style="display:flex;justify-content:space-between;padding:7px 0;border-bottom:1px solid #f1f5f9;font-size:13px;">
                    <span style="color:#64748b;">{{ $l }}</span>
                    <span style="font-weight:500;color:#0f172a;text-align:right;">{{ $v }}</span>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</div>
@endsection
