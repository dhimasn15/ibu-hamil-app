<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class History extends Model
{
    use HasFactory;

    protected $fillable = [
        'ibu_hamil_id',
        'user_id',
        'type',
        'description',
    ];

    public function ibuHamil()
    {
        return $this->belongsTo(IbuHamil::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
