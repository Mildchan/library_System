<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('books', function (Blueprint $t) {
            $t->id();
            $t->string('title');
            $t->string('subtitle')->nullable();
            $t->string('isbn')->nullable()->unique();
            $t->string('author')->nullable();
            $t->string('publisher')->nullable();
            $t->integer('year_published')->nullable();
            $t->string('category')->nullable();
            $t->string('language')->default('th');
            $t->text('summary')->nullable();
            $t->string('cover_path')->nullable();
            $t->unsignedInteger('total_copies')->default(1);
            $t->unsignedInteger('available_copies')->default(1);
            $t->string('location')->nullable();
            $t->enum('status',['available','borrowed','reserved','lost','damaged'])->default('available');
            $t->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('books'); }
};
