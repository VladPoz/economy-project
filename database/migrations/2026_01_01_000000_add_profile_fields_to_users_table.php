<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->boolean('is_admin')->default(false)->after('password');
            $table->string('locale', 5)->nullable()->after('is_admin');
            $table->string('company')->nullable()->after('locale');
            $table->text('bio')->nullable()->after('company');
            $table->string('avatar_path')->nullable()->after('bio');
            $table->timestamp('banned_at')->nullable()->after('avatar_path');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['is_admin', 'locale', 'company', 'bio', 'avatar_path', 'banned_at']);
        });
    }
};
