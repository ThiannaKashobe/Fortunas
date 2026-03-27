<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateProjectsTable extends Migration
{
    /**
     * Exécute la migration.
     */
    public function up()
    {
        Schema::create('projects', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('description')->nullable();
            $table->string('image')->nullable(); // chemin de l'image
            $table->timestamps();
        });
    }

    /**
     * Annule la migration.
     */
    public function down()
    {
        Schema::dropIfExists('projects');
    }
}
