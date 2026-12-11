<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InstalmentApplySociety extends Model
{
   protected $table = 'instalment_apply_societies';
   public $timetamps = false;
   protected $guarded = [];

   public function instalment()
   {
    return $this->belongsTo(Instalment::class);
   }

   public function status()
   {
    return $this->hasOne(InstalmentApplyStatus::class, 'instalment_apply_societies_id');
   }
}
