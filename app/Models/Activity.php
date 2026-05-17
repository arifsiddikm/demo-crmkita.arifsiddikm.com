<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Activity extends Model
{
    protected $fillable = [
        'user_id', 'type', 'title', 'description', 'model_type', 'model_id',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public static function log(string $type, string $title, string $description = '', $model = null): void
    {
        static::create([
            'user_id'     => auth()->id(),
            'type'        => $type,
            'title'       => $title,
            'description' => $description,
            'model_type'  => $model ? get_class($model) : null,
            'model_id'    => $model ? $model->id : null,
        ]);
    }

    public function getIconAttribute(): string
    {
        return match($this->type) {
            'client_added'     => '👤',
            'client_updated'   => '✏️',
            'project_created'  => '📁',
            'project_updated'  => '🔄',
            'invoice_created'  => '🧾',
            'invoice_paid'     => '💰',
            'spk_created'      => '📄',
            'note_added'       => '📝',
            default            => '📌',
        };
    }
}
