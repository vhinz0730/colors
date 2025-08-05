<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Color extends Model
{
    use HasFactory;

    protected $fillable = [
        'color_photo_path',
        'color',
        'tint',
        'hue',
        'shade',
        'tone',
        'gray',
        'black',
        'white',
        'yellow',
        'base',
        'cyan',
        'magenta',
    ];
}
