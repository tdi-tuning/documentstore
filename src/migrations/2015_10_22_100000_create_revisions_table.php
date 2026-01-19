<?php

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

class CreateRevisionsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('docstore_revisions', function(Blueprint $table) {
            $table->increments('id');
            $table->integer('file_id');
            $table->string('rev');
            $table->enum('type', ['C', 'U', 'D']);
            $table->integer('meta_id')->nullable();
            $table->timestamps();
        });
    }
    /**
     * Reverse the migration.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('docstore_revisions');
    }
}
