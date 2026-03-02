<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Tabela Logów
        Schema::create('email_logs', function (Blueprint $table) {
            $table->id();
            $table->uuid('batch_id')->index(); // Grupowanie maili z jednego requestu
            $table->string('client_id')->index(); // np. 'moj_blog'
            $table->string('type'); // 'user', 'admin', 'blocked'
            $table->string('recipient');
            $table->string('template_key');
            $table->string('locale', 5)->nullable();
            $table->string('user_ip', 45)->nullable()->index(); // IP osoby wypełniającej formularz
            $table->string('status')->default('queued'); // queued, sent, failed, blocked:spam
            $table->text('error_message')->nullable();
            $table->json('payload_data')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('email_logs');
    }
};