<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('project_resource', function (Blueprint $table) {
            $table->id();
            $table->foreignId('project_id')->constrained('projects')->cascadeOnDelete();
            $table->foreignId('resource_id')->constrained('resources')->cascadeOnDelete();
            $table->decimal('allocated_units', 8, 2)->nullable();
            $table->decimal('utilization_rate', 8, 2)->nullable();
            $table->date('start_date')->nullable();
            $table->date('end_date')->nullable();
            $table->integer('budget_cost')->nullable(); // monetary integer(10)
            $table->integer('actual_cost')->nullable(); // monetary integer(10)
            $table->json('calendar')->nullable();
            $table->json('metadata')->nullable();
            $table->timestamps();

            $table->unique(['project_id', 'resource_id'], 'proj_res_unique');
            $table->index(['project_id']);
            $table->index(['resource_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('project_resource');
    }
};
