<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {

            if (
                Schema::hasColumn('users', 'public_key')
            ) {
                $table->dropColumn('public_key');
            }

            if (
                Schema::hasColumn('users', 'private_key')
            ) {
                $table->dropColumn('private_key');
            }
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {

            $table->text('public_key')->nullable();

            $table->longText('private_key')->nullable();
        });
    }
};