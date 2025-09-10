<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSheltersTable extends Migration
{
    public function up()
    {
        Schema::create('shelters', function (Blueprint $table) {
            $table->id();
            $table->string('shelter_name');
            $table->string('contact_person');
            $table->string('address');
             $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
           
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('shelters');
    }
};
