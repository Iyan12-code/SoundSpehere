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
        Schema::table('users', function (Blueprint $table) {
            $table->string('role')->default('INVENTORY_MGR')->after('email');
            $table->string('phone')->nullable()->after('role');
            $table->string('status')->default('Aktif')->after('phone');
            $table->string('profile_image')->nullable()->after('status');
            $table->timestamp('last_login_at')->nullable()->after('profile_image');
            $table->string('last_login_ip')->nullable()->after('last_login_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['role', 'phone', 'status', 'profile_image', 'last_login_at', 'last_login_ip']);
        });
    }
};
