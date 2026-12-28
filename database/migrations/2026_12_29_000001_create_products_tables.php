<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('product_categories', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('description', 300)->nullable();
            $table->boolean('is_demo')->default(false);
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_published')->default(false);
            $table->timestamps();
        });

        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_category_id')->constrained()->restrictOnDelete();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('reference', 60)->nullable();
            $table->string('summary', 200);
            $table->text('description')->nullable();
            $table->string('unit', 20);
            $table->string('price_type', 20);
            // En francs CFA, monnaie sans centimes.
            $table->unsignedInteger('price')->nullable();
            $table->date('price_updated_on')->nullable();
            $table->string('availability', 20);
            $table->string('image_path')->nullable();
            $table->string('image_alt')->nullable();
            $table->boolean('image_is_demo')->default(false);
            $table->boolean('is_demo')->default(false);
            $table->boolean('is_featured')->default(false);
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_published')->default(false);
            $table->index(['is_published', 'sort_order']);
            $table->timestamps();
        });

        Schema::create('product_service', function (Blueprint $table) {
            $table->foreignId('product_id')->constrained()->cascadeOnDelete();
            $table->foreignId('service_id')->constrained()->cascadeOnDelete();
            $table->primary(['product_id', 'service_id']);
        });

        Schema::table('quote_requests', function (Blueprint $table) {
            // Copie des articles demandés, avec le prix affiché ce jour-là.
            $table->json('items')->nullable()->after('description');
        });
    }

    public function down(): void
    {
        Schema::table('quote_requests', fn (Blueprint $table) => $table->dropColumn('items'));
        Schema::dropIfExists('product_service');
        Schema::dropIfExists('products');
        Schema::dropIfExists('product_categories');
    }
};
