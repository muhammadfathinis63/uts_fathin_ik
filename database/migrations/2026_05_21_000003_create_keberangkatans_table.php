<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('keberangkatans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('kapal_id')->constrained('kapals')->onDelete('cascade');
            $table->foreignId('pelabuhan_id')->constrained('pelabuhans')->onDelete('cascade');
            $table->string('tujuan');
            $table->dateTime('waktu_berangkat')->nullable();
            $table->dateTime('waktu_tiba')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('keberangkatans');
    }
};
