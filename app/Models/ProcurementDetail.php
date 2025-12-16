<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProcurementDetail extends Model
{
    use HasFactory;

    protected $fillable = [
        'procurement_item_id',
        'item_name',
        'specification',
        'quantity',
        'unit',
        'unit_price',
        'total_price',
        'vendor_name'
    ];
    protected $casts = [
        'quantity' => 'decimal:2',
        'unit_price' => 'decimal:2',
        'total_price' => 'decimal:2'
    ];

    public function procurementItem()
    {
        return $this->belongsTo(ProcurementItem::class);
    }
}
