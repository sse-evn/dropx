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
   
    Schema::create('files', function (Blueprint $table) {
    $table->id();
    $table->string('uuid')->unique();       
    $table->string('filename');             
    $table->string('path');                 
    $table->unsignedInteger('max_downloads')->nullable(); 
    $table->unsignedInteger('download_count')->default(0);
    $table->timestamp('expires_at');
    $table->string('password')->nullable();  
    $table->string('email')->nullable();     
    $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('files');
    }
};
