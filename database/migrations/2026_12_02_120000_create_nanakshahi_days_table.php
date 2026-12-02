<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('nanakshahi_days', function (Blueprint $table) {
            $table->id();
            $table->string('day_label');
            $table->date('civil_on')->nullable();
            $table->string('nanakshahi_month');
            $table->string('gurpurab');
            $table->boolean('announced')->default(false);
            $table->string('sangat');
            $table->text('note')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('nanakshahi_days');
    }
};
