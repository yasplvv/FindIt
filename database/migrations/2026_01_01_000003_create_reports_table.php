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
        Schema::create('reports', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('category_id')->constrained('categories')->restrictOnDelete();
            $table->enum('type', ['LOST', 'FOUND'])->index();
            $table->string('item_name', 150)->index();
            $table->text('description');
            $table->string('brand', 100)->nullable();
            $table->string('color', 60)->nullable();
            $table->string('location', 150)->index();
            $table->date('report_date')->index();
            $table->string('image')->nullable();
            $table->text('additional_details')->nullable();
            $table->enum('status', ['PENDING', 'APPROVED', 'REJECTED', 'RETURNED', 'ARCHIVED'])
                ->default('PENDING')
                ->index();
            $table->text('admin_note')->nullable();
            $table->foreignId('approved_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('approved_at')->nullable();
            $table->timestamps();

            $table->index(['type', 'status']);
            $table->index(['status', 'created_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reports');
    }
};
