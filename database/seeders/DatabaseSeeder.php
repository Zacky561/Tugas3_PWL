<?php

namespace Database\Seeders;

use App\Models\Bookshelf;
use App\Models\Category;
use App\Models\Book;
use App\Models\Loan;
use App\Models\LoanDetail;
use App\Models\ReturnRecord;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create 5 bookshelfs
        Bookshelf::factory(5)->create();

        // Create 15 categories
        Category::factory(15)->create();

        // Create 50 users with NPM format: 55201 | 21-25 | 001-050
        User::factory(50)->create();

        // Create 50 books
        Book::factory(50)->create();

        // Create 50 loans
        Loan::factory(50)->create();

        // Create 50 loan details
        LoanDetail::factory(50)->create();

        // Create 50 returns
        ReturnRecord::factory(50)->create();
    }
}
