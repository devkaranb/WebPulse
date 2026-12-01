<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('websites', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->string('url', 2048);
            $table->char('url_hash', 64);
            $table->string('host', 253);
            $table->unsignedTinyInteger('last_score')->nullable();
            $table->unsignedBigInteger('last_scan_id')->nullable()->index();
            $table->timestamps();
            $table->unique(['user_id', 'url_hash']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('websites');
    }
};
