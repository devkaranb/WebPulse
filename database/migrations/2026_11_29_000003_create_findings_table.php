<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('findings', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('scan_id')->constrained()->cascadeOnDelete();
            $table->string('category', 40)->index();
            $table->string('check_key', 100);
            $table->string('status', 20)->index();
            $table->string('title');
            $table->text('detail');
            $table->json('evidence')->nullable();
            $table->unsignedTinyInteger('weight')->default(1);
            $table->timestamps();
            $table->unique(['scan_id', 'check_key']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('findings');
    }
};
