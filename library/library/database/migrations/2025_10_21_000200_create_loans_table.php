<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('loans', function (Blueprint $t) {
    $t->id();
    $t->foreignId('user_id')->constrained()->cascadeOnDelete();
    $t->foreignId('book_id')->constrained()->cascadeOnDelete();
    $t->unsignedInteger('copy_no')->default(1);

    // เปลี่ยนจาก timestamp -> dateTime (ไม่มี default ก็ได้)
    $t->dateTime('borrowed_at');       // เดี๋ยวเรา set ในโค้ดตอน create
    $t->dateTime('due_at');            // เดี๋ยวเรา set ในโค้ดตอน create
    $t->dateTime('returned_at')->nullable();

    $t->enum('status',['borrowed','returned','overdue'])->default('borrowed');
    $t->decimal('fine_amount',8,2)->default(0);
    $t->timestamps();
});

    }
    public function down(): void { Schema::dropIfExists('loans'); }
};
