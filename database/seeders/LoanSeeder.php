<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Loan;
use App\Models\LoanDetail;

class LoanSeeder extends Seeder
{
    public function run(): void
    {
        $loan = Loan::create([
            'user_id' => 1,
            'loan_date' => now(),
            'status' => 'pending'
        ]);

        LoanDetail::create([
            'loan_id' => $loan->id,
            'item_id' => 1,
            'quantity' => 1
        ]);
    }
}
