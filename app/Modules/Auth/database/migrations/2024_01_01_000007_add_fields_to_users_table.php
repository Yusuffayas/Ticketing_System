<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->uuid('uuid')->after('id')->unique();
            $table->unsignedBigInteger('tenant_id')->nullable()->after('uuid');
            $table->string('avatar')->nullable()->after('password');
            $table->boolean('is_active')->default(true)->after('avatar');
            $table->boolean('force_password_change')->default(false)->after('is_active');
            $table->timestamp('last_login_at')->nullable()->after('force_password_change');
            $table->json('preferences')->nullable()->after('last_login_at');
            $table->softDeletes();

            $table->index('tenant_id');
            $table->index('is_active');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropSoftDeletes();
            $table->dropColumn([
                'uuid', 'tenant_id', 'avatar', 'is_active',
                'force_password_change', 'last_login_at', 'preferences'
            ]);
        });
    }
};
