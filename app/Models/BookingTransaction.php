<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BookingTransaction extends Model
{
    protected $fillable = [
        'booking_trx_id',
        'name',
        'email',
        'phone_number',
        'proof',
        'total_amount',
        'total_participant',
        'is_paid',
        'started_at',
        'ticket_id',
    ];

    protected $casts = [
        'started_at' => 'datetime',
    ];

    public static function generateUniqueTrxId()
    {
        $prefix = 'JRT';
        do {
            $randomString = $prefix . mt_rand(10000, 99999);
        } while (self::where('booking_trx_id', $randomString)->exists());

        return $randomString;
    }

    public function ticket()
    {
        return $this->belongsTo(Ticket::class);
    }
}
