<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Client extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'name', 'email', 'phone', 'nik', 'address', 'city',
        'company_name', 'company_position', 'npwp', 'avatar',
        'notes', 'status', 'created_by',
    ];

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function projects()
    {
        return $this->hasMany(Project::class);
    }

    public function invoices()
    {
        return $this->hasMany(Invoice::class);
    }

    public function spk()
    {
        return $this->hasMany(Spk::class);
    }

    public function getAvatarUrlAttribute(): string
    {
        if ($this->avatar) {
            return asset('storage/' . $this->avatar);
        }
        return 'https://ui-avatars.com/api/?name=' . urlencode($this->name) . '&background=1e3a5f&color=fff&size=128';
    }

    public function getStatusBadgeAttribute(): string
    {
        return match($this->status) {
            'active'   => '<span class="badge-active">Aktif</span>',
            'inactive' => '<span class="badge-inactive">Nonaktif</span>',
            'prospect' => '<span class="badge-prospect">Prospek</span>',
            default    => '<span class="badge-default">' . $this->status . '</span>',
        };
    }

    public function getTotalRevenueAttribute(): float
    {
        return $this->invoices()->where('status', 'paid')->sum('total');
    }
}
