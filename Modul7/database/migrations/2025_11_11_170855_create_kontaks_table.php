<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kontaks', function (Blueprint $table) {
            $table->id(); // Primary Key auto increment
            $table->string('nama'); // varchar(255)
            $table->text('alamat'); // text
            $table->bigInteger('no_hp')->length(13); // max length 13 digit
            $table->timestamps(); // created_at & updated_at
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kontaks'); // rollback
    }
};