<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('loans', function (Blueprint $table) {
            if (!Schema::hasColumn('loans', 'tanggal_kembali')) {
                $table->date('tanggal_kembali')->nullable()->after('tanggal_kembali_rencana');
            }

            if (!Schema::hasColumn('loans', 'denda')) {
                $table->unsignedInteger('denda')->default(0)->after('status');
            }
        });
    }

    public function down(): void
    {
        Schema::table('loans', function (Blueprint $table) {
            $columns = [];

            if (Schema::hasColumn('loans', 'tanggal_kembali')) {
                $columns[] = 'tanggal_kembali';
            }

            if (Schema::hasColumn('loans', 'denda')) {
                $columns[] = 'denda';
            }

            if (!empty($columns)) {
                $table->dropColumn($columns);
            }
        });
    }
};