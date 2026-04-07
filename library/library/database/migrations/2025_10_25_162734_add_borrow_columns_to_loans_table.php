<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('loans', function (Blueprint $table) {
            // เพิ่มคอลัมน์ที่หายไป
            $table->dateTime('borrow_date')->nullable()->after('status');
            $table->dateTime('due_date')->nullable()->after('borrow_date');
            $table->dateTime('return_date')->nullable()->after('due_date');
            $table->timestamp('borrowed_at')->nullable()->after('return_date');
        });
    }

    public function down(): void
    {
        Schema::table('loans', function (Blueprint $table) {
            $table->dropColumn(['borrow_date', 'due_date', 'return_date', 'borrowed_at']);
        });
    }
};
