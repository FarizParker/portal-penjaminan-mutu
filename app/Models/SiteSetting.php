<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'site_name', 'institution_name', 'tagline', 'hero_heading', 'hero_subheading',
    'welcome_title', 'welcome_body', 'welcome_author', 'welcome_position',
    'vision', 'mission', 'history', 'address', 'phone', 'email', 'office_hours',
    'logo_path', 'updated_by',
])]
class SiteSetting extends Model
{
    public function updater(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public static function current(): self
    {
        return static::firstOrCreate(['id' => 1], [
            'site_name' => 'Portal Penjaminan Mutu',
            'institution_name' => 'Universitas Nusantara',
        ]);
    }
}
