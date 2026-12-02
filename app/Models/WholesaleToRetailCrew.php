<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WholesaleToRetailCrew extends Model
{
    protected $table = 'b0049_crew';

    protected $fillable = ['crew_name', 'shift_name', 'hourly_rate', 'review_on', 'crew_note', 'language_name'];

    protected $casts = ['hourly_rate' => 'decimal:2', 'review_on' => 'date'];
}
