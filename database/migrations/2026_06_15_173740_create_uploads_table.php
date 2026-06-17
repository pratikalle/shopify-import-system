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
        Schema::create('uploads', function (Blueprint $table) {
            $table->id();

            $table->string('file_name');
            $table->string('file_path');

            $table->tinyInteger('status')
            ->default(0)
            ->comment('0=Pending,1=Processing,2=Successful,3=Failed');

            $table->timestamps();
        });
    }

    
};
