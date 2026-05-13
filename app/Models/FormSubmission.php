<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FormSubmission extends Model
{
    protected $fillable = [
        'form_type',
        'name',
        'email',
        'phone',
        'subject',
        'message',
        'payload',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'payload' => 'array',
        ];
    }

    public function isNew(): bool
    {
        return $this->status === 'new';
    }

    public function markRead(): void
    {
        $this->update(['status' => 'read']);
    }

    public function markArchived(): void
    {
        $this->update(['status' => 'archived']);
    }
}
