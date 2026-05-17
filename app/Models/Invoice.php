<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Invoice extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'invoice_number', 'client_id', 'project_id', 'issue_date', 'due_date',
        'subtotal', 'tax_percent', 'tax_amount', 'discount', 'total',
        'dp_paid', 'remaining', 'status', 'notes', 'payment_method',
        'paid_date', 'created_by',
    ];

    protected function casts(): array
    {
        return [
            'issue_date' => 'date',
            'due_date'   => 'date',
            'paid_date'  => 'date',
            'subtotal'   => 'decimal:2',
            'total'      => 'decimal:2',
            'dp_paid'    => 'decimal:2',
            'remaining'  => 'decimal:2',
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

    public function items()
    {
        return $this->hasMany(InvoiceItem::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function getStatusLabelAttribute(): string
    {
        return match($this->status) {
            'draft'     => 'Draft',
            'sent'      => 'Terkirim',
            'dp_paid'   => 'DP Dibayar',
            'partial'   => 'Bayar Sebagian',
            'paid'      => 'Lunas',
            'overdue'   => 'Jatuh Tempo',
            'cancelled' => 'Dibatalkan',
            default     => $this->status,
        };
    }

    public function getStatusColorAttribute(): string
    {
        return match($this->status) {
            'paid'      => 'green',
            'dp_paid'   => 'blue',
            'partial'   => 'yellow',
            'overdue'   => 'red',
            'cancelled' => 'gray',
            'sent'      => 'purple',
            default     => 'gray',
        };
    }

    public static function generateNumber(): string
    {
        $last = static::withTrashed()->latest('id')->first();
        $num = $last ? ($last->id + 1) : 1;
        return 'INV-' . date('Ym') . '-' . str_pad($num, 4, '0', STR_PAD_LEFT);
    }
}
