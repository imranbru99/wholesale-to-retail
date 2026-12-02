<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WholesaleToRetailRecord extends Model
{
    protected $table = 'b0049_record';

    protected $fillable = ['counter_name', 'sku_code', 'aisle_code', 'taxable_item', 'owner_name', 'sequence_no'];

    protected $casts = ['taxable_item' => 'boolean'];
}
