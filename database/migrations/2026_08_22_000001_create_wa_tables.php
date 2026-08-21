<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('wa_sessions', function (Blueprint $table) {
            $table->id();
            $table->string('sender', 32)->unique();
            $table->foreignId('karyawan_id')->nullable()->constrained('karyawan')->nullOnDelete();
            $table->string('flow', 32)->nullable();
            $table->string('step', 32)->nullable();
            $table->json('payload')->nullable();
            $table->timestamp('last_activity_at');
            $table->timestamps();
        });

        Schema::create('wa_logs', function (Blueprint $table) {
            $table->id();
            $table->string('sender', 64);
            $table->foreignId('karyawan_id')->nullable()->constrained('karyawan')->nullOnDelete();
            $table->text('inbound')->nullable();
            $table->text('outbound')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('wa_sessions');
        Schema::dropIfExists('wa_logs');
    }
};
