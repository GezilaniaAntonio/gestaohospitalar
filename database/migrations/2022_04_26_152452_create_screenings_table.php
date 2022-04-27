<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateScreeningsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('screenings', function (Blueprint $table) {
            $table->id();
            $table->string('name',255);
            $table->string('height',15);
            $table->string('weight',255);
            $table->string('temperature',50);
            $table->string('heartRate',255);
            $table->string('respiratoryFrequency',15);
            $table->string('bloodPressure',255);
            $table->string('pulse',50);
            $table->string('obs',255);
            $table->unsignedBigInteger('fk_patients_id');
            $table->foreign('fk_patients_id')->references('id')->on('patients')->onDelete('CASCADE')->onUpgrade('CASCADE');
            $table->unsignedBigInteger('fk_nurses_id');
            $table->foreign('fk_nurses_id')->references('id')->on('nurses')->onDelete('CASCADE')->onUpgrade('CASCADE');
            $table->unsignedBigInteger('fk_schedules_id');
            $table->foreign('fk_schedules_id')->references('id')->on('schedules')->onDelete('CASCADE')->onUpgrade('CASCADE');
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
        Schema::dropIfExists('screenings');
    }
}
