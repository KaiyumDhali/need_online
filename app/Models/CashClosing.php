<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CashClosing extends Model
{
    protected $fillable = ['acid', 'closing_date', 'closing_amount', 'done_by','done_by_name'];
}