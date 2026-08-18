<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('qr_codes', function (Blueprint $table) {
            $table->id();

            $table->foreignId('contact_id')
                ->constrained('contacts')
                ->cascadeOnDelete();

            $table->string('format', 20)->default('svg');
            $table->string('filename', 255);

            // Complete VCard payload used to generate the QR
            $table->longText('vcard_data');

            // Useful for validating/regenerating the QR later
            $table->string('payload_hash', 64)->index();

            $table->timestamps();

            $table->index('contact_id');
            $table->index(['contact_id', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('qr_codes');
    }
};