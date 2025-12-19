<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('chatbot_nodes', function (Blueprint $table) {
            $table->id();
            $table->string('label');
            $table->text('response_text')->nullable();
            $table->enum('type', ['menu', 'answer'])->default('menu');
            $table->boolean('is_active')->default(true);
            $table->unsignedBigInteger('parent_id')->nullable();
            $table->unsignedInteger('order')->default(0);
            $table->timestamps();

            $table->foreign('parent_id')->references('id')->on('chatbot_nodes')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('chatbot_nodes');
    }
};
