<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('payments', function (Blueprint $t) {
            $t->id();
            $t->foreignId('fine_id')->constrained()->cascadeOnDelete();
            $t->enum('method',['qr','counter'])->default('counter');
            $t->string('ref_no')->nullable();
            $t->string('slip_path')->nullable();
            $t->enum('status',['success','failed'])->nullable();
            $t->timestamp('paid_at')->nullable();
            $t->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('payments'); }
};
