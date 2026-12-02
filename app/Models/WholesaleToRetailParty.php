<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WholesaleToRetailParty extends Model
{
    protected $table = 'b0049_party';

    protected $fillable = ['shopper_name', 'loyalty_code', 'visit_count', 'preferred_aisle', 'approved_flag', 'condition_note'];

    protected $casts = ['approved_flag' => 'boolean'];
}
