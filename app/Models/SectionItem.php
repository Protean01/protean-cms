<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SectionItem extends Model
{
    protected $fillable = [
        'page_section_id',
        'title',
        'subtitle',
        'body',
        'image',
        'video_url',
        'download_url',
        'external_url',
        'button_label',
        'popup_content',
        'popup_type',
        'settings',
        'sort_order',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'settings' => 'array',
            'sort_order' => 'integer',
        ];
    }

    public function section(): BelongsTo
    {
        return $this->belongsTo(PageSection::class, 'page_section_id');
    }

    public function hasPopup(): bool
    {
        return $this->popup_type !== null;
    }

    public function isActive(): bool
    {
        return $this->status === 'active';
    }
}
