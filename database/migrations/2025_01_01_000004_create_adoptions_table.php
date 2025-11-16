<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::create('adoptions', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('pet_id');
            $table->unsignedBigInteger('adopter_id');
            $table->timestamp('adopted_at')->nullable();
            $table->enum('status', ['pending','approved','rejected'])->default('pending');
            $table->text('note')->nullable();
            $table->timestamps();

            $table->foreign('pet_id')->references('id')->on('pets')->onDelete('cascade');
            $table->foreign('adopter_id')->references('id')->on('adopters')->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::dropIfExists('adoptions');
    }
};
