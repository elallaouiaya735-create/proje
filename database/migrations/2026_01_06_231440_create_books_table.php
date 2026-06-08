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
  Schema::create('books', function (Blueprint $table) {
    $table->id();

    $table->string('registration_number');
    $table->string('title');

    $table->string('author')->nullable();
    $table->string('material_type')->nullable();
    $table->string('publication_place')->nullable();
    $table->string('publisher')->nullable();
    $table->date('publication_date')->nullable();
    $table->string('parts')->nullable();
    $table->integer('total_copies')->nullable();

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
        Schema::dropIfExists('books');
    }
};
