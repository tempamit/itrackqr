<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('contacts', function (Blueprint $table) {
            $table->id();

            $table->foreignId('company_id')
                ->constrained('companies')
                ->restrictOnDelete();

            $table->string('first_name', 100);
            $table->string('last_name', 100)->nullable();
            $table->string('title', 150)->nullable();
            $table->string('email', 255)->nullable();
            $table->string('mobile', 30)->nullable();

            $table->softDeletes();
            $table->timestamps();

            $table->index(['first_name', 'last_name']);
            $table->index('email');
            $table->index('mobile');
            $table->index('company_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('contacts');
    }
};