<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CompanySetting extends Model
{
    protected $fillable = [
        'company_name', 'company_logo', 'company_email', 'company_phone',
        'company_address', 'company_description', 'company_website',
        'company_npwp', 'signature_image',
    ];

    public function getLogoUrlAttribute(): string
    {
        if ($this->company_logo) {
            return asset('storage/' . $this->company_logo);
        }
        return asset('images/logo.svg');
    }

    public function getSignatureUrlAttribute(): ?string
    {
        if ($this->signature_image) {
            return asset('storage/' . $this->signature_image);
        }
        return null;
    }

    public static function getInstance(): self
    {
        $setting = static::first();
        if (!$setting) {
            $setting = static::create(['company_name' => 'CRMKita']);
        }
        return $setting;
    }
}
