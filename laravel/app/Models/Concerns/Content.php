<?php

namespace App\Models\Concerns;

use Illuminate\Database\Eloquent\Builder;

trait Content
{
    public function initializeContent(): void
    {
        $this->guarded = [];
        $this->mergeCasts(['is_active' => 'boolean']);
    }

    public function scopeActive(Builder $q): Builder
    {
        return $q->where('is_active', true)->orderBy('sort');
    }
}
