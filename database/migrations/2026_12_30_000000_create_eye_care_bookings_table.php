<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('eye_care_bookings', function (Blueprint $table) {
            $table->id();
            $table->string('city', 50);
            $table->date('date');
            $table->string('slot', 50);
            $table->string('specialty');
            $table->string('name');
            $table->string('phone', 15);
            $table->unsignedTinyInteger('age');
            $table->string('gender', 10);
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('eye_care_bookings');
    }
};
