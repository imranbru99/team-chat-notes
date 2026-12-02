<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('team_chat_notes', function (Blueprint $table) {
            $table->id();
            $table->string('channel');
            $table->text('decision')->nullable();
            $table->date('on_date')->nullable();
            $table->string('keeper');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('team_chat_notes');
    }
};
