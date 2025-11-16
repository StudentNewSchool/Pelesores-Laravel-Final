<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::create('pets', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->unsignedInteger('age');
            $table->enum('gender', ['Male','Female'])->default('Male');
            $table->text('description')->nullable();
            $table->unsignedBigInteger('breed_id')->nullable();
            $table->string('image_url')->nullable();
            $table->boolean('is_available')->default(true);
            $table->timestamps();

            $table->foreign('breed_id')->references('id')->on('breeds')->onDelete('set null');
        });
    }

    public function down()
    {
        Schema::dropIfExists('pets');
    }
};
