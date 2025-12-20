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
    $table->string('uuid')->unique();        // уникальная ссылка
    $table->string('filename');              // оригинальное имя
    $table->string('path');                  // путь к файлу в storage/app/public
    $table->unsignedInteger('max_downloads')->nullable(); // ограничение скачиваний
    $table->unsignedInteger('download_count')->default(0);
    $table->timestamp('expires_at');         // срок жизни
    $table->string('password')->nullable();  // хэш пароля (bcrypt)
    $table->string('email')->nullable();     // email для уведомления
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
