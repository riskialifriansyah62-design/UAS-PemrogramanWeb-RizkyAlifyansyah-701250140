<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Penggajian extends Model
{
  protected $guarded = [];

public function karyawan()
{
    return $this->belongsTo(Karyawan::class);
}  //
}
