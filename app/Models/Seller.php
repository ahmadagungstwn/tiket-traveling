<?php

namespace App\Models;

use App\Models\Ticket;
use Illuminate\Database\Eloquent\Model;

class Seller extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'telephone',
        'location',
        'photo',
    ];

    public function tickets()
    {
        return $this->hasMany(Ticket::class);
    }
}
