<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bulk_import_rows', function (Blueprint $table) {
            $table->id();

            $table->foreignId('bulk_import_id')
                ->constrained('bulk_imports')
                ->cascadeOnDelete();

            $table->unsignedInteger('row_number');

            $table->string('first_name', 100)->nullable();
            $table->string('last_name', 100)->nullable();
            $table->string('title', 150)->nullable();
            $table->string('company_short_name', 50)->nullable();
            $table->string('email', 255)->nullable();
            $table->string('mobile', 30)->nullable();

            $table->string('status', 30)->default('pending');

            $table->text('validation_errors')->nullable();

            $table->foreignId('contact_id')
                ->nullable()
                ->constrained('contacts')
                ->nullOnDelete();

            $table->foreignId('qr_code_id')
                ->nullable()
                ->constrained('qr_codes')
                ->nullOnDelete();

            $table->timestamps();

            $table->index(['bulk_import_id', 'row_number']);
            $table->index('status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bulk_import_rows');
    }
};