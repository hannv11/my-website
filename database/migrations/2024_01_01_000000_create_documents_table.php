<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('documents', function (Blueprint $table) {
            $table->id(); // Corresponds to `id` bigint(20) UNSIGNED NOT NULL
            $table->string('title'); // Corresponds to `title` varchar(255) NOT NULL
            $table->longText('description')->nullable(); // Corresponds to `description` longtext DEFAULT NULL
            $table->string('file_path'); // Corresponds to `file_path` varchar(255) NOT NULL
            $table->timestamps(); // Corresponds to `created_at` and `updated_at` timestamps
        });
    }

    public function down()
    {
        Schema::dropIfExists('documents');
    }
}; 