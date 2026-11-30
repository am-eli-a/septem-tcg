<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Card extends Model
{
    protected $fillable = ['title', 'path', 'type', 'visibility',  'description'];

    public function uploaded() {
        return $this->belongsTo(User::class, 'uploaded_by');
    }

    public function users() {
        return $this->belongsToMany(User::class, 'user_cards', 'card_id', 'user_id')->withPivot('quantity');
    }

    public function scopeDisplayOrder($query)
    {
        return $query
            ->orderByRaw("case when cards.type = 'member' then 1 else 0 end")
            ->orderByRaw("case cards.rarity
            when 'common' then 0
            when 'rare' then 1
            when 'epic' then 2
            when 'legendary' then 3
            else 4 end")
            ->orderBy('cards.number');
    }

    public function scopeVisibleTo($query, ?User $user)
    {
        if ($user?->isValidator() || $user?->isDev()) {
            return $query;
        }

        $query->where('status', 'approved');

        if (!$user || !$user->isMember()) {
            $query->where('visibility', 'public');
        }

        return $query;
    }

    public function getImageUrlAttribute(): string
    {
        return $this->visibility === 'public'
            ? asset('storage/'.$this->path)
            : route('cards.image', $this);
    }
}
