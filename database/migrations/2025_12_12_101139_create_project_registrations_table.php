<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('project_registrations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('project_id')->constrained('projects')->onDelete('cascade');            
            $table->string('cv_file')->nullable(); 
            $table->text('motivation_letter')->nullable();
            $table->enum('current_stage', [
                'submitted',        
                'document_review',  
                'interview',        
                'project_ongoing',  
                'completed',        
                'rejected'          
            ])->default('submitted');

            $table->timestamp('submitted_at')->useCurrent();
            $table->timestamp('doc_reviewed_at')->nullable();
            $table->timestamp('interviewed_at')->nullable();
            $table->timestamp('accepted_at')->nullable(); 
            $table->timestamp('completed_at')->nullable();

            $table->string('certificate_file')->nullable(); 
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('project_registrations');
    }
};
