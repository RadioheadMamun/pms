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
        Schema::create('expenses', function (Blueprint $table) {
            $table->id();
            $table->string('project')->nullable();
            $table->string('expense_type')->nullable();
            $table->string('expense_name')->nullable();
            $table->string('amount')->nullable();
            $table->string('requested')->nullable();
            $table->string('given_date')->nullable();
            $table->string('invoice')->nullable();
            $table->string('add_user')->nullable();
            $table->string('update_user')->nullable();
            $table->string('status')->default('1')->comment('1 = Active 2 = Deactive');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('expenses');
    }
};
