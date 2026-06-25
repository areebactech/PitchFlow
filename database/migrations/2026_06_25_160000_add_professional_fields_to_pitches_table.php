<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pitches', function (Blueprint $table) {
            $table->decimal('target_valuation', 15, 2)->default(0)->after('funding_required');
            $table->text('key_highlights')->nullable()->after('description');
            $table->text('use_of_funds')->nullable()->after('key_highlights');
            $table->string('website_url')->nullable()->after('use_of_funds');
        });
    }

    public function down(): void
    {
        Schema::table('pitches', function (Blueprint $table) {
            $table->dropColumn(['target_valuation', 'key_highlights', 'use_of_funds', 'website_url']);
        });
    }
};
