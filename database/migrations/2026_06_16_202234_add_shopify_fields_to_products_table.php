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
        Schema::table('products', function (Blueprint $table) {
            $table->boolean('published')->nullable();

            $table->boolean('variant_requires_shipping')->nullable();

            $table->boolean('variant_taxable')->nullable();

            $table->string('variant_inventory_tracker')->nullable();

            $table->string('variant_inventory_policy')->nullable();

            $table->string('variant_fulfillment_service')->nullable();

            $table->decimal('variant_weight', 10, 2)->nullable();

            $table->string('variant_weight_unit')->nullable();

            $table->integer('image_position')->nullable();
        });
    }

};
