<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('book_returns', function (Blueprint $table) {
             $table->id();

            $table->foreignId('loan_detail_id')
                ->constrained('loan_details')
                ->restrictOnDelete();

            $table->unsignedInteger('quantity_returned')->default(1);

            $table->date('return_date');

            $table->enum('condition', [
                'good',
                'damaged',
                'lost'
            ])->default('good');

            $table->text('notes')->nullable();

            $table->timestamps();
        });
    }

    
    public function down(): void
    {
        Schema::dropIfExists('book_returns');
    }
};
