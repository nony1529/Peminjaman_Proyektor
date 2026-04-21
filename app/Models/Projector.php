<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Projector extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'type',
        'total_quantity',
        'available_quantity',
        'description',
    ];

    public function loans()
    {
        return $this->hasMany(Loan::class);
    }
}