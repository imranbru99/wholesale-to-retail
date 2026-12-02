<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WholesaleToRetailDiary extends Model
{
    protected $table = 'b0049_diary';

    protected $fillable = ['entry_title', 'happened_at', 'follow_up_on', 'witness_name', 'attachment_ref', 'minutes_spent'];

    protected $casts = ['happened_at' => 'datetime', 'follow_up_on' => 'date'];
}
