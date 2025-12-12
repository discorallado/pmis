<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('change_requests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('project_id')->nullable()->constrained('projects')->nullOnDelete();
            $table->foreignId('work_package_id')->nullable()->constrained('work_packages')->nullOnDelete();
            $table->foreignId('task_id')->nullable()->constrained('tasks')->nullOnDelete();
            $table->string('cr_number')->nullable()->index();
            $table->string('title')->nullable();
            $table->text('description')->nullable();
            $table->string('type')->nullable(); // enum -> string
            $table->string('priority')->nullable(); // enum -> string
            $table->text('justification')->nullable();
            $table->text('impact_analysis')->nullable();
            $table->text('alternatives_considered')->nullable();
            $table->integer('cost_impact')->nullable(); // monetary integer(10)
            $table->integer('schedule_impact_days')->nullable();
            $table->foreignId('requested_by')->nullable()->constrained('users')->nullOnDelete();
            $table->date('request_date')->nullable();
            $table->foreignId('reviewed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->date('review_date')->nullable();
            $table->foreignId('approved_by')->nullable()->constrained('users')->nullOnDelete();
            $table->date('approval_date')->nullable();
            $table->foreignId('implemented_by')->nullable()->constrained('users')->nullOnDelete();
            $table->date('implementation_date')->nullable();
            $table->string('status')->nullable(); // enum -> string
            $table->json('metadata')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['project_id']);
            $table->index(['requested_by']);
            $table->index(['reviewed_by']);
            $table->index(['approved_by']);
            $table->index(['implemented_by']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('change_requests');
    }
};
