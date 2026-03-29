<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Player;

class Game extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'genre',
        'release_year'
    ];

    public function players()
    {
        return $this->hasMany(Player::class);
    }
}