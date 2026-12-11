<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Laravel\Sanctum\HasApiTokens;

class Society extends Authenticatable
{
    use HasApiTokens;

    protected $table = 'societies';
    public $timetamps = false;
    protected $guarded = [];
    protected $hidden = ['password'];

    public function regional()
    {
        return $this->belongsTo(Regional::class);
    }
}
