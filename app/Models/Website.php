<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Website extends Model
{
    protected $fillable = [
        'name',
        'logo',
        'favicon',
        'theme_settings',
        'seo_defaults',
        'contact_info',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'theme_settings' => 'array',
            'seo_defaults' => 'array',
            'contact_info' => 'array',
        ];
    }

    public function isActive(): bool
    {
        return $this->status === 'active';
    }
}
