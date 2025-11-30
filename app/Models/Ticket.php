<?php

namespace App\Models;

use App\Models\Seller;
use App\Models\Category;
use App\Models\TicketPhoto;
use Illuminate\Database\Eloquent\Model;

class Ticket extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'thumbnail',
        'path_video',
        'address',
        'about',
        'price',
        'open_time_at',
        'close_time_at',
        'is_popular',
        'category_id',
        'seller_id',
    ];

    protected $casts = [
        'is_popular' => 'boolean',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function seller()
    {
        return $this->belongsTo(Seller::class);
    }

    public function photos()
    {
        return $this->hasMany(TicketPhoto::class);
    }
}
