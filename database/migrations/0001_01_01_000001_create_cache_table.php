<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('cache', function (Blueprint $table) {
            $table->string('key')->primary();
            $table->mediumText('value');
<<<<<<< HEAD
<<<<<<< HEAD
            $table->integer('expiration');
=======
            $table->integer('expiration')->index();
>>>>>>> f4a4ab2 (Update tampilan dashboard, rak, auth, dan background gudang)
=======
            $table->integer('expiration')->index();
>>>>>>> f4a4ab2 (Update tampilan dashboard, rak, auth, dan background gudang)
        });

        Schema::create('cache_locks', function (Blueprint $table) {
            $table->string('key')->primary();
            $table->string('owner');
<<<<<<< HEAD
<<<<<<< HEAD
            $table->integer('expiration');
=======
            $table->integer('expiration')->index();
>>>>>>> f4a4ab2 (Update tampilan dashboard, rak, auth, dan background gudang)
=======
            $table->integer('expiration')->index();
>>>>>>> f4a4ab2 (Update tampilan dashboard, rak, auth, dan background gudang)
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cache');
        Schema::dropIfExists('cache_locks');
    }
};
