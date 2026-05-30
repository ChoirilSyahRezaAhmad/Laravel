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
        Schema::create('events', function (Blueprint $table) {
            $table->id();
            $table->string("title");
            $table->string('slug')->unique();
            $table->text("description");
            $table->enum("category", ["5k", "10k", "Marathon"]);
            $table->integer("price");
            $table->integer("quota");
            $table->enum("status", ["open", "closed"]);
            $table->string("images");
            $table->date("date");
            $table->datetime("reg_open_at");
            $table->datetime("reg_close_at");
            $table->timestamps();
        });               
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('events');
    }
};
