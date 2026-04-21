<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Projector;
use App\Models\Loan;
use App\Models\Fine;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Buat user admin
        $admin = User::create([
            'name' => 'Administrator',
            'email' => 'admin@example.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        // 2. Buat user siswa
        $siswa1 = User::create([
            'name' => 'Andi Saputra',
            'email' => 'andi@example.com',
            'password' => Hash::make('password'),
            'role' => 'siswa',
        ]);

        $siswa2 = User::create([
            'name' => 'Budi Santoso',
            'email' => 'budi@example.com',
            'password' => Hash::make('password'),
            'role' => 'siswa',
        ]);

        $siswa3 = User::create([
            'name' => 'Citra Lestari',
            'email' => 'citra@example.com',
            'password' => Hash::make('password'),
            'role' => 'siswa',
        ]);

        // 3. Buat data proyektor
        $projector1 = Projector::create([
            'name' => 'Epson EB-2250U',
            'type' => 'LCD',
            'total_quantity' => 5,
            'available_quantity' => 5,
            'description' => 'Proyektor 3LCD dengan kecerahan 5.000 lumen, resolusi WUXGA.',
        ]);

        $projector2 = Projector::create([
            'name' => 'BenQ MH750',
            'type' => 'DLP',
            'total_quantity' => 3,
            'available_quantity' => 3,
            'description' => 'Proyektor DLP 1080p, 4.500 lumen, cocok untuk ruangan terang.',
        ]);

        $projector3 = Projector::create([
            'name' => 'Optoma HD146X',
            'type' => 'DLP',
            'total_quantity' => 2,
            'available_quantity' => 2,
            'description' => 'Proyektor home theater 1080p, 3.600 lumen, kontras tinggi.',
        ]);

        // 4. Buat data peminjaman contoh untuk testing
        // Peminjaman aktif (dipinjam)
        $loan1 = Loan::create([
            'user_id' => $siswa1->id,
            'projector_id' => $projector1->id,
            'quantity' => 1,
            'loan_date' => Carbon::now()->setTime(9, 0),
            'return_date' => Carbon::now()->setTime(12, 0),
            'status' => 'dipinjam',
        ]);
        $projector1->decrement('available_quantity', 1);

        $loan2 = Loan::create([
            'user_id' => $siswa2->id,
            'projector_id' => $projector2->id,
            'quantity' => 1,
            'loan_date' => Carbon::now()->setTime(13, 0),
            'return_date' => Carbon::now()->setTime(15, 30),
            'status' => 'dipinjam',
        ]);
        $projector2->decrement('available_quantity', 1);

        // Peminjaman selesai (dikembalikan) tanpa denda
        $loan3 = Loan::create([
            'user_id' => $siswa1->id,
            'projector_id' => $projector3->id,
            'quantity' => 1,
            'loan_date' => Carbon::now()->subDays(2)->setTime(10, 0),
            'return_date' => Carbon::now()->subDays(2)->setTime(11, 0),
            'actual_return_date' => Carbon::now()->subDays(2)->setTime(10, 45),
            'status' => 'dikembalikan',
        ]);
        $projector3->decrement('available_quantity', 1);
        // Kembalikan stok
        $projector3->increment('available_quantity', 1);

        // Peminjaman selesai dengan denda (terlambat 2 jam)
        $loan4 = Loan::create([
            'user_id' => $siswa2->id,
            'projector_id' => $projector1->id,
            'quantity' => 1,
            'loan_date' => Carbon::now()->subDays(1)->setTime(8, 0),
            'return_date' => Carbon::now()->subDays(1)->setTime(10, 0),
            'actual_return_date' => Carbon::now()->subDays(1)->setTime(12, 30), // terlambat 2.5 jam
            'status' => 'dikembalikan',
        ]);
        // Stok sudah dikembalikan saat return
        $projector1->decrement('available_quantity', 1);
        $projector1->increment('available_quantity', 1);

        // Buat denda untuk loan4
        $hoursLate = 3; // 2.5 jam dibulatkan ke atas 3 jam
        $fineAmount = $hoursLate * 2000;
        Fine::create([
            'loan_id' => $loan4->id,
            'amount' => $fineAmount,
            'status' => 'belum_dibayar',
        ]);
    }
}