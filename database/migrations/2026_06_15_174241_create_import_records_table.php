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
        Schema::create('import_records', function (Blueprint $table) {

            $table->id();

            $table->foreignId('upload_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->foreignId('product_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->tinyInteger('status')
                ->nullable()
                ->comment('1=success,2=failed'); 

            $table->text('error_message')
                ->nullable();

            $table->timestamps();
        });
    }

    

};
