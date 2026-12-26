<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tickets', function (Blueprint $table) {
            $table->id();
            // Deleting an account also deletes its tickets.
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            // email, phone and message are stored encrypted, so they need TEXT columns.
            $table->text('email');
            $table->text('phone');
            $table->string('subject', 150);
            // Lowercase copy for search: SQLite ignores letter case only for A-Z, not for Ā, Č, Š.
            $table->string('subject_search', 150);
            $table->string('priority', 10);
            $table->string('status', 20)->default('new');
            $table->text('message');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tickets');
    }
};
