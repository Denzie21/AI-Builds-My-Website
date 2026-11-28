<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
 public function up(): void {
  Schema::create('website_inquiries',function(Blueprint $table){
   $table->id();
   $table->foreignId('website_project_id')->constrained('website_projects')->cascadeOnDelete();
   $table->string('name',120);
   $table->string('email',254);
   $table->text('message');
   $table->timestamps();
  });
 }
 public function down(): void {Schema::dropIfExists('website_inquiries');}
};
