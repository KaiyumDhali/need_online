<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DemoPasswordHistory extends Model
{
     protected $fillable = ['user_id', 'old_password','old_password_plain', 'new_password', 'changed_at'];
 protected $casts = [
        'changed_at' => 'datetime',
    ];
    public function user() {
        return $this->belongsTo(User::class);
    }
}
