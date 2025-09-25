<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::create('buildings', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->text('address');
            $table->unsignedBigInteger('house_owner_id');
            $table->unsignedBigInteger('tenant_id');
            $table->timestamps();
            $table->foreign('house_owner_id')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('tenant_id')->references('id')->on('users')->onDelete('cascade');
            $table->index(['tenant_id', 'house_owner_id']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('buildings');
    }
};
