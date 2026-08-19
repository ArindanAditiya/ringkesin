<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Shorter extends Model
{
    //
    protected $table = 'shorters';
    protected $primaryKey = 'link-id';
    protected $fillable = [
        'original_link', 
        'short_link',
        "expire_time"
];
}
