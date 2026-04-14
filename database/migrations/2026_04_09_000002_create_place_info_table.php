<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('place_info', function (Blueprint $table) {
            $table->id();
            $table->integer('seo_id');
            $table->string('logo')->nullable();
            $table->string('address')->nullable();
            $table->string('phone')->nullable();
            $table->string('website')->nullable();
            $table->text('map')->nullable();
            $table->string('working_time')->nullable();
            $table->string('price')->nullable();
            $table->boolean('outstanding')->default(0);
            $table->boolean('status')->default(1);
            $table->integer('viewed')->default(0);
            $table->integer('shared')->default(0);
            $table->longText('notes')->nullable();
            $table->boolean('flag_show')->default(1);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('place_info');
    }
};
