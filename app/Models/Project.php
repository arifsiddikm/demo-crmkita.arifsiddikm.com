<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Project extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'project_code', 'name', 'description', 'scope_of_work',
        'client_id', 'value', 'dp_amount', 'status',
        'start_date', 'deadline', 'completed_date', 'progress',
        'notes', 'created_by',
    ];

    protected function casts(): array
    {
        return [
            'start_date'     => 'date',
            'deadline'       => 'date',
            'completed_date' => 'date',
            'value'          => 'decimal:2',
            'dp_amount'      => 'decimal:2',
        ];
    }

    public function client()
    {
        return $this->belongsTo(Client::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function invoices()
    {
        return $this->hasMany(Invoice::class);
    }

    public function spk()
    {
        return $this->hasMany(Spk::class);
    }

    public function getStatusLabelAttribute(): string
    {
        return match($this->status) {
            'pending'     => 'Menunggu',
            'in_progress' => 'Berjalan',
            'revision'    => 'Revisi',
            'completed'   => 'Selesai',
            'cancelled'   => 'Dibatalkan',
            default       => $this->status,
        };
    }

    public static function generateCode(): string
    {
        $last = static::withTrashed()->latest('id')->first();
        $num = $last ? ($last->id + 1) : 1;
        return 'PRJ-' . date('Y') . '-' . str_pad($num, 4, '0', STR_PAD_LEFT);
    }
}
