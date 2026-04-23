<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LoanDetail extends Model
{
    use HasFactory;

    protected $fillable = ['loan_id', 'book_id', 'is_return', 'treated_at'];

    protected $casts = [
        'is_return' => 'boolean',
        'treated_at' => 'datetime',
    ];

    public function loan()
    {
        return $this->belongsTo(Loan::class);
    }

    public function book()
    {
        return $this->belongsTo(Book::class);
    }

    public function returns()
    {
        return $this->hasOne(ReturnRecord::class, 'loan_detail_id');
    }
}
