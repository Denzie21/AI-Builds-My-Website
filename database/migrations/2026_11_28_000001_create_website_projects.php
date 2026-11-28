<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
 public function up(): void {
  Schema::create('website_projects', function(Blueprint $t){
   $t->id(); $t->foreignId('user_id')->constrained()->cascadeOnDelete();
   $t->string('slug')->unique(); $t->string('name')->nullable(); $t->string('city')->nullable();
   $t->json('links'); $t->json('files'); $t->json('research')->nullable(); $t->json('facts')->nullable();
   $t->json('draft')->nullable(); $t->json('published')->nullable(); $t->timestamp('published_at')->nullable(); $t->timestamps();
  });
 }
 public function down(): void { Schema::dropIfExists('website_projects'); }
};
