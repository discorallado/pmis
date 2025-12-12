<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('resources', function (Blueprint $table) {
            $table->id();
            $table->string('code')->nullable()->index();
            $table->string('name');
            $table->text('description')->nullable();
            $table->string('type')->nullable(); // enum -> string
            $table->string('role')->nullable(); // enum -> string
            $table->foreignId('manager_id')->nullable()->constrained('users')->nullOnDelete();
            $table->integer('cost_rate')->nullable(); // monetary integer(10)
            $table->decimal('availability', 8, 2)->nullable(); // effort/units
            $table->json('skills')->nullable();
            $table->json('metadata')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['manager_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('resources');
    }
};
