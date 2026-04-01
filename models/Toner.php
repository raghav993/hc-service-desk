<?php

namespace App\Models\indore\cartridge;

use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class Toner extends Model
{
    protected $table = 'toners';
    protected $guarded = [];
    public $timestamps = false;
    protected $dates = [
        'purchase_date',
        'receiving_date',
        'entry_date',
    ];

    public function transactions()
    {
        return $this->hasMany(TonerTransaction::class);
    }
}
