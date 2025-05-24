<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateOrdersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('orders', function (Blueprint $table) {
            
            $table->id();
            $table->string('order_date');
            $table->string('customer_id');
            $table->string('coupon_code_id')->nullable();
            $table->string('currency')->nullable();
            $table->string('sub_total_amount')->nullable();
            $table->string('discount_amount')->nullable();
            $table->string('shipping_amount')->nullable();
            $table->string('grand_total_amount')->nullable();
            $table->string('payment_method')->nullable();
            $table->string('payment_status')->nullable();   //paid,notpaid
            $table->string('delivery_date')->nullable();
            $table->string('order_status')->nullable();     //pending,shipped,delivered,cancelled.
            $table->text('notes')->nullable();
            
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
        Schema::dropIfExists('orders');
    }

}