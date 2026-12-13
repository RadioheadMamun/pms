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
        Schema::create('bill_collection_docs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('bill_collection_id')->nullable();
            $table->string('documents')->nullable();
            $table->string('add_user')->nullable();
            $table->string('update_user')->nullable();
            $table->string('status')->default('1')->comment('1 = Active 2 = Deactive');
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
        Schema::dropIfExists('bill_collection_docs');
    }
};
