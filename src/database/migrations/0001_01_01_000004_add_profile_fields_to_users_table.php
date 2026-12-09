<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('slug')->unique()->nullable()->after('email');
            $table->string('bio', 280)->nullable()->after('slug');
            $table->string('avatar_path')->nullable()->after('bio');
            $table->foreignId('background_id')->nullable()->after('avatar_path')
                ->constrained()->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropConstrainedForeignId('background_id');
            $table->dropColumn(['slug', 'bio', 'avatar_path']);
        });
    }
};
