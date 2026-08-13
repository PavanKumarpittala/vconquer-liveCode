<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePriceRequestItemsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('price_request_items', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('price_request_id')->index();
            $table->string('item_code', 150)->nullable();
            $table->string('item_description', 500)->nullable();
            $table->decimal('qty', 15, 2)->default(0);
            $table->decimal('price', 15, 2)->default(0);
            $table->timestamps();

            $table->foreign('price_request_id')
                ->references('id')
                ->on('price_requests')
                ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('price_request_items');
    }
}
