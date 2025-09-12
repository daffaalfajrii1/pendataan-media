<?php

// app/Models/SiteSetting.php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SiteSetting extends Model
{
    protected $fillable = [
        'hero1','hero2','hero3','wa_number','carousel_autoplay_ms','hero_title'
    ];

    // helper URL publik
    public function heroUrl(int $idx): ?string {
        $col = 'hero'.$idx;
        return $this->$col ? asset('storage/'.$this->$col) : null;
    }
}
