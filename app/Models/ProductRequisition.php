<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductRequisition extends Model
{
    use HasFactory;

    protected $fillable = [
        'requisition_no',
        'requisition_for',
        'submited_by',
        'item_name',
        'description',
        'quantity',
        'unit',
        'required_date',
        'status',
    ];


    public function submitedBy()
    {
        return $this->belongsTo(User::class, 'submited_by');
    }


}
