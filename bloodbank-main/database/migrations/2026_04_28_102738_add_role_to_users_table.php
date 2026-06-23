<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // role: admin, donor, receiver
            $table->string('role')->default('donor')->after('email');
            $table->string('phone')->nullable()->after('role');
            $table->string('blood_type')->nullable()->after('phone');
            $table->string('address')->nullable()->after('blood_type');
            $table->boolean('is_active')->default(true)->after('address');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['role', 'phone', 'blood_type', 'address', 'is_active']);
        });
    }
};
