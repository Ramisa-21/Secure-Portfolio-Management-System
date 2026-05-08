<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('comments', function (Blueprint $table) {

            /*
            |--------------------------------------------------------------------------
            | 🔥 Drop OLD Foreign Key First
            |--------------------------------------------------------------------------
            */
            if (Schema::hasColumn('comments', 'user_id')) {

                // drop foreign key
                $table->dropForeign(['user_id']);

                // drop column
                $table->dropColumn('user_id');
            }

            /*
            |--------------------------------------------------------------------------
            | 👤 Sender
            |--------------------------------------------------------------------------
            */
            $table->foreignId('sender_id')
                  ->nullable()
                  ->constrained('users')
                  ->onDelete('cascade');

            /*
            |--------------------------------------------------------------------------
            | 👤 Receiver
            |--------------------------------------------------------------------------
            */
            $table->foreignId('receiver_id')
                  ->nullable()
                  ->constrained('users')
                  ->onDelete('cascade');

            /*
            |--------------------------------------------------------------------------
            | 🔑 RSA Key Version
            |--------------------------------------------------------------------------
            */
            $table->integer('key_version')
                  ->default(1);
        });
    }

    public function down(): void
    {
        Schema::table('comments', function (Blueprint $table) {

            /*
            |--------------------------------------------------------------------------
            | 🔥 Remove New Foreign Keys
            |--------------------------------------------------------------------------
            */
            $table->dropForeign(['sender_id']);

            $table->dropForeign(['receiver_id']);

            /*
            |--------------------------------------------------------------------------
            | 🔥 Drop Columns
            |--------------------------------------------------------------------------
            */
            $table->dropColumn([
                'sender_id',
                'receiver_id',
                'key_version'
            ]);

            /*
            |--------------------------------------------------------------------------
            | 🔙 Restore user_id
            |--------------------------------------------------------------------------
            */
            $table->foreignId('user_id')
                  ->nullable()
                  ->constrained('users')
                  ->onDelete('cascade');
        });
    }
};