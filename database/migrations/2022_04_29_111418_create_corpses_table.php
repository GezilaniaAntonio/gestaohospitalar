<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCorpsesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('corpses', function (Blueprint $table) {
            $table->id();
            $table->string('name',255);
            $table->string('age',255);
            $table->string('deathCause',255);
            $table->string('number',255);
            $table->string('roomNumber',255);
            $table->string('transfer',255);
            $table->string('image',255);
            $table->string('gender',255);
            $table->string('deathDate',255);
            $table->string('obs',255);
            

            $table->unsignedBigInteger('fk_doctors_id');
            $table->foreign('fk_doctors_id')->references('id')->on('doctors')->onDelete('CASCADE')->onUpgrade('CASCADE');

            $table->unsignedBigInteger('fk_municipes_id');
            $table->foreign('fk_municipes_id')->references('id')->on('municipes')->onDelete('CASCADE')->onUpgrade('CASCADE');

            $table->unsignedBigInteger('fk_schedules_id');
            $table->foreign('fk_schedules_id')->references('id')->on('schedules')->onDelete('CASCADE')->onUpgrade('CASCADE');

            $table->unsignedBigInteger('fk_employees_id');
            $table->foreign('fk_employees_id')->references('id')->on('employees')->onDelete('CASCADE')->onUpgrade('CASCADE');

            $table->unsignedBigInteger('fk_corpseExits_id');
            $table->foreign('fk_corpseExits_id')->references('id')->on('corpse_exits')->onDelete('CASCADE')->onUpgrade('CASCADE');


            $table->unsignedBigInteger('fk_autopsies_id');
            $table->foreign('fk_autopsies_id')->references('id')->on('autopsies')->onDelete('CASCADE')->onUpgrade('CASCADE');

            $table->unsignedBigInteger('fk_responsible_id');
            $table->foreign('fk_responsible_id')->references('id')->on('responsibles')->onDelete('CASCADE')->onUpgrade('CASCADE');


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
        Schema::dropIfExists('corpses');
    }
}
