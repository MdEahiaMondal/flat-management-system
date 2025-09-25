<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('bills', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('flat_id');
            $table->unsignedBigInteger('bill_category_id');
            $table->string('month');
            $table->decimal('amount', 10, 2);
            $table->decimal('due_amount', 10, 2)->default(0);
            $table->enum('status', ['paid', 'unpaid', 'overdue'])->default('unpaid');
            $table->text('notes')->nullable();
            $table->date('due_date');
            $table->date('paid_date')->nullable();
            $table->unsignedBigInteger('tenant_id');
            $table->timestamps();
            $table->foreign('flat_id')->references('id')->on('flats')->onDelete('cascade');
            $table->foreign('bill_category_id')->references('id')->on('bill_categories')->onDelete('cascade');
            $table->foreign('tenant_id')->references('id')->on('users')->onDelete('cascade');
            $table->index(['tenant_id', 'flat_id', 'status']);
            $table->unique(['flat_id', 'bill_category_id', 'month']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('bills');
    }
};
