<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Only add is_verified to tables that don't have it yet
        if (!Schema::hasColumn('artists', 'is_verified')) {
            Schema::table('artists', function (Blueprint $table) {
                $table->boolean('is_verified')->default(false)->after('is_active');
            });
        }

        if (!Schema::hasColumn('brands', 'is_verified')) {
            Schema::table('brands', function (Blueprint $table) {
                $table->boolean('is_verified')->default(false)->after('is_active');
            });
        }

        if (!Schema::hasColumn('partners', 'is_verified')) {
            Schema::table('partners', function (Blueprint $table) {
                $table->boolean('is_verified')->default(false)->after('is_active');
            });
        }

        if (!Schema::hasColumn('cultural_institutions', 'is_verified')) {
            Schema::table('cultural_institutions', function (Blueprint $table) {
                $table->boolean('is_verified')->default(false)->after('is_active');
            });
        }

        if (!Schema::hasColumn('event_organizers', 'is_verified')) {
            Schema::table('event_organizers', function (Blueprint $table) {
                $table->boolean('is_verified')->default(false)->after('is_active');
            });
        }

        if (!Schema::hasColumn('service_providers', 'is_verified')) {
            Schema::table('service_providers', function (Blueprint $table) {
                $table->boolean('is_verified')->default(false)->after('is_active');
            });
        }
    }

    public function down(): void
    {
        Schema::table('artists', function (Blueprint $table) {
            $table->dropColumn('is_verified');
        });

        Schema::table('brands', function (Blueprint $table) {
            $table->dropColumn('is_verified');
        });

        Schema::table('partners', function (Blueprint $table) {
            $table->dropColumn('is_verified');
        });

        Schema::table('cultural_institutions', function (Blueprint $table) {
            $table->dropColumn('is_verified');
        });

        Schema::table('event_organizers', function (Blueprint $table) {
            $table->dropColumn('is_verified');
        });

        Schema::table('service_providers', function (Blueprint $table) {
            $table->dropColumn('is_verified');
        });
    }
};
