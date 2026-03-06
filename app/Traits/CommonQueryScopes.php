<?php

namespace App\Traits;

use Illuminate\Database\Eloquent\Builder;

trait CommonQueryScopes
{
    public function scopeFilterByDate(Builder $query, ?string $date): Builder
    {
        return blank($date) ? $query : $query->whereDate('date', $date);
    }

    public function scopeSearchByTitle(Builder $query, ?string $search): Builder
    {
        return blank($search) ? $query : $query->where('title', 'like', '%'.$search.'%');
    }
}
