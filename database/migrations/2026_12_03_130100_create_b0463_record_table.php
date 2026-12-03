<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('b0463_record', function (Blueprint $table) {
            $table->id();
            $table->string('budget_name');
            $table->string('period_label');
            $table->decimal('actual_amt', 12, 2)->default(0);
            $table->decimal('trip_cost', 12, 2)->default(0);
            $table->decimal('money_amount', 12, 2)->default(0);
            $table->boolean('approved_flag')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('b0463_record');
    }
};
