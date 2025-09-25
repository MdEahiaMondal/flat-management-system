<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('bill_categories', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->text('description')->nullable();
            $table->unsignedBigInteger('tenant_id');
            $table->timestamps();
            $table->foreign('tenant_id')->references('id')->on('users')->onDelete('cascade');
            $table->index('tenant_id');
        });
    }

    public function down()
    {
        Schema::dropIfExists('bill_categories');
    }
};
