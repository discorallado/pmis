<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('projects', function (Blueprint $table) {
            $table->id();
            $table->string('code')->nullable()->unique();
            $table->string('name');
            $table->text('description')->nullable();
            $table->string('status')->nullable(); // enum stored as string
            $table->string('priority')->nullable(); // enum stored as string
            $table->date('start_date')->nullable();
            $table->date('end_date')->nullable();
            $table->date('planned_start_date')->nullable();
            $table->date('planned_end_date')->nullable();
            $table->integer('budget')->nullable(); // monetary integer(10) per spec
            $table->integer('actual_cost')->nullable(); // monetary integer(10)
            $table->decimal('progress', 5, 2)->nullable();
            $table->foreignId('project_manager_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('sponsor_id')->nullable()->constrained('users')->nullOnDelete();
            $table->text('objectives')->nullable();
            $table->text('scope')->nullable();
            $table->text('deliverables')->nullable();
            $table->text('success_criteria')->nullable();
            $table->json('metadata')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['project_manager_id']);
            $table->index(['sponsor_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('projects');
    }
};
