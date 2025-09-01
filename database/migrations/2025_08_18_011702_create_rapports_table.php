<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
{
    Schema::create('rapports', function (Blueprint $table) {
        $table->id();
        $table->string('technician_name');
        $table->string('technician_first_name');
        $table->text('report_text');
        $table->date('report_date');
        $table->timestamps();
    });
}

public function down()
{
    Schema::dropIfExists('rapports');
}

};
