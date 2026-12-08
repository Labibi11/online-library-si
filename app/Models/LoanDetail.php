<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class LoanDetail extends Model
{
    protected $fillable = [
        'book_loan_id',
        'book_id',
        'quantity',
    ];

    public function bookLoan(): BelongsTo
    {
        return $this->belongsTo(BookLoan::class);
    }

    public function book(): BelongsTo
    {
        return $this->belongsTo(Book::class);
    }

    public function bookReturns(): HasMany
    {
        return $this->hasMany(BookReturn::class);
    }
}