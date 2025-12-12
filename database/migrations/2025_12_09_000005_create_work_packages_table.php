<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('work_packages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('project_id')->constrained('projects')->cascadeOnDelete();
            $table->foreignId('parent_id')->nullable()->constrained('work_packages')->nullOnDelete();
            $table->string('code')->nullable()->index();
            $table->string('name');
            $table->text('description')->nullable();
            $table->date('planned_start_date')->nullable();
            $table->date('planned_end_date')->nullable();
            $table->date('actual_start_date')->nullable();
            $table->date('actual_end_date')->nullable();
            $table->decimal('planned_effort', 8, 2)->nullable();
            $table->decimal('actual_effort', 8, 2)->nullable();
            $table->integer('budget')->nullable(); // monetary integer(10)
            $table->integer('actual_cost')->nullable(); // monetary integer(10)
            $table->integer('progress')->nullable();
            $table->string('status')->nullable(); // enum as string
            $table->foreignId('responsible_id')->nullable()->constrained('users')->nullOnDelete();
            $table->json('predecessors')->nullable();
            $table->json('successors')->nullable();
            $table->json('metadata')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['project_id']);
            $table->index(['parent_id']);
            $table->index(['responsible_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('work_packages');
    }
};
