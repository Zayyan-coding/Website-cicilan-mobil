<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Instalment extends Model
{
    protected $table = 'instalment';
    public $timetamps = false;

    public function brand()
    {
        return $this->belongsTo(Brand::class);
    }

    public function availableMonths()
    {
        return $this->hasMany(AvailableMonths::class, 'instalment_id')->orderBy('month');
    }
}
