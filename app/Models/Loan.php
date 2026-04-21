<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Loan extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'projector_id',
        'quantity',
        'loan_date',
        'return_date',
        'actual_return_date',
        'status',
        'notes',
    ];

    protected $casts = [
    'loan_date' => 'datetime',
    'return_date' => 'datetime',
    'actual_return_date' => 'datetime',
];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function projector()
    {
        return $this->belongsTo(Projector::class);
    }

    public function fine()
    {
        return $this->hasOne(Fine::class);
    }

    // Fungsi untuk menghitung denda otomatis saat pengembalian
    public function calculateFine()
{
    if ($this->status === 'dipinjam') {
        return 0;
    }

    $actualReturn = $this->actual_return_date ? $this->actual_return_date : now();
    $returnDate = $this->return_date;

    if ($actualReturn->greaterThan($returnDate)) {
        // Hitung selisih jam (pembulatan ke atas)
        $hoursLate = $returnDate->diffInHours($actualReturn);
        // Jika ada menit lebih, anggap 1 jam tambahan
        if ($returnDate->diffInMinutes($actualReturn) % 60 > 0) {
            $hoursLate++;
        }
        // Denda Rp2.000 per jam
        return $hoursLate * 2000;
    }

    return 0;
}
}