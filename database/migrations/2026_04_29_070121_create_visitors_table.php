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
        Schema::create('visitors', function (Blueprint $table) {
            $table->id();
            $table->string('full_name', 150);
            $table->date('birth_date');
            $table->string('position', 150);
            $table->string('phone', 30);
            $table->foreignId('department_id')->nullable()->constrained('departments')->nullOnDelete();
            $table->string('document_type', 60);
            $table->jsonb('document_data')->nullable();
            $table->string('remark', 256)->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index('full_name');
            $table->index('position');
            $table->index('department_id');
            $table->index('created_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('visitors');
    }
};
