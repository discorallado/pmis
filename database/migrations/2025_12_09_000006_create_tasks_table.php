<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tasks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('project_id')->constrained('projects')->cascadeOnDelete();
            $table->foreignId('work_package_id')->nullable()->constrained('work_packages')->nullOnDelete();
            $table->string('code')->nullable()->index();
            $table->string('name');
            $table->text('description')->nullable();
            $table->string('type')->nullable(); // enum -> string
            $table->string('status')->nullable(); // enum -> string
            $table->string('priority')->nullable(); // enum -> string
            $table->date('planned_start_date')->nullable();
            $table->date('planned_end_date')->nullable();
            $table->date('actual_start_date')->nullable();
            $table->date('actual_end_date')->nullable();
            $table->decimal('planned_effort', 8, 2)->nullable();
            $table->decimal('actual_effort', 8, 2)->nullable();
            $table->integer('progress')->nullable();
            $table->foreignId('assigned_to')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('reviewer_id')->nullable()->constrained('users')->nullOnDelete();
            $table->json('dependencies')->nullable();
            $table->json('tags')->nullable();
            $table->json('metadata')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['project_id']);
            $table->index(['work_package_id']);
            $table->index(['assigned_to']);
            $table->index(['reviewer_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tasks');
    }
};
