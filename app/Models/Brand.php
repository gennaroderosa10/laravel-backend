<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Brand extends Model
{
    protected $fillable = ['name'];

    public function consoles()
    {
        return $this->hasMany(Console::class);
    }

    public function games()
    {
        return $this->hasManyThrough(Game::class, Console::class);
    }
}
