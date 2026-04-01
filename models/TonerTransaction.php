<?php

namespace App\Models\indore\cartridge;

use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class TonerTransaction extends Model
{
    protected $table = 'toner_transactions';
    protected $guarded = [];
    protected $dates = [
        'purchase_date',
        'receiving_date',
    ];

    public function toner()
    {
        return $this->belongsTo(Toner::class);
    }
}
