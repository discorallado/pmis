<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('risks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('project_id')->nullable()->constrained('projects')->nullOnDelete();
            $table->foreignId('work_package_id')->nullable()->constrained('work_packages')->nullOnDelete();
            $table->foreignId('task_id')->nullable()->constrained('tasks')->nullOnDelete();
            $table->string('code')->nullable()->index();
            $table->string('name');
            $table->text('description')->nullable();
            $table->string('probability')->nullable(); // enum -> string
            $table->string('impact')->nullable(); // enum -> string
            $table->string('severity')->nullable(); // enum -> string
            $table->foreignId('identified_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('risk_owner_id')->nullable()->constrained('users')->nullOnDelete();
            $table->date('identified_date')->nullable();
            $table->date('closed_date')->nullable();
            $table->json('mitigation_plan')->nullable();
            $table->json('metadata')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['project_id']);
            $table->index(['work_package_id']);
            $table->index(['task_id']);
            $table->index(['identified_by']);
            $table->index(['risk_owner_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('risks');
    }
};
