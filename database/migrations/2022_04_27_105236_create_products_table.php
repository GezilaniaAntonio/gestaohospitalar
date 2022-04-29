<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateProductsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('description',255);
            $table->string('amount',255);
            $table->string('source',255);
            $table->date('expirationDate',255);
            $table->string('obs',255);

            $table->unsignedBigInteger('fk_nurses_id');
            $table->foreign('fk_nurses_id')->references('id')->on('nurses')->onDelete('CASCADE')->onUpgrade('CASCADE');

            $table->unsignedBigInteger('fk_schedules_id');
            $table->foreign('fk_schedules_id')->references('id')->on('schedules')->onDelete('CASCADE')->onUpgrade('CASCADE');

            $table->unsignedBigInteger('fk_providers_id');
            $table->foreign('fk_providers_id')->references('id')->on('providers')->onDelete('CASCADE')->onUpgrade('CASCADE');

            $table->unsignedBigInteger('fk_productTypes_id');
            $table->foreign('fk_productTypes_id')->references('id')->on('product_types')->onDelete('CASCADE')->onUpgrade('CASCADE');
 
            $table->unsignedBigInteger('fk_employees_id');
            $table->foreign('fk_employees_id')->references('id')->on('employees')->onDelete('CASCADE')->onUpgrade('CASCADE');
 
            $table->softDeletes();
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
        Schema::dropIfExists('products');
    }
}
