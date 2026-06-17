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
        Schema::create('products', function (Blueprint $table) {
             $table->id(); 
             $table->foreignId('upload_id') ->constrained() ->cascadeOnDelete(); 
             $table->string('handle')->nullable(); 
             $table->string('title'); 
             $table->longText('body_html')->nullable(); 
             $table->string('vendor')->nullable(); 
             $table->string('product_type')->nullable(); 
             $table->text('tags')->nullable(); 
             $table->string('variant_sku')->nullable(); 
             $table->decimal('variant_price', 10, 2) ->nullable(); 
             $table->decimal('variant_compare_at_price', 10, 2) ->nullable(); 
             $table->integer('inventory_qty') ->default(0); 
             $table->string('image_src') ->nullable(); 
             $table->string('image_alt_text') ->nullable(); 
             $table->string('shopify_product_id') ->nullable();
             $table->tinyInteger('status')
                ->default(0)
                ->comment('0=Pending,1=Processing,2=Successful,3=Failed'); 
             $table->timestamps(); 
        }); 
    }

    
};
