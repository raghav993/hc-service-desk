<?php

namespace App\Models\indore\cartridge;

use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class TonnerRequest extends Model
{
    protected $table = 'toner_req_indore';
    protected $guarded = [];
    public $timestamps = false;
    protected $dates = [
        'close_date',
        'request_date',
    ];
}
