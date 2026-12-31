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
        Schema::create('subscription_packages', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->text('description')->nullable();
            $table->decimal('price', 10, 2)->default(0);
            $table->enum('billing_cycle', ['monthly', 'yearly', 'lifetime'])->default('monthly');

            // Discount
            $table->enum('discount_type', ['none', 'percentage', 'fixed'])->default('none');
            $table->decimal('discount_value', 10, 2)->default(0);

            // Product limits
            $table->unsignedInteger('max_products')->default(10);

            // Search boost
            $table->enum('priority_rank', ['low', 'medium', 'high'])->default('low');
            $table->unsignedInteger('max_boosted_search_count')->default(0);

            // Featured products
            $table->boolean('has_featured_permission')->default(false);
            $table->unsignedInteger('max_featured_limit')->default(0);

            // AI access
            $table->boolean('has_ai_access')->default(false);

            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('subscription_packages');
    }
};
