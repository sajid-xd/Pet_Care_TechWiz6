<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePetRecordsTable extends Migration
{
    public function up()
    {
        Schema::create('pet_records', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pet_id')->constrained('pets')->onDelete('cascade');
            $table->foreignId('vet_id')->constrained('vets')->onDelete('cascade');
            $table->text('comments')->nullable();
            $table->timestamp('date_time');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('pet_records');
    }
};
