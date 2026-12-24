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
       Schema::create('children', function (Blueprint $table) {
    $table->id();

    $table->foreignId('parent_id')
          ->constrained('parents')
          ->onDelete('cascade');

    $table->string('name');
    $table->date('date_of_birth');
    $table->enum('gender', ['male', 'female']);
    $table->string('birth_certificate_number')->nullable();

    $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('children');
    }
};
