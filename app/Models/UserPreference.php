<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserPreference extends Model
{
    protected $fillable = [
        'user_id', 'primary_color', 'accent_color', 'sidebar_color',
        'theme_mode', 'font_size', 'sidebar_collapsed',
    ];

    protected function casts(): array
    {
        return ['sidebar_collapsed' => 'boolean'];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
