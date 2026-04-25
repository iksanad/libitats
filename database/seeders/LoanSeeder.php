<?php

namespace Database\Seeders;

use App\Models\Peminjaman;
use App\Models\User;
use App\Models\Buku;
use Illuminate\Database\Seeder;
use Carbon\Carbon;

class LoanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $user = User::where('role', 'mahasiswa')->first();
        $book = Buku::first();

        if ($user && $book) {
            Peminjaman::create([
                'user_id' => $user->id,
                'book_id' => $book->id,
                'tanggal_pinjam' => Carbon::now(),
                'tanggal_kembali_rencana' => Carbon::now()->addDays(7),
                'status' => 'dipinjam',
            ]);
        }
    }
}
