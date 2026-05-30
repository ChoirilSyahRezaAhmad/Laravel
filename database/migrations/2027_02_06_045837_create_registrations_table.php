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
        Schema::create('registrations', function (Blueprint $table) {
            $table->id();
            $table->foreignId("user_id")->constrained("users", "id")->delete("cascade");
            $table->foreignId("event_id")->constrained("events", "id")->delete("cascade");
            $table->foreignId("coupon_id")->constrained("coupons", "id")->delete("cascade")->nullable();
            $table->enum("status", ["awaiting_payment", "pending", "rejected", "approved"]);
            $table->integer("final_price");
            $table->string("payment_proof")->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('registrations');
    }
};
