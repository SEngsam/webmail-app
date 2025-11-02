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
        Schema::create('servers', function (Blueprint $table) {
            $table->id();
            $table->string('user')->nullable();
            $table->string('domain')->nullable();
            $table->string('ip')->nullable();
            $table->string('plan')->nullable();
            $table->string('email')->nullable();
            $table->string('owner')->nullable();
            $table->boolean('suspended')->default(false);
            $table->string('suspendreason')->nullable();
            $table->string('startdate')->nullable();
            $table->string('diskused')->nullable();
            $table->string('disklimit')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sersvers');
    }
};
