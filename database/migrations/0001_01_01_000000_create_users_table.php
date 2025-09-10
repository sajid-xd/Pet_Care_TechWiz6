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
        Schema::create('users', function (Blueprint $table) {
            $table->id(); //primary key //auto_increment
            $table->string("owner_name");
            $table->string("email")->unique();
            $table->string("password");
            $table->string("role")->default("owner");
            $table->integer("contact_number");
            $table->string("address");
            $table->timestamps(); //updated_at //Created_at
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};
