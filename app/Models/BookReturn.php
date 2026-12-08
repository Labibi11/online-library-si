<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class BookReturn extends Model
{
    protected $fillable = [
        'loan_detail_id',
        'quantity_returned',
        'return_date',
        'condition',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'return_date' => 'date',
        ];
    }

    public function loanDetail(): BelongsTo
    {
        return $this->belongsTo(LoanDetail::class);
    }

    public function fine(): HasOne
    {
        return $this->hasOne(Fine::class);
    }
}