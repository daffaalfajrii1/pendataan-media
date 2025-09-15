<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MouRequirement extends Model
{
    protected $table = 'mou_requirements';

    protected $fillable = [
        'title',
        'description',
        'file_path',
        'file_name',
    ];
}
