<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('quality_control_records', function (Blueprint $table) {
            $table->id();
            $table->foreignId('quality_metric_id')->constrained('quality_metrics')->cascadeOnDelete();
            $table->foreignId('measured_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('corrected_by')->nullable()->constrained('users')->nullOnDelete();
            $table->date('measured_at')->nullable();
            $table->decimal('measured_value', 8, 2)->nullable();
            $table->text('observations')->nullable();
            $table->foreignId('corrective_action_by')->nullable()->constrained('users')->nullOnDelete();
            $table->date('corrective_action_date')->nullable();
            $table->json('metadata')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['quality_metric_id']);
            $table->index(['measured_by']);
            $table->index(['corrected_by']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('quality_control_records');
    }
};
