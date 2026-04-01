<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('libraries', function (Blueprint $table) {
            $table->string('author')->nullable()->after('name');
            $table->string('publisher')->nullable()->after('author');
            $table->string('image_url')->nullable()->after('publisher');
        });
    }

    public function down(): void
    {
        Schema::table('libraries', function (Blueprint $table) {
            $table->dropColumn(['author', 'publisher', 'image_url']);
        });
    }
};