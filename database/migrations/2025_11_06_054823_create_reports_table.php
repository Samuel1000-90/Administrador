<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateReportsTable extends Migration
{
    public function up()
    {
        Schema::create('reports', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade'); // quien reporta
            $table->enum('type', ['incidente','error','denuncia','solicitud','otro'])->default('otro');
            $table->string('title');
            $table->text('description')->nullable();
            $table->string('status')->default('pendiente'); // pendiente, resuelto, en_proceso...
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('reports');
    }
}
