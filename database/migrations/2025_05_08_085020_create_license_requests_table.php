<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateLicenseRequestsTable extends Migration
{
    public function up(): void
    {
        Schema::create('license_requests', function (Blueprint $table) {
            $table->id();
            $table->enum('applicant_type', ['individual', 'organization']);
            
            // Cá nhân
            $table->string('full_name')->nullable();
            $table->date('dob')->nullable();
            $table->string('id_number')->nullable();
            $table->string('permanent_address')->nullable();
            $table->string('contact_address')->nullable();
            $table->string('phone')->nullable();
            $table->string('email')->nullable();
            
            // Tổ chức
            $table->string('org_name')->nullable();
            $table->string('tax_code')->nullable();
            $table->string('org_address')->nullable();
            $table->string('org_representative')->nullable();
            $table->string('org_position')->nullable();
            $table->string('org_phone')->nullable();
            $table->string('org_email')->nullable();
            
            // Mục đích/phạm vi sử dụng
            $table->json('usage')->nullable();
            $table->string('territory')->nullable();
            $table->string('platform')->nullable();
            $table->string('usage_duration')->nullable();
            $table->string('copy_count')->nullable();
            $table->text('usage_description')->nullable();
            
            $table->timestamps();
        });
            
            Schema::create('license_request_works', function (Blueprint $table) {
                $table->id();
                $table->foreignId('license_request_id')->constrained()->onDelete('cascade');
                $table->string('title');
                $table->string('author')->nullable();
                $table->timestamps();
            });
    }
    
    public function down(): void
    {
        Schema::dropIfExists('license_request_works');
        Schema::dropIfExists('license_requests');
    }
}