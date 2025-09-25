<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::create('flats', function (Blueprint $table) {
            $table->id();
            $table->string('flat_number');
            $table->string('flat_owner_name');
            $table->string('flat_owner_phone')->nullable();
            $table->string('flat_owner_email')->nullable();
            $table->unsignedBigInteger('building_id');
            $table->unsignedBigInteger('tenant_id');
            $table->timestamps();
            $table->foreign('building_id')->references('id')->on('buildings')->onDelete('cascade');
            $table->foreign('tenant_id')->references('id')->on('users')->onDelete('cascade');
            $table->unique(['building_id', 'flat_number']);
            $table->index(['tenant_id', 'building_id']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('flats');
    }
};
