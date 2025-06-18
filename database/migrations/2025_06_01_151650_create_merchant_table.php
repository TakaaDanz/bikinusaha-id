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
        Schema::create('merchant', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('user_id')->nullable();
            $table->string('code');
            $table->string('name');
            $table->string('type');
            $table->string('business_type')->nullable();
            $table->string('business_sector')->nullable();
            $table->string('province')->nullable();
            $table->string('city')->nullable();
            $table->string('districts')->nullable();
            $table->string('villages')->nullable();
            $table->integer('balance')->default(0);
            $table->text('banner');
            $table->text('profile_picture');
            $table->timestamps();
            $table->softDeletes();
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('merchant');
    }
};
