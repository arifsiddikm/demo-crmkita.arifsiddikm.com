<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Spk extends Model
{
    use SoftDeletes;

    protected $table = 'spk';

    protected $fillable = [
        'spk_number', 'client_id', 'project_id', 'spk_date', 'start_date', 'end_date',
        'client_name', 'client_nik', 'client_address', 'client_phone',
        'project_name', 'project_value', 'project_description', 'deliverables',
        'job_type', 'duration_days', 'revision_count', // ← FIELD BARU
        'terms_conditions', 'payment_terms',
        'company_signature', 'client_signature', 'signed_by_company',
        'company_signed_date', 'client_signed_date',
        'status', 'notes', 'created_by',
    ];

    protected function casts(): array
    {
        return [
            'spk_date'           => 'date',
            'start_date'         => 'date',
            'end_date'           => 'date',
            'company_signed_date'=> 'date',
            'client_signed_date' => 'date',
            'project_value'      => 'decimal:2',
            'duration_days'      => 'integer',
            'revision_count'     => 'integer',
        ];
    }

    public function client()
    {
        return $this->belongsTo(Client::class);
    }

    public function project()
    {
        return $this->belongsTo(Project::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public static function generateNumber(): string
    {
        $last = static::withTrashed()->latest('id')->first();
        $num = $last ? ($last->id + 1) : 1;
        return 'SPK-' . date('Y') . '-' . str_pad($num, 4, '0', STR_PAD_LEFT);
    }

    public function getStatusLabelAttribute(): string
    {
        return match($this->status) {
            'draft'     => 'Draft',
            'sent'      => 'Terkirim',
            'signed'    => 'Ditandatangani',
            'active'    => 'Aktif',
            'completed' => 'Selesai',
            'cancelled' => 'Dibatalkan',
            default     => $this->status,
        };
    }
}
