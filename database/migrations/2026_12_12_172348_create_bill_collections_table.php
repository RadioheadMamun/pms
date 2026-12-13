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
        Schema::create('bill_collections', function (Blueprint $table) {
            $table->id();
            $table->string('project_name')->nullable();
            $table->string('billing_date')->nullable();
            $table->string('requested_by')->nullable();
            $table->string('amount')->nullable();
            $table->string('payment_method')->nullable();
            $table->string('cash_memo')->nullable();
            $table->string('bank_name')->nullable();
            $table->string('account_name')->nullable();
            $table->string('account_number')->nullable();
            $table->string('documents')->nullable();
            $table->string('add_user')->nullable();
            $table->string('update_user')->nullable();
            $table->string('status')->default('1')->comment('1 = Pending 2 = Approve');
            $table->string('notification')->default('1')->comment('1 = Unseen 2 = Seen');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bill_collections');
    }
};
