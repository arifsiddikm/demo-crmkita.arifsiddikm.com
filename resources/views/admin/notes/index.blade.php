@extends('layouts.admin')
@section('title', 'Catatan')
@section('page-title', 'Catatan')
@section('breadcrumb', 'CRMKita › Catatan')

@section('content')
<div style="display:grid;grid-template-columns:340px 1fr;gap:20px;align-items:flex-start;">
    {{-- Add Note Form --}}
    <div class="card" style="position:sticky;top:84px;">
        <div class="card-header"><div class="card-title">📝 Catatan Baru</div></div>
        <div class="card-body">
            <form action="{{ route('admin.notes.store') }}" method="POST">
                @csrf
                <div class="form-group">
                    <label class="form-label">Judul <span class="required">*</span></label>
                    <input type="text" name="title" class="form-input {{ $errors->has('title')?'error':'' }}"
                           value="{{ old('title') }}" placeholder="Judul catatan..." required>
                    @error('title')<div class="form-error">{{ $message }}</div>@enderror
                </div>
                <div class="form-group">
                    <label class="form-label">Isi Catatan <span class="required">*</span></label>
                    <textarea name="content" class="form-textarea ckeditor" rows="5" placeholder="Tulis catatan di sini...">{{ old('content') }}</textarea>
                    @error('content')<div class="form-error">{{ $message }}</div>@enderror
                </div>
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;">
                    <div class="form-group">
                        <label class="form-label">Klien (Opsional)</label>
                        <select name="client_id" class="form-select">
                            <option value="">-- Klien --</option>
                            @foreach($clients as $c)
                            <option value="{{ $c->id }}" {{ old('client_id')==$c->id?'selected':'' }}>{{ $c->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Projek (Opsional)</label>
                        <select name="project_id" class="form-select">
                            <option value="">-- Projek --</option>
                            @foreach($projects as $p)
                            <option value="{{ $p->id }}" {{ old('project_id')==$p->id?'selected':'' }}>{{ $p->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="form-group">
                    <label class="form-label">Warna Label</label>
                    <div style="display:flex;gap:8px;flex-wrap:wrap;margin-top:4px;">
                        @foreach(['#3b82f6','#10b981','#f59e0b','#ef4444','#8b5cf6','#ec4899','#14b8a6','#0f172a'] as $color)
                        <label style="cursor:pointer;">
                            <input type="radio" name="color" value="{{ $color }}" style="display:none;" {{ old('color','#3b82f6')==$color?'checked':'' }}>
                            <div style="width:26px;height:26px;border-radius:50%;background:{{ $color }};border:3px solid {{ old('color','#3b82f6')==$color?'#0f172a':'transparent' }};transition:border-color 0.1s;"
                                 onclick="this.style.borderColor='#0f172a'; document.querySelectorAll('[name=color]').forEach(r=>{if(r.value!='{{ $color }}')r.previousElementSibling&&(r.previousElementSibling.style.borderColor='transparent')})">
                            </div>
                        </label>
                        @endforeach
                    </div>
                </div>
                <button type="submit" class="btn btn-primary" style="width:100%;justify-content:center;">
                    <svg width="15" height="15" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                    Simpan Catatan
                </button>
            </form>
        </div>
    </div>

    {{-- Notes Grid --}}
    <div>
        {{-- Search --}}
        <div style="margin-bottom:16px;">
            <form method="GET" style="display:flex;gap:10px;">
                <input type="text" name="search" class="form-input" placeholder="Cari catatan..." value="{{ request('search') }}" style="flex:1;">
                <button type="submit" class="btn btn-primary">Cari</button>
                @if(request('search'))<a href="{{ route('admin.notes.index') }}" class="btn btn-secondary">Reset</a>@endif
            </form>
        </div>

        @if($notes->isEmpty())
        <div style="text-align:center;padding:60px 20px;background:#fff;border-radius:16px;border:1px solid #e8edf3;">
            <div style="font-size:48px;margin-bottom:12px;">📝</div>
            <div style="font-size:16px;font-weight:600;color:#374151;margin-bottom:6px;">Belum ada catatan</div>
            <div style="font-size:14px;color:#94a3b8;">Buat catatan pertama Anda di form sebelah kiri</div>
        </div>
        @else
        <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(240px,1fr));gap:14px;">
            @foreach($notes as $note)
            <div class="card" style="border-top:4px solid {{ $note->color ?? '#3b82f6' }};transition:transform 0.2s,box-shadow 0.2s;" onmouseover="this.style.transform='translateY(-2px)';this.style.boxShadow='0 8px 20px rgba(0,0,0,0.1)'" onmouseout="this.style.transform='';this.style.boxShadow=''">
                <div class="card-body" style="padding:16px;">
                    <div style="display:flex;align-items:flex-start;justify-content:space-between;margin-bottom:8px;">
                        <div style="font-size:14px;font-weight:700;color:#0f172a;flex:1;margin-right:8px;line-height:1.3;">{{ $note->title }}</div>
                        @if($note->is_pinned)
                        <span title="Disematkan" style="color:#f59e0b;font-size:14px;">📌</span>
                        @endif
                    </div>

                    <div style="font-size:13px;color:#64748b;line-height:1.6;margin-bottom:12px;overflow:hidden;display:-webkit-box;-webkit-line-clamp:4;-webkit-box-orient:vertical;">
                        {!! strip_tags($note->content) !!}
                    </div>

                    @if($note->client)
                    <div style="font-size:11px;color:#3b82f6;font-weight:600;margin-bottom:4px;">👤 {{ $note->client->name }}</div>
                    @endif
                    @if($note->project)
                    <div style="font-size:11px;color:#10b981;font-weight:600;margin-bottom:4px;">📁 {{ $note->project->name }}</div>
                    @endif

                    <div style="font-size:11px;color:#94a3b8;margin-bottom:12px;">{{ $note->created_at->diffForHumans() }}</div>

                    <div style="display:flex;gap:6px;">
                        <form action="{{ route('admin.notes.pin', $note) }}" method="POST" style="flex:1;">
                            @csrf @method('PATCH')
                            <button type="submit" class="btn btn-ghost btn-xs" style="width:100%;justify-content:center;" title="{{ $note->is_pinned ? 'Lepas Sematan' : 'Sematkan' }}">
                                {{ $note->is_pinned ? '📍 Lepas' : '📌 Sematkan' }}
                            </button>
                        </form>
                        <form id="del-note-{{ $note->id }}" action="{{ route('admin.notes.destroy', $note) }}" method="POST" style="display:none;">@csrf @method('DELETE')</form>
                        <button onclick="confirmDelete('del-note-{{ $note->id }}','{{ addslashes($note->title) }}')" class="btn btn-danger btn-xs btn-icon">
                            <svg width="13" height="13" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                        </button>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        @if($notes->hasPages())
        <div style="margin-top:20px;display:flex;justify-content:center;">{{ $notes->links() }}</div>
        @endif
        @endif
    </div>
</div>
@endsection
@push('scripts')
<script>
// CKEditor handled globally via class="ckeditor"
// Fix color radio visual
document.querySelectorAll('[name="color"]').forEach(r => {
    r.addEventListener('change', () => {
        document.querySelectorAll('[name="color"]').forEach(rr => {
            rr.nextElementSibling.style.borderColor = rr.checked ? '#0f172a' : 'transparent';
        });
    });
});
</script>
@endpush
