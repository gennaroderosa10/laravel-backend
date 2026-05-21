<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Game extends Model
{
    protected $fillable = [
        'title',
        'console_id',
        'edition_id',
        'language',
        'is_complete',
        'missing_parts',
        'photo',
    ];

    protected $casts = [
        'is_complete' => 'boolean',
    ];

    protected $appends = ['photo_url'];

    public function console()
    {
        return $this->belongsTo(Console::class);
    }

    public function edition()
    {
        return $this->belongsTo(Edition::class);
    }

    public function getPhotoUrlAttribute()
    {
        if (!$this->photo) {
            return null;
        }

        return asset('storage/' . $this->photo);
    }
}
