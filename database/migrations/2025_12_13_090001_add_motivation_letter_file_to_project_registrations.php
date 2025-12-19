<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('project_registrations', function (Blueprint $table) {
            $table->string('motivation_letter_file')->nullable()->after('cv_file');
        });
    }

    public function down(): void
    {
        Schema::table('project_registrations', function (Blueprint $table) {
            $table->dropColumn('motivation_letter_file');
        });
    }
};
