<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Validation extends Model
{
    protected $table = 'validations';
    public $timetamps = 'false';
    protected $guarded = [];

    public function validator()
    {
        return $this->belongsTo(Validator::class, 'validator_id');
    }
}
