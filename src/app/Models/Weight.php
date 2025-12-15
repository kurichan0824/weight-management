<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Weight extends Model
{
    use HasFactory;
    protected $guarded = [];


    protected $fillable = [
        'user_id',
        'current_weight',
        'target_weight',
    ];
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
