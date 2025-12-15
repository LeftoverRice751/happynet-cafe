<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PcSession extends Model
{
    use HasFactory;

    public $timestamps = false;

    protected $table = 'pc_sessions';

    protected $fillable = [
        'customer_name',
        'pc_number',
        'amount_paid',
        'minutes_given',
        'minutes_remaining',
        'start_time',
        'end_time',
        'handled_by',
        'status',
    ];

    public function handler()
    {
        return $this->belongsTo(User::class, 'handled_by');
    }
}
