<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('admins', function (Blueprint $table) {

            /*
            |--------------------------------------------------------------------------
            | 🔑 RSA Keys
            |--------------------------------------------------------------------------
            */
            $table->text('public_key')->nullable();

            $table->longText('private_key')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('admins', function (Blueprint $table) {

            $table->dropColumn([
                'public_key',
                'private_key'
            ]);
        });
    }
};