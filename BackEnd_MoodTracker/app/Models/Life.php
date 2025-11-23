<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Life extends Model
{
    protected $table = "lives";
    protected $fillable = [
        "life",
        "category",
        "date",
        "status",
        "favourite",
    ];
}

