<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('packages', function (Blueprint $table) {
            if (!Schema::hasColumn('packages', 'download_limit')) {
                $table->unsignedInteger('download_limit')->default(10)->after('duration_months');
            }
        });

        Schema::table('codes', function (Blueprint $table) {
            if (!Schema::hasColumn('codes', 'remaining_downloads')) {
                $table->unsignedInteger('remaining_downloads')->nullable()->after('expires_at');
            }
        });
    }

    public function down(): void
    {
        Schema::table('packages', function (Blueprint $table) {
            if (Schema::hasColumn('packages', 'download_limit')) {
                $table->dropColumn('download_limit');
            }
        });

        Schema::table('codes', function (Blueprint $table) {
            if (Schema::hasColumn('codes', 'remaining_downloads')) {
                $table->dropColumn('remaining_downloads');
            }
        });
    }
};
