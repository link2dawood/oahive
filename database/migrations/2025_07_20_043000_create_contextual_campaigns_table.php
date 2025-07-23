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
        Schema::create('contextual_campaigns', function (Blueprint $table) {
            $table->id();
            $table->string('name')->nullable();
             $table->unsignedBigInteger('user_id')->nullable();
             $table->string('asin')->nullable();
             $table->string('market_place')->nullable();
             $table->longText('mass')->nullable();
             $table->longText('link')->nullable();
             $table->longText('head_tracking')->nullable();
             $table->longText('body_tracking')->nullable();
            $table->timestamps();
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');


        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('contextual_campaigns');
    }
};
