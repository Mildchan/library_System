<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('reservations', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->constrained()->cascadeOnDelete();
            $t->foreignId('book_id')->constrained()->cascadeOnDelete();
            $t->unsignedInteger('queue_no')->default(1);
            $t->enum('status',['pending','ready','cancelled','completed'])->default('pending');
            $t->timestamp('reserved_at')->nullable();
            $t->timestamp('ready_at')->nullable();
            $t->timestamp('expired_at')->nullable();
            $t->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('reservations'); }
};
