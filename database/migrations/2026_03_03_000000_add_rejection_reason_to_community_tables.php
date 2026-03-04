<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $tables = [
            'artists',
            'brands',
            'partners',
            'cultural_institutions',
            'event_organizers',
            'service_providers',
        ];

        foreach ($tables as $table) {
            Schema::table($table, function (Blueprint $table) {
                $table->text('rejection_reason')->nullable()->after('is_verified');
            });
        }
    }

    public function down(): void
    {
        $tables = [
            'artists',
            'brands',
            'partners',
            'cultural_institutions',
            'event_organizers',
            'service_providers',
        ];

        foreach ($tables as $table) {
            Schema::table($table, function (Blueprint $table) {
                $table->dropColumn('rejection_reason');
            });
        }
    }
};
