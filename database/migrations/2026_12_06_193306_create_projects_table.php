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
        Schema::create('projects', function (Blueprint $table) {
            $table->id();
            $table->string('tender_id')->nullable();
            $table->string('reference_no')->nullable();
            $table->string('project_name')->nullable();
            $table->string('mister')->nullable();
            $table->string('start_date')->nullable();
            $table->string('end_date')->nullable();
            $table->string('project_cost')->nullable();
            $table->string('project_progress')->nullable();
            $table->string('user');
            $table->string('update_user')->nullable();
            $table->string('status')->default(1)->comment('1=Ongoing 2=Running 3=Finished');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('projects');
    }
};
