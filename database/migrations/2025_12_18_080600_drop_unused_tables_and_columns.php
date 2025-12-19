<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Drop chatbots table (replaced by chatbot_nodes)
        Schema::dropIfExists('chatbots');

        // Remove unused columns from users table
        Schema::table('users', function (Blueprint $table) {
            if (Schema::hasColumn('users', 'phone')) {
                $table->dropColumn('phone');
            }
            if (Schema::hasColumn('users', 'avatar')) {
                $table->dropColumn('avatar');
            }
            if (Schema::hasColumn('users', 'bio')) {
                $table->dropColumn('bio');
            }
        });
    }

    public function down(): void
    {
        // Recreate chatbots table
        Schema::create('chatbots', function (Blueprint $table) {
            $table->id();
            $table->string('keyword');
            $table->text('question');
            $table->text('answer');
            $table->timestamps();
        });

        // Restore user columns
        Schema::table('users', function (Blueprint $table) {
            $table->string('phone')->nullable();
            $table->string('avatar')->nullable();
            $table->text('bio')->nullable();
        });
    }
};
